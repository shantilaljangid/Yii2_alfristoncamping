<?php
namespace common\models;

use Yii;
use yii\db\ActiveRecord;

class GlampingListingPage extends ActiveRecord
{
    public static function tableName()
    {
        return 'glamping_listing_page';
    }

    public function rules()
    {
        return [
            [['title', 'simplifying_title', 'simplifying_description',
              'accommodation_title', 'accommodation_description',
              'special_title', 'special_description',
              'activities_title', 'activities_description',
              'outdoors_title', 'outdoors_description',
              'local_area_title', 'local_area_description',
              'location_title', 'location_description'], 'required'],

            [['title', 'simplifying_title', 'accommodation_title',
              'special_title','activities_description','outdoors_description','local_area_description','meta_title'], 'string', 'max' => 255],
            
            [['activities_title', 'outdoors_title','local_area_title','location_title'], 'string', 'max' => 50],

            [['accommodation_description','simplifying_description','special_description','location_description','meta_description', 'meta_keywords'], 'string'],

            [['status'], 'integer'],

            [['activities_image', 'outdoors_image', 'local_area_image'], 'file',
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
            'title' => 'Page Title',
            'simplifying_title' => 'Simplifying Title',
            'simplifying_description' => 'Simplifying Description',
            'accommodation_title' => 'Accommodation Title',
            'accommodation_description' => 'Accommodation Description',
            'special_title' => 'Special Title',
            'special_description' => 'Special Description',
            'activities_title' => 'Activities Title',
            'activities_image' => 'Activities Image',
            'activities_description' => 'Activities Description',
            'outdoors_title' => 'Outdoors Title',
            'outdoors_image' => 'Outdoors Image',
            'outdoors_description' => 'Outdoors Description',
            'local_area_title' => 'Local Area Title',
            'local_area_image' => 'Local Area Image',
            'local_area_description' => 'Local Area Description',
            'location_title' => 'Location Title',
            'location_description' => 'Location Description',
            'meta_title' => 'Meta Title',
            'meta_description' => 'Meta Description',
            'meta_keywords' => 'Meta Keywords',
            'status' => 'Status',
            'created_at' => 'Created At',
        ];
    }
}