<?php

namespace common\models;

use common\helpers\PlateHelper;
use Yii;

/**
 * Live numbers for the "Gate / ANPR Events" dashboard cards.
 *
 * Everything is worked out from two tables that already exist:
 *   - anpr_event  (what the camera read and whether the barrier opened)
 *   - bookings    (who is booked for which dates)
 *
 * Everything follows Gate Settings (admin -> Gate Settings) through AnprService::window():
 *   Entry allowed from (arrival day) | Entry allowed until (leaving day) | Extra hours to leave.
 *
 * Definitions ("today" = campsite time zone from Yii::$app->anpr):
 *   On site        vehicles whose last OPENED gate event is an ENTRY and whose "exit until"
 *                  (Entry until + Extra hours) has not passed. A real exit read clears them sooner.
 *   Arrived        bookings arriving today that have driven in.
 *   Expected       bookings arriving today, not driven in, Entry until not passed yet.
 *                  (not_open_yet = Entry from time is still ahead, so the gate would not open yet).
 *   Missed         arriving today, never came, and Entry until has already passed.
 *   Late           arrival day was earlier, not driven in, entry window still open.
 *   Leaving today  on-site cars whose booking ends today, or ended and are still inside the Extra hours.
 *   Denied         denied reads today.
 *   Manual opens   admin "Open gate" commands the gate PC confirmed (status done) today, split entry/exit;
 *                  waiting/failed ones are shown separately. Departed = exits today (exit gate enabled only).
 *   Staff / Emergency / Suppliers  on-site cars not on a booking, split by the vehicle Type in
 *                  Staff & Emergency Vehicles (supplier + other are shown together). Counted for the day they drove in.
 *                  Their access dates are the vehicle's own valid from/to, not the 3 Gate Settings times.
 */
class GateStats
{
    /** How far back we look for the last entry / exit of a vehicle. */
    const LOOKBACK_DAYS = 30;

    /** Plate values that are not real number plates (admin actions, unreadable reads). */
    private static $fakePlates = ['MANUAL', 'EMERGENCY', 'UNKNOWN'];

