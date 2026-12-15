<?php

namespace common\components;

use common\helpers\PlateHelper;
use common\models\AnprEvent;
use common\models\Bookings;
use common\models\GateCheckoutReminder;
use common\models\GateOverstay;
use common\models\GateSetting;
use Yii;

/**
 * Overstay alerts.
 *
 * Timeline for a booking (all from Gate Settings, so the admin can change it any time):
 *   return date + "Entry allowed until" - N hours : guest gets a "stay ends soon" email (once)
 *   return date + "Entry allowed until"           : stay ends; guest may still leave during "Exit extra hours"
 *   ... + "Exit extra hours"                      : overstay starts (if the car is still inside)
 * A booking is "overstaying" when its car is still inside (last opened gate read is an ENTRY, no exit after it)
 * and now is past that last moment.
 *
 * Needs the exit camera (params['gateExitEnabled']). Without it nobody can tell a car left, so nothing is checked.
 *
 * Each run (cron: php yii gate/check-overstay, every 15 minutes):
 *   - staff get ONE email listing new overstays, and again once per new day while a car is still there
 *   - the guest gets a reminder email (max MAX_GUEST_REMINDERS, once per day)
 *   - rows close themselves when the car leaves, or when staff extend the booking (return date changed)
 */
class GateOverstayService
{
    const LOOKBACK_DAYS = 30;          // how far back gate reads are searched
    const BOOKING_DAYS  = 14;          // bookings that ended longer ago than this are ignored
    const MAX_GUEST_REMINDERS = 3;

    private static $fakePlates = ['MANUAL', 'EMERGENCY', 'UNKNOWN'];

    /** Master switch in Gate Settings (the "stay ends soon" email works without the exit camera). */
    public static function featureOn(array $s = null): bool
    {
        $s = $s ?? GateSetting::all();
        return ($s[GateSetting::OVERSTAY_ENABLED] ?? '0') === '1';
    }

    /** Overstay detection also needs the exit camera. */
    public static function enabled(array $s = null): bool
    {
        return self::featureOn($s) && !empty(Yii::$app->params['gateExitEnabled']);
    }

    /**
     * Moment after which a booking counts as overstaying: return date + "Entry allowed until" + "Exit extra hours"
     * (the same window the gate uses to let the car leave).
     */
    public static function threshold(array $booking, array $s = null): string
    {
        $anpr = Yii::$app->anpr;
        $anpr->applySavedSettings();
        [, , $exitTo] = $anpr->window($booking['visit_date'], $booking['return_date']);
        return $exitTo;
    }

    /**
     * Opened gate reads of the last LOOKBACK_DAYS, per plate, oldest first
     * (plate match key => list of [plate_read, direction, booking_id, read_at]).
     * read_at is converted from the server time zone to UK time, like the stay times.
     */
    private static function openedReads(): array
    {
        $anpr = Yii::$app->anpr;
        $rows = AnprEvent::find()
            ->select(['plate_read', 'direction', 'booking_id', 'read_at'])
            ->where(['decision' => [AnprEvent::DECISION_OPENED, AnprEvent::DECISION_MANUAL]])
            ->andWhere(['not in', 'plate_read', self::$fakePlates])
            ->andWhere(['>=', 'read_at', $anpr->now('Y-m-d 00:00:00', '-' . self::LOOKBACK_DAYS . ' days')])
            ->orderBy(['read_at' => SORT_ASC, 'id' => SORT_ASC])
            ->asArray()->all();
        $srvTz = new \DateTimeZone(date_default_timezone_get());
        $campTz = new \DateTimeZone($anpr->timeZone);
        $reads = [];
        foreach ($rows as $r) {
            $r['read_at'] = (new \DateTime($r['read_at'], $srvTz))->setTimezone($campTz)->format('Y-m-d H:i:s');
            $k = PlateHelper::matchKey($r['plate_read']);
            if ($k !== '') {
                $reads[$k][] = $r;
            }
        }
        return $reads;
    }

