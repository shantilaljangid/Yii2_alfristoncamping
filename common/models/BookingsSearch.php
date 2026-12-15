<?php

namespace common\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * BookingsSearch represents the model behind the search form of `common\models\Bookings`.
 */
class BookingsSearch extends Bookings
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'booking_price_id', 'number_of_adults', 'number_of_under_15', 'number_of_under_5', 'no_of_dogs', 'booking_status', 'is_d_of_e', 'is_adult', 'is_seen', 'anpr_meeting_status'], 'integer'],
            [['id','visit_date', 'return_date', 'booking_person_first_name', 'booking_person_last_name', 'booking_person_email', 'payment_status', 'additional_notes', 'phone', 'date_requested', 'car_reg1', 'car_reg2'], 'safe'],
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
        $query = Bookings::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'booking_price_id' => $this->booking_price_id,
            'visit_date' => $this->visit_date,
            'return_date' => $this->return_date,
            'number_of_adults' => $this->number_of_adults,
            'number_of_under_15' => $this->number_of_under_15,
            'number_of_under_5' => $this->number_of_under_5,
            'no_of_dogs' => $this->no_of_dogs,
            'booking_status' => $this->booking_status,
            'is_d_of_e' => $this->is_d_of_e,
            'is_adult' => $this->is_adult,
            'is_seen' => $this->is_seen,
            'date_requested' => $this->date_requested,
        ]);

        $query->andFilterWhere(['like', 'booking_person_first_name', $this->booking_person_first_name])
            ->andFilterWhere(['like', 'booking_person_last_name', $this->booking_person_last_name])
            ->andFilterWhere(['like', 'booking_person_email', $this->booking_person_email])
            ->andFilterWhere(['like', 'payment_status', $this->payment_status])
            ->andFilterWhere(['like', 'additional_notes', $this->additional_notes])
            ->andFilterWhere(['like', 'phone', $this->phone]);

        return $dataProvider;
    }
    public function searchVerified($params)
    {
       // $query = Bookings::find()->where(['booking_status' => 1]);
       $query = Bookings::find()->andFilterWhere(['!=', 'booking_status', 0]);
		
		$dataProvider = new ActiveDataProvider([
            'query' => $query,
			'sort' => ['defaultOrder' => ['id' => SORT_DESC]]
        ]);

        $this->load($params);
		
		$query->andFilterWhere([
            'id' => $this->id,
            'booking_price_id' => $this->booking_price_id,
            //'visit_date' => $this->visit_date,
            'return_date' => $this->return_date,
            'number_of_adults' => $this->number_of_adults,
            'number_of_under_15' => $this->number_of_under_15,
            'number_of_under_5' => $this->number_of_under_5,
            'no_of_dogs' => $this->no_of_dogs,
            'booking_status' => $this->booking_status,
           // 'is_d_of_e' => $this->is_d_of_e,
            'is_adult' => $this->is_adult,
            //'is_seen' => $this->is_seen,
            'date_requested' => $this->date_requested,
            'anpr_meeting_status' => $this->anpr_meeting_status,
        ]);
		  $query->andFilterWhere(['like', 'booking_person_first_name', $this->booking_person_first_name])
            ->andFilterWhere(['like', 'booking_person_last_name', $this->booking_person_last_name])
            ->andFilterWhere(['like', 'booking_person_email', $this->booking_person_email])
            ->andFilterWhere(['like', 'payment_status', $this->payment_status])
            ->andFilterWhere(['like', 'additional_notes', $this->additional_notes])
            ->andFilterWhere(['like', 'phone', $this->phone]);
		

        // Check that $params is not null and that 'BookingsSearch' key is set
        if (is_array($params) && isset($params['BookingsSearch'])) {
            // If visit_date is set, filter the bookings by this date
            if (!empty($params['BookingsSearch']['visit_date'])) {
                $query->andWhere(['DATE(visit_date)' => date('Y-m-d', strtotime($params['BookingsSearch']['visit_date']))]);
            }

            // Filter the bookings by is_d_of_e attribute if it is set
            if (isset($params['BookingsSearch']['is_d_of_e'])) {
                $query->andFilterWhere(['is_d_of_e' => $params['BookingsSearch']['is_d_of_e']]);
            }

            // Filter the bookings by is_seen attribute if it is set
            if (isset($params['BookingsSearch']['is_seen'])) {
                $query->andFilterWhere(['is_seen' => $params['BookingsSearch']['is_seen']]);
            }
        }
	
        // Create ActiveDataProvider with the query
       /*  $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]]  // defaults to Desc
        ]); */

        // Search both vehicle registration fields using one filter
        if (!empty($this->car_reg1)) {
            $carReg = trim($this->car_reg1);

            $query->andWhere([
                'or',
                ['like', 'car_reg1', $carReg],
                ['like', 'car_reg2', $carReg],
            ]);
        }

        return $dataProvider;
    }
    public function searchUnverified($params)
    {
        $query = Bookings::find()->where(['booking_status' => 0]);
		
		$dataProvider = new ActiveDataProvider([
            'query' => $query,
			'sort' => ['defaultOrder' => ['id' => SORT_DESC]]
        ]);

        $this->load($params);
		
		$query->andFilterWhere([
            'id' => $this->id,
            'booking_price_id' => $this->booking_price_id,
            //'visit_date' => $this->visit_date,
            'return_date' => $this->return_date,
            'number_of_adults' => $this->number_of_adults,
            'number_of_under_15' => $this->number_of_under_15,
            'number_of_under_5' => $this->number_of_under_5,
            'no_of_dogs' => $this->no_of_dogs,
            'booking_status' => $this->booking_status,
           // 'is_d_of_e' => $this->is_d_of_e,
            'is_adult' => $this->is_adult,
            //'is_seen' => $this->is_seen,
            'date_requested' => $this->date_requested,
            'anpr_meeting_status' => $this->anpr_meeting_status,
        ]);
		  $query->andFilterWhere(['like', 'booking_person_first_name', $this->booking_person_first_name])
            ->andFilterWhere(['like', 'booking_person_last_name', $this->booking_person_last_name])
            ->andFilterWhere(['like', 'booking_person_email', $this->booking_person_email])
            ->andFilterWhere(['like', 'payment_status', $this->payment_status])
            ->andFilterWhere(['like', 'additional_notes', $this->additional_notes])
            ->andFilterWhere(['like', 'phone', $this->phone]);

        // Check that $params is not null and that 'BookingsSearch' key is set
        if (is_array($params) && isset($params['BookingsSearch'])) {
            // If visit_date is set, filter the bookings by this date
            if (!empty($params['BookingsSearch']['visit_date'])) {
                $query->andWhere(['DATE(visit_date)' => date('Y-m-d', strtotime($params['BookingsSearch']['visit_date']))]);
            }

            // Filter the bookings by is_d_of_e attribute if it is set
            if (isset($params['BookingsSearch']['is_d_of_e'])) {
                $query->andFilterWhere(['is_d_of_e' => $params['BookingsSearch']['is_d_of_e']]);
            }

            // Filter the bookings by is_seen attribute if it is set
            if (isset($params['BookingsSearch']['is_seen'])) {
                $query->andFilterWhere(['is_seen' => $params['BookingsSearch']['is_seen']]);
            }
        }

        // Create ActiveDataProvider with the query
      /*   $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]]  // defaults to Desc
        ]); */
        
        // Search both vehicle registration fields using one filter
        if (!empty($this->car_reg1)) {
            $carReg = trim($this->car_reg1);

            $query->andWhere([
                'or',
                ['like', 'car_reg1', $carReg],
                ['like', 'car_reg2', $carReg],
            ]);
        }

        return $dataProvider;
    }
}
