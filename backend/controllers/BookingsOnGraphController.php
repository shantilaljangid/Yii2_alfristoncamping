<?php

namespace backend\controllers;

use common\models\Bookings;
use yii\db\Expression;
use yii\web\Controller;
use yii\helpers\ArrayHelper;
use Yii;
use common\models\User;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

class BookingsOnGraphController extends Controller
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
        /* @var $totalBookingsPerYear array */
        $totalBookingsPerYear = Bookings::find()
            ->select(['YEAR(visit_date) as year', 'COUNT(*) as total'])
            ->where(['booking_status' => 1])
            ->groupBy('YEAR(visit_date)')
			->orderBy('YEAR(visit_date) ASC')
            ->asArray()
            ->all();
			
		
// default chart data array
        $BookingsPerYear = [['Year', 'Booking']];

        foreach ($totalBookingsPerYear as $booking) {
            $BookingsPerYear[] = [
                (string)$booking['year'], 
                (float)$booking['total']
            ];
        }
        

        /* @var $totalPersonsPerYear array */
        $totalPersonsPerYear = Bookings::find()
            ->select([
                'YEAR(visit_date) as year',
                'SUM(number_of_adults) as adults',
                'SUM(number_of_under_15) as under_15',
                'SUM(number_of_under_5) as under_5',
                'SUM(number_of_adults + number_of_under_15 + number_of_under_5) as total'
            ])
            ->where(['booking_status' => 1])
            ->groupBy('YEAR(visit_date)')
			->orderBy('YEAR(visit_date) ASC')
            ->asArray()
            ->all();

        $PersonsPerYear = [['Year', 'Total']];

        foreach ($totalPersonsPerYear as $persons) {
			
			$totalPerson = (int)$persons['adults'] + (int)$persons['under_15'] + (int)$persons['under_5'];
			
            $PersonsPerYear[] = [
                (string)$persons['year'],
                //(float)$persons['adults'],
                //(float)$persons['under_15'],
                //(float)$persons['under_5'],
				$totalPerson
                //(float)$persons['total']
            ];
        }

       // Yii::debug($PersonsPerYear);

        $todayDate = date('Y-m-d');
        $next20Days = date('Y-m-d', strtotime('+20 days', strtotime($todayDate)));

        $startDate = isset($_POST['startDate']) ? $_POST['startDate'] : $todayDate; // default start date
        $endDate = isset($_POST['endDate']) ? $_POST['endDate'] : $next20Days; // default end date

        /* @var  $totalDailyGroupsForLast30Days array */
        $totalDailyGroupsForLast30Days = Bookings::find()
            ->select(['DATE(visit_date) as day', 'SUM(`number_of_adults`) as totalAdults', 'SUM(`number_of_under_15`) as totalUnder15', 'SUM(`number_of_under_5`) as totalUnder5', 'count(*) as bookingsCount'])
            ->where(['between', 'visit_date', $startDate, $endDate])
            ->andwhere(['booking_status' => 1])
            ->groupBy('DATE(visit_date)')
            ->orderBy('DATE(visit_date) ASC')
            ->asArray()
            ->all();
        $totalDailyGroupsForLast30DaysChartData = [['Day','BOOKING','PERSON']];
		 
		    
        // Iterate over each date and check if there's payment data available
        foreach ($totalDailyGroupsForLast30Days as $record) {    
			//$total = $record['total'];	
           // $totalPerson = $total ? (int)$total : 0;			
			$bookingscount = $record['bookingsCount'];	
            $bookingscount = $bookingscount ? (int)$bookingscount : 0;
			
			$totalPerson = (int)$record['totalAdults'] + (int)$record['totalUnder15'] + (int)$record['totalUnder5'];
			
			$day = date('d/m', strtotime($record['day']));
            $totalDailyGroupsForLast30DaysChartData[] = [$day,$bookingscount,$totalPerson];
        }
		
		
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