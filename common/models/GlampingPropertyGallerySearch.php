<?php

namespace common\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

class GlampingPropertyGallerySearch extends GlampingPropertyGallery
{
    public function rules()
    {
        return [
            [['id', 'status'], 'integer'],
            [['glamping_property_id'], 'safe'],
        ];
    }


    public function search($params)
    {
        $query = GlampingPropertyGallery::find();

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
            'glamping_property_id' => $this->glamping_property_id,
        ]);

        return $dataProvider;
    }
}