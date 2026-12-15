<?php

namespace common\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Testimonials;

/**
 * TestimonialsSearch represents the model behind the search form of `common\models\Newsletter`.
 */
class TestimonialsSearch extends Testimonials
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id'], 'integer'],
            [['first_name', 'last_name', 'email', 'review_title', 'review_body', 'user_image', 'camping_image', 'review_star', 'created'], 'safe'],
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
        $query = Testimonials::find();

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
            'first_name' => $this->first_name,           
            'last_name' => $this->last_name,           
            'email' => $this->email,           
            'review_star' => $this->review_star,           
            'created' => $this->created
        ]);

        $query->andFilterWhere(['like', 'review_title', $this->review_title]);
        $query->andFilterWhere(['like', 'review_body', $this->review_body]);

        return $dataProvider;
    }
}
