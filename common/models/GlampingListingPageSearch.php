<?php

namespace common\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

class GlampingListingPageSearch extends GlampingListingPage
{
    public function rules()
    {
        return [
            [['id', 'status'], 'integer'],
            [['title', 'simplifying_title', 'accommodation_title',
              'special_title', 'activities_title', 'outdoors_title',
              'local_area_title', 'location_title'], 'safe'],
        ];
    }

    public function search($params)
    {
        $query = GlampingListingPage::find();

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
            'simplifying_title',
            $this->simplifying_title
        ]);

        $query->andFilterWhere([
            'like',
            'accommodation_title',
            $this->accommodation_title
        ]);

        $query->andFilterWhere([
            'like',
            'special_title',
            $this->special_title
        ]);

        $query->andFilterWhere([
            'like',
            'activities_title',
            $this->activities_title
        ]);

        $query->andFilterWhere([
            'like',
            'outdoors_title',
            $this->outdoors_title
        ]);

        $query->andFilterWhere([
            'like',
            'local_area_title',
            $this->local_area_title
        ]);

        $query->andFilterWhere([
            'like',
            'location_title',
            $this->location_title
        ]);

        return $dataProvider;
    }
}