<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "product_payments".
 *
 * The followings are the available columns in table 'product_payments':
 * @property integer $id
 * @property integer $order_id
 * @property string $transaction_number
 * @property integer $payment_amount
 * @property string $payment_status
 * @property string $payment_date
 */
class ProductPayment extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'product_payments';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['order_id', 'transaction_number', 'payment_amount','payment_status'], 'required'],			
			[['id, order_id', 'transaction_number', 'payment_amount', 'payment_status', 'payment_date'], 'safe'],
           
        ];
    }
	
	/**
	 * @return array relational rules.
	 */
	public function relations() {
	    
		return array(
		 
		);
	}
	
    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'order_id' => Yii::t('app', 'Order'),
            'transaction_number' => Yii::t('app', 'Transaction Number'),
            'payment_amount' => Yii::t('app', 'Payment Amount'),
            'payment_status' => Yii::t('app', 'Payment Status'),
            'payment_date' => Yii::t('app', 'Payment Date'),
        ];
    }
}