    /**
     * Newest gate read of this plate that belongs to THIS booking's stay: not older than the stay start, and either
     * opened for this booking or not tied to any booking. A read opened for another booking that uses the same plate
     * (an earlier or overlapping stay) does not count.
     */
    private static function latestRead(array $reads, string $key, int $bookingId, string $from): ?array
    {
        foreach (array_reverse($reads[$key] ?? []) as $r) {
            if ($r['read_at'] < $from) {
                break;                                 // older than this stay
            }
            $rb = (int)$r['booking_id'];
            if ($rb === 0 || $rb === $bookingId) {
                return $r;
            }
        }
        return null;
    }

    /** True when a car of this booking was seen leaving during the stay and none of its cars is inside. */
    private static function hasLeft(array $b, string $from, array $reads): bool
    {
        $seenLeaving = false;
        foreach (['car_reg1', 'car_reg2'] as $f) {
            $k = PlateHelper::matchKey((string)$b[$f]);
            $r = $k === '' ? null : self::latestRead($reads, $k, (int)$b['id'], $from);
            if (!$r) {
                continue;
            }
            if ($r['direction'] === 'entry') {
                return false;                          // a car is on site
            }
            $seenLeaving = true;
        }
        return $seenLeaving;
    }

    /**
     * Cars on site right now whose stay is over.
     * @return array[] booking_id => [booking (array), plate, entered_at, overdue_since]
     */
    public static function detect(): array
    {
        $s = GateSetting::all();
        if (!self::enabled($s)) {
            return [];
        }
        $anpr = Yii::$app->anpr;
        $anpr->applySavedSettings();
        $now = $anpr->now();

        $reads = self::openedReads();

        $bookings = Bookings::find()
            ->select(['id', 'booking_person_first_name', 'booking_person_last_name', 'booking_person_email', 'phone',
                'visit_date', 'return_date', 'car_reg1', 'car_reg2'])
            ->where(['booking_status' => $anpr->activeStatuses])
            ->andWhere(['>=', 'return_date', $anpr->now('Y-m-d', '-' . self::BOOKING_DAYS . ' days')])
            ->andWhere(['<=', 'return_date', $anpr->now('Y-m-d')])
            ->andWhere(['or', ['<>', 'car_reg1', ''], ['<>', 'car_reg2', '']])
            ->asArray()->all();

        $out = [];
        foreach ($bookings as $b) {
            $over = self::threshold($b, $s);
            if ($now <= $over) {
                continue;                              // still inside the stay / allowed hours
            }
            [$from] = $anpr->window($b['visit_date'], $b['return_date']);
            foreach (['car_reg1', 'car_reg2'] as $f) {
                $k = PlateHelper::matchKey((string)$b[$f]);
                $r = $k === '' ? null : self::latestRead($reads, $k, (int)$b['id'], $from);
                if (!$r || $r['direction'] !== 'entry') {
                    continue;                          // never seen in this stay, or last seen leaving
                }
                if (!isset($out[$b['id']]) || $r['read_at'] > $out[$b['id']]['entered_at']) {
                    $out[(int)$b['id']] = [
                        'booking'       => $b,
                        'plate'         => PlateHelper::normalise($b[$f]),
                        'entered_at'    => $r['read_at'],
                        'overdue_since' => $over,
                    ];
                }
            }
        }
        return $out;
    }

    /** Staff action: close an overstay (car already gone, or sorted with the guest). */
    public static function waive(int $bookingId, string $note = ''): bool
    {
        $row = GateOverstay::findOne(['booking_id' => $bookingId]);
        if (!$row) {
            return false;
        }
        $row->status = GateOverstay::STATUS_WAIVED;
        $row->resolved_at = Yii::$app->anpr->now();
        $row->note = mb_substr($note, 0, 255) ?: null;
        return (bool)$row->save(false);
    }

