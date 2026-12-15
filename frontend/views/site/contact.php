<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \frontend\models\ContactForm $model */

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;
use yii\captcha\Captcha;
use frontend\models\ContactForm;


$Contactmodel = new ContactForm();
$supportEmail = Yii::$app->params['supportEmail'];
$homeUrl = Yii::$app->homeUrl;

$this->title = 'Contact Us';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="view-banner">
    <img src="<?= $homeUrl ?>/img/slider1.jpg" alt="Contact Us">
    <div class="inner-content">
        <div class="title-wrapper">
            <h1 class="title">Contact Us</h1>
        </div>
    </div>
</div>
<div class="breadcrumb">
    <div class="container">
        <ul class="breadcrumb">
            <li>
                <a href="<?= Yii::$app->homeUrl ?>"><span>Home</span></a>
                <i class="fa fa-angle-right"></i>
            </li>
            <li><span>Contact Us</span></li></ul>
    </div>
</div>
<section class="contact-sec" id="contact">
			<div class="container">
		
			<?php if (Yii::$app->session->hasFlash('success')): ?>
                <div id="contact-success" class="message-success">
                    <?= Yii::$app->session->getFlash('success') ?>
                </div>
            <?php endif; ?>
			
				<div class="row">
					<div class="col-lg-6">
						<div class="contact-form">
						
							<h2 class="title">ACP Enquiries 
							 <?php
				
								if(isset($_GET['pname']))
								{
									echo '<br/>for '. base64_decode($_GET['pname']);
								}	
								?>
							</h2>
							
							
			<?php $form = ActiveForm::begin(['id' => 'contact-form','action'=>'/site/contact-page']); ?>
			 <?= Html::textInput('website', '', ['style' => 'display:none']); ?>

                <?= $form->field($Contactmodel, 'name')->textInput(['placeholder' => 'Name'])->label(false) ?>

                <?= $form->field($Contactmodel, 'email')->textInput(['placeholder' => 'Email'])->label(false) ?>
                <?php
				$productname='';
				if(isset($_GET['pname']))
				{
					 $productname = base64_decode($_GET['pname']);
					 
				}	
				?>
				<input type="hidden" name="pname" value="<?php echo $productname; ?>" />
                <?= $form->field($Contactmodel, 'message')->textarea(['rows' => 6,'placeholder' => 'Message'])->label(false) ?>

                
				
				<?= $form->field($Contactmodel, 'verifyCode')->widget(Captcha::class, [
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

									$('#contactform-verifycode-image').yiiCaptcha('refresh');
								})
							"); ?>
							

				<div class="col-md-12">
									
				
                    <?= Html::submitButton('SEND MESSAGE', ['class' => 'conatct-btn', 'name' => 'contact-button']) ?>
                </div>

            <?php ActiveForm::end(); ?>
			
						</div>
					</div>
					<div class="col-lg-6">
						<div class="contact-right">
							<h2 class="title">Have questions? Ready to help!</h2>
							<div class="contact-block">
								<img src="<?=$homeUrl?>/img/call.svg" alt="">
								<div class="contact-detail">
									<div class="contact-title">Feel free to get in touch?</div>
									<a href="javascript:void(0);">Leave Your Question here</a>
								</div>
							</div>
							<div class="contact-block">
								<img src="<?=$homeUrl?>/img/email.svg" alt="">
								<div class="contact-detail">
									<div class="contact-title">How can we help you?</div>
									<a href="mailto:<?= $supportEmail?>"><?= $supportEmail?></a>
								</div>
							</div>
							<div class="contact-block contact-location">
								<img src="<?=$homeUrl?>/img/location.svg" alt="">
								<div class="contact-detail">
									<div class="contact-title">Address</div>
									<p>Pleasant Rise Farm Alfriston Camping Park Polegate East Sussex BN26 5TN</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>

<?php
    $this->registerJs("
        setTimeout(function () {
            $('#contact-success').fadeOut(500);
        }, 5000); // 5000 = 5 seconds
    ");
?>



<?php 
$script = <<< JS
$( document ).ready(function() {
    $('#contact-form').on('beforeSubmit', function() {
        $('.conatct-btn').prop('disabled', true).html('Sending...');
    });
}); 
JS;
$this->registerJs($script);
?>
