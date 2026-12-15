<?php

namespace backend\controllers;

use common\models\Payments;
use yii\db\Expression;
use yii\web\Controller;
use yii\helpers\ArrayHelper;
use Yii;
use common\models\User;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

class PayController extends Controller
{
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
	}	
    public function actionShow()
    {

        // query to get data by year from database
        $paymentsPerYear = Payments::find()
            ->select(['YEAR(payment_date) as year', new Expression('SUM(payment_amount) as total')])
            ->groupBy('YEAR(payment_date)')
			->orderBy('YEAR(payment_date) ASC')
            ->asArray()
            ->all();

        // default chart data array
        $chartData = [['Year', 'Total Amount']];

        foreach ($paymentsPerYear as $payment) {
            $chartData[] = [(string)$payment['year'], (float)$payment['total']];
        }

        // Changes start by CIS dev

        $todayDate = date('Y-m-d');
        $lastDate = date('Y-m-d', strtotime('-16 days', strtotime($todayDate)));
        $startDate = isset($_POST['startDate']) ? $_POST['startDate']: $lastDate; // default start date
        $endDate = isset($_POST['endDate']) ? $_POST['endDate'] : $todayDate; // default end date
    
		$startDaten = $startDate." 00:00:00.000000";
		$endDaten = $endDate." 23:59:58.999999";
		
        // Query to get data by day between two dates from the database
        $paymentsPerDay = Payments::find()
            ->select([
                'DATE(payment_date) AS date',
                new Expression('SUM(payment_amount) AS total')
            ])
            ->where(['between', 'payment_date', $startDaten, $endDaten])
            ->groupBy('DATE(payment_date)')
            ->asArray()
            ->all();
        $barChartData = [['Day', 'Amount']];
        // Create an array of dates within the specified range
        $dateRange = [];
        $currentDate = strtotime($startDate);
        $endDate = strtotime($endDate);
        
        while ($currentDate <= $endDate) {
            $dateRange[] = date('Y-m-d', $currentDate);
            $currentDate = strtotime('+1 day', $currentDate);
        }
        // Iterate over each date and check if there's payment data available
        foreach ($dateRange as $date) {
            $paymentData = ArrayHelper::getValue(ArrayHelper::index($paymentsPerDay, 'date'), $date);
            $totalAmount = $paymentData ? (float)$paymentData['total'] : 0;
			$date = date('d/m', strtotime($date));
			
            $barChartData[] = [$date, $totalAmount];
        }
        if(isset($_POST['startDate']) && isset($_POST['endDate'])){
            // echo"<pre>";print_r($barChartData);die;
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return ['barChartData' => $barChartData];
        }

        return $this->render('show-payments-on-graph', ['chartData' => $chartData, 'barChartData' => $barChartData]);
    }

}