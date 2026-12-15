<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \frontend\models\SignupForm $model */

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

$this->title = 'ACP Booking #ACPBK-' . $model->id;
$this->params['breadcrumbs'][] = $this->title;


?>
<div class="booking-banner">

		<div class="inner-content">

			<div class="title-wrapper">
				<?php /* <h2 class="title">CREATE YOUR ACP BOOKING</h2> */ ?>
			</div>
		</div>
	</div>

	<div class="breadcrumb">
					<div class="container">
						<ul class="breadcrumb">
						<li>
							<a href="<?= Yii::$app->urlManager->createAbsoluteUrl('bookings/userbookings');?>"> <span>My Account</span></a>
							<i class="fa fa-angle-right"></i>
						</li>
						<li>
							<span>Update Booking Note </span>
						</li>

					</ul>
					</div>
				</div>
	<section class="booking-page">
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
				<div class="col-md-12">
					<div class="contact-form sendnotes">
						<div class="heading">
							<div class="subtitle"><?= $this->title; ?></div>
						
						</div>
						
		<?php $form = ActiveForm::begin(['id' => 'booking-form']); ?>
				
					<div class="col-md-12">
						   <?= $form->field($model, 'additional_notes',[
						'options' => ['class' => 'form-group']])->textArea(['placeholder' => 'Enter Car Reg/Comments/Optional'])->label('Update Note:') ?>

					</div>
					
					<div class="update-note-btn">
										
					
						<?= Html::submitButton('Update your Booking', ['class' => 'conatct-btn', 'name' => 'booking-button']) ?>
					</div>
				</div>
            <?php ActiveForm::end(); ?>
		
					</div>
				</div>

			</div>
		</div>
	</section>
	
	<div id="myModal" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"></h4>
            </div>
            <div class="modal-body">
            </div>
        </div>
    </div>
</div>
<style>
.booking-page #booking-form .form-control {
  margin-bottom: 0;
  padding-right: 0;
  border: 1px solid #c2c2c2;
}
</style>