<?php

namespace common\components;

use common\helpers\PlateHelper;
use common\models\Bookings;
use common\models\GateSetting;
use common\models\GateVehicle;
use yii\base\Component;

/**
 * Decides which vehicles may enter (and, if the exit gate is set to "Booked", leave),
 * straight from the `bookings` table.
 *
 * Reads bookings on every call (no copy table), so bookings confirmed by the
 * payment callbacks' raw SQL, refunds (booking_status = 2) and date changes
 * are picked up automatically.
 *
 * common/config/main.php:
 *   'anpr' => [
 *       'class' => common\components\AnprService::class,
 *       'activeStatuses' => [1],
 *   ],
 */
class AnprService extends Component
{
    const DIRECTION_ENTRY = 'entry';
    const DIRECTION_EXIT  = 'exit';

    /** booking_status values that get gate access (1 = verified/paid) */
    public $activeStatuses = [1];
    /** Gate opens from this time on the arrival day ... */
    public $accessFromTime = '00:00:00';
    /** ... until this time on the leaving day */
    public $accessToTime = '23:59:59';
    /** Extra hours allowed either side */
    public $graceHours = 0;
    /**
     * Exit gate ("Booked" policy only): hours after the end of the leaving day a guest's
     * car can still drive out. Covers late leavers; ignored when the exit gate opens for every car.
     */
    public $exitGraceHours = 12;
    /**
     * Exit gate rule sent to GateBridge: Booked (only cars on a booking or the staff list can leave)
     * or Any (every car can leave).
     */
    public $exitPolicy = 'Booked';
    /** How many days ahead the site PC caches */
    public $daysAhead = 2;

    /** True once the admin "Gate Settings" values have been applied for this request. */
    private $settingsApplied = false;

    /**
     * Override the config values with the ones saved in admin -> Gate Settings (if any).
     * The config values in common/config/main.php stay as the defaults.
     */
    public function applySavedSettings(): void
    {
        if ($this->settingsApplied) {
            return;
        }
        $this->settingsApplied = true;
        $s = GateSetting::all();
        if (isset($s[GateSetting::ACCESS_FROM_TIME])) {
            $this->accessFromTime = $s[GateSetting::ACCESS_FROM_TIME];
        }
        if (isset($s[GateSetting::ACCESS_TO_TIME])) {
            $this->accessToTime = $s[GateSetting::ACCESS_TO_TIME];
        }
        if (isset($s[GateSetting::EXIT_GRACE_HOURS])) {
            $this->exitGraceHours = (int)$s[GateSetting::EXIT_GRACE_HOURS];
        }
        if (isset($s[GateSetting::EXIT_POLICY]) && in_array($s[GateSetting::EXIT_POLICY], ['Booked', 'Any'], true)) {
            $this->exitPolicy = $s[GateSetting::EXIT_POLICY];
        }
    }
    /**
     * Campsite time zone. Used for "today" / "now" here only, so the gate is right
     * even when the server runs on UTC or Asia/Kolkata. The rest of the site is unchanged.
     */
    public $timeZone = 'Europe/London';

    /** Current campsite time, formatted. */
    public function now(string $format = 'Y-m-d H:i:s', string $modify = ''): string
    {
        $d = new \DateTime('now', new \DateTimeZone($this->timeZone));
        if ($modify !== '') {
            $d->modify($modify);
        }
        return $d->format($format);
    }

