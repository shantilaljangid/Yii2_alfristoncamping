<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \common\models\LoginForm $model */

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

$this->title = 'Login';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="login-banner">

		<div class="inner-content">

			<div class="title-wrapper">
				<h2 class="title">ACP Customer Login</h2>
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
				<div class="contact-form">
					 <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>
						<div class="col-md-12">
							<div class="form-group name">								
								<?= $form->field($model, 'username',[
                     'inputOptions' => ['placeholder' => 'Username']])->textInput(['autofocus' => false])->label(false) ?>
							</div>
						</div>
						<div class="col-md-12">
							<div class="form-group password">
								<?= $form->field($model, 'password',[
                     'inputOptions' => ['placeholder' => 'Password']])->passwordInput()->label(false) ?>
							</div>
						</div>
						
						<div class="col-md-12">
							
								<?= Html::submitButton('Login', ['class' => 'login-btn', 'name' => 'login-button']) ?>
									
						</div>
						<p>Don't have an account yet? <a href="<?= Yii::$app->urlManager->createAbsoluteUrl('site/signup');?>">Register </a></p>
						<?php /* <p> Need new verification email? <?= Html::a('Resend', ['site/resend-verification-email']) ?></p> */ ?>
						<div class="forget-pswd">
							<a href="<?= Yii::$app->urlManager->createAbsoluteUrl('site/request-password-reset');?>"> Forgot Password ?</a>
						</div>
					<?php ActiveForm::end(); ?>
				</div>
				
			</div>
		</div>
	</section>
	<?php /*
	
<div class="site-login">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>Please fill out the following fields to login:</p>

    <div class="row">
        <div class="col-lg-5">
            <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>

                <?= $form->field($model, 'username')->textInput(['autofocus' => true]) ?>

                <?= $form->field($model, 'password')->passwordInput() ?>

                <?= $form->field($model, 'rememberMe')->checkbox() ?>

                <div class="my-1 mx-0" style="color:#999;">
                    If you forgot your password you can <?= Html::a('reset it', ['site/request-password-reset']) ?>.
                    <br>
                    Need new verification email? <?= Html::a('Resend', ['site/resend-verification-email']) ?>
                </div>

                <div class="form-group">
                    <?= Html::submitButton('Login', ['class' => 'btn btn-primary', 'name' => 'login-button']) ?>
                </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
*/ ?>