<?php

namespace backend\controllers;

use common\models\Bookings;
use yii\db\Expression;
use yii\web\Controller;
use yii\helpers\ArrayHelper;
use Yii;

class BookingsOnGraphController extends Controller
{
    public function actionShow()
    {
        /* @var $totalBookingsPerYear array */
        $totalBookingsPerYear = Bookings::find()
            ->select(['YEAR(visit_date) as year', 'COUNT(*) as total'])
            ->where(['booking_status' => 1])
            ->groupBy('YEAR(visit_date)')
            ->asArray()
            ->all();
			
		
// default chart data array
        $BookingsPerYear = [['Year', 'Booking']];

        foreach ($totalBookingsPerYear as $booking) {
            $BookingsPerYear[] = [(string)$booking['year'], (float)$booking['total']];
        }
		

        /* @var $totalPersonsPerYear array */
        $totalPersonsPerYear = Bookings::find()
            ->select(['YEAR(visit_date) as year', 'SUM(number_of_adults + number_of_under_15 + number_of_under_5) as total'])
            ->where(['booking_status' => 1])
            ->groupBy('YEAR(visit_date)')
            ->asArray()
            ->all();

		 $PersonsPerYear = [['Year', 'Persons']];

        foreach ($totalPersonsPerYear as $persons) {
            $PersonsPerYear[] = [(string)$persons['year'], (float)$persons['total']];
        }
		
		// Changes start by CIS dev

        $todayDate = date('Y-m-d');
        $lastDate = date('Y-m-d', strtotime('-30 days', strtotime($todayDate)));
        $startDate = isset($_POST['startDate']) ? $_POST['startDate']: $lastDate; // default start date
        $endDate = isset($_POST['endDate']) ? $_POST['endDate'] : $todayDate; // default end date
		

        /* @var  $totalDailyGroupsForLast30Days array */
        $totalDailyGroupsForLast30Days = Bookings::find()
            ->select(['DATE(visit_date) as day', 'SUM(number_of_adults + number_of_under_15 + number_of_under_5) as total', 'count(*) as bookingsCount'])
            //->where(['>=', 'visit_date', date('Y-m-d H:i:s',strtotime('-30 days'))])
			->where(['between', 'visit_date', $startDate, $endDate])
            ->groupBy('DATE(visit_date)')
            ->orderBy('DATE(visit_date) DESC')
            ->asArray()
            ->all();
		 $totalDailyGroupsForLast30DaysChartData = [['Day', 'Person', 'Booking']];
		 
		
        // Iterate over each date and check if there's payment data available
        foreach ($totalDailyGroupsForLast30Days as $record) {    
			$total = $record['total'];	
            $totalPerson = $total ? (float)$total : 0;
			
			
			$bookingscount = $record['bookingsCount'];	
            $bookingscount = $bookingscount ? (float)$bookingscount : 0;
			$day = date('d/m', strtotime($record['day']));
			
            $totalDailyGroupsForLast30DaysChartData[] = [$day, $totalPerson, $bookingscount];
        }
		//$totalDailyGroupsForLast30DaysChartData = ['1/2', 0, 0];
		print_r($totalDailyGroupsForLast30DaysChartData);
		
		if(isset($_POST['startDate']) && isset($_POST['endDate'])){
            // echo"<pre>";print_r($barChartData);die;
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return ['barChartData' => $totalDailyGroupsForLast30DaysChartData];
        }
		
		 
        return $this->render('bookings-on-graph', [
            'totalBookingsPerYear' => $BookingsPerYear,
            'totalPersonsPerYear' => $PersonsPerYear,  // pass this variable to the view,
            'barChartData' => $totalDailyGroupsForLast30DaysChartData // pass this variable to the view
        ]);
    }

}