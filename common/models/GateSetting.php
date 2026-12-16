<?php

namespace common\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * One gate setting saved from the admin panel (name => value).
 *
 * @property int $id
 * @property string $name
 * @property string $value
 * @property int|null $updated_by
 * @property string $updated_at
 */
class GateSetting extends ActiveRecord
{
    const ACCESS_FROM_TIME = 'accessFromTime';
    const ACCESS_TO_TIME   = 'accessToTime';
    const EXIT_GRACE_HOURS = 'exitGraceHours';
    const EXIT_POLICY      = 'exitPolicy';
    const ALERT_EMAIL      = 'alertEmail';   // comma-separated; empty = offline alert off

    // Guest emails (welcome on entry, thank you on exit). Email only, no SMS.
    const GUEST_MAIL_ENABLED    = 'guestMailEnabled';     // '1' = send, anything else = off
    const GUEST_MAIL_TEST_TO    = 'guestMailTestTo';      // if set, every guest email goes here instead (for testing)
    const GUEST_QUIET_HOURS     = 'guestQuietHours';
    const GUEST_WIFI_NAME       = 'guestWifiName';
    const GUEST_WIFI_PASSWORD   = 'guestWifiPassword';
    const GUEST_EMERGENCY_PHONE = 'guestEmergencyPhone';
    const GUEST_EMERGENCY_NOTE  = 'guestEmergencyNote';
    const GUEST_MAP_URL         = 'guestMapUrl';
    const GUEST_REVIEW_URL      = 'guestReviewUrl';
    const GUEST_EXTRA_NOTE      = 'guestExtraNote';

    // Overstay alerts (car still on site after the stay is over)
    const OVERSTAY_ENABLED        = 'overstayEnabled';        // '1' = check and alert
    const OVERSTAY_PRE_HOURS      = 'overstayPreHours';       // "stay ends soon" email this many hours before Entry allowed until (0 = off)
    const OVERSTAY_STAFF_EMAIL    = 'overstayStaffEmail';     // comma-separated; empty = the gate offline alert address
    const OVERSTAY_GUEST_REMINDER = 'overstayGuestReminder';  // '1' = remind the guest by email
    const OVERSTAY_GUEST_NOTE     = 'overstayGuestNote';      // optional text in the guest reminder

    const OVERSTAY_KEYS = [
        self::OVERSTAY_ENABLED, self::OVERSTAY_PRE_HOURS, self::OVERSTAY_STAFF_EMAIL,
        self::OVERSTAY_GUEST_REMINDER, self::OVERSTAY_GUEST_NOTE,
    ];

    /** Every guest email setting, for the form and the history labels. */
    const GUEST_KEYS = [
        self::GUEST_MAIL_ENABLED, self::GUEST_MAIL_TEST_TO, self::GUEST_QUIET_HOURS, self::GUEST_WIFI_NAME,
        self::GUEST_WIFI_PASSWORD, self::GUEST_EMERGENCY_PHONE, self::GUEST_EMERGENCY_NOTE, self::GUEST_MAP_URL,
        self::GUEST_REVIEW_URL, self::GUEST_EXTRA_NOTE,
    ];

    /** Settings whose value is never written to the change history (gate_setting_log) or shown in it. */
    const SECRET_KEYS = [self::GUEST_WIFI_PASSWORD];

    public static function tableName()
    {
        return '{{%gate_setting}}';
    }

    /**
     * All saved settings as name => value. Returns [] if the table does not exist yet
     * (migration not run), so the config defaults keep working.
     */
    public static function all(): array
    {
        try {
            return static::find()->select(['value', 'name'])->indexBy('name')->column();
        } catch (\Throwable $e) {
            Yii::warning('Gate settings table not available, using config defaults: ' . $e->getMessage(), __METHOD__);
            return [];
        }
    }

    /** Alert email addresses from the Gate Settings page; [] = alert switched off. */
    public static function alertEmails(): array
    {
        $value = static::all()[self::ALERT_EMAIL] ?? '';
        return array_values(array_unique(array_filter(array_map('trim', explode(',', $value)))));
    }

    /** Overstay staff alert addresses; falls back to the gate offline alert addresses. */
    public static function overstayStaffEmails(): array
    {
        $all = static::all();
        $list = array_values(array_unique(array_filter(array_map('trim', explode(',', (string)($all[self::OVERSTAY_STAFF_EMAIL] ?? ''))))));
        return $list ?: static::alertEmails();
    }

    /** Save one setting and log the change. Returns true if the value changed. */
    public static function put(string $name, string $value): bool
    {
        $row = static::findOne(['name' => $name]) ?: new static(['name' => $name]);
        $old = $row->isNewRecord ? null : $row->value;
        if ($old === $value) {
            return false;
        }
        $userId = (Yii::$app->has('user') && !Yii::$app->user->isGuest) ? Yii::$app->user->id : null;
        $now = date('Y-m-d H:i:s');

        $row->value = $value;
        $row->updated_by = $userId;
        $row->updated_at = $now;
        $row->save(false);

        // secret values (e.g. the WiFi password) are not kept in the history: the log only records that it changed
        $secret = in_array($name, self::SECRET_KEYS, true);

        Yii::$app->db->createCommand()->insert('{{%gate_setting_log}}', [
            'name'       => $name,
            'old_value'  => $secret ? null : $old,
            'new_value'  => $secret ? '' : $value,
            'changed_by' => $userId,
            'changed_at' => $now,
        ])->execute();
        return true;
    }
}
