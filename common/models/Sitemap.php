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
class Sitemap extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'sitemap';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['active'], 'integer'],
            [['url'], 'string', 'max' => 500],
			[['id', 'url', 'last_modified_date', 'active', 'date_update','priority','blog_id'], 'safe'],
           
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'url' => Yii::t('app', 'Url'),
            'last_modified_date' => Yii::t('app', 'Last Modified Date'),
            'active' => Yii::t('app', 'Active'),
            'date_update' => Yii::t('app', 'Date Update'),
        ];
    }
}
