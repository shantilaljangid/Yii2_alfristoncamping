<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\Newsletter $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="newsletter-form">

    <?php $form = ActiveForm::begin(); ?>

    
	 <?= $form->field($model, 'package_name', [
                    'options' => ['class' => 'form-group'],  // use class form-group
                    'inputOptions' => ['placeholder' => 'Name'],
                ])->textInput()->label('Name') ?>
				
	 <?= $form->field($model, 'package_description', [
                    'options' => ['class' => 'form-group'],  // use class form-group
                    'inputOptions' => ['placeholder' => 'Description'],
                ])->textInput()->label('Description') ?>
				
	 <?= $form->field($model, 'package_price', [
                    'options' => ['class' => 'form-group'],  // use class form-group
                    'inputOptions' => ['placeholder' => 'Price'],
                ])->textInput()->label('Price') ?>				
  
   

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
