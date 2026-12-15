<?php

namespace common\models;

use yii\db\ActiveRecord;

/**
 * A booking whose vehicle is still on site after the stay is over (see common\components\GateOverstayService).
 *
 * @property int $id
 * @property int $booking_id
 * @property string|null $plate
 * @property string|null $entered_at
 * @property string $detected_at
 * @property string $status            open | left | extended | waived
 * @property string|null $resolved_at
 * @property int $staff_alerts
 * @property string|null $staff_alert_date
 * @property int $guest_reminders
 * @property string|null $guest_reminder_date
 * @property string|null $note
 */
class GateOverstay extends ActiveRecord
{
    const STATUS_OPEN     = 'open';
    const STATUS_LEFT     = 'left';      // exit read seen
    const STATUS_EXTENDED = 'extended';  // booking now covers today (extra night added)
    const STATUS_WAIVED   = 'waived';    // staff closed it (no charge / car already gone)

    public static function tableName()
    {
        return '{{%gate_overstay}}';
    }

    public function getBooking()
    {
        return $this->hasOne(Bookings::class, ['id' => 'booking_id']);
    }
}
