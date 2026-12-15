<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "Packages".
 *
 * The followings are the available columns in table 'Packages':
 * @property integer $id
 * @property string $booking_block_date
 * @property string $create_at
 */
class Packages extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'packages';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['package_name', 'package_description', 'package_price', 'create_at', 'update_at'], 'required'],
			[['package_price'], 'integer'],
			[['package_name', 'package_description'], 'string', 'max' => 255],
			[['id', 'package_name', 'package_description', 'package_price', 'create_at', 'update_at', 'payment_date'], 'safe'],
           
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'package_name' => Yii::t('app', 'Package Name'),
            'package_description' => Yii::t('app', 'Package Description'),
            'package_price' => Yii::t('app', 'Package Price'),
            'create_at' => Yii::t('app', 'Create At'),
            'update_at' => Yii::t('app', 'Update At'),
        ];
    }
}
