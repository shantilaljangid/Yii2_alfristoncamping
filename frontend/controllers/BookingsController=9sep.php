<?php

namespace frontend\controllers;

use frontend\models\ResendVerificationEmailForm;
use frontend\models\VerifyEmailForm;
use Yii;
use yii\base\InvalidArgumentException;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\helpers\Url;
use common\models\LoginForm;
use frontend\models\PasswordResetRequestForm;
use frontend\models\ResetPasswordForm;
use frontend\models\SignupForm;
use frontend\models\ContactForm;
use common\models\WebsiteContents;
use common\models\ContactUs;
use common\models\Booking_Prices;
use common\models\Bookings;
use common\models\Packages;
use common\models\BlockBookingDetail;
use common\models\Newsletter;
use common\models\User;
use common\models\Order;
use yii\data\Pagination;
/**
 * Site controller
 */
class BookingsController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout', 'signup','changepassword','userinformation','userbookings','userorders','update','sendbookingemail'],
                'rules' => [
                    [
                        'actions' => ['signup'],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                    [
                        'actions' => ['logout','userbookings','changepassword','userinformation','userorders','update','sendbookingemail'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ]
            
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
	
	 public function actionUserinformation()
    {
		
        if (Yii::$app->user->isGuest) {
            return $this->goHome();
        }
		$user_id = Yii::$app->user->id;
		$userModel =  User::findIdentity($user_id);
		 return $this->render('userinformation', [
            'userModel' => $userModel,
        ]);
    }
	
	 public function actionUserbookings()
    {
		
        if (Yii::$app->user->isGuest) {
            return $this->goHome();
        }

		$user_id = Yii::$app->user->id;		
		$userModel =  User::findIdentity($user_id);
		$useremail = $userModel->email;
		
		 $todaydate = date('Y-m-d');
		// if(isset($_REQUEST['type']))
		// {	
		// 	if($_REQUEST['type']=='old')
		// 	{	
		// 		$bookingModel =  Bookings::find()->with(array('bookingPrices','bookingPayment'))->where([	'booking_person_email' => $useremail])
		// 		->andWhere(['<', 'return_date', $todaydate])
		// 		->orderBy('id desc')->All();
		// 	}
		// 	if($_REQUEST['type']=='new')
		// 	{
		// 		$bookingModel =  Bookings::find()->with(array('bookingPrices','bookingPayment'))->where([	'booking_person_email' => $useremail])
		// 		->andWhere(['>=', 'return_date', $todaydate])
		// 		->orderBy('id desc')->All();
		// 	}
		// 	if($_REQUEST['type']=='all')
		// 	{
		// 		$bookingModel =  Bookings::find()->with(array('bookingPrices','bookingPayment'))->where([	'booking_person_email' => $useremail])			
		// 		->orderBy('id desc')->All();
		// 	}
		// 	if($_REQUEST['type']=='verified')
		// 	{
		// 		$bookingModel =  Bookings::find()->with(array('bookingPrices','bookingPayment'))->where([	'booking_person_email' => $useremail])		
		// 		->andWhere(['booking_status' => 1])				
		// 		->orderBy('id desc')->All();
		// 	}
		// 	if($_REQUEST['type']=='unverified')
		// 	{
		// 		$bookingModel =  Bookings::find()->with(array('bookingPrices','bookingPayment'))->where([	'booking_person_email' => $useremail])
		// 		->andWhere(['booking_status' => 0])					
		// 		->orderBy('id desc')->All();
		// 	}
			
			
		// }
		// else 
		// {
		// 	$bookingModel =  Bookings::find()->with(array('bookingPrices','bookingPayment'))->where([	'booking_person_email' => $useremail])	
		// 	->andWhere(['>=', 'return_date', $todaydate])	
		// 	->orderBy('id desc')->All();
		// }
		$bookingModel =  Bookings::find()->with(array('bookingPrices','bookingPayment'))->where(['booking_person_email' => $useremail])		
				->andWhere(['booking_status' => 1])				
				->orderBy('id desc')->All();

		return $this->render('userbooking', [
            'bookingModel' => $bookingModel,
            'userModel' => $userModel,
        ]);
    }
	 public function actionUserorders()
    {
		
        if (Yii::$app->user->isGuest) {
            return $this->goHome();
        }

		$user_id = Yii::$app->user->id;
		$userModel =  User::findIdentity($user_id);
		$OrderModel = array();
		
		$query  =  Order::find()->with(array('productPayment'))->where(['user_id' => $user_id])->orderBy('id desc');
		
		$count = $query->count();
		
		// create a pagination object with the total count
		$pagination = new Pagination(['totalCount' => $count,'defaultPageSize'=>20]);
		
		$OrderModel = $query->offset($pagination->offset)
					->limit($pagination->limit)
					->all();
	
		//$OrderModel =  Order::find()->with(array('productPayment'))->where(['user_id' => $user_id])->orderBy('id desc')->limit(5)->offset(2)->All();
		
		 return $this->render('userorder', [
            'OrderModel' => $OrderModel,
			'userModel' => $userModel,
			'pagination' => $pagination
        ]);
    }
	
	

    /**
     * Displays homepage.
     *
     * @return mixed
     */
    public function actionIndex()
    {		
        return $this->render('index');
    }
	
	public function actionAfterbooking($id) {
     
       
		$bookingModel =  Bookings::find()->where(['id' => $id])->one();
		
        $package = Packages::find()->where(['package_name' => 'DEPOSIT AMOUNT'])->one();
     
        if($bookingModel['booking_status'] == 0 ) {         
		   $advDepositResult='';
           return $this->render('afterBooking', array("model"=>$bookingModel, "package"=>$package));
        } else {
			$model = new Bookings();
			$package = Packages::find()->where(['id' => 6])->one();			
			Yii::$app->session->setFlash('success', 'Thank you! We have sent a conformation email. (you might need to check your SPAM folders).');
			
			$this->redirect(array('bookings/create'));
			 
        }
    }

	 /**
     * Logs in a user.
     *
     * @return mixed
     */
    public function actionUpdate($id)
    {	
		 $bookingModel =  Bookings::find()->where(['id' => $id])->one();
		 
		  if ($this->request->isPost) {
				
			  if($bookingModel->load($this->request->post()) && $bookingModel->save())
			  {
				 
				  Yii::$app->session->setFlash('success', 'Your booking has been updated successfully.');
				  $this->sendNoteEmail($bookingModel);
				  
				  $user_id = Yii::$app->user->id;
					$userModel =  User::findIdentity($user_id);
					$useremail = $userModel->email;
					
					
					$bookingModel =  Bookings::find()->with(array('bookingPrices','bookingPayment'))->where(['booking_person_email' => $useremail])->orderBy('id desc')->All();
					
					return $this->render('userbooking', [
						'bookingModel' => $bookingModel,
						'userModel' => $userModel,
					]);	
			
			  }  
			  
		  }  
       return $this->render('update', [
            'model' => $bookingModel,

        ]);
		
	} 
	
	
	public function sendNoteEmail($model) {
        
        if (!isset($model->booking_person_email)) {
            throw new CException(UserModule::t('Email is not sent when trying to send Registration Email'));
        }
        $sent = null;
			
		Yii::$app->mailer->compose(
                ['html' => 'bookingnote-html'],
                ['model' => $model]
            )
		->setFrom(Yii::$app->params['adminEmail'])
		->setTo(Yii::$app->params['adminEmail'])
		//->setTo('kishanlal.laxhar@dotsquares.com')
		->setSubject('ACP Booking Notes Update - #ACPBK-' . $model->id)
		->send();
        return $sent;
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
		
		$bookingperday = Packages::find()->where(['id' => 9])->one();
		$totalBooking = $bookingperday->package_price;
		

       // $totalBooking= Yii::$app->params['bookingCountNo'];
		$sql = "SELECT COUNT(id) FROM bookings WHERE NOW() BETWEEN visit_date AND return_date";
		$bookingCount = Yii::$app->db->createCommand($sql)->queryScalar();

		if ($bookingCount > $totalBooking) {
			Yii::$app->session->setFlash('success', 'We are fully booked on the date you have selected. To book, please choose an alternative date.');
			$hideCreateBookingButton = true;
		}else{
			$hideCreateBookingButton = false;
		}


        if ($this->request->isPost) {
		
            if ($model->load($this->request->post()) && $model->save()) {
				
				
				$NewsletterModel =  Newsletter::find()->where(['email' => $model->booking_person_email])->one();
				if(!$NewsletterModel)
				{	
					$newsletter = new Newsletter();
					$newsletter->email = $model->booking_person_email;
					$newsletter->name = $model->booking_person_first_name." ". $model->booking_person_last_name;
					$newsletter->save();
				}
				
				$this->redirect(array('bookings/afterbooking', 'id' => $model->id));				
             
            }
        } 
		
		$user = [];
		 if (!Yii::$app->user->isGuest) {
			$user_id = Yii::$app->user->id;
			$user =  User::findIdentity($user_id);
        }

		return $this->render('create', [
            'model' => $model,
            'user' => $user,
			'package' => $package,
			'hideCreateBookingButton' => $hideCreateBookingButton


        ]);
    }


	public function actionSendbookingemail($id) {
         $model =  Bookings::find()->where(['id' => $id])->one();	
        if (!isset($model->booking_person_email)) {
            throw new CException(UserModule::t('Email is not sent when trying to send Registration Email'));
        }
        $sent = null;
		
		Yii::$app->mailer->compose(
                ['html' => 'booking-html'],
                ['model' => $model]
            )
		->setFrom(Yii::$app->params['adminEmail'])
		->setTo($model->booking_person_email)
		->setSubject('ACP Booking Confirmation - #ACPBK-' . $model->id)
		->send();
        
		$this->redirect(array('bookings/userbookings'));		
		
		
    }
	
	public function actionCheckbooking() {
		
		$blockBookingDetails = Yii::$app->db->createCommand('select booking_block_date_from, booking_block_date_to, message FROM block_booking_details')->queryAll();		
        echo json_encode($blockBookingDetails);
		exit;       
    }	
    
}