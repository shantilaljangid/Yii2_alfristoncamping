<?php

namespace common\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Payments;

/**
 * PaymentsSearch represents the model behind the search form of `common\models\Payments`.
 */
class PaymentsSearch extends Payments
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            // [['id','booking_id'], 'integer'],
            ['id', 'validateIdWithNoSpaces'],
            ['booking_id', 'validateBookingIdWithNoSpaces'],
            ['payment_amount','validatePaymentAmount'],
            [['transaction_number','payment_status','payment_date','booking_block_date_from', 'booking_block_date_to', 'message', 'create_at'], 'safe'],
        ];
    }

    public function validateIdWithNoSpaces($attribute, $params)
    {
        $value = trim($this->$attribute);
        if (!ctype_digit($value)) {
            $this->addError($attribute, 'ID must be an integer.');
        }
    }
    public function validateBookingIdWithNoSpaces($attribute, $params)
    {
        $value = trim($this->$attribute);
        if (!ctype_digit($value)) {
            $this->addError($attribute, 'Booking Id must be a valid number.');
        }
    }

    // public function validatePaymentAmount($attribute, $params){
    //     $payment_amount = $this->payment_amount ? trim($this->payment_amount) : '';
    //     $cleanAmount = str_replace('£','',$payment_amount);
    //     if(filter_var($cleanAmount, FILTER_VALIDATE_FLOAT) === false){
    //         $this->addError($attribute, 'Payment Amount must be a valid number.');
    //     }
    // }

    public function validatePaymentAmount($attribute, $params)
    {
        $payment_amount = $this->payment_amount ? trim($this->payment_amount) : '';
        $poundSymbolCount = substr_count($payment_amount, '£');
        // Check if the amount matches one of the allowed formats and is a valid number
        $isValidFormat = (
            ($poundSymbolCount === 1 && preg_match('/^£\d+(\.\d{1,2})?$/', $payment_amount)) ||
            ($poundSymbolCount === 0 && preg_match('/^\d+(\.\d{1,2})?$/', $payment_amount))
        );
        
        if ($isValidFormat) {
            $cleanAmount = str_replace('£', '', $payment_amount);
            if ($cleanAmount !== '' && is_numeric($cleanAmount)) {
                // $this->payment_amount = (float)$cleanAmount; // Convert to float and assign back to payment_amount
            } else {
                $this->addError($attribute, 'Payment Amount must be a valid number.');
            }
        } else {
            // Add an error if the format is incorrect
            $this->addError($attribute, 'Payment Amount must be a valid formate.');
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
        $query = Payments::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort'=> ['defaultOrder' => ['id'=>SORT_DESC]]
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }


        if($this->payment_amount){
            $payment_amount = $this->payment_amount ? trim($this->payment_amount) : '';
            $cleanAmount = str_replace('£','',$payment_amount);
            $formattedAmount = number_format((float)$cleanAmount, 2, '.', '');
            $query->andFilterWhere([
                'payment_amount' => $formattedAmount,
            ]);
        }


        
        //Grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'booking_id' => $this->booking_id,
        ]);

        $transaction_number = $this->transaction_number ? trim($this->transaction_number):'';
        $payment_status = $this->payment_status ? trim($this->payment_status) : '';
        $payment_date = $this->payment_date ? trim($this->payment_date) : '';

        $query->andFilterWhere(['like','transaction_number',$transaction_number]);
        $query->andFilterWhere(['like','payment_status',$payment_status]);
        // $query->andFilterWhere(['like','payment_date',$payment_date]);

        if (is_array($params) && isset($params['PaymentsSearch'])) {
            if (!empty($params['PaymentsSearch']['payment_date'])) {
                $query->andFilterWhere(['like','payment_date',$payment_date]);
            }
        }

       
        return $dataProvider;
    }
}
