<?php

namespace common\components;

use common\helpers\PlateHelper;
use common\models\AnprEvent;
use common\models\Bookings;
use common\models\GateCommand;
use common\models\GateDevice;
use common\models\GateOverstay;
use common\models\GateSetting;
use common\models\GateStats;
use common\models\GateVehicle;
use Yii;
use yii\db\Query;

/**
 * Read-only tools the admin AI assistant can call (Gate / ANPR Events, Gate Settings,
 * Staff & Emergency Vehicles, Overstay Alerts).
 *
 * Rules:
 *  - Every tool only reads. Nothing here opens a gate, changes a setting or sends an email.
 *  - Number plates are masked (first 3 characters + ***) unless params['aiMaskPlates'] is set to false.
 *  - Guest and staff names are left out unless params['aiIncludeNames'] is set to true.
 *  - Emails, phone numbers and the Wi-Fi password are never returned.
 *  - Lists are capped at MAX_ROWS rows.
 */
class AiTools
{
    const MAX_ROWS = 25;

    /** Gate settings the assistant may read, and show the value of. */
    const SETTING_KEYS = [
        GateSetting::ACCESS_FROM_TIME, GateSetting::ACCESS_TO_TIME, GateSetting::EXIT_GRACE_HOURS, GateSetting::EXIT_POLICY,
        GateSetting::OVERSTAY_ENABLED, GateSetting::OVERSTAY_PRE_HOURS, GateSetting::OVERSTAY_GUEST_REMINDER,
        GateSetting::GUEST_MAIL_ENABLED,
    ];

    /** @var array|null GateStats::compute() result, worked out once per request */
    private static $stats;

    /** Tool list in the Claude "tools" format. */
    public static function definitions(): array
    {
        $none  = ['type' => 'object', 'properties' => new \stdClass()];
        $limit = ['type' => 'integer', 'description' => 'How many rows to return, 1 to ' . self::MAX_ROWS . '.'];

        return [
            [
                'name' => 'gate_stats',
                'description' => "Today's gate dashboard numbers: vehicles on site, arrived, expected, missed, late, denied, leaving today, departed, staff / emergency / supplier counts, manual gate opens, and the Gate Settings windows in use.",
                'input_schema' => $none,
            ],
            [
                'name' => 'on_site_now',
                'description' => 'Vehicles that are on site right now, with when they arrived, their category (guest, staff, emergency, supplier) and stay dates.',
                'input_schema' => $none,
            ],
            [
                'name' => 'recent_events',
                'description' => 'Recent number-plate reads from the gate camera, newest first. Can filter by decision, direction, date or plate. A plate filter searches only the most recent 500 matching reads.',
                'input_schema' => [
                    'type' => 'object',
                    'properties' => [
                        'limit'     => $limit,
                        'decision'  => ['type' => 'string', 'enum' => ['opened', 'denied', 'manual'], 'description' => 'Only reads with this decision.'],
                        'direction' => ['type' => 'string', 'enum' => ['entry', 'exit'], 'description' => 'Only entry or exit reads.'],
                        'date'      => ['type' => 'string', 'description' => 'Only reads on this day, format YYYY-MM-DD (campsite time).'],
                        'plate'     => ['type' => 'string', 'description' => 'Only reads that match this number plate.'],
                    ],
                ],
            ],
            [
                'name' => 'gate_devices',
                'description' => 'Gate PC (GateBridge) status: is it online or offline, when it last checked in, whether the offline alert email was sent, and whether Emergency mode is on (who switched it on, when and why).',
                'input_schema' => $none,
            ],
            [
                'name' => 'gate_commands',
                'description' => 'Admin "Open gate" commands sent to the gate PC: status (pending, sent, done, failed), which gate, the reason typed, the result, and counts for the last 24 hours. Newest first.',
                'input_schema' => [
                    'type' => 'object',
                    'properties' => [
                        'status' => ['type' => 'string', 'enum' => ['pending', 'sent', 'done', 'failed'], 'description' => 'Only commands with this status.'],
                        'gate'   => ['type' => 'string', 'enum' => ['entry', 'exit']],
                        'limit'  => $limit,
                    ],
                ],
            ],
            [
                'name' => 'get_settings',
                'description' => 'Current Gate Settings: entry allowed from / until times, extra hours to leave, exit policy, and whether overstay alerts and guest emails are switched on.',
                'input_schema' => $none,
            ],
            [
                'name' => 'settings_change_log',
                'description' => 'Recent changes made on the Gate Settings page: which setting, old and new value, when, and by which admin user id. Values of private settings are hidden.',
                'input_schema' => ['type' => 'object', 'properties' => ['limit' => $limit]],
            ],
            [
                'name' => 'list_staff_vehicles',
                'description' => 'Staff, emergency, supplier and other vehicles that may open the gates without a booking (Staff & Emergency Vehicles page).',
                'input_schema' => [
                    'type' => 'object',
                    'properties' => [
                        'category' => ['type' => 'string', 'enum' => ['staff', 'emergency', 'supplier', 'other']],
                        'include_inactive' => ['type' => 'boolean', 'description' => 'Also list vehicles that are switched off. Default false.'],
                        'limit' => $limit,
                    ],
                ],
            ],
            [
                'name' => 'find_vehicle',
                'description' => 'Look up one number plate: is it a registered staff / emergency / supplier vehicle, and what are its latest gate reads (last 30 days).',
                'input_schema' => [
                    'type' => 'object',
                    'properties' => ['plate' => ['type' => 'string', 'description' => 'The number plate to look up.']],
                    'required' => ['plate'],
                ],
            ],
            [
                'name' => 'list_overstays',
                'description' => 'Overstay alerts: bookings whose vehicle is still on site after the stay ended. Newest first. Default status is open.',
                'input_schema' => [
                    'type' => 'object',
                    'properties' => [
                        'status' => ['type' => 'string', 'enum' => ['open', 'left', 'extended', 'waived', 'all']],
                        'limit' => $limit,
                    ],
                ],
            ],
            [
                'name' => 'overstay_detail',
                'description' => 'Details of one overstay alert, including the booking dates.',
                'input_schema' => [
                    'type' => 'object',
                    'properties' => ['id' => ['type' => 'integer', 'description' => 'The overstay alert id.']],
                    'required' => ['id'],
                ],
            ],
        ];
    }

