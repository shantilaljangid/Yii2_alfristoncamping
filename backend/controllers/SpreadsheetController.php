<?php

namespace backend\controllers;

use common\models\Bookings;
use common\models\Booking_Prices;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Yii;
use yii\web\Controller;
use common\models\ExcelForm;

class SpreadsheetController extends Controller
{
    public function actionCreateSpreadsheet()
    {
        $model = new ExcelForm();

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            //load the template from test.xls in backend web folder
            $spreadsheet = $model->loadSpreadsheet();

            $spreadsheet->getDefaultStyle()->getAlignment()->setWrapText(true);
            //get default font
            $spreadsheet->getdefaultstyle()
                ->getFont()
                ->setName('Arial')
                ->setsize(11);

            //  $contentStartRow = 3;
            $currentContentRow =3;

            $start_spreadsheet = $model->start_spreadsheet;
            $end_spreadsheet = $model->end_spreadsheet;

            $booking = Bookings::fetchAndProcess($start_spreadsheet, $end_spreadsheet);

            foreach($booking as $bookings) {

                $id = $bookings->id;

                //format the day from arrival date  using strtotime
                $visit = $bookings->visit_date;
                $visit1 = date("d/m/Y", strtotime($visit));

                //format date to day of week
                $visit_day = date('l', strtotime($visit));
                //   Print_r($data);//die; //try debugging
                $return = $bookings->return_date;
                $return1 = date("d/m/Y", strtotime($return));

                // length of stay
                $duration_of_stay = (strtotime($return) - strtotime($visit)) / (60 * 60 * 24);
                $duration_of_stay = $duration_of_stay . " Nights";

                $adults = $bookings->number_of_adults;
                $under15 = $bookings->number_of_under_15;
                $under5 = $bookings->number_of_under_5;
                $dogs = $bookings->no_of_dogs;
                $total_numbers = $adults + $under15 + $under5;
                $first_name = $bookings->booking_person_first_name;
                $last_name = $bookings->booking_person_last_name;
                $email = $bookings->booking_person_email;
                $notes = $bookings->additional_notes;
                $phone = $bookings->phone;
                $paid_on_site_web_site = $bookings->payment_status;

                //$year = $start_excel
                //$year = date('Y', strtotime($start_spreadsheet));
               /*  switch ($year) {
                    case 2017:
                        $booking_prices = booking_prices::find()->where(['id' => 1]) ->one();
                        break;
                    case 2018:
                        $booking_prices = booking_prices::find()->where(['id' => 2]) ->one();
                        break;
                    case 2019:
                        $booking_prices = booking_prices::find()->where(['id' => 3]) ->one();
                        break;
                    case 2020:
                        $booking_prices = booking_prices::find()->where(['id' => 4]) ->one();
                        break;
                    case 2021:
                        $booking_prices = booking_prices::find()->where(['id' => 5]) ->one();
                        break;
                    case 2022:
                        $booking_prices = booking_prices::find()->where(['id' => 6]) ->one();
                        break;
                    case 2023:
                        $booking_prices = booking_prices::find()->where(['id' => 7]) ->one();
                    default:
                        $booking_prices = booking_prices::find()->where(['id' => 8]) ->one();
                } */
				$booking_price_id = $bookings->booking_price_id;
				$booking_prices = booking_prices::find()->where(['id' => $booking_price_id]) ->one();
				
                $is_d_of_e_price = $booking_prices ->d_of_e;

                if($bookings->is_d_of_e == 1) {
                    $vat = $booking_prices->tax;
                    $total = (($bookings->number_of_adults) * ($is_d_of_e_price)) + (($bookings->number_of_under_15) * ($is_d_of_e_price)) + (($bookings->number_of_under_5) * ($is_d_of_e_price));
                    $totalDay = (strtotime($bookings->return_date) - strtotime($bookings->visit_date)) / (60 * 60 * 24);
                    $finalTot = $total*$totalDay;
                    $finalTot = $finalTot + ($finalTot * $vat/100);
                } else {
                    $adult = $booking_prices->adults;
                    $u15 = $booking_prices->u15;
                    $u5 = $booking_prices->u5;
                    $dogs = $booking_prices->dogs;
                    $total = ($bookings->number_of_adults * $adult) + ($bookings->number_of_under_15 * $u15) + ($bookings->number_of_under_5 * $u5) + ($bookings->no_of_dogs*$dogs);
                    $totalDay = (strtotime($bookings->return_date) - strtotime($bookings->visit_date)) / (60 * 60 * 24);
                    $finalTot = $total*$totalDay;
                }

                //remove string and leave only int numbers
                $paid_on_site_web_site = preg_replace('/\D/', '', $paid_on_site_web_site);
                //turn string paid on site to int number
                $paid_on_site_web_site = (float)$paid_on_site_web_site;
                $paid_on_site_web_site = $paid_on_site_web_site/100;

                // this will be the total that should be collected on campsite.
                $finalTot = $finalTot - $paid_on_site_web_site;

                // yes or no in spread sheet is D_of_E
                $is_d_of_e = $bookings->is_d_of_e;
                switch ($is_d_of_e) {
                    case "1":
                        $is_d_of_e = "Yes";
                        break;
                    default:
                        $is_d_of_e = "No";
                }
                //same with is seen
                $seen = $bookings->is_seen;
                switch ($seen) {
                    case "1":
                        $seen = "Yes";
                        break;
                    default:
                        $seen = "No";
                }
                //fire pits and logs to do
                $firePits = $bookings->fire_pits; //Not added to spreadsheet yet
                $logs = $bookings->logs; //Not added to spreadsheet yet


                $date_requested = $bookings->date_requested;
                $requested = date("d/m/Y", strtotime($date_requested));

                $car_reg1 = $bookings->car_reg1;
                $car_reg2 = $bookings->car_reg2;

                $spreadsheet->getActiveSheet()
                    ->setCellValue('A' . $currentContentRow, $id)
                    ->setCellValue('B' . $currentContentRow, $visit_day)
                    ->setCellValue('C' . $currentContentRow, $visit1)
                    ->setCellValue('D' . $currentContentRow, $return1)
                    ->setCellValue('E' . $currentContentRow, $adults)
                    ->setCellValue('F' . $currentContentRow, $under15)
                    ->setCellValue('G' . $currentContentRow, $under5)
                    ->setCellValue('H' . $currentContentRow, $dogs)
                    ->setCellValue('I' . $currentContentRow, $total_numbers)
                    ->setCellValue('J' . $currentContentRow, $duration_of_stay)
                    ->setCellValue('K' . $currentContentRow, $first_name)
                    ->setCellValue('L' . $currentContentRow, $last_name)
                    ->setCellValue('M' . $currentContentRow, $email)
                    ->setCellValue('N' . $currentContentRow, $phone)
                    ->setCellValue('O' . $currentContentRow, $notes)
                    ->setCellValue('P' . $currentContentRow, $paid_on_site_web_site)
                    ->setCellValue('Q' . $currentContentRow, $finalTot) //to collect on campsite
                    ->setCellValue('R' . $currentContentRow, $is_d_of_e)
                    //fire pits logs here
                 //   ->setCellValue('R' . $currentContentRow, $firePits)
                 //   ->setCellValue('R' . $currentContentRow, $logs)

                    ->setCellValue('S' . $currentContentRow, $seen)
                    ->setCellValue('T' . $currentContentRow, $requested)

                    ->setCellValue('U' . $currentContentRow, $car_reg1)
                    ->setCellValue('V' . $currentContentRow, $car_reg2);

                $currentContentRow++;
            }
            /* Generate the Excel File */// finally it works
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="bookingsreport.xlsx"');
            header('Cache-Control: max-age=0');
            header('Cache-Control: max-age=1');
            header ('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
            header ('Last-Modified: '.gmdate('D, d M Y H:i:s').' GMT');
            header ('Cache-Control: cache, must-revalidate');
            header ('Pragma: public');
            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $writer->save('php://output');
            $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
            $writer->save('test1.xlsx');
            //Yii::$app->session->setFlash('success', 'Spreadsheet is created'); // It would be handy to force refresh
			// return $this->render('index', ['model' => $model]);
            exit;
        } else {
            // either the page is initially displayed or there is some validation error
            return $this->render('index', ['model' => $model]);
        }
    }
}