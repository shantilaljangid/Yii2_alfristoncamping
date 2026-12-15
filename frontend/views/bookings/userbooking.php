<?php

/** @var \yii\web\View $this */
/** @var string $content */

use common\widgets\Alert;
use frontend\assets\AppAsset;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\helpers\Url;
use common\models\Bookings;

AppAsset::register($this);

$homeUrl = Yii::$app->homeUrl;

$bookingobj = new Bookings();
?>


<div class="dashboard-banner">

		<div class="inner-content">

			<div class="title-wrapper">
				<h2 class="title">
				<?php
				$t = date('H');
			//	$t = 19;
				$salutation = '';
				if ($t >= '0' && $t < '12') {
					$salutation = 'Good Morning';
				} else if ($t >= '12' && $t < '18') {
					$salutation = 'Good Afternoon';
				} else {
					$salutation = 'Good Evening';
				}
				?>
				
				<?= $salutation.' '.$userModel->firstname ?> </h2>
				 <div class="subtitle">Welcome to ACP Bookings</div>
				
			</div>
		</div>
	</div>
	<div class="breadcrumb">
		<div class="container">
			<ul class="breadcrumb">
						<li>
							<a href="<?= Yii::$app->urlManager->createAbsoluteUrl('bookings/userinformation');?>"> <span>My Account</span></a>
							<i class="fa fa-angle-right"></i>
						</li>
						<li>
							<span>ACP Bookings </span>
						</li>

					</ul>
		</div>
	</div>
	<div class="dashboard-tabs">
		<nav class="side-tabs">
			<div class="nav nav-tabs" id="nav-tab" role="tablist">
				<button class="nav-link " id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-user1" type="button" role="tab" aria-controls="nav-home" aria-selected="true" onclick="location.href='<?= Yii::$app->urlManager->createAbsoluteUrl('bookings/userinformation');?>'">
					<div class="acp-img">
						<img src="<?=$homeUrl?>/img/acp-user.png">
					</div>
					<span>ACP User information</span>
				</button>
				<button class="nav-link active" id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-booking1" type="button" role="tab" aria-controls="nav-profile" aria-selected="false" onclick="location.href='<?= Yii::$app->urlManager->createAbsoluteUrl('bookings/userbookings');?>'">
					<div class="acp-img">
						<img src="<?=$homeUrl?>/img/acp-booking.png"> 
					</div>
					<span>Your ACP Bookings</span> 
				</button>
				<button class="nav-link" id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-order1" type="button" role="tab" aria-controls="nav-profile" aria-selected="false" onclick="location.href='<?= Yii::$app->urlManager->createAbsoluteUrl('bookings/userorders');?>'">
					<div class="acp-img">
						<img src="<?=$homeUrl?>/img/acp-order.png">
					</div>
					<span>Your ACP Orders </span>
				</button>
			</div>
		</nav>
	</div>	

	<section class="contact-sec login-page dashboard-inner">
	
	<?php
			if(Yii::$app->session->getFlash('success')!='')
			{	?>
			
				<div class="message-success">
				<?php
					echo Yii::$app->session->getFlash('success');
					
					?>
				</div>	
					
			<?php }
			?>
			
			
		<div class="container" style="max-width: 1300px;">
			<div class="dashboard-page">
				<div class="row">
					<div class="col-lg-12">
						<div class="tab-content" id="nav-tabContent">						

							<div class="tab-pane fade active show" id="nav-booking" role="tabpanel" aria-labelledby="nav-home-tab" >
								
								<div class="dashboard-block">
									
									<div class="booking-detail">
										<div class="booking-top">
											<h3>Your ACP Bookings Details</h3>
											<!-- <div class="booking-type">
												<span class="booking-type-title">Choose Booking:</span>
											<?php
											// $bookingtype = 'new';
											// if(isset($_REQUEST['type']))
											// {
											// 	$bookingtype = $_REQUEST['type'];
											// }	
											?>
											
											<select id="bookingtype" class="booking-type-dropdown">
												<option value="<?php //echo Yii::$app->urlManager->createAbsoluteUrl('bookings/userbookings');?>/?type=new"<?php //if($bookingtype=='new'){ echo " selected = 'selected' ";} ?>> New Bookings</option>
												<option value="<?php //echo Yii::$app->urlManager->createAbsoluteUrl('bookings/userbookings');?>/?type=old"<?php //if($bookingtype=='old'){ echo " selected = 'selected' ";} ?> > Old Bookings</option>
												<option value="<?php //echo Yii::$app->urlManager->createAbsoluteUrl('bookings/userbookings');?>/?type=all"<?php //if($bookingtype=='all'){ echo " selected = 'selected' ";} ?> > All Bookings</option>
												<option value="<?php //echo Yii::$app->urlManager->createAbsoluteUrl('bookings/userbookings');?>/?type=verified"<?php //if($bookingtype=='verified'){ echo " selected = 'selected' ";} ?> > Verified Bookings</option>
												<option value="<?php //echo Yii::$app->urlManager->createAbsoluteUrl('bookings/userbookings');?>/?type=unverified"<?php //if($bookingtype=='unverified'){ echo " selected = 'selected' ";} ?> > Unverified Bookings</option>
											</select>
											</div> -->
										</div>
										<div class="table-responsive booking-table">
											<table>
												<thead>
													<tr>
														<th>Booking Id</th>
														<th>Arrival Date</th>
														<th>Leaving Date </th>
														<th>No of Adults</th>
														<th>No of under 15</th>
														<th>No of under 5</th>
														<th>No of dogs</th>
														<th>Phone Number</th>
														<th>Car<br>Reg</th>
														<th>Comments</th>
														<th>Paid On Website</th>
														<th>Amount Due</th>
														<th>VAT</th> 
														<th class="doef-column">DofE  Discount</th>
														<th>Total Cost of Trip</th>
														<th> Action </th>
													</tr>
												</thead>
												<tbody>
							<?php					
							$idofe = 0;
							 if (!empty($bookingModel)) {
										foreach ($bookingModel as $booking) 
										{
											$paid=0;
											$remainingAmount=0;
											$adult = $booking->bookingPrices->adults;
											$u15 = $booking->bookingPrices->u15;
											$u5 = $booking->bookingPrices->u5;
											$dogs = $booking->bookingPrices->dogs;
											//if(!empty($booking->bookingPayment))
											//	echo '----good-'. $booking->bookingPayment->payment_amount;
											
											  $totalDay = (strtotime($booking->return_date) - strtotime($booking->visit_date)) / (60 * 60 * 24);
											
											$total = ($booking->number_of_adults * $adult) + ($booking->number_of_under_15 * $u15) + ($booking->number_of_under_5 * $u5) + ($booking->no_of_dogs * $dogs);
											$finalTot = $totalDay * $total; 
			
											if($booking->is_d_of_e==1) {
												$doef = $booking->bookingPrices->d_of_e;
												$vat = $booking->bookingPrices->tax;
												$payingAmont  = ($booking->number_of_adults * $doef) + ($booking->number_of_under_15 * $doef) + ($booking->number_of_under_5 * $doef);
												$finalPayingAmount = $totalDay * $payingAmont;
												$remainingFinalPayingAmount = $finalPayingAmount + $finalPayingAmount *$vat/100;
												
												if($booking->payment_status != 'pay on site') { 
													
													if(!empty($booking->bookingPayment)) {
														//$paid  = $booking->bookingPayment->payment_amount;
														foreach($booking->bookingPayment as $paymentitem)
														{
															$paid =  $paid + $paymentitem->payment_amount;
															
														}
										
														$remainingFinalPayingAmount = $remainingFinalPayingAmount - $paid; 
													}
													
												}
											} ?>
											
							<?php 
							$dofe_discount=0;
							if($booking->is_d_of_e==0) {
								if($booking->payment_status != 'pay on site') { 
								///print_r($booking->bookingPayment);
								
								
									if(!empty($booking->bookingPayment))
									{	
										//$paid  = $booking->bookingPayment->payment_amount;
										foreach($booking->bookingPayment as $paymentitem)
										{
											$paid =  $paid + $paymentitem->payment_amount;
											
										}
									}
									if(isset($paid)) {
										$remainingAmount = $finalTot - $paid; 
									} else {
										$remainingAmount = $finalTot;
									}
								}
							} 
							if($booking->is_d_of_e==1) {
								$idofe = 1;
								$doef = $booking->bookingPrices->d_of_e;
								$vat = $booking->bookingPrices->tax;
								$payingAmont  = ($booking->number_of_adults * $doef) + ($booking->number_of_under_15 * $doef) + ($booking->number_of_under_5 * $doef);
								$finalPayingAmount = $totalDay * $payingAmont;
								$finalPayingAmountWithVat = $finalPayingAmount + $finalPayingAmount *$vat/100;
								if($booking->payment_status != 'pay on site') { 
									//$paid = Booking::model()->getPayment($booking->id);
									
									if(!empty($booking->bookingPayment))
									{	
										//$paid  = $booking->bookingPayment->payment_amount;
										foreach($booking->bookingPayment as $paymentitem)
										{
											$paid =  $paid + $paymentitem->payment_amount;
											
										}
									}

									if(isset($paid)) {
										$remainingFinalPayingAmount = $finalPayingAmountWithVat - $paid; 
									} else {
										$remainingFinalPayingAmount=$finalPayingAmountWithVat;
									}
									
								}
								
								$dofe_discount = $finalTot  - $finalPayingAmount;
								if($dofe_discount<0)
									$dofe_discount = 0;
							}
						?>
																		
											<tr class='<?php if($booking->is_seen){ echo "booking-seen"; } ?>' >
												<td><?php echo 'ACPBK-' . $booking->id; ?>--
												
												</td>
												<td><?php echo date("l jS \of F, Y", strtotime($booking->visit_date)); ?></td>
												<td><?php echo date("l jS \of F, Y", strtotime($booking->return_date)); ?></td>
												<td><?php echo isset($booking->number_of_adults) ? $booking->number_of_adults : '0'; ?></td>
												<td><?php echo isset($booking->number_of_under_15) ? $booking->number_of_under_15 : '0'; ?></td>
												<td><?php echo isset($booking->number_of_under_5) ? $booking->number_of_under_5 : '0'; ?></td>
												<td><?php echo isset($booking->no_of_dogs) ? $booking->no_of_dogs : '0'; ?></td>
												<td><?php echo isset($booking->phone) ? $booking->phone : 'Not Available'; ?></td>
												<td>
													<?= trim(($booking->car_reg1 ?? '') . ' ' . ($booking->car_reg2 ?? '')) ?: '-' ?>
												</td>
												<td><?php echo isset($booking->additional_notes) ? $booking->additional_notes : 'None'; ?></td>
												
												
												
												
												<td>
												
												<?php echo $booking->payment_status == 'pay on site' ? "£0" : "£". $paid; ?> 
												
												<?php
												
												$pay_inform = $bookingobj->getPaymenthistorymyaccount($booking->id);
												
												if($pay_inform!='No Data Found')
												{ ?>
													<div class="viewpsection">
														Click <span class="viewspan" id="p<?= $booking->id;?>">here</span> for Detail
													</div>
													<div id="p<?= $booking->id;?>details" class="view_payment_details" style="display:none;">
													<div class="view_payment_details_close">X
													</div>
														<?php
															echo $pay_inform; 
														?>
													</div>
												<?php }	?>
												
												</td>
							<?php if($booking->is_d_of_e) 
							{ ?>
									<?php if ($booking->payment_status == 'pay on site') 
									{ 
												//echo $finalPayingAmountWithVat;
												
												/* if($booking->is_seen){
													$finalPayingAmountWithVat = 0;
												} */
												
												
												if($finalPayingAmountWithVat>0)
													$pendingtxt = '£';
												 else 
													$pendingtxt = '£';
												
												
												
												?>
										<td><?php 
												if($booking->is_seen)
												{
															echo '£0';
												}
												else
												{	
															echo $pendingtxt. number_format((float)$finalPayingAmountWithVat , 2, '.', ''); 
												}?>
														
										</td>
										<td><?php echo "£".number_format((float)$finalPayingAmount*$booking->bookingPrices->tax/100 , 2, '.', '') ; 
														$vatamount = $finalPayingAmount*$booking->bookingPrices->tax/100 ;
														?> </td>
										<td><?php echo "£".$dofe_discount ; ?></td>
										<td><?= "£".number_format((float)$finalPayingAmount+$vatamount , 2, '.', '');?><?php /* echo "<b>Pay</b> £".$finalTot +$vatamount  .'/ <b>After DofE Discount</b> £'.number_format((float)$finalPayingAmount+$vatamount , 2, '.', ''); */ ?></td>
												<?php 
									} else 
									{
												
															if($remainingFinalPayingAmount>0)
																	$pendingtxt = '£';
																else 
																	$pendingtxt = '£';

													?>
													<td><?php
													 if($booking->is_seen){
														echo '£0';
													}
													else
													{	
														echo $pendingtxt. $remainingFinalPayingAmount;
													}	

													?></td>
													<td><?php echo "£".number_format((float)$finalPayingAmount*$booking->bookingPrices->tax/100 , 2, '.', '') ; 
													$vatamount = $finalPayingAmount*$booking->bookingPrices->tax/100 ;
													
													?> </td>
													<td class="doef-column"><?php echo "£".$dofe_discount ; ?></td>
													<td><?= "£".number_format((float)$finalPayingAmount+$vatamount , 2, '.', '');?> <?php /* echo "<b>Pay</b> £".$finalTot + $vatamount .'/ <b>After DofE Discount</b> £'.$finalPayingAmount+$vatamount; */ ?></td>
											   <?php 
									} ?>
										<td>
											<?php
											
											
											if (strtotime($booking->visit_date) > strtotime(date('Y-m-d'))) { ?>
														<a class="btn-info btn" href="<?=Yii::$app->urlManager->createAbsoluteUrl('bookings/update');?>?id=<?php echo $booking->id; ?>" >Update Booking</a>
														<a class="btn-info btn" href="<?=Yii::$app->urlManager->createAbsoluteUrl('bookings/sendbookingemail');?>?id=<?php echo $booking->id; ?>" >Send Confirmation Email</a>
													<?php 
											} ?>
											<?php if ($booking->payment_status == 'pay on site' || $finalPayingAmount != $remainingFinalPayingAmount) { 
													if($remainingFinalPayingAmount>0 && $booking->is_seen=='0')
														{?>
													
														<a title = "<?php echo "£". $remainingFinalPayingAmount?>" class="btn-info btn" 
														href="<?=Yii::$app->urlManager->createAbsoluteUrl('payments/dopayment');?>?q=<?= base64_encode($booking->id) . '&s=' . base64_encode($remainingFinalPayingAmount); ?>" >Pay your trip</a>
													<?php 
														}
													
													} ?>
												</td>
											<?php 
							} 
							else 
							{
								if ($booking->payment_status == 'pay on site') 
								{
												
													
									if($finalTot>0)
										$pendingtxt = '£';
									else 
										$pendingtxt = '£';

									?>
									<td ><?php 		 if($booking->is_seen)
														{ echo '£0';}
													else
														{ echo $pendingtxt. $finalTot;}?>
									</td>
									<td ><?php echo "£0" ; ?> </td>
									<td class="doef-column"><?php echo "£".$dofe_discount ; ?></td>
									<td ><?php echo "£".$finalTot; ?></td>
												<?php 
								} 
								else 
								{
													
									if($remainingAmount>0)
										$pendingtxt = '£';
									else 
										$pendingtxt = '£';
									?>
									<td ><?php 		if($booking->is_seen)
														echo '£0';
													else
													// echo $pendingtxt. $remainingAmount;
													echo $result = str_replace('-','-£',$remainingAmount);

													 ?>
													 </td>
													<td ><?php echo "£0" ; ?> </td>
													<td class="doef-column"><?php echo "£".$dofe_discount ; ?></td>
													<td ><?php echo "£".$finalTot; ?></td>
												<?php } ?>
												<td>
													<?php if (strtotime($booking->visit_date) > strtotime(date('Y-m-d'))) { 

														
														if ($booking->payment_status == 'pay on site' || $finalTot != $remainingAmount) {
														?>
														<a class="btn-info btn" href="<?=Yii::$app->urlManager->createAbsoluteUrl('bookings/update');?>?id=<?php echo $booking->id; ?>" >Update Booking</a>
														<?php } ?>
														<a class="btn-info btn" href="<?=Yii::$app->urlManager->createAbsoluteUrl('bookings/sendbookingemail');?>?id=<?php echo $booking->id; ?>" >Send Confirmation Email</a>
													<?php }   ?>
													<?php if ($booking->payment_status == 'pay on site' || $finalTot != $remainingAmount) { 
													
													/* if($remainingAmount==0)
														$remainingAmount  = $finalTot;
													
													echo $finalTot; */
													
													
													if($remainingAmount>0 && $booking->is_seen=='0')
														{?>
														<a title = "<?php echo "£".$remainingAmount; ?>" class="btn-info btn" href="<?=Yii::$app->urlManager->createAbsoluteUrl('payments/dopayment');?>?q=<?= base64_encode($booking->id) . '&s=' . base64_encode($remainingAmount); ?>" >Pay your trip</a>
													<?php 
														}
													} ?>
												</td>
											<?php 
							} ?>
												
											</tr>
													
<?php



										}		
							 }	
							 
							else {
								?>
								<tr>
									<td colspan="14" style="text-align: center;font-size: 18px;">
										No Record Found.
									</td>
								</tr>
							<?php } ?>
										
													
													
												</tbody>
											</table>
										</div>
									</div>
									
								</div>
								
							</div>
							
							
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<?php
	if($idofe==0)
	{ ?>
<style>
.doef-column{display:none;}

</style>
		
	<?php }	
	?>


<?php 

$script = <<< JS
 $(document).ready(function(){ 
       
		
		$('#bookingtype').change(function () {  
			
				var bookingtype = $(this).val();  
				location.href= bookingtype;	
				
            });
		$('.viewspan').click(function () {  
			
				$(".view_payment_details").hide();  
				var viewspanid = $(this).attr('id');  
				
				
				$("#"+viewspanid+"details").show();  
				
				
            });	
			$('.view_payment_details_close').click(function () {  
			
				$(".view_payment_details").hide();  
				 
				
				
            });	
			
			
    });
JS;
$this->registerJs($script);
?>

	