    /**
     * Runs one tool. Never throws: a failure comes back as ['error' => '...'] so the model can say so.
     */
    public static function run(string $name, array $input): array
    {
        try {
            switch ($name) {
                case 'gate_stats':           return self::gateStats();
                case 'on_site_now':          return self::onSiteNow();
                case 'recent_events':        return self::recentEvents($input);
                case 'gate_devices':         return self::gateDevices();
                case 'gate_commands':        return self::gateCommands($input);
                case 'get_settings':         return self::getSettings();
                case 'settings_change_log':  return self::settingsChangeLog($input);
                case 'list_staff_vehicles':  return self::listStaffVehicles($input);
                case 'find_vehicle':         return self::findVehicle($input);
                case 'list_overstays':       return self::listOverstays($input);
                case 'overstay_detail':      return self::overstayDetail($input);
            }
        } catch (\Throwable $e) {
            Yii::error('AI tool "' . $name . '" failed: ' . $e->getMessage(), __METHOD__);
            return ['error' => 'The lookup failed on the server.'];
        }
        return ['error' => 'Unknown tool: ' . $name];
    }

    // ---- tools ----------------------------------------------------------------------------------------------

    private static function gateStats(): array
    {
        $s = self::stats();
        $keys = ['today', 'generated_at', 'has_exit', 'on_site', 'on_site_guests', 'on_site_dogs', 'on_site_bookings',
            'arrived', 'expected', 'expected_total', 'expected_guests', 'not_open_yet', 'missed', 'late', 'no_reg',
            'denied', 'denied_plates', 'denied_entry', 'denied_exit', 'leaving_today', 'departed',
            'staff_on_site', 'emergency_on_site', 'supplier_on_site',
            'staff_registered', 'emergency_registered', 'supplier_registered',
            'manual', 'manual_entry', 'manual_exit', 'manual_waiting', 'manual_failed', 'settings'];
        $out = [];
        foreach ($keys as $k) {
            $out[$k] = $s[$k] ?? null;
        }
        $last = $s['last_read'] ?? null;
        $out['last_read'] = $last ? [
            'plate' => self::plate($last['plate_read']), 'direction' => $last['direction'],
            'decision' => $last['decision'], 'read_at' => $last['read_at'],
        ] : null;
        return $out;
    }

