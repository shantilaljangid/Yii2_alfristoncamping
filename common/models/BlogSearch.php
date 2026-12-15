<?php

namespace common\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

class BlogSearch extends Blog
{
    public function rules()
    {
        return [
            [['id', 'status'], 'integer'],
            [['title','short_description','slug'], 'safe'],
        ];
    }

    public function search($params)
    {
        $query = Blog::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,

            'pagination' => [
                'pageSize' => 10,
            ],

            'sort' => [
                'defaultOrder' => [
                    'created_at' => SORT_DESC,
                ]
            ],
        ]);

        $this->load($params);

        $query->andFilterWhere([
            'id' => $this->id,
        ]);


        $query->andFilterWhere([
            'status' => $this->status,
        ]);

        $query->andFilterWhere([
            'like',
            'title',
            $this->title
        ]);

        $query->andFilterWhere([
            'like',
            'slug',
            $this->slug
        ]);

        $query->andFilterWhere([
            'like',
            'short_description',
            $this->short_description
        ]);

        return $dataProvider;
    }
}