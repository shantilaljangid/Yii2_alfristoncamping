<?php

namespace common\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\BlockBookingDetail;

/**
 * BlockBookingDetailSearch represents the model behind the search form of `common\models\Newsletter`.
 */
class BlockBookingDetailSearch extends BlockBookingDetail
{
	public $block_type;	
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id'], 'integer'],
            [['block_type','booking_block_date_from', 'booking_block_date_to','message', 'create_at'], 'safe'],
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
        $query = BlockBookingDetail::find();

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
            'booking_block_date_from' => $this->booking_block_date_from,           
            'booking_block_date_to' => $this->booking_block_date_to,           
            'block_type' => $this->block_type,           
            'create_at' => $this->create_at,
        ]);

        $query->andFilterWhere(['like', 'message', $this->message]);

        return $dataProvider;
    }
}
