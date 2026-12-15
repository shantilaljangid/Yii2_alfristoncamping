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
use common\widgets\EnquiryProductWidget;  

AppAsset::register($this);

$homeUrl = Yii::$app->homeUrl;
?>

<div class="dashboard-banner">

		<div class="inner-content">

			<div class="title-wrapper">
				<!-- <h2 class="title">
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
				
				<?= $salutation.' '.$userModel->firstname ?> </h2> -->
				 <!-- <div class="subtitle">Welcome to ACP User information</div> -->
				 <div class="subtitle">Welcome to your Customer Account</div>
				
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
							<span>ACP User Information </span>
						</li>

					</ul>
		</div>
	</div>
	<div class="dashboard-tabs">
		<nav class="side-tabs">
			<div class="nav nav-tabs" id="nav-tab" role="tablist">
				<button class="nav-link active" id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-user1" type="button" role="tab" aria-controls="nav-home" aria-selected="true" onclick="location.href='<?= Yii::$app->urlManager->createAbsoluteUrl('bookings/userinformation');?>'">
					<div class="acp-img">
						<img src="<?=$homeUrl?>/img/acp-user.png">
					</div>
					<span>ACP User information</span>
				</button>
				<button class="nav-link" id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-booking1" type="button" role="tab" aria-controls="nav-profile" aria-selected="false" onclick="location.href='<?= Yii::$app->urlManager->createAbsoluteUrl('bookings/userbookings');?>'">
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
		<div class="container">
			<div class="dashboard-page">
				<div class="row">
					<div class="col-lg-12">
						<div class="tab-content" id="nav-tabContent">
							<div class="tab-pane fade active show" id="nav-user" role="tabpanel" aria-labelledby="nav-home-tab">
								
								<div class="user-information">
									<h4>ACP User Information</h4>

									<div class="dashboard-user">
										<div class="user-field">
											<b>Name:</b>
											<span><?php echo $userModel->firstname; ?> <?php echo $userModel->lastname; ?></span>
										</div>
										<div class="email-field">
											<b>Email id:</b>
											<span><?php echo $userModel->email; ?></span>
										</div>

									</div>
									<div class="user-btn">
										<a href="<?= Yii::$app->urlManager->createAbsoluteUrl('site/changepassword');?>" class="btn-theme">ACP Change Password</a>
										<a href="<?= Yii::$app->urlManager->createAbsoluteUrl('bookings/create');?>" class="btn-yellow">Book your next trip</a>
									</div>
								</div>
								<div class="dashboard-block">
									<p>
										<!-- Welcome to <span>Alfriston Camping Park</span> and thank you for choosing ACP for your camping trip, plus of
										course taking the time to register and use our customer login. -->
										Welcome to the Alfriston Camping Park customer Login.
									</p>
									<p>
										<!-- You are welcome to add a note to your booking, (Example) change the date or maybe numbers in your booking, or simply add a note to us about your booking.
										You can also see any camping products you have purchased, plus delivery status. Please note, you cannot alter any part of a booking
                                        that has gone past it's arrival date. -->
										Under Your ACP Bookings, you can amend your existing bookings. For example, amend the number of people or change the dates. You can also pay the balance of your trip in advance of arrival if you wish to.
									</p>
									<p>
										<!-- You are also welcome to pay for your booking using any debit or credit card, simply click the 'pay your booking button',
										Once your booking is paid your payment will be reflected in the PAYMENT STATUS section, Please Note: You do not need a PAYPAL account, just pay as
                                        guest when you get to the next screen (sometimes it might say pay by credit\debit card. -->
										For any questions, please contact us on bookings@alfristoncamping.com, or simply reply to your confirmation email and we will get back to you as soon as possible.


									<!-- </p>
                                    You are also welcome to to ask Bethan for a link to be sent to your email.
									<p> -->

										<!-- <b>
											Please view our exciting new camping sales, get your very own ACP camping Mug to take home to remember your camping adventure at ACP.
										</b> -->
									</p>
									<?= EnquiryProductWidget::widget() ?>
									
								</div>
							</div>
							
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
<?php /*	
	
<div class="login-banner">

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
				 <div class="subtitle">Welcome to ACP User information</div>
				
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
							<span>ACP User Information </span>
						</li>

					</ul>
					</div>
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
			
		<div class="dashboard-page">
			<div class="row">

				<div class="col-lg-3">
					<nav class="side-tabs">
						<div class="nav nav-tabs" id="nav-tab" role="tablist">
							<button class="nav-link active" id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-user1" type="button" role="tab" aria-controls="nav-home" aria-selected="true" onclick="location.href='<?= Yii::$app->urlManager->createAbsoluteUrl('bookings/userinformation');?>'">ACP User information</button>
							<button class="nav-link" id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-booking1" type="button" role="tab" aria-controls="nav-profile" aria-selected="false" onclick="location.href='<?= Yii::$app->urlManager->createAbsoluteUrl('bookings/userbookings');?>'">Your ACP Bookings </button>
							<button class="nav-link" id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-order1" type="button" role="tab" aria-controls="nav-profile" aria-selected="false" onclick="location.href='<?= Yii::$app->urlManager->createAbsoluteUrl('bookings/userorders');?>'">Your ACP Orders </button>
						</div>
					</nav>
				</div>
				<div class="col-lg-9">
					<div class="right-side">
						<div class="tab-content" id="nav-tabContent">
							<div class="tab-pane fade active show" id="nav-user" role="tabpanel" aria-labelledby="nav-home-tab">
								
								<div class="user-information">
									<h4>ACP User Information</h4>
									<p><b>Name:</b> <?php echo $userModel->firstname; ?> <?php echo $userModel->lastname; ?></p>
									<p><b>Email-id: </b><?php echo $userModel->email; ?></p>
									<div class="user-btn">
										<a href="<?= Yii::$app->urlManager->createAbsoluteUrl('site/changepassword');?>" class="btn-theme">ACP Change Password</a>
										<a href="<?= Yii::$app->urlManager->createAbsoluteUrl('bookings/create');?>" class="btn-yellow">Book your next trip</a>
									</div>
								</div>
								<div class="dashboard-block">
									<p>
										Welcome to <span>Alfriston Camping Park</span> and thank you for choosing ACP for your camping trip, plus of
										course taking the time to register and use our customer login.
									</p>
									<p>
										You are welcome to add a note to your booking, (Example) change the date or maybe numbers in your booking, or simply add a note to us about your booking.
										You can also see any camping products you have purchased, plus delivery status. Please note, you cannot alter any part of a booking
                                        that has gone past it's arrival date.
									</p>
									<p>
										You are also welcome to pay for your booking using any debit or credit card, simply click the 'pay your booking button',
										Once your booking is paid your payment will be reflected in the PAYMENT STATUS section, Please Note: You do not need a PAYPAL account, just pay as
                                        guest when you get to the next screen (sometimes it might say pay by credit\debit card.

									</p>
                                    You are also welcome to to ask Bethan for a link to be sent to your email.
									<p>

										<b>
											Please view our exciting new camping sales, get your very own ACP camping Mug to take home to remember your camping adventure at ACP.
										</b>
									</p>
									<div class="customer-product">
										<h3> ACP Trending Products, You Might Like The Look Of : Enquiry Now</h3>
										<div class="row">
											<div class="col-md-6 col-lg-3">
												<div class="trending-block">
													<div class="trending-img hover-img">
														<img src="<?=$homeUrl?>/img/product1.png">
													</div>
													<div class="trending-content">
														<h3>ACP Camping Hat</h3>
														<div class="price-product">£20</div>
														<div class="add-to-cart">
															<a href="" class="addtocart"> Enquiry Now </a>
														</div>
													</div>
												</div>
											</div>
											<div class="col-md-6 col-lg-3">
												<div class="trending-block">
													<div class="trending-img hover-img">
														<img src="<?=$homeUrl?>/img/product2.png">
													</div>
													<div class="trending-content">
														<h3>17 Inch Kettle Steel BBQ</h3>
														<div class="price-product">£20</div>
														<div class="add-to-cart">
															<a href="" class="addtocart"> Enquiry Now </a>
														</div>
													</div>
												</div>
											</div>
											<div class="col-md-6 col-lg-3">
												<div class="trending-block">
													<div class="trending-img hover-img">
														<img src="<?=$homeUrl?>/img/product3.png">
													</div>
													<div class="trending-content">
														<h3>2 Person Camping Tent</h3>
														<div class="price-product">£20</div>
														<div class="add-to-cart">
															<a href="" class="addtocart"> Enquiry Now </a>
														</div>
													</div>
												</div>
											</div>
											<div class="col-md-6 col-lg-3">
												<div class="trending-block">
													<div class="trending-img hover-img">
														<img src="<?=$homeUrl?>/img/product1.png">
													</div>
													<div class="trending-content">
														<h3>Fire Pits With Design</h3>
														<div class="price-product">£20</div>
														<div class="add-to-cart">
															<a href="" class="addtocart"> Enquiry Now </a>
														</div>
													</div>
												</div>
											</div>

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
	
	<?*/ ?>