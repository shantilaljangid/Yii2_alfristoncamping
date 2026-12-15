<?php

namespace common\components;

use common\helpers\PlateHelper;
use common\models\AnprEvent;
use common\models\Bookings;
use common\models\GateMailLog;
use common\models\GateSetting;
use Yii;

/**
 * Guest emails triggered by the gate (email only, no SMS):
 *   - "welcome": the first time the gate opens for the booking's vehicle at the entry
 *   - "thanks" : the gate opens at the exit on the leaving day (or later)
 * Each booking gets each email once (unique key in gate_mail). The texts, WiFi, quiet hours, emergency
 * contact and map link come from Admin > Gate Settings > Guest emails.
 */
class GateMail
{
    const TYPE_WELCOME = 'welcome';
    const TYPE_THANKS  = 'thanks';

    /** A gate read older than this is not answered with an email (for example events sent late after an outage). */
    const MAX_EVENT_AGE_HOURS = 6;
    const MAX_ATTEMPTS = 3;

    /** Settings from the Gate Settings page: name => value. */
    public static function settings(): array
    {
        return GateSetting::all();
    }

    /**
     * Pure rule: which email (if any) does this gate read call for?
     *
     * @param array $ev  decision, direction, booking_id, read_at
     * @param array $b   booking_person_email, return_date
     * @param array $s   Gate Settings
     * @param string $now campsite time 'Y-m-d H:i:s'
     * @return string|null 'welcome' | 'thanks' | null
     */
    public static function decide(array $ev, array $b, array $s, string $now): ?string
    {
        if (($s[GateSetting::GUEST_MAIL_ENABLED] ?? '0') !== '1') {
            return null;
        }
        if (($ev['decision'] ?? '') !== 'opened' || empty($ev['booking_id'])) {
            return null;                                   // denied, manual or a vehicle that is not on a booking
        }
        if (!filter_var(trim((string)($b['booking_person_email'] ?? '')), FILTER_VALIDATE_EMAIL)) {
            return null;
        }
        $read = strtotime((string)($ev['read_at'] ?? ''));
        if ($read === false || $read < strtotime($now) - self::MAX_EVENT_AGE_HOURS * 3600) {
            return null;
        }
        if (($ev['direction'] ?? '') === 'exit') {
            // only when leaving on (or after) the last day of the stay, not when popping out to the shops
            return substr((string)$ev['read_at'], 0, 10) >= date('Y-m-d', strtotime((string)$b['return_date'])) ? self::TYPE_THANKS : null;
        }
        return self::TYPE_WELCOME;
    }

    /**
     * Called by /anpr/event after the gate read is saved. Only writes a row (fast); returns the ids to send.
     * Never throws: a problem here must not stop the gate event from being saved.
     */
    public static function queueFromEvent(AnprEvent $e): array
    {
        try {
            $s = self::settings();
            if (($s[GateSetting::GUEST_MAIL_ENABLED] ?? '0') !== '1' || !$e->booking_id) {
                return [];
            }
            $anpr = Yii::$app->anpr;
            $b = Bookings::find()
                ->select(['id', 'booking_person_email', 'return_date'])
                ->where(['id' => (int)$e->booking_id, 'booking_status' => $anpr->activeStatuses])
                ->asArray()->one();
            if (!$b) {
                return [];
            }
            $type = self::decide([
                'decision' => $e->decision, 'direction' => $e->direction, 'booking_id' => $e->booking_id, 'read_at' => $e->read_at,
            ], $b, $s, $anpr->now());
            if ($type === null) {
                return [];
            }

            $row = new GateMailLog([
                'booking_id' => (int)$e->booking_id,
                'type'       => $type,
                'event_id'   => (int)$e->id,
                'plate' => PlateHelper::normalise($e->plate_read),
                'event_time' => $e->read_at,
                'to_email'   => trim((string)$b['booking_person_email']),
                'status'     => 'pending',
                'attempts'   => 0,
                'created_at' => $anpr->now(),
            ]);
            try {
                $row->save(false);
            } catch (\yii\db\IntegrityException $ex) {
                return [];                                 // this booking already has this email
            }
            return [(int)$row->id];
        } catch (\Throwable $ex) {
            Yii::error('Guest email could not be queued: ' . $ex->getMessage(), __METHOD__);
            return [];
        }
    }

