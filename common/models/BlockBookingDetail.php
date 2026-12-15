<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "block_booking_details".
 *
 * The followings are the available columns in table 'block_booking_details':
 * @property integer $id
 * @property string $booking_block_date
 * @property string $create_at
 */
class BlockBookingDetail extends \yii\db\ActiveRecord
{
	
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'block_booking_details';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['block_type','booking_block_date_from', 'booking_block_date_to', 'message'], 'required'],
			[['create_at'], 'safe'],
            [['message','block_type'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
			'block_type' => Yii::t('app', 'Block Type'),
            'booking_block_date_from' => Yii::t('app', 'Booking Block Date From'),
            'booking_block_date_to' => Yii::t('app', 'Booking Block Date To'),
            'message' => Yii::t('app', 'Message'),
            'create_at' => Yii::t('app', 'Create At'),
        ];
    }
}
