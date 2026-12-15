<?php 
	use common\models\Booking_Prices;
	
    $totalPerson = $model->number_of_under_15 + $model->number_of_under_5 + $model->number_of_adults ;
    $totalDay = (strtotime($model->return_date) - strtotime($model->visit_date)) / (60 * 60 * 24);
   
    if(isset($model->number_of_adults)){}else{$model->number_of_adults=0;}
    if(isset($model->number_of_under_15)){}else{$model->number_of_under_15=0;}
    if(isset($model->number_of_under_5)){}else{$model->number_of_under_5=0;}
    
	$booking_price_id = $model->booking_price_id;
	
	$bookingPriceModel = booking_prices::find()->where(['id' => $booking_price_id]) ->one();
		

    
    if($model->is_d_of_e == 1) {

        $DofE= $bookingPriceModel->d_of_e;
        $vat = $bookingPriceModel->tax;
    
        $adultsPrice = number_format((float)$model->number_of_adults * $totalDay * $DofE, 2, '.', '');
        $under15Price = number_format((float)$model->number_of_under_15 * $totalDay * $DofE, 2, '.', '') ;
        $under5Price = number_format((float)$model->number_of_under_5 * $totalDay * $DofE, 2, '.', '');
        $totalPrice =  $adultsPrice + $under15Price +  $under5Price;
        $totP =  $totalPrice;
        $totalPrice =  $totalPrice + ($totalPrice*$vat/100);
        
        $finalTotal  = '£'. number_format((float)$totalPrice, 2, '.', '');
        
         
    } else {
        $adult = $bookingPriceModel->adults;
        $u15 = $bookingPriceModel->u15;
        $u5 = $bookingPriceModel->u5;
        $dogs = $bookingPriceModel->dogs;
        
        $adultsPrice = number_format((float)$model->number_of_adults * $totalDay * $adult, 2, '.', '');
        $under15Price = number_format((float)$model->number_of_under_15 * $totalDay * $u15, 2, '.', '');
        $under5Price = number_format((float)$model->number_of_under_5 * $totalDay * $u5, 2, '.', '');
        $dogsPrice = number_format((float)$model->no_of_dogs * $totalDay * $dogs, 2, '.', '');
        $totalPrice =  $adultsPrice + $under15Price +  $under5Price + $dogsPrice;
        $finalTotal = '£'. number_format((float)$totalPrice, 2, '.', '');
    }
    	
?>

	<section class="booking-page">
		<div class="container">
		
		
		<?php if($model->is_d_of_e == 1) { ?>
			<h4>Thank you for your DofE Booking, Please Select The Pay Deposit £12 Or Pay Trip (In Full) Option</h4>
			<p>Once payment has been received for either the deposit or the full cost of your trip, you will receive
                a booking confirmation email, along with a booking reference number, plus a VAT receipt.</p>
		<?php } ?>
		<?php if($model->is_d_of_e == 0) { ?>
			<h4>To confirm your booking, please either pay the deposit (<?= isset($package->package_price) ? "£".$package->package_price : 0; ?>) or your trip in full.</h4>
			<p>Once payment has been received for either the deposit or the full cost of your trip, you will receive a booking confirmation along with a booking reference number.</p>
		<?php } 
		
		?>	
			<div style="font-size: 28px;"><br>
				<span style="color:red"> DofE and School Bookings</span> <span style="color:black"> must be booked via email. Please contact bookings@alfristoncamping.com </span>
			</div>
			<table class="table booking-table">
				<thead>
					<tr>
						<th>PARTICULARS</th>
						<th>TOTAL COUNT</th>
						<th>NUMBER OF DAYS</th>
						<th>PRICE</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td>ADULTS</td>
						<td><?= !empty($model->number_of_adults) ? $model->number_of_adults : 0; ?></td>
						<td><?= !empty($model->number_of_adults) ? $totalDay : 0; ?></td>
						<td><?= '£' . $adultsPrice; ?></td> 
					</tr>
					<tr>
						<td>UNDER 15</td>
						<td><?= !empty($model->number_of_under_15) ? $model->number_of_under_15 : 0; ?></td> 
						<td><?= !empty($model->number_of_under_15) ? $totalDay : 0; ?></td>
						<td><?= '£' . $under15Price; ?></td>
					</tr>
					<tr>
						<td>UNDER 5</td>
						<td><?= !empty($model->number_of_under_5) ? $model->number_of_under_5 : 0; ?></td> 
						<td><?= !empty($model->number_of_under_5) ? $totalDay : 0; ?></td>
						<td><?= '£' . $under5Price; ?></td>	
					</tr>
					 <?php if($model->is_d_of_e == 1) { ?>
					 <tr>
						<td colspan="1">Total Vat</td>  
						<td colspan="1"></td>
						<td colspan="1"></td>
						<td colspan="1"><?= '£'. number_format((float)$totP*$vat/100, 2, '.', ''); ?></td> 
					</tr>
					<?php } else { ?>
					<tr>
						<td>Dogs</td>  
						<td><?= !empty($model->no_of_dogs) ? $model->no_of_dogs : 0; ?></td> 
						<td><?= !empty($model->no_of_dogs) ? $totalDay : 0; ?></td>
						<td><?= '£' . $dogsPrice; ?></td>
					</tr>
					
					
					<?php } ?>
					<tr>
						<td>Total</td>  
						<td ><?=  $totalPerson; ?></td>  
						<td colspan="1"></td>
						<td colspan="2"><?=  $finalTotal; ?></td>
					</tr>
				</tbody>
			</table>
			<div class="booking-message">
				<p>
					Deposits are non-refundable and will be deducted from the total cost of your booking when the balance is paid.
				</p>
				<p>
					If you choose to pay your booking in full and need to cancel, please give us one week's notice or longer and we will provide you with a full refund, minus the deposit. 
				</p>
		     <!-- <p class="text-theme"> Please NOTE: We do have a customer login, simply register for an account from home page, activate your account then login.
                 From there you can see any bookings made, pay your trip, plus much more.</p> -->
		     <p class="text-red">
				 Please note, we do not accept groups under the age of 18 unless they have a parent/guardian accompanying them for the duration of their stay.
			 </p>
			 <p>
			 	All payments are made via paypal. If you do not have a paypal account, you will still be able to pay the deposit through the 'guest' option by selecting "Pay by Debit or Credit Card".
			 </p>
			</div>
		     <div class="booking-btn">	
														
		     	<a href="<?=Yii::$app->urlManager->createAbsoluteUrl('payments/dopayment');?>?q=<?= base64_encode($model->id) . '&s=' . base64_encode($package->package_price); ?>" class="btn-yellow">PAY DEPOSIT</a>
		     	<a href="<?=Yii::$app->urlManager->createAbsoluteUrl('payments/dopayment');?>?q=<?= base64_encode($model->id) . '&s=' . base64_encode($totalPrice); ?>" class="btn-theme">PAY Trip</a>
		     </div>
		</div>
	</section>