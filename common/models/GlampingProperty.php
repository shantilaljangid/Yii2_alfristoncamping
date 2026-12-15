<?php
namespace common\models;

use Yii;
use yii\db\ActiveRecord;

class GlampingProperty extends ActiveRecord
{
    public static function tableName()
    {
        return 'glamping_property';
    }

    public function rules()
    {
        return [
            [['menu_title','name', 'slug','short_description','sleeps','about_description','host_name','host_since','toilet_shower_info','check_in_time','check_out_time'], 'required'],
            [['menu_title','name', 'slug', 'short_description','meta_title'], 'string', 'max' => 255],
            [['about_description','meta_description', 'meta_keywords'], 'string'],
            [['sleeps', 'status'], 'integer'],
            [['toilet_shower_info', 'host_since', 'check_in_time', 'check_out_time'], 'string', 'max' => 100],
            [['host_name'], 'string', 'max' => 255],
            [['slug'], 'unique', 'message' => 'Slug already exists.'],

            [['thumbnail_image','banner_image','host_image'], 'file',
                'skipOnEmpty' => $this->isNewRecord ? false : true,
                'extensions' => 'png, jpg, jpeg, webp',
                'maxSize' => 1024 * 1024 * 10,
                'tooBig' => 'Image size should not exceed 10MB',
            ],
            


        ];
    }

    public function attributeLabels()
    {
        return [
            'menu_title' => 'Navbar Menu Title',
            'name' => 'Property Name',
            'slug' => 'Slug',
            'short_description' => 'Short Description',
            'about_description' => 'About',
            'host_name' => 'Host Name',
            'host_since' => 'Host Since',
        ];
    }

    public function getImages()
    {
        return $this->hasMany(GlampingPropertyGallery::class, ['glamping_property_id' => 'id'])
            ->andOnCondition(['status' => 1]);
    }
    

}