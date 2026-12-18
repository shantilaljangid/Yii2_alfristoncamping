<?php

namespace backend\models;

use common\models\GateSetting;
use Yii;
use yii\base\Model;
use yii\validators\EmailValidator;

/**
 * Admin form for the gate settings. Times are entered as HH:MM.
 */
class GateSettingsForm extends Model
{
    /** Rule "Booked" with fewer extra hours than this shows a warning (a guest leaving just late is locked out). */
    const EXIT_GRACE_WARN_BELOW = 2;

    const POLICIES = [
        'Booked' => 'Booked - only cars on a booking (and staff/emergency vehicles) can leave',
        'Any'    => 'Any - every car can leave',
    ];

    public $accessFromTime;   // HH:MM, arrival day
    public $accessToTime;     // HH:MM, leaving day
    public $exitGraceHours;   // 0-48
    public $exitPolicy;       // Booked | Any
    public $alertEmail;       // "a@x.com, b@y.com"; empty = no offline alert

    // Guest emails (welcome on entry, thank you on exit)
    public $guestMailEnabled;    // '1' = send
    public $guestMailTestTo;     // one address: all guest emails go here (testing); empty = to the guests
    public $guestQuietHours;
    public $guestWifiName;
    public $guestWifiPassword;
    public $guestEmergencyPhone;
    public $guestEmergencyNote;
    public $guestMapUrl;
    public $guestReviewUrl;
    public $guestExtraNote;

    // Overstay alerts
    public $overstayEnabled;        // '1' = check and alert
    public $overstayPreHours;       // 0-12: send the 'stay ends soon' email this many hours before the stay ends (0 = off)
    public $overstayStaffEmail;     // "a@x.com, b@y.com"; empty = the offline alert address
    public $overstayGuestReminder;  // '1' = remind the guest
    public $overstayGuestNote;

    /** Load the current values: saved settings first, then the config defaults. */
    public function loadCurrent(): void
    {
        $anpr = Yii::$app->anpr;
        $anpr->applySavedSettings();
        $this->accessFromTime = substr($anpr->accessFromTime, 0, 5);
        $this->accessToTime   = substr($anpr->accessToTime, 0, 5);
        $this->exitGraceHours = (int)$anpr->exitGraceHours;
        $this->exitPolicy     = $anpr->exitPolicy;
        $this->alertEmail     = implode(', ', GateSetting::alertEmails());

        $saved = GateSetting::all();
        foreach (GateSetting::GUEST_KEYS as $key) {
            $this->$key = $saved[$key] ?? '';
        }
        $this->guestMailEnabled = ($saved[GateSetting::GUEST_MAIL_ENABLED] ?? '0') === '1' ? '1' : '0';

        foreach (GateSetting::OVERSTAY_KEYS as $key) {
            $this->$key = $saved[$key] ?? '';
        }
        foreach ([GateSetting::OVERSTAY_ENABLED, GateSetting::OVERSTAY_GUEST_REMINDER] as $key) {
            $this->$key = ($saved[$key] ?? '0') === '1' ? '1' : '0';
        }
        $this->overstayPreHours = (string)(int)($saved[GateSetting::OVERSTAY_PRE_HOURS] ?? 2);
    }

    public function rules()
    {
        return [
            [['accessFromTime', 'accessToTime', 'exitGraceHours', 'exitPolicy'], 'required'],
            [['accessFromTime', 'accessToTime'], 'match', 'pattern' => '/^([01]\d|2[0-3]):[0-5]\d$/',
                'message' => 'Enter a time as HH:MM, for example 12:00.'],
            [['exitGraceHours'], 'integer', 'min' => 0, 'max' => 48],
            [['exitPolicy'], 'in', 'range' => array_keys(self::POLICIES)],
            [['alertEmail'], 'trim'],
            [['alertEmail'], 'string'],
            [['alertEmail'], 'validateEmails'],

            [['guestMailEnabled'], 'boolean', 'trueValue' => '1', 'falseValue' => '0', 'strict' => false],
            [['guestMailTestTo', 'guestQuietHours', 'guestWifiName', 'guestWifiPassword', 'guestEmergencyPhone',
              'guestEmergencyNote', 'guestMapUrl', 'guestReviewUrl', 'guestExtraNote'], 'trim'],
            [['guestMailTestTo'], 'email'],
            [['guestQuietHours', 'guestWifiName', 'guestWifiPassword', 'guestEmergencyPhone'], 'string', 'max' => 120],
            [['guestEmergencyNote', 'guestExtraNote'], 'string', 'max' => 600],
            [['guestMapUrl', 'guestReviewUrl'], 'url', 'defaultScheme' => 'https', 'validSchemes' => ['http', 'https']],
            [['guestMapUrl', 'guestReviewUrl'], 'string', 'max' => 255],

            [['overstayEnabled', 'overstayGuestReminder'], 'boolean', 'trueValue' => '1', 'falseValue' => '0', 'strict' => false],
            [['overstayPreHours'], 'integer', 'min' => 0, 'max' => 12],
            [['overstayStaffEmail', 'overstayGuestNote'], 'trim'],
            [['overstayStaffEmail'], 'string', 'max' => 255],
            [['overstayStaffEmail'], 'validateEmails'],
            [['overstayGuestNote'], 'string', 'max' => 600],
        ];
    }

