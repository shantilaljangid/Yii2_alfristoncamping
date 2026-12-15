<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "Testimonials".
 *
 * The followings are the available columns in table 'Testimonials':
 * @property integer $id
 * @property string $create_at
 */
class Testimonials extends \yii\db\ActiveRecord
{
	public $verifyCode;
	//public $user_image;
	//public $camping_image;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'testimonials';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['first_name', 'last_name', 'email', 'review_title', 'review_body'], 'required'],
			//[['user_image, camping_image'], 'file', 'extensions'=> 'jpg,png,gif,jpeg'],
			[['id', 'first_name', 'last_name', 'email', 'review_title', 'review_body', 'review_star', 'created', 'featured_position'], 'safe'],
            [['first_name', 'last_name', 'email', 'review_title', 'user_image', 'camping_image'], 'string', 'max' => 255],
			// ['verifyCode', 'captcha'],
            ['verifyCode', 'captcha', 'except' => 'update'],
			//['user_image,camping_image', 'file', 'extensions'=>'jpg,jpeg,png', 'maxSize'=>1024 * 1024 * 50, 'skipOnEmpty'=>true],
        ];
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();

        $scenarios['update'] = [
            'first_name',
            'last_name',
            'email',
            'review_title',
            'review_body',
            'review_star',
            'status',
            'featured'
        ];

        return $scenarios;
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
            'first_name' => Yii::t('app', 'First Name'),
            'last_name' => Yii::t('app', 'Last Name'),
            'email' => Yii::t('app', 'Email'),
            'featured' => Yii::t('app', '  Feature'),
            'review_title' => Yii::t('app', 'Review Title'),
            'review_body' => Yii::t('app', 'Review Body'),
            'user_image' => Yii::t('app', 'User Image'),
            'camping_image' => Yii::t('app', 'Camping Image'),
            'review_star' => Yii::t('app', 'Review Star'),
            'created' => Yii::t('app', 'Created'),
            'featured_position' => Yii::t('app', 'Position'),
            'status' => Yii::t('app', 'Status'),
        ];
    }
	
	 public function upload()
    {
		///public_html/backend/web/uploads
		$uploadDir = Yii::getAlias('@webroot/img/user/');
	
		
		if(isset($this->user_image->baseName))
		{	
			$datafff =  $this->user_image->saveAs($uploadDir . $this->user_image->baseName .time(). '.' . $this->user_image->extension);
			if($this->user_image->baseName)
				return $this->user_image->baseName .time(). '.' . $this->user_image->extension;
			else
				return "";	
		}
		else
		{
			return "";
		}	
		
    }
	 public function uploadcampingimg()
    {
		///public_html/backend/web/uploads
		$uploadDir = Yii::getAlias('@webroot/img/user/');
	
		
		if(isset($this->camping_image->baseName))
		{	
			$datafff =  $this->camping_image->saveAs($uploadDir . $this->camping_image->baseName .time(). '.' . $this->camping_image->extension);
			if($this->camping_image->baseName)
				return $this->camping_image->baseName .time(). '.' . $this->camping_image->extension;
			else
				return "";	
		}
		else
		{
			return "";
		}	
		
    }
	
}
