<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \frontend\models\SignupForm $model */

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;
use yii\captcha\Captcha;


$this->title = 'Change Your password';
$this->params['breadcrumbs'][] = $this->title;
?>


<div class="login-banner">

		<div class="inner-content">

			<div class="title-wrapper">
				<h2 class="title">Change Your password </h2>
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
							<span>Change Your password</span>
						</li>

					</ul>
					</div>
				</div>
				
<section class="contact-sec login-page">

<?php
			if(Yii::$app->session->getFlash('success')!='')
			{	?>
			
				<div class="message-success">
				<?php
					echo Yii::$app->session->getFlash('success');
					
					?>
					 
					 
					 <?php 
						$script = <<< JS
						$(document).ready(function(){							
							setTimeout(function(){
							
								$('#changepassword-oldpassword').val('');
								$('#changepassword-password').val('');
								$('#changepassword-verifypassword').val('');								
							 }, 200); 		
						}); 
						JS;
						$this->registerJs($script);
					?>



				</div>	
					
			<?php }
			?>
			
			
			<div class="container">
				<div class="row">
						<div class="contact-form forgot-form">
							<!-- <div class="heading">
						<div class="subtitle">CHANGE YOUR</div>
						<h2>ACP password </h2>
					</div> -->
					 <?php $form = ActiveForm::begin(['id' => 'reset-password',
							'enableAjaxValidation' => false]); ?>
								<div class="col-md-12">
									<div class="form-group password">										
										<?= $form->field($model, 'oldPassword',[
                     'inputOptions' => ['placeholder' => 'Old password']])->passwordInput(['autofocus' => false])->label(false) ?>
					 
									</div>
								</div>
								<div class="col-md-12">
									<div class="form-group password">										
										<?= $form->field($model, 'password',[
                     'inputOptions' => ['placeholder' => 'New password']])->passwordInput(['autofocus' => false])->label(false) ?>
					 
									</div>
								</div>
								<div class="col-md-12">
									<div class="form-group password">
										
										<?= $form->field($model, 'verifypassword',[
                     'inputOptions' => ['placeholder' => 'Confirm password']])->passwordInput(['autofocus' => false])->label(false) ?>
									</div>
								</div>
								<div class="col-md-12">
								 <?= Html::submitButton('Update Password', ['class' => 'login-btn', 'name' => 'signup-button']) ?>	
								 </div>
								
							<?php ActiveForm::end(); ?>
						</div>
					
				</div>
			</div>
		</section>
