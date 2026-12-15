<?php

namespace common\models;

use yii\data\ActiveDataProvider;
use yii\db\Expression;

class GateOverstaySearch extends GateOverstay
{
    public $guest;
    public $return_date;

    public function attributes()
    {
        return array_merge(parent::attributes(), [
            'guest',
            'return_date',
        ]);
    }

    public function rules()
    {
        return [
            [['id', 'booking_id'], 'integer'],
            [['plate', 'status', 'detected_at', 'guest', 'return_date'], 'safe'],
        ];
    }

    
    public function search($params, $all = 0)
    {
        $query = GateOverstay::find()->joinWith(['booking b']);

        if (!$all) {
            $query->andWhere(['gate_overstay.status' => GateOverstay::STATUS_OPEN]);
        }

        $sortBy = function ($column) {
            return ['asc' => [$column => SORT_ASC], 'desc' => [$column => SORT_DESC]];
        };

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 10],
            'sort' => [
                'attributes' => [
                    'id'          => $sortBy('gate_overstay.id'),
                    'booking_id'  => $sortBy('gate_overstay.booking_id'),
                    'guest'       => $sortBy('b.booking_person_first_name'),
                    'plate'       => $sortBy('gate_overstay.plate'),
                    'return_date' => $sortBy('b.return_date'),
                    'detected_at' => $sortBy('gate_overstay.detected_at'),
                    'status'      => $sortBy('gate_overstay.status'),
                ],
            ],
        ]);

        // Default order, jab user ne kisi header par click nahi kiya
        if (empty($params['sort'])) {
            $query->orderBy([
                new Expression("CASE WHEN gate_overstay.status = 'open' THEN 0 ELSE 1 END"),
                new Expression("CASE WHEN gate_overstay.status = 'open' THEN b.return_date END"),
                'gate_overstay.id' => SORT_DESC,
            ]);
        }

        $this->load($params);

        if (!$this->validate()) {
            $query->andWhere('0=1');
            return $dataProvider;
        }

        $query->andFilterWhere([
            'gate_overstay.id'         => $this->id,
            'gate_overstay.booking_id' => $this->booking_id,
            'gate_overstay.status'     => $this->status,
            'DATE(b.return_date)'      => $this->return_date,
        ]);

        $query->andFilterWhere(['like', 'gate_overstay.plate', $this->plate])
            ->andFilterWhere(['like', 'gate_overstay.detected_at', $this->detected_at]);

        if (!empty($this->guest)) {
            $query->andWhere([
                'or',
                ['like', "CONCAT(b.booking_person_first_name, ' ', b.booking_person_last_name)", $this->guest],
                ['like', 'b.phone', $this->guest],
                ['like', 'b.booking_person_email', $this->guest],
            ]);
        }

        return $dataProvider;
    }
}