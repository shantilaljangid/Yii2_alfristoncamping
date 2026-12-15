<?php

namespace frontend\models;

use Yii;
use yii\base\Model;
use common\models\User;

/**
 * Signup form
 */
class ChangePassword extends Model
{
    public $oldPassword;
    public $password;
    public $verifypassword;
	
	/**
     * @var \common\models\User
     */
    private $_user;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [            
            ['verifypassword', 'required', 'message' => 'Verify password cannot be blank.'],
            ['password', 'required', 'message' => 'Password cannot be blank.'],
            ['password', 'required'],
            ['oldPassword', 'required','message' => 'Old password cannot be blank.'],
            ['password', 'string', 'min' => Yii::$app->params['user.passwordMinLength']],
			['verifypassword', 'compare', 'compareAttribute'=>'password', 'message' => 'Retype Password is incorrect.'], 
			['oldPassword','verifyOldPassword']
			 
        ];
    }
	
	public function verifyOldPassword($attribute, $params) {
        
		$user_id = Yii::$app->user->id;		
		$userModel =  User::findIdentity($user_id);
		if(!$userModel->validatePassword($this->oldPassword))
			$this->addError($attribute, 'Old Password is incorrect. '.$this->oldPassword);
          
    }
	
    /**
     * Signs user up.
     *
     * @return bool whether the creating new account was successful and email was sent
     */
    public function updatepassword()
    {
        if (!$this->validate()) {
            return null;
        }
		
        $user_id = Yii::$app->user->id;		
		$this->_user =  User::findIdentity($user_id);		
		$user = $this->_user;
        $user->setPassword($this->password);        

        return $user->save(false);
    }

    
}
