<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;

$this->registerCssFile("@web/css/send-confirmation__form.css");

/** @var yii\web\View $this */
/** @var common\models\Bookings $model */
/** @var yii\widgets\ActiveForm $form */
?>
<div class="form-layout">

<div class="container">

<div class="create-form-block">
<div class="blue-title">
    <h1>Re Send Confirmation EMAIL</h1>
 </div>

    <div class="bookings-form-container">
			<div class="bookings-form">
		
            
                        <?php $form = ActiveForm::begin(); ?>
                        <div class="form-group">
                                          
							
							<?= $form->field($model, 'booking_person_email')->textInput(['placeholder' => 'Email Address','readonly'=> true])->label('To') ?>
							
                        </div>
                        <div class="form-group">
						
							<?= $form->field($model, 'note')->textInput(['placeholder' => 'Additional Note'])->label('Additional Note') ?>
						
                            <?php //echo $form->label( $model,'note', array('label'=>"Additional Note")); ?>
                            <?php ///echo Chtml::textField('Booking[note]');?>
                        </div>
                        <div class="form-group">
							<div class="buttons">
								 <?= Html::submitButton(Yii::t('app', 'Resend Confirmation'), ['class' => 'btn btn-success']) ?>
							</div>
						 </div>
                       <?php ActiveForm::end(); ?>

                    
			
			
			</div>
			</div>
</div>
</div>
</div>


