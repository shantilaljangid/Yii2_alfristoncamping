<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "WebsiteContents".
 *
 * The followings are the available columns in table 'WebsiteContents':
 * @property integer $id
 * @property string $create_at
 */
class WebsiteContents extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'website_contents';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() 
    {
        return [
            [['page_name', 'page_title', 'text'], 'required'],
			[['id', 'page_name', 'page_title', 'text', 'date_created'], 'safe'],
            [['page_name', 'page_title'], 'string', 'max' => 255],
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
            'page_name' => Yii::t('app', 'Page Name'),
            'page_title' => Yii::t('app', 'Page Title'),
            'text' => Yii::t('app', 'Text'),
            'date_created' => Yii::t('app', 'Date Created'),
            
        ];
    }
}
