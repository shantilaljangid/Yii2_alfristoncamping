<?php

namespace common\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\ProductPayment;

/**
 * BlockBookingDetailSearch represents the model behind the search form of `common\models\ProductPayment`.
 */
class ProductPaymentSearch extends ProductPayment
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            			
			[['id, order_id', 'transaction_number', 'payment_amount', 'payment_status', 'payment_date'], 'safe'],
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
        $query = ProductPayment::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort'=> ['defaultOrder' => ['id'=>SORT_DESC]]
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        //Grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,           
            'order_id' => $this->order_id,           
            'transaction_number' => $this->transaction_number,           
            'payment_amount' => $this->payment_amount,           
            'payment_status' => $this->payment_status,           
            'payment_date' => $this->payment_date, 
        ]);


        return $dataProvider;
    }
}
