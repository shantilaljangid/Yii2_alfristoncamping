<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\editors\Summernote;

/** @var yii\web\View $this */
/** @var common\models\BookingPrices $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="newsletter-form">

    <?php $form = ActiveForm::begin(); ?>

    
	<?= $form->field($model, 'page_name', [
                    'options' => ['class' => 'form-group'],  // use class form-group
                    'inputOptions' => ['placeholder' => 'Page Name'],
                ])->textInput()->label('Page Name') ?>
				
	
	<?php 
		
		echo $form->field($model, 'page_title')->widget(Summernote::class, [
			'useKrajeePresets' => true,			
		]);
	?>
	<?php 
		
		echo $form->field($model, 'text')->widget(Summernote::class, [
			'useKrajeePresets' => true,			
		]);
	?>		

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
