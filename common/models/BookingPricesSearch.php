<?php

namespace common\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\BookingPrices;

/**
 * BlockBookingDetailSearch represents the model behind the search form of `common\models\Newsletter`.
 */
class BookingPricesSearch extends BookingPrices
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id'], 'integer'],
            [['adults', 'u15', 'u5', 'd_of_e', 'dogs', 'tax', 'version', 'status', 'date_create','fire_pits', 'logs'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = BookingPrices::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort'=> ['defaultOrder' => ['id'=>SORT_DESC]]
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }
//'adults', 'u15', 'u5', 'd_of_e', 'dogs', 'tax', 'version', 'date_create'
        //Grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,           
            'adults' => $this->adults,           
            'u15' => $this->u15,           
            'u5' => $this->u5,           
            'd_of_e' => $this->d_of_e,           
            'dogs' => $this->dogs,           
            'fire_pits' => $this->fire_pits,           
            'logs' => $this->logs,           
            'tax' => $this->tax,           
            'version' => $this->version,           
            'status' => $this->status,           
            'date_create' => $this->date_create,
        ]);

        $query->andFilterWhere(['like', 'version', $this->version]);

        return $dataProvider;
    }
}
