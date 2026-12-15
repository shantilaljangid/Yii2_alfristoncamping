<?php

namespace backend\controllers;

use common\models\Bookings;
use common\models\BookingsSearch;
use common\models\Booking_Prices;
use common\models\Payments;
use common\models\User;
use common\models\ExcelForm;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

/**
 * BookingsController implements the CRUD actions for Bookings model.
 */
class BookingsController extends Controller
{
    /**
     * @inheritDoc
     */
	 
	 
	 public function behaviors()
    {
		
		 return [
            'access' => [
                'class' => AccessControl::class,              
                'rules' => [
                    [  
                       // 'actions' => ['bookings-verified','view','send-confirmation-email','create', 'update', 'delete', 'refund-booking', 'update-is-seen', 'bookings-unverified', 'move-to-verified','send-invoice', 'update-editable'],
                        'allow' => true,
                        'roles' => ['@'],
						'matchCallback' => function ($rule, $action) {
						    if(User::isUserAdmin(Yii::$app->user->identity->username))
							   return true;
						   else
							   return $this->redirect(Yii::$app->params['siteUrl']);
					   }
                    ],
                   
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['post'],
                ],
            ],
        ];
		
     /*    return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        ); */
    }

    public function actionIndex()
    {
        $searchModel = new BookingsSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
   


    /**
     * Displays a single Bookings model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Bookings model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Bookings();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        } else {
            $model->loadDefaultValues();
            $model->is_d_of_e = null;  // add this line
            $model->is_adult = null;
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }
    /**
     * Updates an existing Bookings model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Bookings model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
		
		//$bookingPaymentsModel = Payments::find()->where(['booking_id' => $id])->delete();
		
		//payments  
		$post = Yii::$app->db->createCommand('DELETE FROM payments WHERE booking_id='.$id)->queryOne();
		   
			

        return $this->redirect(['bookings-verified']);
    }

    /**
     * Finds the Bookings model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Bookings the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Bookings::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
    public function actionBookingsVerified()
    {
        $model = new ExcelForm();  // Create an instance of ExcelForm

        $searchModel = new BookingsSearch();
        $dataProvider = $searchModel->searchVerified(Yii::$app->request->queryParams);

        return $this->render('bookings-verified', [
            'model' => $model,  // Pass ExcelForm model view
            'searchModel' => $searchModel,  // Pass the search model to view
            'dataProvider' => $dataProvider,  // Pass the data provider to view
        ]);
    }
	 public function actionRefundBooking($id)
    {
        $model = $this->findModel($id);
		if($id)
		{
			$model->booking_status = 2;
	
			$model->save();
			
			$bookingPaymentsModel = Payments::find()->where(['booking_id' => $id])->one();
			if($bookingPaymentsModel)
			{
				$bookingPaymentsModel->payment_status = 'Refunded';
				$bookingPaymentsModel->save();
			}	
			Yii::$app->session->setFlash('flashMsg', 'Booking has been updated as refunded Id#'.$model->id);	
            return $this->redirect(['bookings-verified']);
			
		}	
      
    }
    public function actionUpdateIsSeen($id)
    {
        $model = $this->findModel($id);
        $newVal = Yii::$app->request->post('is_seen');
        if (isset($newVal)) {
            $model->is_seen = $newVal;
            if($model->save()) {
                // Instead of redirecting
                Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

                return ['success' => true, 'is_seen' => $model->is_seen];
            }
        }

        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        return ['success' => false, 'message' => 'No is_seen value provided'];
    }
    public function actionBookingsUnverified()
    {
        $model = new ExcelForm();  // Create an instance of ExcelForm

        $searchModel = new BookingsSearch();
        $dataProvider = $searchModel->searchUnverified(Yii::$app->request->queryParams);

        return $this->render('bookings-unverified', [
            'model' => $model,
            'searchModel' => $searchModel,  // Pass the search model to view
            'dataProvider' => $dataProvider,  // Pass the data provider to view
        ]);
    }
	
	
	public function actionMoveToVerified($id) {
		
		
		$model = $this->findModel($id);
		
		if ($id) {
            $model->booking_status = 1;
	
			$model->save();
			
			Yii::$app->session->setFlash('flashMsg', 'Booking has been moved to verified Id#'.$model->id);	
            return $this->redirect(['bookings-verified']);
       }
	   
       
    }
	
	public function actionSendConfirmationEmail($id) {
		
		$model = $this->findModel($id);
		
		if (isset($_POST['Bookings'])) {
            $model->note = $_POST['Bookings']['note'];
            $this->sendBookingEmail($model);		
			Yii::$app->session->setFlash('flashMsg', 'Confirmation email has been sent successfully to '.$model->booking_person_email);	
            return $this->redirect(['bookings-verified']);
       }
	   return $this->render('send_confirmation', [
            'model' => $model,
        ]);
       
    }
	
	public function sendBookingEmail($model) {
        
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
        return $sent;
    }
	
	public function actionSendInvoice($id) {
		
		$model = $this->findModel($id);
		
		$booking_price_id = $model->booking_price_id;
		$bookingPriceModel = booking_prices::find()->where(['id' => $booking_price_id]) ->one();
   
		$totalDay = (strtotime($model->return_date) - strtotime($model->visit_date)) / (60 * 60 * 24);
		
		if (isset($_POST['Bookings'])) {
            //$model->attributes = $_POST['Bookings'];
			if(isset($_POST['Bookings']['payment_status']))
				$deposit = $_POST['Bookings']['payment_status'];
			else
				$deposit = '';
			
			$model->invoiced_sent = 1;	
			$model->save();
			$model->depositbooking = $deposit;
            $model->total = $_POST['Bookings']['total'];
            $model->note = $_POST['Bookings']['note'];
			
			$modeltotal = explode('=', $model->total);
			$modeltotal = $modeltotal[1];
			
			$payment_status = "pending $modeltotal";
			
			/* Yii::$app->db->createCommand()
             ->update('bookings', ['payment_status' => $payment_status], 'id = '.$id)
             ->execute(); */
			 
          
			$this->sendInvoiceEmail($model);
			Yii::$app->session->setFlash('flashMsg', 'Invoice email has been sent successfully to '.$model->booking_person_email);		
            return $this->redirect(['bookings-verified']);
       }
	   
         return $this->render('send_invoice', array(
            'totalDay' => $totalDay,
            'model' => $model,
			'bookingPriceModel' => $bookingPriceModel
        ));
		
       
    }
	
	 public function sendInvoiceEmail($model) {

        $sent = null;
		Yii::$app->mailer->compose(
                ['html' => 'invoice-html'],
                ['model' => $model]
            )
		->setFrom(Yii::$app->params['adminEmail'])
		->setTo($model->booking_person_email)
		->setSubject('ACP Invoice of Booking- #ACPBK-' . $model->id)
		->send();
        return $sent;		
		
    }
    public function actionUpdateEditable()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $model = $this->findModel(Yii::$app->request->post('id'));
        $newVal = Yii::$app->request->post('value');
        $field = Yii::$app->request->post('field');

        if($field && $newVal) {
            if ($field == 'fire_pits' || $field == 'logs'){
                $model->$field = $newVal;
                if($model->save()){
                    return ["done"];
                } else {
                    return ["fail", 'errors' => $model->getErrors()];
                }
            }
        } else {
            return ["fail", 'message' => 'No proper data value or field provided'];
        }
    }

}
