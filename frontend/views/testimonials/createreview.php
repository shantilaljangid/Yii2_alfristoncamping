<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \frontend\models\SignupForm $model */

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;
use yii\captcha\Captcha;

$this->title = 'Your Testimonial, Tell us your Adventure';
$this->params['breadcrumbs'][] = $this->title;

$homeUrl = Yii::$app->homeUrl;
?>
	<div class="view-banner">
		<img src="<?=$homeUrl?>/img/createreview_banner.jpg" alt="">
		<div class="inner-content">

			<div class="title-wrapper">

				<h2 class="title">Your Testimonial, Tell us your Adventure</h2>
				<div class="subtitle">ACP Near Eastbourne in East Sussex Uk Campsite On The South Cost</div>
			</div>
		</div>
	</div>


	<section class="booking-page review-page">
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
		 <?php 
		 $firstname = '';
		$lastname =  '';
		$email='';
		 if(!empty($user))
		 {	 
			$firstname =  $user->firstname;
			$lastname =  $user->lastname;
			$email =  $user->email;
		
		 }
		?>
		
			<div class="row">
				<div class="col-md-12">
					<div class="contact-form">
						
						
		<?php $form = ActiveForm::begin(['id' => 'review-form',
		'options' => ['class' => 'form-product','enctype' => 'multipart/form-data'],
		
		]); ?>
				<div class="row">
					
					<div class="col-md-6" style="display:none;">
					<?= $form->field($model, 'featured_position',[
						'options' => ['class' => 'form-group']])->textInput(['value' => 0])->label(false) ?>
					</div>	
						
					<div class="col-md-6">
						   <?= $form->field($model, 'first_name',[
						'options' => ['class' => 'form-group']])->textInput(['placeholder' => 'Enter First Name','value' => $firstname])->label(false) ?>

					</div>
					<div class="col-md-6">
						   <?= $form->field($model, 'last_name',[
						'options' => ['class' => 'form-group']])->textInput(['placeholder' => 'Enter Last Name','value' => $lastname])->label(false) ?>

					</div>
					<div class="col-md-6">
						   <?= $form->field($model, 'email',[
						'options' => ['class' => 'form-group']])->textInput(['placeholder' => 'Enter Email Id','value' => $email])->label(false) ?>

					</div>
					<div class="col-md-6">
						   <?= $form->field($model, 'review_title',[
						'options' => ['class' => 'form-group']])->textInput(['placeholder' => 'Enter title to your review example (Such a Fun Trip)'])->label(false) ?>

					</div>
					
					<div class="col-md-12">
						   <?= $form->field($model, 'review_body',[
						'options' => ['class' => 'form-group']])->textArea(['placeholder' => 'Add your review'])->label(false) ?>

					</div>
				
						<div class="col-md-6">
								<div class="form-group">						
									
									<?= $form->field($model, 'user_image',[
						'options' => ['class' => 'form-group']])->fileInput()->label(false) ?>
						<p>User Image (accepts jpeg,jpg,png)(OPTIONAL)</p>
								</div>
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<?= $form->field($model, 'camping_image',[
						'options' => ['class' => 'form-group']])->fileInput()->label(false) ?>
								<p>Camping Image (accepts jpeg,jpg,png)(OPTIONAL)</p>
							</div>
						</div>
							<div class="col-md-12">
								<label>How would you rate our services at ACP?</label>
						       <div id="full-stars-example" class="form-group">
						       	 <fieldset class="rating">
                                    <input type="radio" class ="star" id="star5" name="rating" value="5" /><label class = "full" for="star5" title="Awesome - 5 stars"></label>
                                    <input type="radio" class ="star" id="star4half" name="rating" value="4.5" /><label class="half" for="star4half" title="Very good - 4.5 stars"></label>
                                    <input type="radio" class ="star" id="star4" name="rating" value="4" /><label class = "full" for="star4" title="Pretty good - 4 stars"></label>
                                    <input type="radio" class ="star" id="star3half" name="rating" value="3.5" /><label class="half" for="star3half" title="Above Average - 3.5 stars"></label>
                                    <input type="radio" class ="star" id="star3" name="rating" value="3" /><label class = "full" for="star3" title="Mediocre to Average - 3 stars"></label>
                                    <input type="radio" class ="star" id="star2half" name="rating" value="2.5" /><label class="half" for="star2half" title="Kinda bad - 2.5 stars"></label>
                                    <input type="radio" class ="star" id="star2" name="rating" value="2" /><label class = "full" for="star2" title="Very bad - 2 stars"></label>
                                    <input type="radio" class ="star" id="star1half" name="rating" value="1.5" /><label class="half" for="star1half" title="Awful - 1.5 stars"></label>
                                    <input type="radio" class ="star" id="star1" name="rating" value="1" /><label class = "full" for="star1" title="Sucks Badly - 1 star"></label>
                                    <input type="radio" class ="star" id="starhalf" name="rating" value=".5" /><label class="half" for="starhalf" title="Sucks big time - 0.5 stars"></label>
                                </fieldset>
							</div>
							 <?= $form->field($model, 'review_star',[
						'options' => ['class' => 'form-group']])->hiddenInput(['placeholder' => 'Add review_star','value' => 4])->label(false) ?>
						
						
							 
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

									$('#testimonials-verifycode-image').yiiCaptcha('refresh');
								})
							"); ?>
							</div>
					
					
					<div class="col-md-12">
										
					
						<?= Html::submitButton('Add Review', ['class' => 'conatct-btn', 'name' => 'review-button']) ?>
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

	<?php 
$script = <<< JS
$(document).ready(function(){
	
	$('.star').on('click', function() {
        var star = $(this).val();
        $('#testimonials-review_star').val(star);
    });
	
}); 
JS;
$this->registerJs($script);
?>
