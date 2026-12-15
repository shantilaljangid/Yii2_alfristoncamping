<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\editors\Summernote;
/** @var yii\web\View $this */
/** @var common\models\BookingPrices $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="newsletter-form">

<?php $form = ActiveForm::begin(
					[
						'id' => 'blog-form',
						'options' => ['class' => 'form-blog','enctype' => 'multipart/form-data'],
					]
			); ?>
    
	<?= $form->field($model, 'first_name', [
        'options' => ['class' => 'form-group'],  
        'inputOptions' => ['placeholder' => 'First Name'],
    ])->textInput()->label('First Name') ?>

    <?= $form->field($model, 'last_name', [
        'options' => ['class' => 'form-group'],  
        'inputOptions' => ['placeholder' => 'Last Name'],
    ])->textInput()->label('Last Name') ?>

    <?= $form->field($model, 'email', [
        'options' => ['class' => 'form-group'],  
        'inputOptions' => ['placeholder' => 'Email'],
    ])->textInput()->label('Email') ?>

    <?= $form->field($model, 'review_title', [
        'options' => ['class' => 'form-group'],  
        'inputOptions' => ['placeholder' => 'Review Title'],
    ])->textInput()->label('Review Title') ?>

    <?= $form->field($model, 'review_body', [
            'options' => ['class' => 'form-group'],
        ])->textarea(['rows' => 6,'placeholder' => 'Review Body'])->label('Review Body') ?>

    <?php
    $ratings = [];
    for ($i = 0.5; $i <= 5; $i += 0.5) {
        $ratings[(string)$i] = (string)$i;
    }
    ?>

    <?= $form->field($model, 'review_star')->dropDownList(
        $ratings,
    )->label('Review Star') ?>

    <?= $form->field($model, 'featured')->dropDownList([
        0 => 'No',
        1 => 'Yes',
    ])->label('Feature') ?>

    <?= $form->field($model, 'status')->dropDownList([
        0 => 'Pending',
        1 => 'Approved',
    ])->label('Status') ?>

	
				
    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>


</div>
