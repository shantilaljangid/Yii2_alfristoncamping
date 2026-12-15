<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\BookingPrices $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="newsletter-form">

<?php $form = ActiveForm::begin(); ?>

    
	<?= $form->field($model, 'version', [
                    'options' => ['class' => 'form-group'],  // use class form-group
                    'inputOptions' => ['placeholder' => 'Price Version'],
                ])->textInput()->label('Price Version') ?>
				
	<?= $form->field($model, 'adults', [
                    'options' => ['class' => 'form-group'],  // use class form-group
                    'inputOptions' => ['placeholder' => 'Adults Price Per Head'],
                ])->textInput()->label('Adults Price Per Head') ?>
				
	<?= $form->field($model, 'u15', [
                    'options' => ['class' => 'form-group'],  // use class form-group
                    'inputOptions' => ['placeholder' => 'Under 15 Price Per head'],
                ])->textInput()->label('Under 15 Price Per head') ?>
	
	<?= $form->field($model, 'u5', [
                    'options' => ['class' => 'form-group'],  // use class form-group
                    'inputOptions' => ['placeholder' => 'Under 5 Price Per Head'],
                ])->textInput()->label('Under 5 Price Per Head') ?>
	<?= $form->field($model, 'd_of_e', [
                    'options' => ['class' => 'form-group'],  // use class form-group
                    'inputOptions' => ['placeholder' => 'Doef Price Per head'],
                ])->textInput()->label('Doef Price Per head') ?>				
	<?= $form->field($model, 'dogs', [
                    'options' => ['class' => 'form-group'],  // use class form-group
                    'inputOptions' => ['placeholder' => 'Dogs Price Per head'],
                ])->textInput()->label('Dogs Price Per head') ?>	
	<?= $form->field($model, 'fire_pits', [
                    'options' => ['class' => 'form-group'],  // use class form-group
                    'inputOptions' => ['placeholder' => 'Fire Pits'],
                ])->textInput()->label('Fire Pits') ?>

	<?= $form->field($model, 'logs', [
                    'options' => ['class' => 'form-group'],  // use class form-group
                    'inputOptions' => ['placeholder' => 'logs'],
                ])->textInput()->label('Logs') ?>
				
	<?= $form->field($model, 'tax', [
                    'options' => ['class' => 'form-group'],  // use class form-group
                    'inputOptions' => ['placeholder' => 'VAT'],
                ])->textInput()->label('VAT') ?>
				
	 <?= $form->field($model, 'status')->dropDownList(
        ['0' => 'No', '1' => 'Yes'],
        ['prompt' => 'Select Status'],		 
    )->label('Select status'); ?>
		
				
    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>


</div>