    /** Send these rows now (used right after the gate event is answered). */
    public static function sendIds(array $ids): void
    {
        foreach ($ids as $id) {
            self::deliverById((int)$id);
        }
    }

    /**
     * Retry what is still waiting (cron: php yii gate/send-mails).
     * Rows younger than 2 minutes are left to the send that follows the gate event.
     * @return int[] [sent, failed]
     */
    public static function sendPending(int $limit = 50): array
    {
        $now = Yii::$app->anpr->now();
        // a send that died half way (status stayed "sending") is tried again after 10 minutes
        GateMailLog::updateAll(['status' => 'failed'], ['and', ['status' => 'sending'],
            ['<', 'created_at', date('Y-m-d H:i:s', strtotime($now) - 600)]]);

        $rows = GateMailLog::find()
            ->where(['status' => ['pending', 'failed']])
            ->andWhere(['<', 'attempts', self::MAX_ATTEMPTS])
            ->andWhere(['>=', 'created_at', date('Y-m-d H:i:s', strtotime($now) - 86400)])
            ->andWhere(['<=', 'created_at', date('Y-m-d H:i:s', strtotime($now) - 120)])
            ->orderBy(['id' => SORT_ASC])->limit($limit)->all();

        $sent = $failed = 0;
        foreach ($rows as $r) {
            $res = self::deliverById((int)$r->id);
            if ($res === true) {
                $sent++;
            } elseif ($res === false) {
                $failed++;
            }
        }
        return [$sent, $failed];
    }

    /** @return bool|null true sent, false failed, null nothing to do (already taken or sent) */
    private static function deliverById(int $id): ?bool
    {
        // take the row: only one sender can switch it to "sending"
        $taken = GateMailLog::updateAll(['status' => 'sending'], ['and', ['id' => $id], ['status' => ['pending', 'failed']]]);
        if (!$taken) {
            return null;
        }
        $row = GateMailLog::findOne($id);
        $ok = false;
        $error = null;
        try {
            $ok = self::deliver($row);
        } catch (\Throwable $ex) {
            $error = $ex->getMessage();
            Yii::error('Guest email failed (booking ' . $row->booking_id . '): ' . $error, __METHOD__);
        }
        $row->attempts = (int)$row->attempts + 1;
        $row->status = $ok ? 'sent' : 'failed';
        $row->sent_at = $ok ? Yii::$app->anpr->now() : null;
        $row->last_error = $ok ? null : mb_substr($error ?: 'The mail server did not accept the email.', 0, 250);
        $row->save(false);
        return $ok;
    }

    private static function deliver(GateMailLog $row): bool
    {
        $b = Bookings::find()
            ->select(['id', 'booking_person_first_name', 'booking_person_last_name', 'visit_date', 'return_date',
                'number_of_adults', 'number_of_under_15', 'number_of_under_5', 'no_of_dogs'])
            ->where(['id' => $row->booking_id])->asArray()->one();
        if (!$b) {
            throw new \RuntimeException('Booking not found.');
        }
        $s = self::settings();
        $data = self::buildData($b, $s, $row->plate, $row->event_time);

        $test = trim((string)($s[GateSetting::GUEST_MAIL_TEST_TO] ?? ''));
        $subject = self::subject($row->type, $data);
        if ($test !== '') {
            $subject = '[TEST for ' . $row->to_email . '] ' . $subject;
        }
        return self::compose($row->type, $data, $test !== '' ? $test : $row->to_email, $subject);
    }

