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
use common\models\Order;
use common\widgets\EnquiryProductWidget;  
use yii\widgets\LinkPager;

$Orderobj = new Order();

AppAsset::register($this);

$homeUrl = Yii::$app->homeUrl;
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
				 <div class="subtitle">Welcome to ACP Order</div>
				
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
							<span>ACP Orders </span>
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
				<button class="nav-link " id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-booking1" type="button" role="tab" aria-controls="nav-profile" aria-selected="false" onclick="location.href='<?= Yii::$app->urlManager->createAbsoluteUrl('bookings/userbookings');?>'">
					<div class="acp-img">
						<img src="<?=$homeUrl?>/img/acp-booking.png"> 
					</div>
					<span>Your ACP Bookings</span> 
				</button>
				<button class="nav-link active" id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-order1" type="button" role="tab" aria-controls="nav-profile" aria-selected="false" onclick="location.href='<?= Yii::$app->urlManager->createAbsoluteUrl('bookings/userorders');?>'">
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
			
			
		<div class="container">
			<div class="dashboard-page">
				<div class="row">
					<div class="col-lg-12">
						<div class="tab-content" id="nav-tabContent">						

							<div class="tab-pane fade active show" id="nav-order" role="tabpanel" aria-labelledby="nav-home-tab">
								
								<div class="dashboard-block">
									
									<div class="booking-detail">
										<h4>  Your ACP Order Details</h4>
										<div class="table-responsive booking-table">
											<table>
												<thead>
													<tr>
														<th>Order Number</th>
														<th>Ordered Items</th>
														<th>Paid Amount	</th>
														<th>Order Date</th>
														<th>Delivery Status</th>
														
													</tr>
												</thead>
												<tbody>
												
								<?php		
																
									if(!empty($OrderModel)) 
									{
										foreach ($OrderModel as $order) 
										{ 
											$myorder = new Order();
											$orderitemdata = $myorder->getorderitemdata($order->id,$order->product_id);
											
											?>
											
											<tr class="active" style="text-align: center;">
												<td scope="row" width="12%"><?php echo 'ACPOR-' . $order->id; ?></td>
												<td>
												<?php
											if($order->product_id==0)
											{		
												if(count($orderitemdata)>0)
												{ ?>		
													<div class="order-items">
													  <div class="item-head">
														<div class="item-image">Image</div>
														<div class="item-name">Name</div>
														<div class="item-qty">Quantity</div>
														<div class="item-price">Price</div>
														<div class="item-total">Total</div>
													  </div>
													<?php 
													$subtotal = 0;
													foreach($orderitemdata as $oitems)
													{ 
													$subtotal += $oitems['row_total']
													?>
													<div class="item-head-row">
														<div class="item-image"><img width ="100" height="50" src="<?php echo $homeUrl . '/backend/web/uploads/' . $oitems['product_image']; ?>" ></div>
														<div class="item-name"><?= $oitems['product_title']?></div>
														<div class="item-qty"><?= $oitems['ordered_qty']?></div>
														<div class="item-price">&pound;<?= $oitems['item_price']?></div>
														<div class="item-total">&pound;<?= $oitems['row_total']?></div>
													</div>	
													<?php 
													}
													
													?>
													<div class="item-head-row-total">Order Total: &pound;<?= $subtotal?></div>
													</div>
												<?php }
											}	
											else
											{
												echo $orderitemdata;
											}			
												?>
												</td>
												<td><?= '&pound' . $order->productPayment->payment_amount; ?>
												<?php
												
													$pay_inform = $Orderobj->getPaymenthistorymyaccount($order->id);
												
													if($pay_inform!='No Data Found')
													{ ?>
														<div class="viewpsection">
															Click <span class="viewspan" id="p<?= $order->id;?>">here</span> for Detail
														</div>
														<div id="p<?= $order->id;?>details" class="view_payment_details" style="display:none;">
														<div class="view_payment_details_close">X
														</div>
															<?php
																echo $pay_inform; 
															?>
														</div>
													<?php }	?>
												
												
												</td>
												
												<?php /* <td><?= $order->productPayment->payment_status; ?></td> */ ?>
												<td><?= date('Y-m-d h:iA',strtotime($order->create_at)); ?></td>
												<td><?= $order->status; ?></td>
											</tr>
																	
										<?php
										}
										

									}
									else
									{ ?>
										<tr>
													<td colspan="6" style="text-align: center;font-size: 18px;">
														No Record Found.
													</td>
												</tr>
									
									<?php }	 ?>	

												
													<?php /* <tr>
														<td>#1</td>
														<td>ACP Camping Hat</td>
														<td>£20</td>
														<td>Done</td>
														<td>23-04-2024</td>
														<td>Delivered</td>
														
													</tr>
													<tr>
														<td>#2</td>
														<td>ACP Camping Hat</td>
														<td>£20</td>
														<td>Done</td>
														<td>23-04-2024</td>
														<td>Delivered</td>
														
													</tr>
													<tr>
														<td>#3</td>
														<td>ACP Camping Hat</td>
														<td>£20</td>
														<td>Done</td>
														<td>23-04-2024</td>
														<td>Delivered</td>
														
													</tr>
													<tr>
														<td>#4</td>
														<td>ACP Camping Hat</td>
														<td>£20</td>
														<td>Done</td>
														<td>23-04-2024</td>
														<td>Delivered</td>
														
													</tr> */ ?>
												</tbody>
											</table>
											<div class="pager-section">
											<?php
													echo LinkPager::widget([
													'pagination' => $pagination,
												]);	
												?>
											</div>	
										</div>
									</div>
									
									<?= EnquiryProductWidget::widget() ?>
									
									
									
								</div>
							</div>
							
							
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
<?php 

$script = <<< JS
 $(document).ready(function(){ 
       
		
		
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

	