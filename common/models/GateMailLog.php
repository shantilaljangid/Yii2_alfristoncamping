<?php

namespace common\models;

use yii\db\ActiveRecord;

/**
 * A welcome / thank-you email that the gate triggered for a booking (see common\components\GateMail).
 *
 * @property int $id
 * @property int $booking_id
 * @property string $type        welcome | thanks
 * @property int|null $event_id
 * @property string|null $plate
 * @property string|null $event_time
 * @property string $to_email
 * @property string $status      pending | sending | sent | failed
 * @property int $attempts
 * @property string|null $last_error
 * @property string $created_at
 * @property string|null $sent_at
 */
class GateMailLog extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%gate_mail}}';
    }
}
