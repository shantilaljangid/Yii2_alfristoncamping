<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;
use kartik\editors\Summernote;

$this->registerCssFile("@web/css/send-confirmation__form.css");

/** @var yii\web\View $this */
/** @var common\models\ContactUs $model */
/** @var yii\widgets\ActiveForm $form */
?>


<div class="form-layout">

<div class="container">

<div class="create-form-block">
<div class="blue-title">
    <h1>Send your reply</h1>
 </div>

		 <div class="bookings-form-container">
			<div class="bookings-form">
					 <?php $form = ActiveForm::begin(); ?>
                        <div class="form-group">
                                          
							
							<?= $form->field($model, 'email')->textInput(['placeholder' => 'Email Address','readonly'=> true])->label('To') ?>
							
                        </div>
                        <div class="form-group">
						<?php
						$message = "  Query- ".$model->message;
						?>
							<?php /* $form->field($model, 'note')->textArea(['placeholder' => 'Message', 'value'=> $message])->label('Message') */ ?>
						
						<?php 
		
	/* 	echo $form->field($model, 'note')->widget(Summernote::class, [
						'useKrajeePresets' => true,
						 ],
						
				); */
		
		// Usage without model
echo Summernote::widget([
    'name' => "ContactUs[note]",
    'value' => $message,
    // other widget settings
]);

	?>	
	
                          
                        </div>
                        
                       
						
						<div class="form-group">
							<div class="buttons">
								 <?= Html::submitButton(Yii::t('app', 'Send Reply'), ['class' => 'btn btn-success']) ?>
							</div>
						 </div>

                       <?php ActiveForm::end(); ?>

			</div>
		</div>	
   
</div>
</div>
</div>

