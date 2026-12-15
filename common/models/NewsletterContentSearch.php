<?php

namespace common\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\NewsletterContent;

/**
 * BlockBookingDetailSearch represents the model behind the search form of `common\models\Newsletter`.
 */
class NewsletterContentSearch extends NewsletterContent
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id'], 'integer'],
            [['template_for', 'subject', 'content', 'date_created'], 'safe'],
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
        $query = NewsletterContent::find();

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
            'date_created' => $this->date_created,
        ]);

        $query->andFilterWhere(['like', 'template_for', $this->template_for])
		->andFilterWhere(['like', 'subject', $this->subject])
		->andFilterWhere(['like', 'content', $this->content]);

        return $dataProvider;
    }
}
