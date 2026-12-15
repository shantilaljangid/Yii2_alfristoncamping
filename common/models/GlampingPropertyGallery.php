<?php
namespace common\models;

use yii\db\ActiveRecord;

class GlampingPropertyGallery extends ActiveRecord
{
    public static function tableName()
    {
        return 'glamping_property_gallery';
    }

    
    public function rules()
    {
        return [
            [['glamping_property_id'], 'required'],
            [['glamping_property_id', 'status'], 'integer'],

            [['image'], 'file',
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
            'glamping_property_id' => 'Property Name',
        ];
    }


    public function getGlampingProperty()
    {
        return $this->hasOne(GlampingProperty::class, ['id' => 'glamping_property_id']);
    }

}