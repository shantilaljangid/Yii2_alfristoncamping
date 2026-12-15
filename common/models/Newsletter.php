<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "newsletter".
 *
 * @property int $id
 * @property string $email
 * @property string|null $name
 * @property int|null $status
 * @property string $create_at
 */
class Newsletter extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'newsletter';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name','email'], 'required'],
            [['status'], 'integer'],
            [['create_at','mailchimp_status','mailchimp_synced_at','mailchimp_error'], 'safe'],
            [['email', 'name'], 'string', 'max' => 255],
            [['email'], 'validateemail'],
        ];
    }

	public function validateemail($attribute, $params)
    {
		
		 if(!isset($_GET['id']))
		 {		
		   $NewsletterModel =  static::find()->where(['email' => $this->email])->one();
		   if($NewsletterModel)
		   {
					 $this->addError($attribute, 'This email already added.');
		   }  
		 }  
		 /* else
		 {
			// echo $_GET['id'];
			//exit('test');
			 
		 }	 */ 
    }
	
    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'email' => Yii::t('app', 'Email'),
            'name' => Yii::t('app', 'Name'),
            'status' => Yii::t('app', 'Status'),
            'create_at' => Yii::t('app', 'Create At'),
            'mailchimp_status' => Yii::t('app', 'Mailchimp Status'),
            'mailchimp_synced_at' => Yii::t('app', 'Mailchimp Synced At'),
            'mailchimp_error' => Yii::t('app', 'Mailchimp Error'),
        ];
    }
}
