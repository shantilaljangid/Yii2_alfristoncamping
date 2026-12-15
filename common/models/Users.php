<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "users".
 *
 * @property int $id
 * @property string $username
 * @property string $password
 * @property string $email
 * @property string $activkey
 * @property string $created_at
 * @property string $lastvisit_at
 * @property string|null $last_login_ip
 * @property int $superuser
 * @property int $status
 *
 * @property Profiles $profiles
 */
class Users extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'user';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['username', 'email'], 'required'],
            [['created_at', 'lastvisit_at'], 'safe'],
            [['status'], 'integer'],
            [['username'], 'string', 'max' => 20],
            [['email'], 'string', 'max' => 128],
            [['last_login_ip'], 'string', 'max' => 255],
            [['username'], 'unique'],
            [['email'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'username' => Yii::t('app', 'Username'),
            'password' => Yii::t('app', 'Password'),
            'email' => Yii::t('app', 'Email'),
            'activkey' => Yii::t('app', 'Activkey'),
            'created_at' => Yii::t('app', 'Create At'),
            'lastvisit_at' => Yii::t('app', 'Lastvisit At'),
            'last_login_ip' => Yii::t('app', 'Last Login Ip'),
            'role' => Yii::t('app', 'Superuser'),
            'status' => Yii::t('app', 'Status'),
        ];
    }

    /**
     * Gets query for [[Profiles]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProfiles()
    {
        return $this->hasOne(Profiles::class, ['user_id' => 'id']);
    }
}
