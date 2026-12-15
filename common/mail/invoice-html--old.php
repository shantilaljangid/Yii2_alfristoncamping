<?php
/** @var Bookings $model */

use common\models\Bookings;

$totalPerson = $model->number_of_under_15 + $model->number_of_under_5 + $model->number_of_adults;
$numberofdays = (strtotime($model->return_date) - strtotime($model->visit_date)) / (60 * 60 * 24);
$siteUrl = Yii::$app->params['siteUrl'];
?>
<!doctype html>
<html lang="">
    <head>
        <meta charset="utf-8">
        <title>ACP Booking Invoice</title>
        <style>
            table {
                font-family: arial, sans-serif;
                border-collapse: collapse;
                width: 100%;
            }

            td, th {
                border: 1px solid #dddddd;
                text-align: left;
                padding: 8px;
            }

            tr:nth-child(even) {
                background-color: #dddddd;
            }
        </style>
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
								<?php if($model->is_d_of_e == 1) { ?>
                                    Hi <?php echo $model->booking_person_first_name; ?>,<br /><br />
                                    Your Duke of Edinburgh booking with us dated <b><?php echo date("d-m-Y", strtotime($model->visit_date)); ?> (arrival)</b>.
                                    <br/><br/>
									Your return date is <b><?php echo date("d-m-Y", strtotime($model->return_date)); ?></b>, Which is <?php echo $numberofdays; ?> Nights
									<br/><br/>
                                   You have booked for <b><?php echo $totalPerson; ?> Students (including staff)</b> and have asked for this invoice, 
								   which is attached below. <br />
									Should you require a VAT, receipt please contact us, we will send by return.
                                    <br />
                                    <br/>
									<?php } ?>
									<?php if($model->is_d_of_e == 0) { ?>
                                    Hi <?php echo $model->booking_person_first_name; ?>,<br /><br />
                                    Your booking with us dated on <b><?php echo date("d-m-Y", strtotime($model->visit_date)); ?></b>.
                                    <br/><br/>
									Your return date <b><?php echo date("d-m-Y", strtotime($model->return_date)); ?></b>. Which is <?php echo $numberofdays; ?>,Nights<br /><br />
                                    We have booked you for <b><?php echo $totalPerson; ?> persons</b> and  you have asked for invoice for the same, attached below.
									Should you require any other receipt please contact us, we will send by return.
                                    <br />
                                    <br/>
									<?php } ?>
                                    <table>
                                        <tr>
                                            <th>item</th>
                                            <th>Price</th>
                                        </tr>
                                        <tr>
                                            <td>Adults</td>
                                            <td><?php echo $model->number_of_adults; ?></td>
                                        </tr>
                                        <tr>
                                            <td>Under 15</td>
                                            <td><?php echo $model->number_of_under_15; ?></td>
                                        </tr>
                                        <tr>
                                            <td>Under 5</td>
                                            <td><?php echo $model->number_of_under_5; ?></td>
                                        </tr>
                                         <tr>
                                            <td>Dogs</td>
                                            <td><?php echo $model->no_of_dogs; ?></td>
                                        </tr>

                                        <tr>
                                            <td>Total</td>
                                            <td><?php echo $model->total; ?></td>
                                        </tr>
                                        <tr>
                                            <td>Additional Note</td>
                                            <td><?php echo $model->note; ?></td>
                                        </tr>

                                    </table>
                                    <br/>
									<p style="color:#006400;">Please NOTE: You do not need a PAYPAL account, simply press PAY BY CREDIT OR DEBIT CARD, on the next the payment screen, where you can pay as guest
                                        with any debit or credit card.</p>
                                    <p>
                                        Please follow link to make your payment : 
                                        <?php
                                        $total = explode('£', $model->total);
                                        ?>
                                        <a href = "<?php echo Yii::$app->homeUrl . '/payments/doPayment/q/' . base64_encode($model->id) . '/s/' . base64_encode($total[1]); ?>"><?php echo Yii::$app->homeUrl . '/payments/doPayment/' . base64_encode($model->id) . '/' . base64_encode($total[1]); ?></a>
                                    </p>
                                    <br/>
                                    Many Thanks in advance for payment, plus choosing ACP for your camping venture.<br/>
                                    <b>https://www.alfristoncamping.com</b>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td style="padding:10px 15px; color:#121212;" align="center"> &copy; <?php echo date('Y'); ?> <a style="color:#121212; text-decoration:none;" href="#">https://www.alfristoncamping.com</a>. All rights reserved. </td>
                </tr>
            </table>
        </div>
    </body>
</html>
