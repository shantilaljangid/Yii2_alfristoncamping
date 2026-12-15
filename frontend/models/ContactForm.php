<?php

namespace frontend\models;

use Yii;
use yii\base\Model;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
// use himiklab\yii2\recaptcha\ReCaptchaValidator2;


/**
 * ContactForm is the model behind the contact form.
 */
class ContactForm extends Model
{
    public $name;
    public $email;
    public $subject;
    public $message;
    public $verifyCode;
    //  public $recaptcha_token;


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            // name, email, subject and body are required
            [['name', 'email',  'message'], 'required'],			
            // email has to be a valid email address
            ['email', 'email'],
            // ['message', 'string', 'max' => 500],
			['message', 'required', 'message' => 'Message cannot be blank.'],
            [
                'message',
                'match',
                'pattern' => '/(?:https?:\/\/|www\.)/i',
                'not' => true,
                'message' => 'Links are not allowed in message.',
            ],
            // verifyCode needs to be entered correctly
            ['verifyCode', 'captcha'],

            // ['recaptcha_token', 'required', 'message' => 'Please complete the reCAPTCHA.'],
            // ['recaptcha_token', 'validateRecaptcha'],
        ];
    }


    public function validateRecaptcha($attribute)
    {
        $token = $this->$attribute;
        if (empty($token)) {
            $this->addError($attribute, 'Please complete the reCAPTCHA.');
            return;
        }

        $secretKey = Yii::$app->params['reCaptcha']['secretKey'];

        $ch = curl_init('https://www.google.com/recaptcha/api/siteverify');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_TIMEOUT        => 10,
            CURLOPT_POSTFIELDS     => http_build_query([
                'secret'   => $secretKey,
                'response' => $token,
                'remoteip' => Yii::$app->request->userIP,
            ]),
        ]);
        $result = curl_exec($ch);
        $curlError = curl_error($ch);
        curl_close($ch);

        $data = json_decode($result, true);

        if (empty($data['success'])) {
            $this->addError($attribute, 'reCAPTCHA verification failed. Please try again.');
        }
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'verifyCode' => 'Verification Code',
        ];
        // return [
        //     'name'            => 'Name',
        //     'email'           => 'Email',
        //     'message'         => 'Message',
        //     'recaptcha_token' => 'reCAPTCHA',
        // ];
    }

    /**
     * Sends an email to the specified email address using the information collected by this model.
     *
     * @param string $email the target email address
     * @return bool whether the email was sent
     */
    public function sendEmail($name,$email,$body)
    {
		
		        $sent = null;
		return Yii::$app->mailer->compose(
                ['html' => 'contactus-html'],
                ['name' =>$name,
				'email' =>$email,
				'message' =>$body]
            )
		->setFrom(Yii::$app->params['adminEmail'])
		->setTo(Yii::$app->params['adminEmail'])
		->setSubject('ACP Contact Us')
		->send();
        return $sent;
	
	
       /*  return Yii::$app->mailer->compose()
            ->setTo($email)
            ->setFrom([Yii::$app->params['senderEmail'] => Yii::$app->params['senderName']])
            ->setReplyTo([$this->email => $this->name])
            ->setSubject('ACP Contact Us')
            ->setTextBody($this->body)
            ->send(); */
    }
}
