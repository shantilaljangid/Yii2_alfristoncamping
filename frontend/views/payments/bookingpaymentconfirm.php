<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \frontend\models\SignupForm $model */

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

$this->title = 'Payment Success';
$this->params['breadcrumbs'][] = $this->title;

// --- GTM dataLayer payload, built safely from raw GET params ---
$gtmFlags = JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP;

$gtmTxnId   = $paypalresponses['tx']  ?? ($paypalresponses['txn_id'] ?? '');
$gtmAmount  = isset($paypalresponses['amt']) ? (float) $paypalresponses['amt'] : 0;
$gtmCurrency = $paypalresponses['cc'] ?? '';
$gtmStatus  = $paypalresponses['st'] ?? '';
$gtmBookingId = $paypalresponses['cm'] ?? ''; // custom field, currently used as booking ref

?>

<script>
	window.dataLayer = window.dataLayer || [];
	dataLayer.push({
		'event': "purchase",
		'ecommerce': {
			'transaction_id': <?= json_encode($gtmTxnId, $gtmFlags) ?>,
			'value': <?= json_encode($gtmAmount, $gtmFlags) ?>,
			'currency': <?= json_encode($gtmCurrency, $gtmFlags) ?>,
			'items': [
				{
					'item_id': <?= json_encode($gtmBookingId, $gtmFlags) ?>,
					'item_name': "Camping Booking",
					'item_category': "Accommodation",
					'price': <?= json_encode($gtmAmount, $gtmFlags) ?>,
					'quantity': '1'
				}
			]
		}
	});
</script>

<div class="booking-banner">

		<div class="inner-content">

			<div class="title-wrapper">
				<?php /* <h2 class="title">CREATE YOUR ACP BOOKING</h2> */ ?>
			</div>
		</div>
	</div>

	<div class="breadcrumb">
					<div class="container">
						<ul class="breadcrumb">
						<li>
							<a href="<?= Yii::$app->urlManager->createAbsoluteUrl('');?>"> <span>Home</span></a>
							<i class="fa fa-angle-right"></i>
						</li>
						<li>
							<span>Payment success</span>
						</li>

					</ul>
					</div>
				</div>
	<section class="booking-page">
		<div class="container">
		
	
			
				<div class="message-success">
				Your Payment has been completed successfully.
				</div>	
			
			<div class="row">
				<div class="col-md-12 success-section">
					
						<div class="heading">
							<div class="subtitle">Please find below Payment Details</div>
						
						</div>
				<div class="payment-success-outer">		
					<table class="payment-success">
						<tbody>
							
					<?php
					foreach($paypalresponses as $key => $value)
					{ 
						   if($key=='st')	
							   $key = 'Status';
						   
						   if($key=='cc')
								$key = 'Currency';
							if($key=='amt')
								$key = 'Amount';
							
							
						  if($key=='q' || $key=='cm')
							  continue;
						  
						  $key = ucfirst(str_replace('_',' ',$key));
							?>
							<tr>
								<td class="message-head"><?= $key ?>:</td>							
								<td><?= $value ?></td>
							</tr>	
					<?php 
					} ?>
						</tbody>
					</table>	
				
           
				</div>
					</div>
				</div>

			</div>
		</div>
	</section>
	
	