    public static function compute(): array
    {
        $anpr    = Yii::$app->anpr;
        $anpr->applySavedSettings();
        $now     = $anpr->now();
        $today   = $anpr->now('Y-m-d');
        $hasExit = !empty(Yii::$app->params['gateExitEnabled']);
        $since   = $anpr->now('Y-m-d 00:00:00', '-' . self::LOOKBACK_DAYS . ' days');

        // ---- 1. last opened entry/exit per vehicle (and today's arrivals / departures) --------------------
        $rows = AnprEvent::find()
            ->select(['id', 'plate_read', 'direction', 'booking_id', 'read_at'])
            ->where(['decision' => [AnprEvent::DECISION_OPENED, AnprEvent::DECISION_MANUAL]])
            ->andWhere(['not in', 'plate_read', self::$fakePlates])
            ->andWhere(['>=', 'read_at', $since])
            ->orderBy(['read_at' => SORT_ASC, 'id' => SORT_ASC])
            ->asArray()
            ->all();

        $last = [];            // plate key => last opened event
        $enteredToday = [];    // plate key => true
        $bookingEnteredToday = []; // booking id => true
        $departedToday = [];   // plate key => true
        $enteredSince = [];    // booking id => true (any entry in the look-back window)
        foreach ($rows as $r) {
            $key = PlateHelper::matchKey($r['plate_read']);
            if ($key === '') {
                continue;
            }
            $last[$key] = $r;
            $isToday = substr($r['read_at'], 0, 10) === $today;
            if ($r['direction'] === 'exit') {
                if ($isToday) {
                    $departedToday[$key] = true;
                }
                continue;
            }
            if ($r['booking_id']) {
                $enteredSince[(int)$r['booking_id']] = true;
            }
            if ($isToday) {
                $enteredToday[$key] = true;
                if ($r['booking_id']) {
                    $bookingEnteredToday[(int)$r['booking_id']] = true;
                }
            }
        }

        // ---- 2. bookings that matter today ---------------------------------------------------------------
        $bookingCols = ['id', 'booking_person_first_name', 'booking_person_last_name', 'visit_date', 'return_date',
            'car_reg1', 'car_reg2', 'number_of_adults', 'number_of_under_15', 'number_of_under_5', 'no_of_dogs'];
        $fromDay = $anpr->now('Y-m-d', '-' . ((int)ceil($anpr->exitGraceHours / 24) + 1) . ' days');
        $bookings = Bookings::find()
            ->select($bookingCols)
            ->where(['booking_status' => $anpr->activeStatuses])
            ->andWhere(['>=', 'return_date', $fromDay])
            ->andWhere(['<=', 'visit_date', $today . ' 23:59:59'])
            ->asArray()
            ->indexBy('id')
            ->all();

        $guestsOf = function (array $b): int {
            return (int)$b['number_of_adults'] + (int)$b['number_of_under_15'] + (int)$b['number_of_under_5'];
        };
        $plateKeysOf = function (array $b): array {
            $keys = [];
            foreach (['car_reg1', 'car_reg2'] as $f) {
                $k = PlateHelper::matchKey($b[$f]);
                if ($k !== '') {
                    $keys[$k] = PlateHelper::normalise($b[$f]);
                }
            }
            return $keys;
        };

        // ---- 2b. staff / emergency / supplier vehicles (gate_vehicle) -------------------------------------
        $vehicleInfo = [];
        $registered = ['staff' => 0, 'emergency' => 0, 'supplier' => 0];
        $gateVehicles = GateVehicle::find()
            ->select(['plate', 'name', 'category', 'valid_to'])
            ->where(['active' => 1])
            ->andWhere(['or', ['valid_to' => null], ['>=', 'valid_to', $today]])
            ->asArray()->all();
        foreach ($gateVehicles as $gv) {
            $k = PlateHelper::matchKey($gv['plate']);
            if ($k === '') {
                continue;
            }
            $cat = in_array($gv['category'], ['staff', 'emergency'], true) ? $gv['category'] : 'supplier'; // supplier + other
            $vehicleInfo[$k] = ['category' => $cat, 'name' => $gv['name'], 'type' => $gv['category']];
            $registered[$cat]++;
        }

        // ---- 3. who is on site right now -----------------------------------------------------------------
        $onSite = [];          // plate key => detail row
        $bookingsOnSite = [];  // booking id => guests
        $dogsOnSite = [];      // booking id => dogs
        foreach ($last as $key => $r) {
            if ($r['direction'] !== 'entry') {
                continue; // last thing we saw was this vehicle leaving
            }
            $bid = $r['booking_id'] ? (int)$r['booking_id'] : 0;
            $b = $bid ? ($bookings[$bid] ?? null) : null;

            if ($bid) {
                if (!$b) {
                    continue; // booking no longer active (refunded / long finished)
                }
                [, $entryTo, $exitTo] = $anpr->window($b['visit_date'], $b['return_date']);
                if ($exitTo < $now) {
                    continue; // stay + exit grace is over, so the car must have left without a read
                }
                // No exit camera: a guest stays "on site" until Entry until + Extra hours (Gate Settings) has passed.
            } elseif (!isset($vehicleInfo[$key]) && substr($r['read_at'], 0, 10) !== $today) {
                continue; // unknown non-booking plate: only today. Registered staff/emergency/supplier stay until an exit read
            }

            $onSite[$key] = [
                'plate'      => $r['plate_read'],
                'since'      => $r['read_at'],
                'booking_id' => $bid,
                'name'       => $b ? trim($b['booking_person_first_name'] . ' ' . $b['booking_person_last_name'])
                                   : ($vehicleInfo[$key]['name'] ?? ''),
                'category'   => $b ? 'guest' : ($vehicleInfo[$key]['category'] ?? 'supplier'),
                'type'       => $b ? 'guest' : ($vehicleInfo[$key]['type'] ?? 'other'), // real category: staff|emergency|supplier|other
                'from'       => $b ? $b['visit_date'] : null,
                'to'         => $b ? $b['return_date'] : null,
                'exit_until' => $b ? $exitTo : null,                 // Gate Settings: Entry until + Extra hours
                'past_end'   => $b ? ($entryTo < $now) : false,      // stay is over, still inside the Extra hours
                'guests'     => $b ? $guestsOf($b) : 0,
                'dogs'       => $b ? (int)$b['no_of_dogs'] : 0,
            ];
            if ($bid && !isset($bookingsOnSite[$bid])) {
                $bookingsOnSite[$bid] = $guestsOf($b);
                $dogsOnSite[$bid] = (int)$b['no_of_dogs'];
            }
        }
        uasort($onSite, function ($a, $b) {
            return strcmp($b['since'], $a['since']); // latest arrival first
        });

        $leavingToday = 0;
        $leavingBookings = [];
        $nonBooking = ['staff' => 0, 'emergency' => 0, 'supplier' => 0];
        foreach ($onSite as $v) {
            if ($v['booking_id']) {
                // leaving = booking ends today, or it ended already and the car is still inside the Extra hours
                if ($v['past_end'] || ($v['to'] && date('Y-m-d', strtotime($v['to'])) === $today)) {
                    $leavingBookings[$v['booking_id']] = true;
                    $leavingToday++;
                }
            } else {
                $nonBooking[$v['category']]++;
            }
        }

        // ---- 4. arrived / expected / late / missed (uses Gate Settings windows) ---------------------------
        $arrived = $expected = $late = $missed = [];
        $noReg = 0;
        $notOpenYet = 0;
        foreach ($bookings as $bid => $b) {
            $keys = $plateKeysOf($b);
            [$entryFrom, $entryTo] = $anpr->window($b['visit_date'], $b['return_date']); // Entry from / Entry until
            $visitDay = date('Y-m-d', strtotime($b['visit_date']));
            $drivenIn = isset($bookingEnteredToday[$bid]) || isset($enteredSince[$bid]);
            if (!$drivenIn) {
                foreach ($keys as $k => $_) {
                    if (isset($enteredToday[$k])) {
                        $drivenIn = true;
                        break;
                    }
                }
            }
            $name = trim($b['booking_person_first_name'] . ' ' . $b['booking_person_last_name']);
            $item = ['booking_id' => $bid, 'name' => $name, 'plates' => array_values($keys), 'guests' => $guestsOf($b), 'dogs' => (int)$b['no_of_dogs'],
                'from' => $b['visit_date'], 'to' => $b['return_date'], 'entry_from' => $entryFrom, 'entry_to' => $entryTo];

            if ($visitDay === $today) {
                if (!$keys) {
                    $noReg++;
                    continue;
                }
                if ($drivenIn) {
                    $arrived[$bid] = $item;
                } elseif ($entryTo < $now) {
                    $missed[$bid] = $item;          // Entry until has passed and the car never came
                } else {
                    $expected[$bid] = $item;
                    if ($entryFrom > $now) {
                        $notOpenYet++;              // gate does not let them in yet (Entry from)
                    }
                }
            } elseif ($visitDay < $today && !$drivenIn && $keys && $entryTo >= $now) {
                $late[$bid] = $item;                // arrival day passed, entry window still open
            }
        }

        // ---- 5. today's events (denied / manual / last read) ---------------------------------------------
        $dayStart = $today . ' 00:00:00';
        $dayEnd   = $today . ' 23:59:59';
        $todayEvents = AnprEvent::find()->where(['between', 'read_at', $dayStart, $dayEnd]);

        $deniedRows = (clone $todayEvents)
            ->select(['plate_read', 'direction'])
            ->andWhere(['decision' => AnprEvent::DECISION_DENIED])
            ->asArray()->all();
        $deniedPlates = [];
        $deniedEntry = $deniedExit = 0;
        foreach ($deniedRows as $d) {
            $deniedPlates[PlateHelper::matchKey($d['plate_read']) ?: $d['plate_read']] = true;
            $d['direction'] === 'exit' ? $deniedExit++ : $deniedEntry++;
        }

        // Manual opens = admin "Open gate" clicks. The click only creates a gate_command; the barrier opening is
        // confirmed when the gate PC reports the command as "done". Count those (plus direct ISAPI opens, which
        // log an event instead of a command).
        // gate_command.created_at is written in SERVER time, so turn "campsite midnight" into server time.
        $cmdDay = (new \DateTime($today . ' 00:00:00', new \DateTimeZone($anpr->timeZone)))
            ->setTimezone(new \DateTimeZone(date_default_timezone_get()))->format('Y-m-d H:i:s');
        $cmds = GateCommand::find()->select(['status', 'gate'])
            ->where(['command' => 'open'])->andWhere(['>=', 'created_at', $cmdDay])
            ->asArray()->all();
        $manualEntry = $manualExit = $manualWaiting = $manualFailed = 0;
        foreach ($cmds as $c) {
            if ($c['status'] === 'done') {
                $c['gate'] === 'exit' ? $manualExit++ : $manualEntry++;
            } elseif ($c['status'] === 'failed') {
                $manualFailed++;
            } else {
                $manualWaiting++; // pending / sent
            }
        }
        $manualIsapi = (int)(clone $todayEvents)
            ->andWhere(['decision' => AnprEvent::DECISION_MANUAL, 'plate_read' => 'MANUAL'])
            ->andWhere(['like', 'reason', '(ISAPI)'])
            ->count();
        $manualEntry += $manualIsapi;
        $manual = $manualEntry + $manualExit;

        $lastRead = AnprEvent::find()
            ->select(['plate_read', 'direction', 'decision', 'read_at'])
            ->where(['not in', 'plate_read', ['EMERGENCY']])
            ->orderBy(['read_at' => SORT_DESC, 'id' => SORT_DESC])
            ->asArray()
            ->one() ?: null;

        $guestsOnSite = array_sum($bookingsOnSite);

        return [
            'today'          => $today,
            'generated_at'   => $now,
            'has_exit'       => $hasExit,
            'on_site'        => count($onSite),
            'on_site_guests' => (int)$guestsOnSite,
            'on_site_dogs'   => (int)array_sum($dogsOnSite),
            'on_site_bookings' => count($bookingsOnSite),
            'on_site_list'   => array_values($onSite),
            'arrived'        => count($arrived),
            'arrived_list'   => array_values($arrived),
            'expected'       => count($expected),
            'expected_total' => count($expected) + count($arrived),
            'expected_list'  => array_values($expected),
            'expected_guests' => array_sum(array_column($expected, 'guests')),
            'expected_first_open' => $expected ? min(array_column($expected, 'entry_from')) : null,
            'not_open_yet'   => $notOpenYet,
            'missed'         => count($missed),
            'missed_list'    => array_values($missed),
            'settings'       => [
                'entry_from'   => $anpr->accessFromTime,
                'entry_until'  => $anpr->accessToTime,
                'extra_hours'  => (int)$anpr->exitGraceHours,
                'exit_policy'  => $anpr->exitPolicy,
            ],
            'late'           => count($late),
            'late_list'      => array_values($late),
            'no_reg'         => $noReg,
            'denied'         => count($deniedRows),
            'denied_plates'  => count($deniedPlates),
            'denied_entry'   => $deniedEntry,
            'denied_exit'    => $deniedExit,
            'leaving_today'  => $leavingToday,
            'leaving_bookings' => count($leavingBookings),
            'departed'       => count($departedToday),
            'staff_on_site'      => $nonBooking['staff'],
            'emergency_on_site'  => $nonBooking['emergency'],
            'supplier_on_site'   => $nonBooking['supplier'],
            'staff_registered'     => $registered['staff'],
            'emergency_registered' => $registered['emergency'],
            'supplier_registered'  => $registered['supplier'],
            'manual'         => $manual,
            'manual_entry'   => $manualEntry,
            'manual_exit'    => $manualExit,
            'manual_waiting' => $manualWaiting,
            'manual_failed'  => $manualFailed,
            'last_read'      => $lastRead,
        ];
    }
}
