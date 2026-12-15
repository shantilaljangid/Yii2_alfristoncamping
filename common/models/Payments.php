<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "Payments".
 *
 * The followings are the available columns in table 'Payments':
 * @property integer $id
 * @property string $booking_block_date
 * @property string $create_at
 */
class Payments extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'payments';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['booking_id', 'transaction_number', 'payment_amount', 'payment_status'], 'required'],
			[['id', 'booking_id', 'transaction_number', 'payment_amount', 'payment_status', 'payment_date'], 'safe'],
           
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'booking_id' => Yii::t('app', 'Booking Id'),
            'transaction_number' => Yii::t('app', 'Transaction Number'),
            'payment_status' => Yii::t('app', 'Payment Status'),
            'payment_date' => Yii::t('app', 'Payment Date'),
        ];
    }
}
