<?php

namespace frontend\models;

use Yii;
use yii\base\Model;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * ContactForm is the model behind the contact form.
 */
class FrankiesContactForm extends Model
{
    public $name;
    public $email;
    public $subject;
    public $message;
    public $phone;
    public $verifyCode;


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            // name, email, subject and message are required
            [['name', 'email', 'subject', 'phone',  'message'], 'required'],
            // email has to be a valid email address
            ['email', 'email'],
            // verifyCode needs to be entered correctly
            ['verifyCode', 'captcha'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'verifyCode' => 'Verification Code',
        ];
    }

    /**
     * Sends an email to the specified email address using the information collected by this model.
     *
     * @param string $email the target email address
     * @return bool whether the email was sent
     */
    public function sendEmail()
    {
		
		
	        $sent = null;
		 Yii::$app->mailer->compose(
                ['html' => 'frankiesfirewoodcontactus-html'],
                ['name' =>$this->name,
				'email' =>$this->email,
				'phone' =>$this->phone,
				'message' =>$this->message]
            )
		->setFrom([Yii::$app->params['senderEmail'] => Yii::$app->params['senderName']])
		->setReplyTo([$this->email => $this->name])
		//->setTo('kishanbookingfr@yopmail.com')
		->setTo(Yii::$app->params['adminEmail']) //kevin@alfristoncamping.co.uk
		->setSubject($this->subject)
		->send();
        return $sent;
		
		/* try{
		   Yii::$app->mailer->compose()
				->setTo(Yii::$app->params['adminEmail'])
				->setFrom([Yii::$app->params['senderEmail'] => Yii::$app->params['senderName']])
				->setReplyTo([$this->email => $this->name])
				->setSubject('fffACP Contact Us')
				->setTextBody($this->message)
				->send(); 
		}
		catch(Exception $e) {
		  echo 'Message: ' .$e->getMessage();
		}	
		return;	 */
		
    }
}
