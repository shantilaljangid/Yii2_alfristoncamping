<?php

namespace common\models;

use Yii;
use yii\db\ActiveRecord;

class PhotoGallery extends ActiveRecord
{
    public static function tableName()
    {
        return 'photo_gallery';
    }

    public function rules()
    {
        return [

            [['title', 'short_description'], 'required'],
            [['short_description'], 'string'],
            [['status'], 'integer'],
            [['image'], 'file',
                'skipOnEmpty' => $this->isNewRecord ? false : true,
                'extensions' => 'png, jpg, jpeg, webp',
                'maxSize' => 1024 * 1024 * 2,
                'tooBig' => 'Image size should not exceed 2MB',
            ],
        ];
    }
}