    /** Every comma-separated address must be a valid email. */
    public function validateEmails($attribute)
    {
        $check = new EmailValidator();
        foreach (array_filter(array_map('trim', explode(',', (string)$this->$attribute))) as $email) {
            if (!$check->validate($email)) {
                $this->addError($attribute, '"' . $email . '" is not a valid email address.');
            }
        }
    }

    public function attributeLabels()
    {
        return [
            'accessFromTime' => 'Entry allowed from (on the arrival day)',
            'accessToTime'   => 'Entry allowed until (on the leaving day)',
            'exitGraceHours' => 'Extra hours to leave after the leaving day ends',
            'exitPolicy'     => 'Who can leave through the exit gate',
            'alertEmail'     => 'Gate PC offline alert email',
            'guestMailEnabled'    => 'Send the welcome and thank-you emails',
            'guestMailTestTo'     => 'Test mode: send every guest email to this address only',
            'guestQuietHours'     => 'Quiet hours',
            'guestWifiName'       => 'WiFi name',
            'guestWifiPassword'   => 'WiFi password',
            'guestEmergencyPhone' => 'Emergency / reception phone',
            'guestEmergencyNote'  => 'Emergency note (optional)',
            'guestMapUrl'         => 'Site map link',
            'guestReviewUrl'      => 'Review link (thank-you email)',
            'guestExtraNote'      => 'Extra note in the welcome email (optional)',
            'overstayEnabled'        => 'Overstay alerts',
            'overstayPreHours'       => 'Send "stay ends soon" email (hours before)',
            'overstayStaffEmail'     => 'Overstay alert email (staff)',
            'overstayGuestReminder'  => 'Remind the guest by email',
            'overstayGuestNote'      => 'Extra note in the guest reminder (optional)',
        ];
    }

    /** Save every setting; returns how many changed. */
    public function save(): int
    {
        if (!$this->validate()) {
            return -1;
        }
        // same address typed twice is stored (and emailed) once
        $emails = array_unique(array_filter(array_map('trim', explode(',', (string)$this->alertEmail))));

        $changed = 0;
        $changed += (int)GateSetting::put(GateSetting::ACCESS_FROM_TIME, $this->accessFromTime . ':00');
        $changed += (int)GateSetting::put(GateSetting::ACCESS_TO_TIME, $this->accessToTime . ':59');
        $changed += (int)GateSetting::put(GateSetting::EXIT_GRACE_HOURS, (string)(int)$this->exitGraceHours);
        $changed += (int)GateSetting::put(GateSetting::EXIT_POLICY, $this->exitPolicy);
        // never saved and still empty: nothing to store (keeps a blank row out of the history)
        if ($emails || array_key_exists(GateSetting::ALERT_EMAIL, GateSetting::all())) {
            $changed += (int)GateSetting::put(GateSetting::ALERT_EMAIL, implode(', ', $emails));
        }

        // guest emails: a blank value that was never saved stays out of the history
        $existing = GateSetting::all();
        $guest = [
            GateSetting::GUEST_MAIL_ENABLED    => $this->guestMailEnabled === '1' ? '1' : '0',
            GateSetting::GUEST_MAIL_TEST_TO    => (string)$this->guestMailTestTo,
            GateSetting::GUEST_QUIET_HOURS     => (string)$this->guestQuietHours,
            GateSetting::GUEST_WIFI_NAME       => (string)$this->guestWifiName,
            GateSetting::GUEST_WIFI_PASSWORD   => (string)$this->guestWifiPassword,
            GateSetting::GUEST_EMERGENCY_PHONE => (string)$this->guestEmergencyPhone,
            GateSetting::GUEST_EMERGENCY_NOTE  => (string)$this->guestEmergencyNote,
            GateSetting::GUEST_MAP_URL         => (string)$this->guestMapUrl,
            GateSetting::GUEST_REVIEW_URL      => (string)$this->guestReviewUrl,
            GateSetting::GUEST_EXTRA_NOTE      => (string)$this->guestExtraNote,
        ];
        foreach ($guest as $name => $value) {
            $isOffDefault = $name === GateSetting::GUEST_MAIL_ENABLED && $value === '0';
            if (($value !== '' && !$isOffDefault) || array_key_exists($name, $existing)) {
                $changed += (int)GateSetting::put($name, $value);
            }
        }

        // overstay alerts: same rule, blank values that were never saved stay out of the history
        $overstay = [
            GateSetting::OVERSTAY_ENABLED        => $this->overstayEnabled === '1' ? '1' : '0',
            GateSetting::OVERSTAY_PRE_HOURS      => (string)(int)$this->overstayPreHours,
            GateSetting::OVERSTAY_STAFF_EMAIL    => implode(', ', array_unique(array_filter(array_map('trim', explode(',', (string)$this->overstayStaffEmail))))),
            GateSetting::OVERSTAY_GUEST_REMINDER => $this->overstayGuestReminder === '1' ? '1' : '0',
            GateSetting::OVERSTAY_GUEST_NOTE     => (string)$this->overstayGuestNote,
        ];
        $existing = GateSetting::all();
        foreach ($overstay as $name => $value) {
            $isDefault = in_array($value, ['', '0'], true);
            if (!$isDefault || $name === GateSetting::OVERSTAY_PRE_HOURS || array_key_exists($name, $existing)) {
                $changed += (int)GateSetting::put($name, $value);
            }
        }
        return $changed;
    }
}