    /** Close open cases whose cars have left. Sends no emails. */
    public static function closeLeft(): int
    {
        if (!self::enabled()) {
            return 0;
        }
        $rows = GateOverstay::findAll(['status' => GateOverstay::STATUS_OPEN]);
        if (!$rows) {
            return 0;
        }
        $anpr = Yii::$app->anpr;
        $anpr->applySavedSettings();
        $reads = self::openedReads();
        $closed = 0;

        foreach ($rows as $row) {
            $b = Bookings::find()
                ->select(['id', 'visit_date', 'return_date', 'car_reg1', 'car_reg2'])
                ->where(['id' => $row->booking_id])->asArray()->one();
            if (!$b) {
                continue;
            }
            [$from] = $anpr->window($b['visit_date'], $b['return_date']);

            if (self::hasLeft($b, $from, $reads)) {
                $row->status = GateOverstay::STATUS_LEFT;
                $row->resolved_at = $anpr->now();
                $row->save(false);
                $closed++;
            }
        }
        return $closed;
    }

    /**
     * One pass: sync rows with what is on site now and send the emails.
     * @return array counts: new, open, closed, staff_mails, guest_mails
     */
    public static function run(): array
    {
        $res = ['new' => 0, 'open' => 0, 'closed' => 0, 'staff_mails' => 0, 'guest_mails' => 0, 'pre_mails' => 0];
        $s = GateSetting::all();
        if (!self::featureOn($s)) {
            return $res;
        }
        $res['pre_mails'] = self::remindUpcoming($s);
        if (!self::enabled($s)) {
            return $res;
        }
        $anpr = Yii::$app->anpr;
        $now = $anpr->now();
        $today = $anpr->now('Y-m-d');
        $items = self::detect();

        // close rows that are no longer overstaying
        foreach (GateOverstay::find()->where(['status' => GateOverstay::STATUS_OPEN])->all() as $row) {
            if (isset($items[$row->booking_id])) {
                continue;
            }
            $b = Bookings::find()->select(['id', 'visit_date', 'return_date', 'booking_status'])
                ->where(['id' => $row->booking_id])->asArray()->one();
            $extended = $b && in_array((int)$b['booking_status'], (array)$anpr->activeStatuses, true) && $now <= self::threshold($b, $s);
            $row->status = $extended ? GateOverstay::STATUS_EXTENDED : GateOverstay::STATUS_LEFT;
            $row->resolved_at = $now;
            $row->save(false);
            $res['closed']++;
        }

        $staffRows = [];
        $staffTo = GateSetting::overstayStaffEmails();
        $remind = ($s[GateSetting::OVERSTAY_GUEST_REMINDER] ?? '0') === '1';
        foreach ($items as $bid => $it) {
            $row = GateOverstay::findOne(['booking_id' => $bid]);
            if (!$row) {
                $row = new GateOverstay(['booking_id' => $bid, 'detected_at' => $now, 'status' => GateOverstay::STATUS_OPEN]);
                $res['new']++;
            } elseif ($row->status === GateOverstay::STATUS_WAIVED) {
                continue;                              // staff closed it on purpose
            } elseif ($row->status !== GateOverstay::STATUS_OPEN) {
                // came back, or overstaying again after the booking was extended: a new episode
                if ($row->status === GateOverstay::STATUS_LEFT && $it['entered_at'] <= (string)$row->resolved_at) {
                    continue;
                }
                $row->status = GateOverstay::STATUS_OPEN;
                $row->resolved_at = null;
                $row->detected_at = $now;
                $row->staff_alerts = $row->guest_reminders = 0;
                $row->staff_alert_date = $row->guest_reminder_date = null;
                $res['new']++;
            }
            $row->plate = $it['plate'];
            $row->entered_at = $it['entered_at'];
            $row->save(false);
            $res['open']++;

            $b = $it['booking'];
            if ($staffTo && $row->staff_alert_date !== $today) {
                $staffRows[] = ['row' => $row, 'it' => $it];
            }
            if ($remind && (int)$row->guest_reminders < self::MAX_GUEST_REMINDERS && $row->guest_reminder_date !== $today
                && filter_var(trim((string)$b['booking_person_email']), FILTER_VALIDATE_EMAIL)) {
                if (self::mailGuest($row, $it, $s)) {
                    $row->updateAttributes([
                        'guest_reminders' => (int)$row->guest_reminders + 1,
                        'guest_reminder_date' => $today,
                    ]);
                    $res['guest_mails']++;
                }
            }
        }

        if ($staffRows && self::mailStaff($staffTo, $staffRows, $s)) {
            foreach ($staffRows as $x) {
                $x['row']->updateAttributes(['staff_alerts' => (int)$x['row']->staff_alerts + 1, 'staff_alert_date' => $today]);
            }
            $res['staff_mails'] = 1;
        }
        return $res;
    }

