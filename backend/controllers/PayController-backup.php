<?php

namespace backend\controllers;

use common\models\Payments;
use yii\db\Expression;
use yii\web\Controller;
use yii\helpers\ArrayHelper;
use Yii;

class PayController extends Controller
{
    public function actionShow()
    {

        // query to get data by year from database
        $paymentsPerYear = Payments::find()
            ->select(['YEAR(payment_date) as year', new Expression('SUM(payment_amount) as total')])
            ->groupBy('YEAR(payment_date)')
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
    
        // Query to get data by day between two dates from the database
        $paymentsPerDay = Payments::find()
            ->select([
                'DATE(payment_date) AS date',
                new Expression('SUM(payment_amount) AS total')
            ])
            ->where(['between', 'payment_date', $startDate, $endDate])
            ->groupBy('DATE(payment_date)')
            ->asArray()
            ->all();
        $barChartData = [['Day', 'Total Amount']];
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
            $barChartData[] = [$date, $totalAmount];
        }
        if(isset($_POST['startDate']) && isset($_POST['endDate'])){
            // echo"<pre>";print_r($barChartData);die;
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return ['barChartData' => $barChartData];
        }
        // Changes End by CIS dev

        return $this->render('show-payments-on-graph', ['chartData' => $chartData, 'barChartData' => $barChartData]);
    }

}