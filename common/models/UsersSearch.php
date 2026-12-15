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
            [['role', 'status'], 'integer'],
            ['id', 'validateIdWithNoSpaces'],
            [['username', 'password', 'email', 'activkey', 'created_at', 'lastvisit_at', 'last_login_ip'], 'safe'],
        ];
    }

    public function validateIdWithNoSpaces($attribute, $params)
    {
        $value = trim($this->$attribute);
        if (!ctype_digit($value)) {
            $this->addError($attribute, 'ID must be an integer.');
        }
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
        
        $query->andFilterWhere([
            'id'=> $this->id,
        ]);

        
        $username = $this->username ? trim($this->username) : '';
        $email = $this->email ? trim($this->email) : '';
        $created_at = $this->created_at ? trim(strtotime($this->created_at)) :'';
        $lastvisit_at = $this->lastvisit_at ? trim($this->lastvisit_at) : '';
        $last_login_ip = $this->last_login_ip ? trim($this->last_login_ip) : '';

        $query->andFilterWhere(['like','username',$username]);
        $query->andFilterWhere(['like','email',$email]);
        // $query->andFilterWhere(['like','created_at',$created_at]);
        $query->andFilterWhere(['like','lastvisit_at',$lastvisit_at]);
        $query->andFilterWhere(['like','last_login_ip',$last_login_ip]);


        if (is_array($params) && isset($params['UsersSearch'])) {
            if (!empty($params['UsersSearch']['role'])) {
                $query->andFilterWhere(['like','role',$this->role]);
            }
        }

        if (is_array($params) && isset($params['UsersSearch'])) {
            if (isset($params['UsersSearch']['status'])) {
                $query->andFilterWhere(['like','status',$this->status]);
            }
        }
        
        if (!empty($this->created_at)) {
            // Convert the selected date into a timestamp range for filtering
            $dateStart = strtotime($this->created_at . ' 00:00:00');
            $dateEnd = strtotime($this->created_at . ' 23:59:59');
            $query->andFilterWhere(['between', 'created_at', $dateStart, $dateEnd]);
        }



        
        return $dataProvider;
    }
}