    private static function onSiteNow(): array
    {
        $s = self::stats();
        $rows = [];
        foreach (array_slice($s['on_site_list'], 0, self::MAX_ROWS) as $v) {
            $row = [
                'plate'         => self::plate($v['plate']),
                'since'         => $v['since'],
                'category'      => $v['category'],
                'type'          => $v['type'],
                'booking_id'    => $v['booking_id'] ?: null,
                'stay_from'     => $v['from'],
                'stay_to'       => $v['to'],
                'exit_until'    => $v['exit_until'],
                'stay_is_over'  => $v['past_end'],
                'guests'        => $v['guests'],
                'dogs'          => $v['dogs'],
            ];
            if (self::namesAllowed() && $v['name'] !== '') {
                $row['name'] = $v['name'];
            }
            $rows[] = $row;
        }
        return [
            'as_of'            => $s['generated_at'],
            'vehicles_on_site' => $s['on_site'],
            'guests_on_site'   => $s['on_site_guests'],
            'dogs_on_site'     => $s['on_site_dogs'],
            'showing'          => count($rows),
            'vehicles'         => $rows,
        ];
    }

    private static function recentEvents(array $in): array
    {
        $limit     = self::intArg($in, 'limit', 10, 1, self::MAX_ROWS);
        $decision  = self::enumArg($in, 'decision', ['opened', 'denied', 'manual']);
        $direction = self::enumArg($in, 'direction', ['entry', 'exit']);
        $date      = self::dateArg($in, 'date');
        $key       = isset($in['plate']) ? PlateHelper::matchKey((string)$in['plate']) : '';

        $q = AnprEvent::find()
            ->select(['id', 'read_at', 'direction', 'plate_read', 'decision', 'reason', 'booking_id'])
            ->orderBy(['read_at' => SORT_DESC, 'id' => SORT_DESC])
            ->asArray();
        if ($decision) {
            $q->andWhere(['decision' => $decision]);
        }
        if ($direction) {
            $q->andWhere(['direction' => $direction]);
        }
        if ($date) {
            $q->andWhere(['between', 'read_at', $date . ' 00:00:00', $date . ' 23:59:59']);
        }
        $q->limit($key !== '' ? 500 : $limit);

        $out = [];
        foreach ($q->all() as $r) {
            if ($key !== '' && PlateHelper::matchKey($r['plate_read']) !== $key) {
                continue;
            }
            $out[] = self::eventRow($r);
            if (count($out) >= $limit) {
                break;
            }
        }
        $result = ['count' => count($out), 'events' => $out];
        if ($key !== '') {
            $result['note'] = 'Searched the most recent 500 matching reads only.';
        }
        return $result;
    }

    private static function gateDevices(): array
    {
        $out = [];
        $anyOffline = false;
        $anyEmergency = false;

        foreach (GateDevice::find()->orderBy(['id' => SORT_ASC])->all() as $d) {
            $active = (int)$d->status === 1;
            // Same rule as the Gate page: online = checked in during the last 2 minutes (server time)
            $online = $active && $d->isOnline();
            $minutes = $d->last_seen_at ? max(0, (int)floor((time() - strtotime($d->last_seen_at)) / 60)) : null;
            $emergency = $active && (bool)$d->emergency_mode;

            $row = [
                'name'                  => $d->name,
                'active'                => $active,
                'online'                => $online,
                'last_check_in'         => $d->last_seen_at,
                'minutes_since_check_in' => $minutes,
                'offline_alert_sent'    => !empty($d->offline_alert_at),
                'emergency_mode_on'     => $emergency,
            ];
            if ($emergency) {
                $row['emergency_switched_on_at'] = $d->emergency_set_at;
                // who and why: read from the log row, the same way the Gate pages do
                $ev = AnprEvent::find()->where(['device_id' => $d->id, 'plate_read' => 'EMERGENCY'])
                    ->andWhere(['like', 'reason', 'Emergency mode ON by'])->orderBy(['id' => SORT_DESC])->one();
                if ($ev && preg_match('/^Emergency mode ON by (.+?)(?: - (.*))?$/su', (string)$ev->reason, $m)) {
                    $row['emergency_switched_on_by'] = $m[1];
                    $row['emergency_reason'] = mb_substr($m[2] ?? '', 0, 150);
                }
            }
            if ($active && !$online) {
                $anyOffline = true;
            }
            $anyEmergency = $anyEmergency || $emergency;
            $out[] = $row;
        }

        return [
            // last_seen_at is written with the server clock, so "now" here is the server clock too
            'server_time_now'   => date('Y-m-d H:i:s'),
            'any_gate_pc_offline' => $anyOffline,
            'any_emergency_mode_on' => $anyEmergency,
            'online_means'      => 'Checked in within the last 2 minutes (the offline alert email is sent after 15 minutes without a check-in).',
            'devices'           => $out,
        ];
    }

