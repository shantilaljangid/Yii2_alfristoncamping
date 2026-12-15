<?php

namespace common\models;

use Yii;
use yii\db\ActiveRecord;

class Blog extends ActiveRecord
{
    public static function tableName()
    {
        return 'blog';
    }

    public function rules()
    {
        return [

            [['title', 'slug', 'short_description'], 'required'],
            [['short_description', 'description'], 'string'],
            [['status'], 'integer'],
            [['meta_description', 'meta_keywords'], 'string'],
            [['title', 'slug', 'meta_title'], 'string', 'max' => 255],
            [['slug'], 'unique', 'message' => 'Slug already exists.'],
            [['image'], 'file',
                'skipOnEmpty' => $this->isNewRecord ? false : true,
                'extensions' => 'png, jpg, jpeg, webp',
                'maxSize' => 1024 * 1024 * 2,
                'tooBig' => 'Image size should not exceed 2MB',
            ],
        ];
    }
}