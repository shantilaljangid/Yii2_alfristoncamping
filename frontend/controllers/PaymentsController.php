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
use common\models\Order;
use common\models\ProductPayment;
use common\models\User;
use yii\web\Cookie;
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
                        'actions' => ['logout','doproductpayment'],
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
    public function actionDoproductpayment() {

		
		
	  if(isset($_GET['t']) && $_GET['t']!='')
	  {
		  
		$cookies = Yii::$app->response->cookies;
			$cookiedata = array();
			// add a new cookie to the response to be sent
			$cookies->add(new \yii\web\Cookie([
				'name' => 'product',
				'value' => serialize($cookiedata),
				'expire' => time() + (60 * 60 * 24),
				'httpOnly' => false
			]));
		 
		$desc = 'Payment for your Camping Product :- '.base64_decode($_GET['t']);
		  
			$paypal = new Paypal();
			$paypal->customConfig(2);
			$paypal->addField('item_name', $desc);
			$paypal->addField('amount', base64_decode($_GET['s']));
			$paypal->addField('custom', base64_decode($_GET['q']));
			$paypal->submitPaypalPost();
			
		}
	 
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
		
        if($_POST['item_name'])	
		{		
			$item_name = $_POST['item_name'];

			$descarray = explode(':-',$item_name);

			if(trim($descarray[0]) == 'Payment for your Camping Product')
			{
				$paypal->customConfig(2);
				try 
				{
					if ($paypal->notify() && $_POST['payment_status'] == 'Completed') 
					{
						
						$customArray = explode(',', $_POST['custom']);
						$customArraySize = count($customArray);
						for($i=0; $i < $customArraySize-1; $i++) {
							$model = new Order;
							$model->product_id = $customArray[$i];
							$model->product_id = 0;
							$model->user_id = $customArray[$customArraySize-1];
							if($model->save()){
								/* if($customArraySize  == 1) {
									$orderId = $model->id;
								}else if($i == 0 && $customArray > 1) {
									$orderId = $model->id;
								} else{
									$orderId = $orderId . ", ". $model->id;
								} */
								$orderId = $model->id;
								break;
							}
						}
						if(!empty($orderId)){
							
							$cart_item_data = explode('::',$descarray[1]);
							$item_array = array();
							foreach($cart_item_data as $item)
							{
								$item_array[] = explode(':',$item);
								
							}
							
							foreach($item_array as $itemdata)
							{
								
								$order_id = $orderId;
								$pid = $itemdata[0];
								$ptitle = $itemdata[1];
								$pqty = $itemdata[2];
								$pprice = $itemdata[3];
								$prowtotal = $pqty*$pprice;
								$query = "INSERT INTO  order_items 
											(order_id, product_id, product_title, ordered_qty, item_price, row_total)
											VALUES ($order_id, $pid, '".$ptitle."', $pqty, $pprice, $prowtotal )";

								Yii::$app->db->createCommand($query)->execute();
													 
							}
			
			
							$productPaymentModel = new ProductPayment;
							$productPaymentModel->order_id = $orderId;
							$productPaymentModel->transaction_number =  $_POST['txn_id'];
							$productPaymentModel->payment_amount =  $_POST['mc_gross'];
							$productPaymentModel->payment_status = $_POST['payment_status'];
							if($productPaymentModel->save()) {
								$customorder = explode(',', $orderId);
								$customorderSize = count($customorder);
								for($j=0; $j<$customorderSize; $j++) {
									$query = "update orders set payment_id = '".$productPaymentModel->id."' where id =". $customorder[$j];
									Yii::$app->db->createCommand($query)
									 ->execute();
								}
							   $this->sendProductPaymentEmail($model->user_id,$descarray[1],$orderId);
							}else{
								Yii::log('Model Error: ' . print_r($productPaymentModel->getErrors()));
							}
						}
						
					}
					else 
					{
						  Yii::error('invalid ipn');
					}
				} catch (Exception $e) {
				   Yii::error($e->getMessage());
				}	
				
			}	  
			else
			{  // get payment for booking
		
				$paypal->customConfig(1);
		
				try {
					// if ($paypal->notify() && $_POST['payment_status'] == 'Completed') {
						
					// 	$txn_id = $_POST['txn_id'];
					// 	$paymentmdl =  Payments::find()->where(['transaction_number' => $txn_id])->All();						
					// 	if(count($paymentmdl)==0)
					// 	{
							
					// 		$model = new Payments();
					// 		$model->booking_id = $_POST['custom'];
					// 		$model->transaction_number =  $_POST['txn_id'];
					// 		$model->payment_amount =  $_POST['mc_gross'];
					// 		$model->payment_status = $_POST['payment_status'];
					// 		if($model->save()) {
								
					// 		   $bookingModel =  Bookings::find()->where(['id' => $model->booking_id])->one();
					// 			$paid = explode(" ", $bookingModel->payment_status);
					// 			if(strcasecmp($paid[0], "paid") == 0) {
					// 				$totalPaid = number_format($model->payment_amount + $paid[1], 2);
					// 			} else {
					// 				$totalPaid = $model->payment_amount;
					// 			}
								
					// 			//$totalPaid = $_POST['mc_gross'];
					// 			$payment_status11 = 'paid '.$totalPaid;
					// 			$query = "update bookings set payment_status = '".$payment_status11."', booking_status=1 where id =". $_POST['custom'];
								
								
					// 			Yii::$app->db->createCommand($query)
					// 			 ->execute();
					// 			$this->sendBookingEmail($bookingModel);
					// 			$this->sendPaymentEmail($model, $bookingModel);
					// 		}else{
					// 		   Yii::error('Model Error: ' . print_r($model->getErrors()));
					// 		}
						
					// 	}	
					// } 
					if ($paypal->notify() && $_POST['payment_status'] == 'Completed') {
						$txn_id = $_POST['txn_id'];
						$bookingId = (int) $_POST['custom']; // Cast to int — prevents injection & trims garbage
						// Duplicate IPN guard with locking
						$paymentmdl = Payments::find()->where(['transaction_number' => $txn_id])->one();
						if ($paymentmdl !== null) {
							Yii::warning("Duplicate IPN ignored for txn: $txn_id");
							return true;
						}

						$model = new Payments();
						$model->booking_id = $bookingId;
						$model->transaction_number = $txn_id;
						$model->payment_amount = $_POST['mc_gross'];
						$model->payment_status = $_POST['payment_status'];

						if (!$model->save()) {
							Yii::error('Payment save failed: ' . print_r($model->getErrors(), true));
							return true;
						}

						$bookingModel = Bookings::findOne($bookingId);
						if ($bookingModel === null) {
							Yii::error("Booking not found for ID: $bookingId");
							return true;
						}

						// Calculate total paid
						$paid = explode(" ", $bookingModel->payment_status);
						$totalPaid = (strcasecmp($paid[0], "paid") == 0)
							? number_format($model->payment_amount + $paid[1], 2)
							: $model->payment_amount;

						// Use ActiveRecord instead of raw SQL — errors are catchable
						$bookingModel->payment_status = 'paid ' . $totalPaid;
						$bookingModel->booking_status = 1;

						if (!$bookingModel->save()) {
							Yii::error('Booking update failed: ' . print_r($bookingModel->getErrors(), true));
							return true;
						}

						$this->sendBookingEmail($bookingModel);
						$this->sendPaymentEmail($model, $bookingModel);
					}
					else {
					  Yii::error('invalid ipn');
					}
				} catch (Exception $e) {
				   Yii::error($e->getMessage());
				}
			} 	
		}  
		
        return true;;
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
		
		
	public function sendProductPaymentEmail($userid, $product_title,$orderid) {      
      
		$userModel =  User::find()->where(['id' => $userid])->one();	  
		$email = $userModel->email;
		$username = ucfirst($userModel->firstname).' '.ucfirst($userModel->lastname);
		$package = Packages::find()->all();	   
	    $sent = null;
		Yii::$app->mailer->compose(
                ['html' => 'productorder-html'],
                ['username' => $username,
				'product_title' => $product_title
				]
            )
		->setFrom(Yii::$app->params['adminEmail'])
		->setTo($email)
		->setSubject('Order Confirmation ACPOR-'.$orderid)
		->send();
        return true;		
       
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