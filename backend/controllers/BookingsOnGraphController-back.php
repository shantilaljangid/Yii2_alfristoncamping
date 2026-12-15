<?php

namespace backend\controllers;

use common\models\Bookings;

use yii\web\Controller;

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

        /* @var $totalPersonsPerYear array */
        $totalPersonsPerYear = Bookings::find()
            ->select(['YEAR(visit_date) as year', 'SUM(number_of_adults + number_of_under_15 + number_of_under_5) as total'])
            ->where(['booking_status' => 1])
            ->groupBy('YEAR(visit_date)')
            ->asArray()
            ->all();



        /* @var  $totalDailyGroupsForLast30Days array */
        $totalDailyGroupsForLast30Days = Bookings::find()
            ->select(['DATE(visit_date) as day', 'SUM(number_of_adults + number_of_under_15 + number_of_under_5) as total'])
            ->where(['>=', 'visit_date', date('Y-m-d H:i:s',strtotime('-30 days'))])
            ->groupBy('DATE(visit_date)')
            ->orderBy('DATE(visit_date) DESC')
            ->asArray()
            ->all();

        return $this->render('bookings-on-graph', [
            'totalBookingsPerYear' => $totalBookingsPerYear,
            'totalPersonsPerYear' => $totalPersonsPerYear,  // pass this variable to the view,
            'totalDailyGroupsForLast30Days' => $totalDailyGroupsForLast30Days // pass this variable to the view
        ]);
    }

}