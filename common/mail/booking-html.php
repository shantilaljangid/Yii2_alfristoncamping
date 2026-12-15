<?php
use common\models\Booking_Prices;
use common\models\Packages;
use yii\helpers\Html;

/** @var Booking_prices $model */

$totalPerson = $model->number_of_under_15 + $model->number_of_under_5 + $model->number_of_adults ;
$totalDay = (strtotime($model->return_date) - strtotime($model->visit_date)) / (60 * 60 * 24);

if(isset($model->number_of_adults)){}else{$model->number_of_adults=0;}
if(isset($model->number_of_under_15)){}else{$model->number_of_under_15=0;}
if(isset($model->number_of_under_5)){}else{$model->number_of_under_5=0;}
$booking_price_id = $model->booking_price_id;
$bookingPrice = booking_prices::find()->where(['id' => $booking_price_id]) ->one();
$package = Packages::find()->where(['id' => 7])->one();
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
$carReg1 = trim($model->car_reg1 ?? '');
$carReg2 = trim($model->car_reg2 ?? '');

?><html lang="en" xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml"
    xmlns:o="urn:schemas-microsoft-com:office:office">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta name="viewport" content="width=device-width">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="x-apple-disable-message-reformatting">
        <meta name="format-detection" content="telephone=no,address=no,email=no,date=no,url=no">
        <meta name="color-scheme" content="light">
        <meta name="supported-color-schemes" content="light">
        <title>ACP Booking Confirmation</title>
        <style>
        :root {
        color-scheme: light;
        supported-color-schemes: light;
        }
        html,
        body {
        margin: 0 auto !important;
        padding: 0 !important;
        height: 100% !important;
        width: 100% !important;
        }
        * {
        -ms-text-size-adjust: 100%;
        -webkit-text-size-adjust: 100%;
        }
        div[style*="margin: 16px 0"] {
        margin: 0 !important;
        }
        #MessageViewBody,
        #MessageWebViewDiv {
        width: 100% !important;
        }
        table,
        td {
        mso-table-lspace: 0pt !important;
        mso-table-rspace: 0pt !important;
        }
        table {
        border-spacing: 0 !important;
        table-layout: fixed !important;
        margin: 0 auto !important;
        }
        img {
        -ms-interpolation-mode: bicubic;
        }
        a {
        text-decoration: none;
        }
        a[x-apple-data-detectors],
        /* iOS */
        .unstyle-auto-detected-links a,
        .aBn {
        border-bottom: 0 !important;
        cursor: default !important;
        color: inherit !important;
        text-decoration: none !important;
        font-size: inherit !important;
        font-family: inherit !important;
        font-weight: inherit !important;
        line-height: inherit !important;
        }
        .im {
        color: inherit !important;
        }
        .a6S {
        display: none !important;
        opacity: 0.01 !important;
        }
        img.g-img+div {
        display: none !important;
        }
        @media only screen and (min-device-width: 320px) and (max-device-width: 374px) {
        u~div .email-container {
        min-width: 320px !important;
        }
        }
        @media only screen and (min-device-width: 375px) and (max-device-width: 413px) {
        u~div .email-container {
        min-width: 375px !important;
        }
        }
        @media only screen and (min-device-width: 414px) {
        u~div .email-container {
        min-width: 414px !important;
        }
        }
        </style>
        <style>
        .button-td,
        .button-a {
        transition: all 100ms ease-in;
        }
        .button-td-primary:hover,
        .button-a-primary:hover {
        background: #555555 !important;
        border-color: #555555 !important;
        }
        @media screen and (min-width: 701px) {
        .hide-desktop {
        display: none !important;
        }
        }
        @media screen and (max-width: 700px) {
        .stack-column,
        .stack-column-center {
        display: block !important;
        width: 100% !important;
        max-width: 100% !important;
        direction: ltr !important;
        }
        .stack-column-center {
        text-align: center !important;
        }
        .center-on-narrow {
        text-align: center !important;
        display: block !important;
        margin-left: auto !important;
        margin-right: auto !important;
        float: none !important;
        width: 100% !important;
        }
        table.center-on-narrow {
        display: inline-block !important;
        }
        .hide-mob {
        display: none !important;
        }
        .hide-desktop {
        display: table-row !important;
        }
        .email-container p {
        font-size: 17px !important;
        }
        }
        </style>
    </head>
    <body width="100%"
        style="margin: 0; padding: 0 !important; font-family: &#39;Calibri&#39;, sans-serif; mso-line-height-rule: exactly; background-color: #ffffff;"
        data-new-gr-c-s-check-loaded="14.1112.0" data-gr-ext-installed="">
        <table style="width: 100%; background-color: #ffffff;">
            <tbody>
                <tr>
                    <td align="center">
                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="800px"
                            style="max-width: 800px; width: 800px; margin: auto;background: #FFFFFF;">
                            <tbody>
                                <tr>
                                    <td style="background-color: #F8F3F0;">
                                        <table class="deviceWidth" border="0" width="100%" cellspacing="0" cellpadding="0"
                                            align="left" bgcolor="#F8F3F0" style="border-collapse: collapse;">
                                            <tbody>
                                                <tr>
                                                    <td style="background-color: #F8F3F0; text-align: center; height: 20px">&nbsp;</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="3" align="center">
                                                        <a href="#" target="_blank">
                                                            <img
                                                            style="border:none; display: block; vertical-align: top; max-width: 100%; "
                                                            border="0" class="deviceWidth center"
                                                        src="<?= $siteUrl. '/img/logo.png' ?>" alt=""></a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="background-color: #F8F3F0; text-align: center; height: 20px">&nbsp;</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    
                                </tr>
                                <tr>
                                    <td>
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                            <tbody>
                                                
                                                <tr>
                                                    <td align="center" style="height:20px;">&nbsp; </td>
                                                </tr>
                                                <tr>
                                                    <td style="font-size:20px; font-weight:bold; color:#093542;">Hi <?= $model->booking_person_first_name ?>,</td>
                                                </tr>
                                                <tr>
                                                    <td align="center" style="height:20px;">&nbsp; </td>
                                                </tr>
                                                <tr>
                                                    <td style="font-size:18px; line-height:24px; text-align: justify;">Thank you for placing a booking with Alfriston Camping park. We look forward to seeing you on <b><?= date("d-m-Y", strtotime($model->visit_date)) ?></b>. Your return date is <strong style="color: #093542;"><?= date("d-m-Y", strtotime($model->return_date)) ?>.</strong></td>
                                                </tr>
                                                <tr>
                                                    <td align="center" style="height:10px;">&nbsp; </td>
                                                </tr>
                                                <tr>
                                                    <td style="font-size:18px; line-height:24px; text-align: justify;">Your ACP booking reference number is <strong style="color: #093542;"><?= "ACPBK-".$model->id ?></strong>, please quote this number for any queries you need to make about your booking.</strong></td>
                                                </tr>

                                                <tr>
                                                    <td align="center" style="height:10px;">&nbsp;</td>
                                                </tr>

                                                <tr>
                                                    <td style="font-size:18px; line-height:24px; text-align:justify;">
                                                        <strong style="color:#093542;">Vehicle Registration Number(s):</strong>
                                                        <br>

                                                        <strong>Vehicle 1:</strong>
                                                        <?= Html::encode($carReg1) ?>

                                                        <?php if (!empty($carReg2)) { ?>
                                                            <br>
                                                            <strong>Vehicle 2:</strong>
                                                            <?= Html::encode($carReg2) ?>
                                                        <?php } ?>
                                                    </td>
                                                </tr>
                                                <!--                                 <tr>
                                                    <td align="center" style="height:10px;">&nbsp; </td>
                                                </tr> -->
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="center" style="height:20px;">&nbsp; </td>
                                </tr>
                                <tr>
                                    <td align="center" style="height:20px;">&nbsp; </td>
                                </tr>
                                <tr>
                                    <td dir="ltr" height="100%" valign="top" width="100%" style="font-size: 14px; line-height: 20px; background-color: #F3F8F8;">
                                        <table  role="presentation" cellspacing="0" cellpadding="15" border="0" width="100%" bgcolor="#F3F8F8">
                                            
                                            <tr>
                                                <td style="font-size:20px;font-weight:normal; text-align:center; color:#000;">
                                                <strong style="color: #093542;">We have you booked for <?= $totalPerson ;?> persions, details below</strong></td>
                                            </tr>
                                            <tr>
                                                
                                                <td align="center">
                                                    <table role="presentation" cellspacing="0" cellpadding="8" border="0" width="100%" bgcolor="#ffffff">
                                                        <tbody>
                                                            <tr>
                                                                <th bgcolor="#093542" style="border: 1px solid #b9b9b9; color:#ffffff; font-size:18px;">item</th>
                                                                <th bgcolor="#093542" style="border: 1px solid #b9b9b9; color:#ffffff; font-size:18px;">Count</th>
                                                                <th bgcolor="#093542" style="border: 1px solid #b9b9b9; color:#ffffff; font-size:18px;">No of days</th>
                                                                <th bgcolor="#093542" style="border: 1px solid #b9b9b9; color:#ffffff; font-size:18px;">Price</th>
                                                            </tr>
                                                            <tr>
                                                                <td align="center" style="border: 1px solid #b9b9b9; font-size:18px;">Adults</td>
                                                                <td align="center" style="border: 1px solid #b9b9b9; font-size:18px;"><?= !empty($model->number_of_adults) ? $model->number_of_adults : 0 ?></td>
                                                                <td align="center" style="border: 1px solid #b9b9b9; font-size:18px;"><?= !empty($model->number_of_adults) ? $totalDay : 0 ?></td>
                                                                <td align="center" style="border: 1px solid #b9b9b9; font-size:18px;"><?= '£' . $adultsPrice ?></td>
                                                            </tr>
                                                            <tr>
                                                                <td align="center" style="border: 1px solid #b9b9b9; font-size:18px;">Under 15</td>
                                                                <td align="center" style="border: 1px solid #b9b9b9; font-size:18px;"><?= !empty($model->number_of_under_15) ? $model->number_of_under_15 : 0 ?></td>
                                                                <td align="center" style="border: 1px solid #b9b9b9; font-size:18px;"><?= !empty($model->number_of_under_15) ? $totalDay : 0 ?></td>
                                                                <td align="center" style="border: 1px solid #b9b9b9; font-size:18px;"><?= '£' . $under15Price ?></td>
                                                            </tr>
                                                            <tr>
                                                                <td align="center" style="border: 1px solid #b9b9b9; font-size:18px;">Under 5</td>
                                                                <td align="center" style="border: 1px solid #b9b9b9; font-size:18px;"><?= !empty($model->number_of_under_5) ? $model->number_of_under_5 : 0 ?></td>
                                                                <td align="center" style="border: 1px solid #b9b9b9; font-size:18px;"><?= !empty($model->number_of_under_5) ? $totalDay : 0 ?></td>
                                                                <td align="center" style="border: 1px solid #b9b9b9; font-size:18px;"><?= '£' . $under5Price ?></td>
                                                            </tr>
                                                            <tr>
                                                                <td align="center" style="border: 1px solid #b9b9b9; font-size:18px;">Dogs</td>
                                                                <td align="center" style="border: 1px solid #b9b9b9; font-size:18px;"><?= !empty($model->no_of_dogs) ? $model->no_of_dogs : 0 ?></td>
                                                                <td align="center" style="border: 1px solid #b9b9b9; font-size:18px;"><?= !empty($model->no_of_dogs) ? $totalDay : 0 ?></td>
                                                                <td align="center" style="border: 1px solid #b9b9b9; font-size:18px;"><?= '£' . $dogsPrice ?></td>
                                                            </tr>
                                                            <tr>
                                                                <td align="center" style="border: 1px solid #b9b9b9; font-size:18px;">Total</td>
                                                                <td align="center" style="border: 1px solid #b9b9b9; font-size:18px;"><?= $totalPerson ?></td>
                                                                <td align="center" style="border: 1px solid #b9b9b9; font-size:18px;"><?= $totalDay ?></td>
                                                                <td align="center" style="border: 1px solid #b9b9b9; font-size:18px;"><?= '£'. $totalPrice ?></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="font-size:18px; line-height:24px; text-align: justify;">Check-in is anytime up until 9pm on your day of arrival. <b>Check-out is 12pm</b> on your day of departure. On arrival, please pitch up and a member of staff will see you to collect any balance of payment and show you where our facilities are.</td>
                                            </tr>
                                        </table>
                                        
                                        
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                            <tbody>
                                                
                                                <tr>
                                                    <td align="center" style="height:20px;">&nbsp; </td>
                                                </tr>
                                                <tr>
                                                    <!-- <td style="font-size:20px; font-weight:bold; color:#093542;">Please NOTE: Payments on site must be made in cash.</td> -->
                                                </tr>
                                                <tr>
                                                    <td align="center" style="height:20px;">&nbsp; </td>
                                                </tr>
                                                <tr>
                                                    <td style="font-size:18px; line-height:24px; text-align: justify;">If you would like to make any changes to your booking or pay any outstanding balance,the easiest way to do so is by registering for an account on our website. Alternatively, please respond to this email.</td>
                                                </tr>
                                                <tr>
                                                    <td align="center" style="height:10px;">&nbsp; </td>
                                                </tr>
                                                <tr>
                                                    <td style="font-size:18px; line-height:24px; text-align: justify;">Our address is Alfriston Camping Park, Pleasant Rise Farm, Alfriston, BN26 5TN. You will turn up an unmade road, please continue along the track until you pass through the black gates and you will then be on the campsite.</td>
                                                </tr>
                                                <tr>
                                                    <td align="center" style="height:10px;">&nbsp; </td>
                                                </tr>
                                                <tr>
                                                    <td style="font-size:18px; line-height:24px; text-align: justify;">We allow firepits and BBQs as long as these are raised off the ground. We also hire firpits for £15, which come with a bag of logs, kindling and firelighters. Additional logs can then be purchased for £9 per bag.</td>
                                                </tr>
                                                <tr>
                                                    <td align="center" style="height:10px;">&nbsp; </td>
                                                </tr>
                                                <tr>
                                                    <td align="center" style="height:10px; border-top:solid 1px #EEEEEE;"></td>
                                                </tr>
                                                <tr>
                                                    <td align="center" style="height:10px;">&nbsp; </td>
                                                </tr>
                                                <!-- <tr>
                                                    <td style="font-size:18px; line-height:24px; text-align: justify;"><strong style="color: #093542;">PLEASE NOTE: You are  welcome to arrive the time you choose, but if after dark (for safety reasons) please park by the tennis courts, it is a short walk to any pitch.</strong></td>
                                                </tr> -->
                                                <tr>
                                                    <td align="center" style="height:10px;">&nbsp; </td>
                                                </tr>
                                                <tr>
                                                    <td style="font-size:18px; line-height:24px; text-align: justify;">Please note the deposit element of the booking (<?= isset($package->package_price) ? "£".$package->package_price : 0; ?>) is non-refundable in the event of cancellation.
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td align="center" style="height:10px;">&nbsp; </td>
                                                </tr>
                                                
                                                <!--                                 <tr>
                                                    <td align="center" style="height:10px;">&nbsp; </td>
                                                </tr> -->
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    
                                    <td  dir="ltr" height="100%" valign="top" width="100%" style="font-size: 14px; line-height: 20px; background-color: #F8F3F0;">
                                        
                                        <table role="presentation" cellspacing="0" cellpadding="15" border="0" width="100%" bgcolor="#F8F3F0">
                                            
                                            <tbody>
                                                
                                                <tr>
                                                    
                                                    <td style="font-size:18px; line-height:24px; text-align: justify; color: #E74444; font-weight:normal;">
                                                        <b>PLEASE NOTE:</b> <br/>We have a quiet policy from 10pm, no music can be played beyond this time. If any groups are disturbing other campers, generally being disruptive or making excessive noise, then we may ask you to leave the campsite. We also do not allow groups under the age of 18 to camp without parent or guardian supervision.

                                                        .
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                                
                                <tr>
                                    <td>
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"
                                            style="border-top: 1px solid #f0f1f2;">
                                            <tbody>
                                                
                                                <tr>
                                                    <td align="center" style="height:20px;">&nbsp; </td>
                                                </tr>
                                                <tr>
                                                    <td align="center"
                                                    style="font-size:20px;font-weight: 600; color:#093542;">Please read rules on party groups on our website! <a href="<?php echo $siteUrl . '/site/termsconditions'?>" style="color: #000; text-decoration:underline;"> Terms/conditions</a></td>
                                                </tr>
                                                <tr>
                                                    <td align="center" style="height:20px;">&nbsp; </td>
                                                </tr>
                                                <tr>
                                                    <td align="center" vertical-align="middle"
                                                        style="border-radius:10px;font-size:0px;padding:15px 25px 10px 25px;padding-top:15px;padding-right:25px;padding-left:25px;word-break:break-word;">
                                                        <table width="250" border="0" cellpadding="0" cellspacing="0"
                                                            role="presentation"
                                                            style="line-height:100%;border-radius:10px;">
                                                            <tbody>
                                                                <tr>
                                                                    <td align="center" bgcolor="#FED700" role="presentation"
                                                                        style="border:7px solid #FED700;border-radius:30px;cursor:auto;mso-padding-alt:10px 25px 10px 25px;background:#FED700;"
                                                                        valign="middle"><a
                                                                            href="<?php echo $siteUrl . '/site/termsconditions'?>"
                                                                            style="display:inline-block;background:#FED700;color:#000000;font-family:Calibri, sans-serif;font-size:16px;font-weight:normal;line-height:120%;margin:0;text-decoration:none;text-transform:uppercase;padding:10px 25px 10px 25px;mso-padding-alt:0px;border-radius:30px; text-decoration:none"
                                                                            target="_blank"><span
                                                                            style="font-size:16px;"><b>Terms/conditions</b></span></a></td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td align="center" style="height:20px;"></td>
                                                        </tr>
                                                        <tr>
                                                            <td align="center" style="font-size:18px; color:#093542;">Here is a link to Frequently Asked questions page for your perusal! <a href="<?php echo $siteUrl . '/site/faq'?>" style="text-decoration: underline; color:#093542;"
                                                            ><strong  style=" text-decoration: underline;color:#093542;">FAQ</strong></a></td>
                                                        </tr>
                                                        <tr>
                                                            <td align="center" style="height:20px;"></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </td>
                                        </tr>
                                        <tr>
                                            
                                            <td dir="ltr" height="100%" valign="top" width="100%" style="font-size: 14px; line-height: 20px; background-color: #F8F3F0; border:solid 1px #093542;">
                                                <table role="presentation" cellspacing="0" cellpadding="15" border="0" width="100%" bgcolor="#F8F3F0">
                                                    <tbody>
                                                        <tr>
                                                       <?php if(!empty($model->note)) { ?>
                               

								
                                                            <td style="font-size:18px; line-height:24px; text-align: justify; color: #093542; font-weight:normal;">
                                                                 <b>Additional Note :</b> <br/><?= $model->note; ?>
                                                            </td>
														<?php } ?>	
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td align="center" style="height:20px;"></td>
                                        </tr>
                                        <tr>
                                            <td style="font-size:18px; line-height:24px; text-align: justify;">Many Thanks, from all at ACP</strong></td>
                                        </tr>
                                        <tr>
                                            <td align="center" style="height:5px;"></td>
                                        </tr>
                                        <tr>
                                            <td style="font-size:18px; line-height:24px; text-align: justify;">

                                                <a href="<?= $siteUrl ?>" target="_blank" style="text-decoration: underline; color: #093542;"><?= $siteUrl ?></a>
                                                </td>
                                        </tr>

                                        <tr>
                                            <td align="center" style="height:20px;"></td>
                                        </tr>

                                    <tr>
                                        <td style="background-color: #093542; border-top: 1px solid #093542;">
                                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                                <tbody>
                                                    <tr>
                                                        <td style="width: 20px">&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td style="width: 20px">&nbsp;</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 20px">&nbsp;</td>
                                                        <td style="padding: 0 20px 0px;
                                                            ">
                                                            <table
                                                                style="border-collapse: collapse; font-family: Arial, Helvetica, sans-serif;"
                                                                border="0" cellspacing="0" cellpadding="0" align="center">
                                                                <tbody>
                                                                    <tr>
                                                                        <td style="padding:7px">
                                                                            <a target="_blank" href="https://www.facebook.com/alfristoncampingpark126/"><img style="border:none; display: block; vertical-align: top; max-width: 100%; height: auto;" class="deviceWidth center"
                                                                        src="<?= $siteUrl. '/img/facebook-icon.png' ?>"></a></td>

                                                                        <td style="padding:7px">
                                                                            <a target="_blank" href="https://twitter.com/hoad_kevin/"><img style="border:none; display: block; vertical-align: top; max-width: 100%; height: auto;" class="deviceWidth center"
                                                                        src="<?= $siteUrl. '/img/twitter.png' ?>"></a></td>

                                                                      <!-- <td style="padding:7px">
                                                                            <a target="_blank" href="#"><img style="border:none; display: block; vertical-align: top; max-width: 100%; height: auto;" class="deviceWidth center"
                                                                        src="<?= $siteUrl. '/img/google-plus.png' ?>"></a></td>

                                                                       <td style="padding:7px">
                                                                            <a target="_blank" href="#"><img style="border:none; display: block; vertical-align: top; max-width: 100%; height: auto;" class="deviceWidth center"
                                                                        src="<?= $siteUrl. '/img/instagram.png' ?>"></a></td>

                                                                    <td style="padding:7px">
                                                                            <a target="_blank" href="#"><img style="border:none; display: block; vertical-align: top; max-width: 100%; height: auto;" class="deviceWidth center"
                                                                        src="<?= $siteUrl. '/img/pinter.png' ?>"></a></td>


                                                                     <td style="padding:7px">
                                                                            <a target="_blank" href="#"><img style="border:none; display: block; vertical-align: top; max-width: 100%; height: auto;" class="deviceWidth center"
                                                                        src="<?= $siteUrl. '/img/v-icon.png' ?>"></a></td> -->


                                                                     <td style="padding:7px">
                                                                            <a target="_blank" href="https://www.youtube.com/watch?v=m4QDG9Zb7sQ"><img style="border:none; display: block; vertical-align: top; max-width: 100%; height: auto;" class="deviceWidth center"
                                                                        src="<?= $siteUrl. '/img/yout-tube.png' ?>"></a></td>
                                                                  
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </td>
                                                        <td style="width: 20px">&nbsp;</td>
                                                    </tr>
                                                   
                                                    <tr>
                                                        <td style="width: 20px">&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td style="width: 20px">&nbsp;</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 20px">&nbsp;</td>
                                                        <td
                                                            style="padding: 0 20px 25px; font-family: Arial,sans-serif; font-size: 16px; line-height: 20px; color: #ffffff; text-align: center;">
                                                            © 2026 <a style="color:#fff; text-decoration:none;" href="<?= $siteUrl ?>"><?= $siteUrl ?></a> All rights reserved.
                                                            </td>
                                                        <td style="width: 20px">&nbsp;</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                </tbody>
            </table>
        <grammarly-desktop-integration data-grammarly-shadow-root="true"></grammarly-desktop-integration>
    </body>
</html>
