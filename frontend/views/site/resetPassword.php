<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \frontend\models\ResetPasswordForm $model */

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

$this->title = 'Reset password';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="login-banner">

		<div class="inner-content">

			<div class="title-wrapper">
				<h2 class="title"><?= Html::encode($this->title) ?> </h2>
				<div class="subtitle">Please choose your new password:</div>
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
			<div class="container">
				<div class="row">
						<div class="contact-form forgot-form">
							<!-- <div class="heading">
						<div class="subtitle">Restore Your</div>
						<h2>ACP password </h2>
					</div> -->
							 <?php $form = ActiveForm::begin(['id' => 'reset-password-form']); ?>
								<div class="col-md-12">
									<div class="form-group password">
										
										  
										  <?= $form->field($model, 'password',[
                    'inputOptions' => ['placeholder' => 'Enter your new password']])->passwordInput(['autofocus' => false])->label(false) ?>
					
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
		
<?php /* 
<div class="site-reset-password">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>Please choose your new password:</p>

    <div class="row">
        <div class="col-lg-5">
            <?php $form = ActiveForm::begin(['id' => 'reset-password-form']); ?>

                <?= $form->field($model, 'password')->passwordInput(['autofocus' => true]) ?>

                <div class="form-group">
                    <?= Html::submitButton('Save', ['class' => 'btn btn-primary']) ?>
                </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
 */ ?>