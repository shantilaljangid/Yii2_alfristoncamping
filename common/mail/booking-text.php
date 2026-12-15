<?php 
	use common\models\Booking_Prices;
	use yii\helpers\Html;

/** @var Booking_prices $model */

    $totalPerson = $model->number_of_under_15 + $model->number_of_under_5 + $model->number_of_adults ;
    $totalDay = (strtotime($model->return_date) - strtotime($model->visit_date)) / (60 * 60 * 24);
    
    
    if(isset($model->number_of_adults)){}else{$model->number_of_adults=0;}
    if(isset($model->number_of_under_15)){}else{$model->number_of_under_15=0;}
    if(isset($model->number_of_under_5)){}else{$model->number_of_under_5=0;}
    
	$booking_price_id = $model->booking_price_id;
   $bookingPrice = booking_prices::find()->where(['id' => $booking_price_id]) ->one();
   $dogsPrice = 0;
    if($model->is_d_of_e == 1) {
        $DofE = $bookingPrice->d_of_e;
        $vat = $bookingPrice->tax;
        
        $adultsPrice = $model->number_of_adults * $totalDay * $DofE;
        $under15Price = $model->number_of_under_15 * $totalDay * $DofE;
        $under5Price = $model->number_of_under_5 * $totalDay * $DofE;
        $totalPrice =  $adultsPrice + $under15Price +  $under5Price;
        $totalPrice = $totalPrice + ($totalPrice * $vat/100);
        
    } else {
    
        $adult = $bookingPrice->adults;
        $u15 = $bookingPrice->u15;
        $u5 = $bookingPrice->u5;
        $dogs = $bookingPrice->dogs;
        
        $adultsPrice = $model->number_of_adults * $totalDay * $adult;
        $under15Price = $model->number_of_under_15 * $totalDay * $u15;
        $under5Price = $model->number_of_under_5 * $totalDay * $u5;
        $dogsPrice = $model->no_of_dogs * $totalDay *  $dogs;
        $totalPrice =  $adultsPrice + $under15Price +  $under5Price + $dogsPrice;
    }
    $siteUrl = Yii::$app->params['siteUrl'];