    private static function gateCommands(array $in): array
    {
        $limit  = self::intArg($in, 'limit', 10, 1, self::MAX_ROWS);
        $status = self::enumArg($in, 'status', ['pending', 'sent', 'done', 'failed']);
        $gate   = self::enumArg($in, 'gate', ['entry', 'exit']);

        $q = GateCommand::find()
            ->select(['id', 'device_id', 'command', 'gate', 'requested_by', 'status', 'result', 'reason', 'created_at', 'updated_at'])
            ->orderBy(['created_at' => SORT_DESC, 'id' => SORT_DESC])
            ->asArray();
        if ($status) {
            $q->andWhere(['status' => $status]);
        }
        if ($gate) {
            $q->andWhere(['gate' => $gate]);
        }

        $rows = [];
        foreach ($q->limit($limit)->all() as $r) {
            $rows[] = [
                'id'              => (int)$r['id'],
                'command'         => $r['command'],
                'gate'            => $r['gate'],
                'status'          => $r['status'],
                'reason'          => mb_substr((string)$r['reason'], 0, 150),
                'result'          => mb_substr((string)$r['result'], 0, 120),
                'requested_by_user_id' => $r['requested_by'] !== null ? (int)$r['requested_by'] : null,
                'created_at'      => $r['created_at'],
                'updated_at'      => $r['updated_at'],
            ];
        }

        // gate_command.created_at is written in server time, so the 24-hour window uses server time too
        $since = date('Y-m-d H:i:s', time() - 86400);
        $counts = ['pending' => 0, 'sent' => 0, 'done' => 0, 'failed' => 0];
        $grouped = GateCommand::find()->select(['status', 'n' => 'COUNT(*)'])
            ->where(['>=', 'created_at', $since])->groupBy('status')->asArray()->all();
        foreach ($grouped as $g) {
            if (isset($counts[$g['status']])) {
                $counts[$g['status']] = (int)$g['n'];
            }
        }

        return ['last_24_hours' => $counts, 'count' => count($rows), 'commands' => $rows];
    }

    private static function getSettings(): array
    {
        $anpr = Yii::$app->anpr;
        $anpr->applySavedSettings();
        $saved = GateSetting::all();

        $flag = function (string $key) use ($saved) {
            return array_key_exists($key, $saved) ? ($saved[$key] === '1') : null; // null = never saved, default applies
        };
        return [
            'time_zone'                 => $anpr->timeZone,
            'entry_allowed_from_time'   => $anpr->accessFromTime,
            'entry_allowed_until_time'  => $anpr->accessToTime,
            'extra_hours_to_leave'      => (int)$anpr->exitGraceHours,
            'exit_policy'               => $anpr->exitPolicy,
            'exit_gate_enabled'         => !empty(Yii::$app->params['gateExitEnabled']),
            'overstay_alerts_on'        => $flag(GateSetting::OVERSTAY_ENABLED),
            'overstay_pre_hours'        => isset($saved[GateSetting::OVERSTAY_PRE_HOURS]) ? (int)$saved[GateSetting::OVERSTAY_PRE_HOURS] : null,
            'overstay_guest_reminder_on' => $flag(GateSetting::OVERSTAY_GUEST_REMINDER),
            'guest_emails_on'           => $flag(GateSetting::GUEST_MAIL_ENABLED),
        ];
    }

