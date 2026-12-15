<?php

/** @var yii\web\View $this */

use app\widgets\CarouselWidget;

use yii\helpers\Url;
use yii\bootstrap5\ActiveForm;
use yii\captcha\Captcha;
use yii\bootstrap5\Html;
use frontend\models\ContactForm;

$Contactmodel = new ContactForm();

?>


<section class="contact-sec" id="contact">
			<div class="container">
		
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
							
							
			<?php $form = ActiveForm::begin(['id' => 'contact-form','action'=>'/site/contact']); ?>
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