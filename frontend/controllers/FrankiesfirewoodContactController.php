<?php

namespace frontend\controllers;

use Yii;
use yii\base\InvalidArgumentException;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\helpers\Url;
use frontend\models\FrankiesContactForm;

/**
 * Site controller
 */
class FrankiesfirewoodContactController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout', 'signup'],
                'rules' => [
                    [
                        'actions' => ['signup'],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => \yii\web\ErrorAction::class,
            ],
            'captcha' => [
                'class' => \yii\captcha\CaptchaAction::class,
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return mixed
     */
    public function actionIndex()
    {		
		 $model = new FrankiesContactForm();
		 
		  if ($model->load(Yii::$app->request->post()) && $model->validate()) {
			$model->sendEmail();
		
			Yii::$app->session->setFlash('success', 'Thank you! Bethan Has Received Your Query, She normally replies In A Few Hours.');
		  }
        return $this->render('frankies-contact',['model' => $model]);
    }

    /**
     * Logs in a user.
     *
     * @return mixed
     */
    public function actionCreate()
    {	
        $model = new Bookings();		
		$package = Packages::find()->where(['id' => 6])->one();
        if ($this->request->isPost) {
			exit('under process....');
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->render('create', [
					'model' => $model,
				]);
            }
        } 

        return $this->render('create', [
            'model' => $model,
			'package' => $package
        ]);
    }

	public function actionCheckbooking() {
		
		$blockBookingDetails = Yii::$app->db->createCommand('select booking_block_date_from, booking_block_date_to, message FROM block_booking_details')->queryAll();		
        echo json_encode($blockBookingDetails);
		exit;       
    }
    
}