    private static function settingsChangeLog(array $in): array
    {
        $limit = self::intArg($in, 'limit', 10, 1, self::MAX_ROWS);
        $rows = (new Query())
            ->from('{{%gate_setting_log}}')
            ->orderBy(['changed_at' => SORT_DESC, 'id' => SORT_DESC])
            ->limit($limit)
            ->all();
        $out = [];
        foreach ($rows as $r) {
            $show = in_array($r['name'], self::SETTING_KEYS, true);
            $out[] = [
                'setting'    => $r['name'],
                'old_value'  => $show ? $r['old_value'] : '[hidden]',
                'new_value'  => $show ? $r['new_value'] : '[hidden]',
                'changed_by_user_id' => $r['changed_by'] !== null ? (int)$r['changed_by'] : null,
                'changed_at' => $r['changed_at'],
            ];
        }
        return ['count' => count($out), 'changes' => $out];
    }

    private static function listStaffVehicles(array $in): array
    {
        $limit    = self::intArg($in, 'limit', 15, 1, self::MAX_ROWS);
        $category = self::enumArg($in, 'category', ['staff', 'emergency', 'supplier', 'other']);

        $q = GateVehicle::find()
            ->select(['plate', 'name', 'category', 'valid_from', 'valid_to', 'active'])
            ->orderBy(['category' => SORT_ASC, 'plate' => SORT_ASC])
            ->asArray();
        if ($category) {
            $q->andWhere(['category' => $category]);
        }
        if (empty($in['include_inactive'])) {
            $q->andWhere(['active' => 1]);
        }
        $total = (int)(clone $q)->count();

        $out = [];
        foreach ($q->limit($limit)->all() as $r) {
            $out[] = self::vehicleRow($r);
        }
        return ['total' => $total, 'showing' => count($out), 'vehicles' => $out];
    }

    private static function findVehicle(array $in): array
    {
        $key = PlateHelper::matchKey((string)($in['plate'] ?? ''));
        if ($key === '') {
            return ['error' => 'Please give a number plate.'];
        }

        $vehicle = null;
        $all = GateVehicle::find()->select(['plate', 'name', 'category', 'valid_from', 'valid_to', 'active'])->asArray()->all();
        foreach ($all as $r) {
            if (PlateHelper::matchKey($r['plate']) === $key) {
                $vehicle = self::vehicleRow($r);
                break;
            }
        }

        $since = Yii::$app->anpr->now('Y-m-d 00:00:00', '-30 days');
        $events = [];
        $rows = AnprEvent::find()
            ->select(['id', 'read_at', 'direction', 'plate_read', 'decision', 'reason', 'booking_id'])
            ->where(['>=', 'read_at', $since])
            ->orderBy(['read_at' => SORT_DESC, 'id' => SORT_DESC])
            ->limit(500)->asArray()->all();
        foreach ($rows as $r) {
            if (PlateHelper::matchKey($r['plate_read']) === $key) {
                $events[] = self::eventRow($r);
                if (count($events) >= 5) {
                    break;
                }
            }
        }
        return [
            'plate'              => self::plate((string)$in['plate']),
            'registered_vehicle' => $vehicle,
            'latest_reads'       => $events,
            'note'               => 'Reads searched: the most recent 500 in the last 30 days.',
        ];
    }

    private static function listOverstays(array $in): array
    {
        $limit  = self::intArg($in, 'limit', 15, 1, self::MAX_ROWS);
        $status = self::enumArg($in, 'status', ['open', 'left', 'extended', 'waived', 'all']) ?? 'open';

        $q = GateOverstay::find()
            ->select(['id', 'booking_id', 'plate', 'entered_at', 'detected_at', 'status', 'resolved_at', 'staff_alerts', 'guest_reminders', 'note'])
            ->orderBy(['detected_at' => SORT_DESC, 'id' => SORT_DESC])
            ->asArray();
        if ($status !== 'all') {
            $q->andWhere(['status' => $status]);
        }
        $total = (int)(clone $q)->count();

        $out = [];
        foreach ($q->limit($limit)->all() as $r) {
            $out[] = self::overstayRow($r);
        }
        return ['status_filter' => $status, 'total' => $total, 'showing' => count($out), 'overstays' => $out];
    }

