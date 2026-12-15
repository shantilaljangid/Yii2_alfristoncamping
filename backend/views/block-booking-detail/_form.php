<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\Newsletter $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="newsletter-form">

    <?php $form = ActiveForm::begin(); ?>

	
				
	<?= $form->field($model, 'block_type')->dropDownList(
        ['Block All' => 'Block All', 'Block a Day' => 'Block a Day'], 
        ['prompt' => 'Select block type'], // Change 'prompt' text to 'Select'
		 
    )->label('Select block type'); ?>			
				
    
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






	<?php 
$script = <<< JS
$(document).ready(function(){
	
	$('#blockbookingdetail-block_type').on('change paste keyup', function () {
		
       var block_type_value = $(this).val();
        
		
		
		$('#blockbookingdetail-booking_block_date_from').val('');
		$('#blockbookingdetail-booking_block_date_to').val('');
		
		if(block_type_value=='Block a Day')
		{
			$('.field-blockbookingdetail-booking_block_date_to').hide();
			$('.form-group.field-blockbookingdetail-booking_block_date_from label').html('booking block date');
			
		}
		else
		{
			$('.field-blockbookingdetail-booking_block_date_to').show();
			$('.form-group.field-blockbookingdetail-booking_block_date_from label').html('booking block date from');
		}	
        
    });		
	
	
			$('#blockbookingdetail-booking_block_date_from').on('change paste keyup', function () {
				var block_type_value = $('#blockbookingdetail-block_type').val();
				//alert(block_type_value);
				if(block_type_value=='Block a Day')
				{
					$('.field-blockbookingdetail-booking_block_date_to').hide();
					var fromdate = $('#blockbookingdetail-booking_block_date_from').val();	
					$('#blockbookingdetail-booking_block_date_to').val(fromdate);
				}
			});
			
	
	
	
}); 
JS;
$this->registerJs($script);
?>