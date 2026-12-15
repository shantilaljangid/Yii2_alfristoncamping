<?php

namespace common\models; 

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\WebsiteContents;

/**
 * WebsiteContentsSearch represents the model behind the search form of `common\models\Newsletter`.
 */
class WebsiteContentsSearch extends WebsiteContents
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id'], 'integer'],
            [['id', 'page_name', 'page_title', 'text', 'date_created'], 'safe'],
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
        $query = WebsiteContents::find();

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
            'page_name' => $this->page_name,          
            'date_created' => $this->date_created
        ]);

        $query->andFilterWhere(['like', 'page_title', $this->page_title]);
        $query->andFilterWhere(['like', 'text', $this->text]);

        return $dataProvider;
    }
}
