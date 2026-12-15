<?php

namespace common\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Products;

/**
 * BlockBookingDetailSearch represents the model behind the search form of `common\models\Newsletter`.
 */
class ProductsSearch extends Products
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id'], 'integer'],
            [['id', 'product_title', 'product_description', 'product_highest_price', 'product_lowest_price', 'product_image', 'product_status', 'date_created'], 'safe'],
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
        $query = Products::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort'=> ['defaultOrder' => ['orderNo'=>SORT_ASC]]
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        //Grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,           
            'product_title' => $this->product_title,           
            'product_description' => $this->product_description,           
            'orderNo' => $this->orderNo,           
            'product_highest_price' => $this->product_highest_price,           
            'product_lowest_price' => $this->product_lowest_price,           
            'product_image' => $this->product_image,           
            'product_status' => $this->product_status,           
            'date_created' => $this->date_created, 
        ]);
		//$query->where(['user_id' => null]);
       

        return $dataProvider;
    }
}
