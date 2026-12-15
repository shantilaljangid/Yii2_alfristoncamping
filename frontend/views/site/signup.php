<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \frontend\models\SignupForm $model */

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;
use yii\captcha\Captcha;


$this->title = 'ACP Registration';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="login-banner">

		<div class="inner-content">

			<div class="title-wrapper">

				<h2 class="title"><?= Html::encode($this->title) ?></h2>
				<div class="subtitle">Alfriston Camping Park Near Eastbourne East Sussex Uk</div>
			</div>
		</div>
	</div>
	<section class="booking-page register-page">
	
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
							
								$('#signupform-username').val('');
								$('#signupform-email').val('');
								$('#signupform-password').val('');
								$('#signupform-verifypassword').val('');
								$('#signupform-firstname').val('');
								$('#signupform-lastname').val('');
								$('#signupform-verifycode').val('');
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
				<div class="contact-form">
						<div class="heading">
							<div class="subtitle">Please fill out the following fields to signup:</div>
						
						</div> 
					 <?php $form = ActiveForm::begin(['id' => 'form-signup',
							'enableAjaxValidation' => false]); ?>
						<div class="row">
							
							<div class="col-md-6">
								<div class="form-group">
									
									
									 
									 <?= $form->field($model, 'username',[
                    'inputOptions' => ['placeholder' => 'Username']])->textInput(['autofocus' => false])->label(false) ?>
					
								</div>
							</div>
							
							<div class="col-md-6">
								<div class="form-group">									
									<?= $form->field($model, 'email',[
                     'inputOptions' => ['placeholder' => 'Email']])->textInput(['autofocus' => false])->label(false) ?>
					
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group password">									
									<?= $form->field($model, 'password',[
                     'inputOptions' => ['placeholder' => 'Password']])->passwordInput(['autofocus' => false])->label(false) ?>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group password">
									<?= $form->field($model, 'verifypassword',[
                     'inputOptions' => ['placeholder' => 'Verify Password']])->passwordInput(['autofocus' => false])->label(false) ?>
					 
					

								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<?= $form->field($model, 'firstname',[
                     'inputOptions' => ['placeholder' => 'Firstname']])->textInput(['autofocus' => false])->label(false) ?>
								</div>
							</div>
							
							<div class="col-md-6">
								<div class="form-group">
									<?= $form->field($model, 'lastname',[
                     'inputOptions' => ['placeholder' => 'Lastname']])->textInput(['autofocus' => false])->label(false) ?>
								</div>
							</div>
							<div class="col-md-12">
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

									$('#signupform-verifycode-image').yiiCaptcha('refresh');
								})
							"); ?>
							</div>
							<div class="col-md-12">
							  <?= Html::submitButton('Create Registration', ['class' => 'conatct-btn', 'name' => 'signup-button']) ?>							
							</div>
						</div>
					<?php ActiveForm::end(); ?>
				</div>
				
			</div>
		</div>
	</section>
	<?php /* 
<div class="site-signup">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>Please fill out the following fields to signup:</p>

    <div class="row">
        <div class="col-lg-5">
            <?php $form = ActiveForm::begin(['id' => 'form-signup']); ?>

                <?= $form->field($model, 'username')->textInput(['autofocus' => true]) ?>

                <?= $form->field($model, 'email') ?>

                <?= $form->field($model, 'password')->passwordInput() ?>

                <div class="form-group">
                    <?= Html::submitButton('Signup', ['class' => 'btn btn-primary', 'name' => 'signup-button']) ?>
                </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
*/ ?>