?>
<!doctype html>
<html lang="">
    <head>
        <meta charset="utf-8">
         <title>ACP Booking Confirmation -<?= " #ACPBK-".$model->id ?></title>
         
    </head>
    <body>
        <div class="email-wrap" align="center">
            <table width="750" border="1px" cellspacing="0" cellpadding="0" style="border:1px solid #ddd; background:#fff; font-family:Arial, Helvetica, sans-serif;font-size:14px;color:#121212">
                <tr style="background:rgba(0,0,0,0.5)">
                    <td style="padding:10px 15px" align="left">
                        <a href="<?= $siteUrl ?>" style=" border: none">
                            <img src="<?= $siteUrl. '/img/logo.png' ?>" alt="alfristoncamping logo" />  
                        </a>
                    </td>
                </tr>
                <tr>
                    <td style="padding:15px 15px; border-top:none; border-bottom:none;" align="left">
                        <table width="100%" border="0" cellspacing="0" cellpadding="0" class="table-list">
                            <tr style="background: #f7f7f7; color: #121212; ">
                                <td style="text-align:justify;">
                                    Hi <?= $model->booking_person_first_name ?>,<br /><br />
									Thank you for Choosing ACP !!
                                    we look forward to seeing you on the <b><?= date("d-m-Y", strtotime($model->visit_date)) ?></b>.
                                    <br />
									<br />
                                    Your ACP booking reference number is, <b><?= " ACPBK-".$model->id ?></b> please quote this number for any issues with your booking
                                    <br /><br />
                                    We have booked you for <b><?= $totalPerson ;?> persons.</b> details as below <br/>
                                    <table style="font-family: arial, sans-serif;border-collapse: collapse;width: 100%;">
                                        <tr>
                                            <th style="border: 1px solid #dddddd;">item</th>
                                            <th style="border: 1px solid #dddddd;">Count</th>
                                            <th style="border: 1px solid #dddddd;">No of days</th>
                                            <th style="border: 1px solid #dddddd;">Price</th>
                                        </tr>
                                        <tr>
                                            <td style="border: 1px solid #dddddd;">Adults</td>
                                            <td style="border: 1px solid #dddddd;"><?= !empty($model->number_of_adults) ? $model->number_of_adults : 0 ?></td>
                                            <td style="border: 1px solid #dddddd;"><?= !empty($model->number_of_adults) ? $totalDay : 0 ?></td>
                                            <td style="border: 1px solid #dddddd;"><?= '£' . $adultsPrice ?></td>
                                        </tr>
                                        <tr>
                                            <td style="border: 1px solid #dddddd;">Under 15</td>
                                            <td style="border: 1px solid #dddddd;"><?= !empty($model->number_of_under_15) ? $model->number_of_under_15 : 0 ?></td>
                                            <td style="border: 1px solid #dddddd;"><?= !empty($model->number_of_under_15) ? $totalDay : 0 ?></td>
                                            <td style="border: 1px solid #dddddd;"><?= '£' . $under15Price ?></td>
                                        </tr>
                                        <tr>
                                            <td style="border: 1px solid #dddddd;">Under 5</td>
                                            <td style="border: 1px solid #dddddd;"><?= !empty($model->number_of_under_5) ? $model->number_of_under_5 : 0 ?></td>
                                            <td style="border: 1px solid #dddddd;"><?= !empty($model->number_of_under_5) ? $totalDay : 0 ?></td>
                                            <td style="border: 1px solid #dddddd;"><?= '£' . $under5Price ?></td>
                                        </tr>
                                         <tr>
                                            <td style="border: 1px solid #dddddd;">Dogs</td>
                                            <td style="border: 1px solid #dddddd;"><?= !empty($model->no_of_dogs) ? $model->no_of_dogs : 0 ?></td>
                                            <td style="border: 1px solid #dddddd;"><?= !empty($model->no_of_dogs) ? $totalDay : 0 ?></td>
                                            <td style="border: 1px solid #dddddd;"><?= '£' . $dogsPrice ?></td>
                                        </tr>
                                        <tr>
                                            <td style="border: 1px solid #dddddd;">Total</td>
                                            <td style="border: 1px solid #dddddd;"><?= $totalPerson ?></td>
                                            <td style="border: 1px solid #dddddd;"><?= $totalDay ?></td>
                                            <td style="border: 1px solid #dddddd;"><?= '£'. $totalPrice ?></td>
                                        </tr>
                                    </table>
                                    <br/>
                            
                                    Check-in time is anytime on your day of arrival, check-out is 12:00pm on your day of departure. On arrival, please pitch up where you would like to,
									you will be seen during the day to make payment. 
                                    <br /><br />
                                  <p style="color:#006400;">Please NOTE: Payments on site must be made in cash. </p>
								   <br />
								   Should you wish to make payment in advance please respond to this email and we will send you a link for card payments.
								   or simply pay in customer login.
									<br />
									<br /><b>We do have a customer login where you are welcome to pay your trip, amend your bookings, even book your next trip without filling out your details.</b>
									<br />
									<br />
									Our postcode is BN26 5TN. You will turn in to an unmade road. Continue along this road and you will reach the camping park. 
									<br />
									<br />
									<p style="color:#006400;">PLEASE NOTE: You are welcome to arrive the time you choose, but if after dark (for safety reasons)
									please park by the tennis courts, it is a short walk to any pitch.</p>
									<br />
									You will be offered a fire pit plus logs on your arrival, someone will be there to help you choose a pitch.
									<br />
									<br />
									<p><font color = "red">PLEASE NOTE: Some party groups will be asked to leave, if they are disturbing other campers, or generally being disruptive 
									or making excessive noise. If you are a teen group please call before arriving at the camping park, it is now our policy to not allow teen groups unaccompanied
									by adults.</font></p>
									 <br />
									Please read rules on party groups on our website! <a href = "https://www.alfristoncamping.com/site/TermsConditions"> Terms/conditions</a>
									<br />
									<br />
								<p style="color:#006400;">	Here is a link to Frequently Asked questions page for your perusal! <a href = "https://www.alfristoncamping.com/site/faq"> FAQ</a></p>
									<?php if(!empty($model->note)) { ?>
									<br />
                                    Additional Note : <?= $model->note;  } ?>
                                    Many Thanks, from all at ACP
                                    <br/>
									<a href="https://www.alfristoncamping.com" target="_blank">https://www.alfristoncamping.com</a>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td style="padding:10px 15px; color:#121212;" align="center"> &copy; <?= date('Y') ?> <a style="color:#121212; text-decoration:none;" href="https://www.alfristoncamping.com">https://www.alfristoncamping.com</a>. All rights reserved. </td>
                </tr>
            </table>
        </div>
    </body>
</html>