    /**
     * Authorised vehicles that can enter now or within the next $daysAhead days,
     * or can still leave (exit window).
     * Row id = booking id * 10 + slot (1 = car_reg1, 2 = car_reg2), stable for the bridge cache.
     */
    public function authorisedVehicles(): array
    {
        $this->applySavedSettings();
        $now   = $this->now();
        // Bookings that ended up to (exitGraceHours) ago are still needed for the exit gate.
        $since = $this->now('Y-m-d', '-' . ((int)ceil($this->exitGraceHours / 24) + 1) . ' days');
        $until = $this->now('Y-m-d', '+' . ((int)$this->daysAhead + 1) . ' days');

        $bookings = Bookings::find()
            ->select(['id', 'visit_date', 'return_date', 'car_reg1', 'car_reg2'])
            ->where(['booking_status' => $this->activeStatuses])
            ->andWhere(['>=', 'return_date', $since])
            ->andWhere(['<', 'visit_date', $until])
            ->andWhere(['or', ['<>', 'car_reg1', ''], ['<>', 'car_reg2', '']])
            ->asArray()
            ->all();

        $rows = [];
        foreach ($bookings as $b) {
            [$from, $to, $exitTo] = $this->window($b['visit_date'], $b['return_date']);
            if ($exitTo < $now) {
                continue; // fully finished
            }
            foreach (['car_reg1' => 1, 'car_reg2' => 2] as $attr => $slot) {
                $plate = PlateHelper::normalise($b[$attr]);
                if ($plate === '') {
                    continue;
                }
                $rows[] = [
                    'id'            => (int)$b['id'] * 10 + $slot,
                    'booking_id'    => (int)$b['id'],
                    'type'          => 'booking',
                    'label'         => 'booking #' . (int)$b['id'],
                    'plate'         => $plate,
                    'plate_match'   => PlateHelper::matchKey($plate),
                    'valid_from'    => $from,
                    'valid_to'      => $to,      // entry allowed until
                    'exit_valid_to' => $exitTo,  // exit allowed until ("Booked" exit policy)
                    'active'        => 1,
                ];
            }
        }
        return array_merge($rows, $this->gateVehicles());
    }

    /**
     * Staff / emergency / supplier vehicles from admin (gate_vehicle): both gates, no booking needed.
     * Row id = 1,000,000,000 + gate_vehicle.id so it never clashes with booking rows.
     */
    public function gateVehicles(): array
    {
        $today = $this->now('Y-m-d');
        $list = GateVehicle::find()
            ->where(['active' => 1])
            ->andWhere(['or', ['valid_to' => null], ['>=', 'valid_to', $today]])
            ->asArray()
            ->all();

        $rows = [];
        foreach ($list as $v) {
            $plate = PlateHelper::normalise($v['plate']);
            if ($plate === '') {
                continue;
            }
            $from = $v['valid_from'] ? $v['valid_from'] . ' 00:00:00' : '2000-01-01 00:00:00';
            $to   = $v['valid_to'] ? $v['valid_to'] . ' 23:59:59' : '2099-12-31 23:59:59';
            $rows[] = [
                'id'            => 1000000000 + (int)$v['id'],
                'booking_id'    => 0,
                'type'          => $v['category'],
                'label'         => $v['category'] . ': ' . $v['name'],
                'plate'         => $plate,
                'plate_match'   => PlateHelper::matchKey($plate),
                'valid_from'    => $from,
                'valid_to'      => $to,
                'exit_valid_to' => $to,
                'active'        => 1,
            ];
        }
        return $rows;
    }

    /** The row (booking or staff/emergency vehicle) allowed through this gate right now, or null. */
    public function findAuthorised(string $plateRead, string $direction = self::DIRECTION_ENTRY): ?array
    {
        $key = PlateHelper::matchKey($plateRead);
        if ($key === '') {
            return null;
        }
        $now = $this->now();
        $toField = $direction === self::DIRECTION_EXIT ? 'exit_valid_to' : 'valid_to';
        foreach ($this->authorisedVehicles() as $v) {
            if ($v['plate_match'] === $key && $v['valid_from'] <= $now && $v[$toField] >= $now) {
                return $v;
            }
        }
        return null;
    }

    /** Booking id allowed through this gate right now (0 = staff/emergency vehicle), or null. */
    public function findAuthorisedBookingId(string $plateRead, string $direction = self::DIRECTION_ENTRY): ?int
    {
        $v = $this->findAuthorised($plateRead, $direction);
        return $v === null ? null : (int)$v['booking_id'];
    }

    /** [valid_from, valid_to, exit_valid_to] as 'Y-m-d H:i:s' for a stay. */
    public function window(string $visitDate, string $returnDate): array
    {
        $from = strtotime(date('Y-m-d', strtotime($visitDate)) . ' ' . $this->accessFromTime) - $this->graceHours * 3600;
        $to   = strtotime(date('Y-m-d', strtotime($returnDate)) . ' ' . $this->accessToTime) + $this->graceHours * 3600;
        $exitTo = $to + (int)$this->exitGraceHours * 3600;
        return [date('Y-m-d H:i:s', $from), date('Y-m-d H:i:s', $to), date('Y-m-d H:i:s', $exitTo)];
    }
}