    /** "Send me a test email" on the Gate Settings page. */
    public static function sendSample(string $type, string $to): bool
    {
        $s = self::settings();
        $b = [
            'id' => 12345,
            'booking_person_first_name' => 'Test Guest', 'booking_person_last_name' => 'Sample',
            'visit_date' => date('Y-m-d', strtotime(Yii::$app->anpr->now() . ' -2 days')),
            'return_date' => date('Y-m-d', strtotime(Yii::$app->anpr->now() . ' +3 days')),
            'number_of_adults' => 2, 'number_of_under_15' => 1, 'number_of_under_5' => 0, 'no_of_dogs' => 1,
        ];
        
        $data = self::buildData($b, $s, PlateHelper::normalise('AB12 XYZ'), Yii::$app->anpr->now());
        return self::compose($type === self::TYPE_THANKS ? self::TYPE_THANKS : self::TYPE_WELCOME, $data, $to,
            '[TEST] ' . self::subject($type, $data));
    }

    public static function subject(string $type, array $d): string
    {
        $subject = $type === self::TYPE_THANKS
            ? 'Thank you for staying with ' . $d['siteName']
            : 'Welcome to ' . $d['siteName'] . ', ' . $d['firstName'] . '!';
        return trim(preg_replace('/[\r\n]+/', ' ', $subject));
    }

    /** Everything the email templates show (no pitch number: the site has none). */
    public static function buildData(array $b, array $s, ?string $plate, ?string $eventTime): array
    {
        $g = fn($k) => trim((string)($s[$k] ?? ''));
        $day = fn($d) => $d ? date('D j M Y', strtotime((string)$d)) : '';
        return [
            'bookingId' => (int)($b['id'] ?? 0),
            'siteName'       => Yii::$app->params['siteName'] ?? 'Alfriston Camping',
            'siteUrl'        => Yii::$app->params['siteUrl'] ?? '',
            'firstName'      => trim((string)$b['booking_person_first_name']) ?: 'there',
            'visit'          => $day($b['visit_date']),
            'return'         => $day($b['return_date']),
            'guests'         => (int)$b['number_of_adults'] + (int)$b['number_of_under_15'] + (int)$b['number_of_under_5'],
            'dogs'           => (int)$b['no_of_dogs'],
            'plate'          => (string)$plate,
            'time'           => $eventTime ? date('D j M, H:i', strtotime($eventTime)) : '',
            'quietHours'     => $g(GateSetting::GUEST_QUIET_HOURS),
            'wifiName'       => $g(GateSetting::GUEST_WIFI_NAME),
            'wifiPassword'   => $g(GateSetting::GUEST_WIFI_PASSWORD),
            'emergencyPhone' => $g(GateSetting::GUEST_EMERGENCY_PHONE),
            'emergencyNote'  => $g(GateSetting::GUEST_EMERGENCY_NOTE),
            'mapUrl'         => $g(GateSetting::GUEST_MAP_URL),
            'reviewUrl'      => $g(GateSetting::GUEST_REVIEW_URL),
            'extraNote'      => $g(GateSetting::GUEST_EXTRA_NOTE),
        ];
    }

    /** Send one email (HTML only, like the other site emails). The templates are complete pages, so no mail layout is wrapped around them. */
    public static function compose(string $type, array $data, string $to, string $subject): bool
    {
        $view = $type === self::TYPE_THANKS ? 'gateThanks' : 'gateWelcome';
        $mailer = Yii::$app->mailer;
        $oldHtml = $mailer->htmlLayout;
        $mailer->htmlLayout = false;
        try {
            return (bool)$mailer->compose($view . '-html', ['d' => $data])
                ->setFrom([Yii::$app->params['senderEmail'] => Yii::$app->params['senderName']])
                ->setTo($to)
                ->setSubject($subject)
                ->send();
        } finally {
            $mailer->htmlLayout = $oldHtml;
        }
    }

    
}
