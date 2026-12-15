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
class NewsletterContent extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'newsletter_content';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['template_for', 'subject', 'content'], 'required'],
			[['date_created'], 'safe'],
            [['template_for','subject'], 'string', 'max' => 255],
        ];
    }
    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'template_for' => Yii::t('app', 'For'),
            'subject' => Yii::t('app', 'Subject'),
            'content' => Yii::t('app', 'Content'),
            'date_created' => Yii::t('app', 'Date Created'),
        ];
    }
}