    /**
     * "Your stay ends soon" email: sent once, from (return date + Entry allowed until - N hours) until that time.
     * The guest then has the Exit extra hours to decide: leave, or ask reception to extend the booking.
     * @return int emails sent
     */
    public static function remindUpcoming(array $s): int
    {
        $hours = (int)($s[GateSetting::OVERSTAY_PRE_HOURS] ?? 2);
        if ($hours <= 0 || ($s[GateSetting::OVERSTAY_GUEST_REMINDER] ?? '0') !== '1') {
            return 0;
        }
        $anpr = Yii::$app->anpr;
        $anpr->applySavedSettings();
        $now = $anpr->now();
        $bookings = Bookings::find()
            ->select(['id', 'booking_person_first_name', 'booking_person_email', 'visit_date', 'return_date', 'car_reg1', 'car_reg2'])
            ->where(['booking_status' => $anpr->activeStatuses])
            ->andWhere(['>=', 'return_date', $anpr->now('Y-m-d')])
            ->andWhere(['<=', 'return_date', $anpr->now('Y-m-d', '+1 day')])
            ->andWhere(['<=', 'visit_date', $anpr->now('Y-m-d')])
            ->asArray()->all();

        // with the exit camera we know who already drove out: no "ends soon" email for them
        $reads = !empty(Yii::$app->params['gateExitEnabled']) ? self::openedReads() : [];
        $sent = 0;
        foreach ($bookings as $b) {
            [$from, $end, $leaveBy] = $anpr->window($b['visit_date'], $b['return_date']);
            if ($now >= $end || $now < date('Y-m-d H:i:s', strtotime($end) - $hours * 3600)) {
                continue;                              // not in the "ends soon" window
            }
            if ($reads && self::hasLeft($b, $from, $reads)) {
                continue;                              // already gone (checked again every run, in case the car comes back)
            }
            if (!filter_var(trim((string)$b['booking_person_email']), FILTER_VALIDATE_EMAIL)) {
                continue;
            }
            $retDate = date('Y-m-d', strtotime($b['return_date']));
            if (GateCheckoutReminder::find()->where(['booking_id' => (int)$b['id'], 'return_date' => $retDate])->exists()) {
                continue;
            }
            if (self::mailCheckout($b, $end, $leaveBy, $s)) {
                try {
                    (new GateCheckoutReminder(['booking_id' => (int)$b['id'], 'return_date' => $retDate, 'sent_at' => $now]))->save(false);
                } catch (\Throwable $e) {
                    Yii::warning('Checkout reminder row not saved: ' . $e->getMessage(), __METHOD__);
                }
                $sent++;
            }
        }
        return $sent;
    }

    private static function mailCheckout(array $b, string $end, string $leaveBy, array $s): bool
    {
        $g = fn($k) => trim((string)($s[$k] ?? ''));
        $plates = array_filter(array_map(fn($f) => PlateHelper::normalise((string)$b[$f]), ['car_reg1', 'car_reg2']));
        $data = [
            'bookingId' => (int)$b['id'],
            'siteName'  => Yii::$app->params['siteName'] ?? 'Alfriston Camping',
            'siteUrl'   => Yii::$app->params['siteUrl'] ?? '',
            'firstName' => trim((string)$b['booking_person_first_name']) ?: 'there',
            'plates'    => implode(', ', $plates),
            'endsAt'    => date('D j M, H:i', strtotime($end)),
            'leaveBy'   => date('D j M, H:i', strtotime($leaveBy)),
            'sameTime'  => $end === $leaveBy,
            'gateLocked' => Yii::$app->anpr->exitPolicy === 'Booked',
            'phone'     => $g(GateSetting::GUEST_EMERGENCY_PHONE),
            'note'      => $g(GateSetting::OVERSTAY_GUEST_NOTE),
        ];
        $to = $g(GateSetting::GUEST_MAIL_TEST_TO) ?: trim((string)$b['booking_person_email']);
        $subject = 'Your stay at ' . $data['siteName'] . ' ends soon (booking ACPBK-' . $data['bookingId'] . ')';
        if ($g(GateSetting::GUEST_MAIL_TEST_TO) !== '') {
            $subject = '[TEST for ' . trim((string)$b['booking_person_email']) . '] ' . $subject;
        }
        return self::send('gateCheckoutReminder-html', ['d' => $data], $to, $subject);
    }

