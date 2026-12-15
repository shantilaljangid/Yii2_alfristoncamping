<?php

namespace common\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Users;

/**
 * UsersSearch represents the model behind the search form of `common\models\Users`.
 */
class UsersSearch extends Users
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'superuser', 'status'], 'integer'],
            [['username', 'password', 'email', 'activkey', 'create_at', 'lastvisit_at', 'last_login_ip'], 'safe'],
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
        $query = Users::find();

        // add conditions here that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort'=> [
                'defaultOrder' => [
                    'id' => SORT_DESC // add this line for descending order sorting
                ]
            ],
        ]);

        $this->load($params);

        if (! $this->validate()) {
            // if validate checks fail, return the data provider
            return $dataProvider;
        }

        // add additional filter conditions here...

        return $dataProvider;
    }
}
