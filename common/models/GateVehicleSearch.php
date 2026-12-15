<?php

namespace common\models;

use common\helpers\PlateHelper;
use yii\data\ActiveDataProvider;

class GateVehicleSearch extends GateVehicle
{
    public $status;

    public function rules()
    {
        return [
            [['plate', 'name', 'category', 'notes'], 'safe'],
            ['status', 'in', 'range' => array_merge(array_keys(self::STATUSES), array_keys(self::EXTRA_FILTERS))],
        ];
    }

    public function search($params)
    {
        $query = GateVehicle::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 10],
            // 'sort' => [
            //     // pehle active, phir type aur name
            //     'defaultOrder' => [
            //         'active'   => SORT_DESC,
            //         'category' => SORT_ASC,
            //         'name'     => SORT_ASC,
            //     ],
            // ],
            'sort' => [
                'defaultOrder' => ['id' => SORT_DESC],
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            $query->where('0=1');
            return $dataProvider;
        }

        if ($this->status) {
            $query->andWhere(self::statusCondition($this->status));
        }

        $query->andFilterWhere(['category' => $this->category]);
        if ($this->plate) {
            $query->andFilterWhere(['like', 'plate', PlateHelper::normalise($this->plate)]);
        }
        $query->andFilterWhere(['like', 'name', $this->name]);
        $query->andFilterWhere(['like', 'notes', $this->notes]);

        return $dataProvider;
    }
}