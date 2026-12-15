<?php

namespace common\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

class GlampingPropertySearch extends GlampingProperty
{
    public function rules()
    {
        return [
            [['id', 'status'], 'integer'],
            [['menu_title','name','short_description','slug'], 'safe'],
        ];
    }

    public function search($params)
    {
        $query = GlampingProperty::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,

            'pagination' => [
                'pageSize' => 10,
            ],

            'sort' => [
                'defaultOrder' => [
                    'created_at' => SORT_ASC,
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
            'menu_title',
            $this->menu_title
        ]);

        $query->andFilterWhere([
            'like',
            'name',
            $this->name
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