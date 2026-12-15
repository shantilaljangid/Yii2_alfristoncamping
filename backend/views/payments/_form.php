<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\Newsletter $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="newsletter-form">

    <?php $form = ActiveForm::begin(); ?>

    
	 <?= $form->field($model, 'booking_block_date_from', [
                    'options' => ['class' => 'form-group'],  // use class form-group
                    'inputOptions' => ['placeholder' => 'booking block date from'],
                ])->input('date')->label('booking block date from') ?>
				
	 <?= $form->field($model, 'booking_block_date_to', [
                    'options' => ['class' => 'form-group'],  // use class form-group
                    'inputOptions' => ['placeholder' => 'booking block date to'],
                ])->input('date')->label('booking block date to') ?>			
				
    <?= $form->field($model, 'message')->textArea(['maxlength' => true]) ?>
   

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
