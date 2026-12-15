<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \frontend\models\ContactForm $model */

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;
use yii\captcha\Captcha;

$this->title = 'Frankies Firewood Contact';
$this->params['breadcrumbs'][] = $this->title;
$homeUrl = Yii::$app->homeUrl;
?>
<div class="view-banner">
		<img src="<?=$homeUrl?>/img/frankiesfirewood-contact_banner.jpg" alt="">
		<div class="container">
			<div class="inner-content">

				<div class="title-wrapper">
					<h2 class="title">Contact Frankies firewood</h2>
					<!-- <div class="frankies-btn">
						<a href="" class="read-more">07432251338</a>
					</div> -->
				</div>
			</div>
		</div>
	</div>

 <div class="breadcrumb">
		<div class="container">
			<ul class="breadcrumb">
				<li>
					<a href="<?= $homeUrl?>"> <span>Home</span></a>
					<i class="fa fa-angle-right"></i>
				</li>
				<li>
					<span>Contact Us </span>
				</li>

			</ul>
		</div>
	</div>
	<section class="booking-page frankies-page">
<style>
.frankies-page h2 {
  text-align: left;
  font-size: 16px;
  line-height: normal;
}
</style>
		<div class="container">
				<?php /* <div class="frankies-page-border-line">
					<p> 
					We can deliver a load of logs (3 wheelie bins) with free delivery and stacking service within a 15 mile radius of Alfriston. 
					</p><br>
					<p>
					Larger quantities and kindling available. Deliveries further than 15 miles from Alfriston may require a minimum order quantity. 
					</p>
				</div> */ ?>

			<div class="row">
				<div class="col-md-12">
					<div class="contact-form">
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
				

						<div class="heading">
							<h2 class="title"><?php /* Truck load or Builders Ton Bag Delivered & Stacked FREE delivery (30 miles radius of Alfriston) */?>
							

								We can deliver a load of logs (3 wheelie bins) with free delivery and stacking service within a 15 mile radius of Alfriston.
<br/><br/>
								Larger quantities and kindling available. Deliveries further than 15 miles from Alfriston may require a minimum order quantity.

							</h2>
						</div>
						
							
								<?php $form = ActiveForm::begin(['id' => 'contact-form']); ?>
								<div class="row">
									<div class="col-md-6">									
										<?= $form->field($model, 'name')->textInput(['placeholder' => 'Full Name'])->label(false) ?>
									</div>	
									<div class="col-md-6">									
										<?= $form->field($model, 'email')->textInput(['placeholder' => 'Email'])->label(false) ?>
									</div>	
									<div class="col-md-6">									
										<?= $form->field($model, 'phone')->textInput(['placeholder' => 'Phone'])->label(false) ?>
									</div>	
									<div class="col-md-6">									
										<?= $form->field($model, 'subject')->textInput(['placeholder' => 'Subject'])->label(false) ?>
									</div>	

									<div class="col-md-12">
										<?= $form->field($model, 'message')->textarea(['rows' => 6,'placeholder' => 'Message'])->label(false) ?>
									</div>									
									<div class="col-md-6">	
									
									<?= $form->field($model, 'verifyCode')->widget(Captcha::class, [
											'template' => '<div class="captcha-block">
											<div class="captcha-sec">
											<div class="captcha-img">{image}</div>
											<div class="captcha-btn">'.Html::button('Refresh captcha', ['id' => 'refresh-captcha']).'</div>
											</div>

											<div class="captcha-field">{input}</div></div>',
										]) ?>
										
										<?php $this->registerJs("
											$('#refresh-captcha').on('click', function(e){
												e.preventDefault();

												$('#frankiescontactform-verifycode-image').yiiCaptcha('refresh');
											})
										"); ?>
							
									</div>	
									<div class="col-md-12">
										<?= Html::submitButton('Send Request', ['class' => 'btn btn-primary conatct-btn', 'name' => 'contact-button']) ?>
									</div>
								</div>
								<?php ActiveForm::end(); ?>						
						
	
					</div>
				</div>

			</div>
		</div>
	</section>
<!-- <section class="help-sec">
	<div class="container">
		<div class="row">
			<div class="heading">
				<img src="<?=$homeUrl?>/img/frankiesfirewood-logo.png" alt="">
				<h2 class="title">Do you have a question?</h2>
			</div>
			<div class="help-block">
				<div class="help-content">
					<img src="<?=$homeUrl?>/img/call-help.svg" alt="">
					 <h3>Feel free to get in touch?</h3>
					 <a href="">Please Call 07432251338 To Order</a>
				</div>
				<div class="help-content">
					<img src="<?=$homeUrl?>/img/mail-help.svg" alt="">
					 <h3>How can we help you?</h3>
					 <a href="">orders@frankiesfirewood.co.uk</a>
				</div>
				<div class="help-content">
					<img src="<?=$homeUrl?>/img/location-help.svg" alt="">
					 <h3>Address</h3>
					 <p>Pleasant Rise Farm Alfriston Camping Park Polegate East Sussex BN26 5TN</p>
				</div>
			</div>
		</div>
	</div>
</section> -->