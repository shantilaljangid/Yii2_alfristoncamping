<?php

namespace common\models;

use yii\db\ActiveRecord;

/**
 * "Your stay ends soon" email already sent to this booking for this return date.
 *
 * @property int $id
 * @property int $booking_id
 * @property string $return_date
 * @property string $sent_at
 */
class GateCheckoutReminder extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%gate_checkout_reminder}}';
    }
}
