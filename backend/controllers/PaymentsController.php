<?php

namespace backend\controllers;

use common\models\Payments;
use common\models\PaymentsSearch;
use common\module\components\Paypal;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use common\models\Bookings;
use yii\base\ErrorException;
use common\models\Packages;
use yii;
use yii\filters\AccessControl;
use common\models\User;
/**
 * PaymentsController implements the CRUD actions for Payments model.
 */
class PaymentsController extends Controller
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
                       // 'actions' => ['payments','index','view','create','update','delete'],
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
    }

    /**
     * Lists all Payments models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new PaymentsSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Payments model.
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
     * Creates a new Payments model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Payments();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Payments model.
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
     * Deletes an existing Payments model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Payments model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Payments the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Payments::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
    
    /**
     * @param $q
     * @param $s
     * @return void
     */
    public function actionDopayment($q, $s) {

        $desc = 'Payment for your booking ACPBK-'.base64_decode($_GET['q']);
        $paypal = new Paypal();
        $paypal->customConfig(1);
        $paypal->addField('item_name', $desc);
        $paypal->addField('amount', base64_decode($_GET['s']));
        $paypal->addField('custom', base64_decode($_GET['q']));
        $paypal->submitPaypalPost();
    }
	
	 public function actionNotify() {


/* 

				$model = new Payments();
               // $model->booking_id = $_POST['custom'];
                $model->booking_id = '33697';
                //$model->transaction_number =  $_POST['txn_id'];
                $model->transaction_number =  '7GP60981MN300903U';
               // $model->payment_amount =  $_POST['mc_gross'];
                $model->payment_amount =  '316.80';
               // $model->payment_status = $_POST['payment_status'];
                $model->payment_status = 'Completed';
                if($model->save()) {
                    
                   // $bookingModel = Booking::model()->findByPk($model->booking_id);
					$bookingModel =  Bookings::find()->where(['id' => $model->booking_id])->one();
                    $paid = explode(" ", $bookingModel->payment_status);
                    if(strcasecmp($paid[0], "paid") == 0) {
                        $totalPaid = number_format($model->payment_amount + $paid[1], 2);
                    } else {
                        $totalPaid = $model->payment_amount;
                    }
                    $payment_status11 = 'paid '.$totalPaid;
                    $query = "update bookings set payment_status = '".$payment_status11."', booking_status=1 where id =33697";
					
                  //  Yii::app()->db->createCommand($query)->execute();
					
					// Yii::$app->db->createCommand($query)
					// ->execute();
			 
			 
                   // $this->sendPaymentEmail($model, $bookingModel);
                }
				 $this->sendPaymentEmail($model, $bookingModel);
				exit('test'); */
        $paypal = new Paypal();
		$paypal->customConfig(1);
		// Yii::warning('Model Error: kishangood');
		// Yii::error("Division by zero.");
		//it('sss');
		Yii::error('inpncallbypaypal ----');
		//Yii::error('ipncall: ' . print_r($_POST));
		 try {
            if ($paypal->notify() && $_POST['payment_status'] == 'Completed') {
                
                $model = new Payments();
                $model->booking_id = $_POST['custom'];
                $model->transaction_number =  $_POST['txn_id'];
                $model->payment_amount =  $_POST['mc_gross'];
                $model->payment_status = $_POST['payment_status'];
                if($model->save()) {
                    
                   // $bookingModel = Booking::model()->findByPk($model->booking_id);
					$bookingModel =  Bookings::find()->where(['id' => $model->booking_id])->one();
                    $paid = explode(" ", $bookingModel->payment_status);
                    if(strcasecmp($paid[0], "paid") == 0) {
                        $totalPaid = number_format($model->payment_amount + $paid[1], 2);
                    } else {
                        $totalPaid = $model->payment_amount;
                    }
                    $payment_status11 = 'paid '.$totalPaid;
                    $query = "update bookings set payment_status = '".$payment_status11."', booking_status=1 where id =". $_POST['custom'];
					
                  //  Yii::app()->db->createCommand($query)->execute();
					
					 Yii::$app->db->createCommand($query)
					 ->execute();
			 
			 
                    $this->sendPaymentEmail($model, $bookingModel);
                }else{
                   // Yii::log('Model Error: ' . print_r($model->getErrors()));
					Yii::error('Model Error: ' . print_r($model->getErrors()));
                }
            } else {
               // Yii::log('invalid ipn', CLogger::LEVEL_ERROR, $logCat);
				Yii::error('invalid ipn');
            }
        } catch (Exception $e) {
            //Yii::log($e->getMessage(), CLogger::LEVEL_ERROR, $logCat);
			Yii::error($e->getMessage());
        }
		
        return true;;
    }
	
	public function sendPaymentEmail($paymentModel, $model) {
       
      
		 
       $package = Packages::find()->all();
	   
	    $sent = null;
		Yii::$app->mailer->compose(
                ['html' => 'paypalpayment-html'],
                ['model' => $model,
				'paymentModel' => $paymentModel,
				'package'=>$package
				]
            )
		->setFrom(Yii::$app->params['adminEmail'])
		->setTo($model->booking_person_email)
		->setSubject('Payment Received - #ACPBK-'.$model->id)
		->send();
        return true;
		
       
    }
    
	
}
