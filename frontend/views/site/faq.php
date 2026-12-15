<?php
use common\widgets\FaqWidget; 
$homeUrl = Yii::$app->homeUrl;
?>

<div class="view-banner">
		<img src="<?=$homeUrl?>/img/faq_banner.jpg" alt="">
		<div class="inner-content">
        <div class="inner-content">
            <div class="title-wrapper">
                <h2 class="title"> ACP Frequently Asked Questions </h2>
            </div>
            </div>
		</div>
	</div>
	<div class="breadcrumb">
					<div class="container">
						<ul class="breadcrumb">
						<li>
							<a href="<?= Yii::$app->homeUrl ?>"> <span>Home</span></a>
							<i class="fa fa-angle-right"></i>
						</li>
						<li>
							<span>FAQ</span>
						</li>
					</ul>
					</div>
	</div>
	
	<div class="faq-inner-page">
	<section class="faq-sec">
			<div class="container">
				<div class="faq-content">
					<!-- <h4> Frequently Asked <strong>Questions, information</strong> </h4> -->
					<h4> Frequently Asked <strong>Questions</strong> </h4>
					<!-- <p style="text-align: left;">
					Please note, the gates are shut overnight between 10:30pm and 6:30am. We are able to take payment in advance of your stay. Simply create an account on our website with the same email address used to make the booking and you will be able to amend your booking and make payment. Alternatively, you can make payment on site but we are only able to accept cash on site.		
					<span>PLEASE NOTE: , Your refund will be minus (deposit) as your deposit is non-refundable.</span>
					</p> -->
				</div>
			
		<?= FaqWidget::widget() ?>
		</div>
	</section>
	</div>	