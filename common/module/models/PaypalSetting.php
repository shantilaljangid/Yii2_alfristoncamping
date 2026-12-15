<?php

namespace common\module\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "paypal_setting".
 *
 * The followings are the available columns in table 'paypal_setting':
 * @property int $id
 * @property string $business_email
 * @property string $sandbox
 * @property string $return_url
 * @property string $cancel_url
 * @property string $notify_url
 * @property string $currency
 * @property string $updated_at
 */
class PaypalSetting extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'paypal_setting';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['business_email', 'sandbox', 'return_url', 'cancel_url', 'notify_url', 'currency'], 'required'],
            [['business_email'], 'email'],
            [['business_email', 'currency', 'updated_at'], 'string', 'max' => 128],
            [['sandbox'], 'string', 'max' => 1],
            [['return_url', 'cancel_url', 'notify_url'], 'string', 'max' => 256],
            [['id', 'business_email', 'sandbox', 'return_url', 'cancel_url', 'notify_url', 'currency', 'updated_at'], 'safe', 'on' => 'search'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'business_email' => 'Business Email',
            'sandbox' => 'Sandbox',
            'return_url' => 'Return Url',
            'cancel_url' => 'Cancel Url',
            'notify_url' => 'Notify Url',
            'currency' => 'Currency',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function search($params)
    {
        $query = PaypalSetting::find();

        $dataProvider = new \yii\data\ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'business_email', $this->business_email])
            ->andFilterWhere(['like', 'sandbox', $this->sandbox])
            ->andFilterWhere(['like', 'return_url', $this->return_url])
            ->andFilterWhere(['like', 'cancel_url', $this->cancel_url])
            ->andFilterWhere(['like', 'notify_url', $this->notify_url])
            ->andFilterWhere(['like', 'currency', $this->currency]);

        return $dataProvider;
    }

    /**
     * {@inheritdoc}
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            $this->updated_at = time();
            return true;
        } else {
            return false;
        }
    }
}

?>