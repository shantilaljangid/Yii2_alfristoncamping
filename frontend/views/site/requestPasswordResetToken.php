<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \frontend\models\PasswordResetRequestForm $model */

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

$this->title = 'Request password reset';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="login-banner">

		<div class="inner-content">

			<div class="title-wrapper">
				<h2 class="title">Forgot password </h2>
				<div class="subtitle">Please fill out your email. A link to reset password will be sent there.</div>
			</div>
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
				</div>	
			<?php }
			?>
			
			<?php
			if(Yii::$app->session->getFlash('error')!='')
			{	?>
			
				<div class="message-error">
				<?php
					echo Yii::$app->session->getFlash('error');
					
					?>
				</div>	
			<?php }
			?>
			<div class="container"> 
				<div class="row">
						<div class="contact-form forgot-form">
						
							<?php $form = ActiveForm::begin(['id' => 'request-password-reset-form']); ?>
								<div class="col-md-12">
									<div class="form-group email">								
										 
										 <?= $form->field($model, 'email',[
                     'inputOptions' => ['placeholder' => 'Enter your email address']])->textInput(['autofocus' => false])->label(false) ?>
					
									</div>
								</div>
								
								<div class="col-md-12">									
									  <?= Html::submitButton('Restore', ['class' => 'login-btn']) ?>
								</div>
								
							 <?php ActiveForm::end(); ?>
						</div>
					
				</div>
			</div>
		</section>
		
<?php /* <div class="site-request-password-reset">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>Please fill out your email. A link to reset password will be sent there.</p>

    <div class="row">
        <div class="col-lg-5">
            <?php $form = ActiveForm::begin(['id' => 'request-password-reset-form']); ?>

                <?= $form->field($model, 'email')->textInput(['autofocus' => true]) ?>

                <div class="form-group">
                    <?= Html::submitButton('Send', ['class' => 'btn btn-primary']) ?>
                </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div> */ ?>
<style>
.message-error {
  color: red;
  border: 1px solid;
  padding: 1px;
  text-align: center;
  font-size: 16px;
  background: #ff00000f;
  margin: 5px 50px 10px;
}
</style>