    private static function overstayDetail(array $in): array
    {
        $id = (int)($in['id'] ?? 0);
        $r = $id > 0
            ? GateOverstay::find()
                ->select(['id', 'booking_id', 'plate', 'entered_at', 'detected_at', 'status', 'resolved_at', 'staff_alerts', 'guest_reminders', 'note'])
                ->where(['id' => $id])->asArray()->one()
            : null;
        if (!$r) {
            return ['error' => 'No overstay alert with that id.'];
        }
        $row = self::overstayRow($r);

        $b = Bookings::find()
            ->select(['visit_date', 'return_date', 'booking_status', 'booking_person_first_name', 'booking_person_last_name'])
            ->where(['id' => (int)$r['booking_id']])->asArray()->one();
        if ($b) {
            $row['booking'] = ['visit_date' => $b['visit_date'], 'return_date' => $b['return_date'], 'status' => $b['booking_status']];
            if (self::namesAllowed()) {
                $row['booking']['name'] = trim($b['booking_person_first_name'] . ' ' . $b['booking_person_last_name']);
            }
        }
        return $row;
    }

    // ---- helpers --------------------------------------------------------------------------------------------

    private static function stats(): array
    {
        if (self::$stats === null) {
            self::$stats = GateStats::compute();
        }
        return self::$stats;
    }

    /** Number plate for the model: masked unless params['aiMaskPlates'] is false. */
    public static function plate($plate): string
    {
        $p = PlateHelper::normalise((string)$plate);
        if ($p === '') {
            return '';
        }
        if (array_key_exists('aiMaskPlates', Yii::$app->params) && !Yii::$app->params['aiMaskPlates']) {
            return $p;
        }
        return mb_strlen($p) <= 3 ? '***' : mb_substr($p, 0, 3) . '***';
    }

    private static function namesAllowed(): bool
    {
        return !empty(Yii::$app->params['aiIncludeNames']);
    }

    private static function eventRow(array $r): array
    {
        return [
            'read_at'    => $r['read_at'],
            'direction'  => $r['direction'],
            'plate'      => self::plate($r['plate_read']),
            'decision'   => $r['decision'],
            'reason'     => mb_substr((string)$r['reason'], 0, 120),
            'booking_id' => $r['booking_id'] ? (int)$r['booking_id'] : null,
        ];
    }

    private static function vehicleRow(array $r): array
    {
        $row = [
            'plate'      => self::plate($r['plate']),
            'category'   => $r['category'],
            'valid_from' => $r['valid_from'],
            'valid_to'   => $r['valid_to'],
            'active'     => (bool)$r['active'],
        ];
        if (self::namesAllowed() && $r['name'] !== '') {
            $row['name'] = $r['name'];
        }
        return $row;
    }

    private static function overstayRow(array $r): array
    {
        return [
            'id'              => (int)$r['id'],
            'booking_id'      => (int)$r['booking_id'],
            'plate'           => self::plate($r['plate']),
            'entered_at'      => $r['entered_at'],
            'detected_at'     => $r['detected_at'],
            'status'          => $r['status'],
            'resolved_at'     => $r['resolved_at'],
            'staff_alerts'    => (int)$r['staff_alerts'],
            'guest_reminders' => (int)$r['guest_reminders'],
            'note'            => mb_substr((string)$r['note'], 0, 100),
        ];
    }

    private static function intArg(array $in, string $key, int $default, int $min, int $max): int
    {
        $v = isset($in[$key]) ? (int)$in[$key] : $default;
        return max($min, min($max, $v));
    }

    private static function enumArg(array $in, string $key, array $allowed): ?string
    {
        $v = isset($in[$key]) ? strtolower(trim((string)$in[$key])) : '';
        return in_array($v, $allowed, true) ? $v : null;
    }

    private static function dateArg(array $in, string $key): ?string
    {
        $v = isset($in[$key]) ? trim((string)$in[$key]) : '';
        $d = \DateTime::createFromFormat('Y-m-d', $v);
        return ($d && $d->format('Y-m-d') === $v) ? $v : null;
    }
}
