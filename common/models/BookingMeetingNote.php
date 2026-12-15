<?php

namespace common\models;

use Yii;
use yii\db\ActiveRecord;

class BookingMeetingNote extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%booking_meeting_notes}}';
    }

    public function rules()
    {
        return [
            [['booking_id', 'note'], 'required'],
            [['booking_id', 'created_by'], 'integer'],
            [['note'], 'string', 'max' => 500],
            [['created_at'], 'safe'],
        ];
    }

    public function getBooking()
    {
        return $this->hasOne(Bookings::class, ['id' => 'booking_id']);
    }
}
