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
class BookingPrices extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'booking_prices';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['adults', 'u15', 'u5', 'd_of_e', 'dogs', 'tax', 'version','fire_pits', 'logs', 'status'], 'required'],
			[['adults', 'u15', 'u5', 'd_of_e', 'dogs', 'tax','fire_pits', 'logs'], 'integer'],
			[['id', 'adults', 'u15', 'u5', 'd_of_e', 'dogs', 'tax', 'fire_pits', 'logs', 'version', 'status', 'date_create', 'date_update'], 'safe'],
            [['version'], 'string', 'max' => 255],
        ];
    }
	
	/**
	 * @return array relational rules.
	 */
	public function relations() {
	    
		return array(
		   'bookings' => array(self::HAS_MANY, 'Bookings', 'booking_price_id'),
		);
	}
	
    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'adults' => Yii::t('app', 'Adults Price Per Head'),
            'u15' => Yii::t('app', 'Under 15 Price Per head'),
            'u5' => Yii::t('app', 'Under 5 Price Per Head'),
            'd_of_e' => Yii::t('app', 'Doef Price Per head'),
            'dogs' => Yii::t('app', 'Dogs Price Per head'),
            'fire_pits' => Yii::t('app', 'Fire Pits'),
            'logs' => Yii::t('app', 'Logs'),
            'tax' => Yii::t('app', 'VAT'),
            'status' => Yii::t('app', 'Status'),
            'version' => Yii::t('app', 'Price Version'),
            'date_create' => Yii::t('app', 'Date Create'),
            'date_update' => Yii::t('app', 'Date Update'),
        ];
    }
}