    private static function mailGuest(GateOverstay $row, array $it, array $s): bool
    {
        $b = $it['booking'];
        $g = fn($k) => trim((string)($s[$k] ?? ''));
        $day = fn($d) => date('D j M Y', strtotime((string)$d));
        $data = [
            'bookingId'      => (int)$b['id'],
            'siteName'       => Yii::$app->params['siteName'] ?? 'Alfriston Camping',
            'siteUrl'        => Yii::$app->params['siteUrl'] ?? '',
            'firstName'      => trim((string)$b['booking_person_first_name']) ?: 'there',
            'plate'          => (string)$it['plate'],
            'return'         => $day($b['return_date']),
            'checkoutBy'     => date('D j M, H:i', strtotime($it['overdue_since'])),
            'phone'          => $g(GateSetting::GUEST_EMERGENCY_PHONE),
            'note'           => $g(GateSetting::OVERSTAY_GUEST_NOTE),
            'gateLocked'     => Yii::$app->anpr->exitPolicy === 'Booked',   // exit gate no longer opens by itself
        ];
        $to = $g(GateSetting::GUEST_MAIL_TEST_TO) ?: trim((string)$b['booking_person_email']);
        $subject = 'Reminder: please check out of ' . $data['siteName'] . ' (booking ACPBK-' . $data['bookingId'] . ')';
        if ($g(GateSetting::GUEST_MAIL_TEST_TO) !== '') {
            $subject = '[TEST for ' . trim((string)$b['booking_person_email']) . '] ' . $subject;
        }
        return self::send('gateOverstayGuest-html', ['d' => $data], $to, $subject);
    }

    private static function mailStaff(array $to, array $rows, array $s): bool
    {
        $list = [];
        foreach ($rows as $x) {
            $b = $x['it']['booking'];
            $list[] = [
                'bookingId'  => (int)$b['id'],
                'name'       => trim($b['booking_person_first_name'] . ' ' . $b['booking_person_last_name']),
                'phone'      => (string)$b['phone'],
                'email'      => (string)$b['booking_person_email'],
                'plate'      => $x['it']['plate'],
                'return'     => date('D j M Y', strtotime($b['return_date'])),
                'since'      => date('D j M, H:i', strtotime($x['it']['overdue_since'])),
                'hours'      => max(0, (int)floor((strtotime(Yii::$app->anpr->now()) - strtotime($x['it']['overdue_since'])) / 3600)),
                'new'        => (int)$x['row']->staff_alerts === 0,
                'guestMail'  => (int)$x['row']->guest_reminders,
            ];
        }
        $url = Yii::$app->params['backendUrl'] ?? '';
        $subject = 'Overstay alert: ' . count($list) . ' vehicle' . (count($list) === 1 ? '' : 's') . ' still on site after the stay ended';
        return self::send('gateOverstayStaff-html', ['rows' => $list, 'gateLocked' => Yii::$app->anpr->exitPolicy === 'Booked', 'adminUrl' => $url ? rtrim($url, '/') . '/gate-overstay/index' : ''], $to, $subject);
    }

    private static function send(string $view, array $params, $to, string $subject): bool
    {
        $mailer = Yii::$app->mailer;
        $old = $mailer->htmlLayout;
        $mailer->htmlLayout = false;
        try {
            return (bool)$mailer->compose($view, $params)
                ->setFrom([Yii::$app->params['senderEmail'] => Yii::$app->params['senderName']])
                ->setTo($to)->setSubject(trim(preg_replace('/[\r\n]+/', ' ', $subject)))->send();
        } catch (\Throwable $e) {
            Yii::error('Overstay email failed: ' . $e->getMessage(), __METHOD__);
            return false;
        } finally {
            $mailer->htmlLayout = $old;
        }
    }
}