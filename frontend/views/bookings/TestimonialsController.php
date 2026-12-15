<?php

namespace frontend\controllers;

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
use yii\base\InvalidArgumentException;
use yii\web\BadRequestHttpException;
use yii\filters\AccessControl;

/**
 * PaymentsController implements the CRUD actions for Payments model.
 */
class PaymentsController extends Controller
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

        $paypal = new Paypal();
		$paypal->customConfig(1);
		
		try {
            if ($paypal->notify() && $_POST['payment_status'] == 'Completed') {
                
                $model = new Payments();
                $model->booking_id = $_POST['custom'];
                $model->transaction_number =  $_POST['txn_id'];
                $model->payment_amount =  $_POST['mc_gross'];
                $model->payment_status = $_POST['payment_status'];
                if($model->save()) {
                    
                   $bookingModel =  Bookings::find()->where(['id' => $model->booking_id])->one();
                    $paid = explode(" ", $bookingModel->payment_status);
                    if(strcasecmp($paid[0], "paid") == 0) {
                        $totalPaid = number_format($model->payment_amount + $paid[1], 2);
                    } else {
                        $totalPaid = $model->payment_amount;
                    }
                    $payment_status11 = 'paid '.$totalPaid;
                    $query = "update bookings set payment_status = '".$payment_status11."', booking_status=1 where id =". $_POST['custom'];
					
                 	
					Yii::$app->db->createCommand($query)
					 ->execute();
					$this->sendBookingEmail($bookingModel);
                    $this->sendPaymentEmail($model, $bookingModel);
                }else{
                   Yii::error('Model Error: ' . print_r($model->getErrors()));
                }
            } else {
              Yii::error('invalid ipn');
            }
        } catch (Exception $e) {
           Yii::error($e->getMessage());
        }
		
        return true;;
    }
	
	    
    /**
     * @param $q
     * @param $s
     * @return void
     */
    public function actionConfirm() {

		if (!$_GET) {
            return $this->goHome();
        }
		
        return $this->render('bookingpaymentconfirm', [
            'paypalresponses' => $_GET,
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
