<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;

$this->registerCssFile("@web/css/create-bookings__form.css");

/** @var yii\web\View $this */
/** @var common\models\Bookings $model */
/** @var yii\widgets\ActiveForm $form */
?>

   <div class="bookings-form-container">
        <div class="bookings-form">

    <?php $form = ActiveForm::begin(); ?>

            <div class="date-inline">

                <?= $form->field($model, 'visit_date', [
                    'options' => ['class' => 'form-group'],  // use class form-group
                    'inputOptions' => ['placeholder' => 'Date They Arrive'],
                ])->input('date')->label('Visit Date') ?>

                <?= $form->field($model, 'return_date', [
                    'options' => ['class' => 'form-group'],  // use class form-group
                    'inputOptions' => ['placeholder' => 'Date They Return'],
                ])->input('date')->label('Return Date') ?>
            </div>
            <div class="people-count">

                <?= $form->field($model, 'number_of_adults', [
                    'options' => ['class' => 'form-group'],
                    'inputOptions' => ['prompt' => 'Number of Adults']
                ])->dropDownList(array_combine(range(1, 100), range(1, 100)))->label('Number of Adults') ?>

                <?= $form->field($model, 'number_of_under_15', [
                    'options' => ['class' => 'form-group'],
                    'inputOptions' => ['prompt' => 'Number of Under 15s']
                ])->dropDownList(array_combine(range(0, 100), range(0, 100)))->label('Number of Under 15s') ?>

            </div>

            <div class="additional-count">

                <?= $form->field($model, 'number_of_under_5', [
                    'options' => ['class' => 'form-group'],
                    'inputOptions' => ['prompt' => 'Number of Under 5s'],
                ])->dropDownList(array_combine(range(0, 20), range(0, 20)))->label('Number of Under 5s') ?>

                <?= $form->field($model, 'no_of_dogs', [
                    'options' => ['class' => 'form-group'],
                    'inputOptions' => ['prompt' => 'Dogs'],
                ])->dropDownList(array_combine(range(0, 10), range(0, 10)))->label('Dogs') ?>

            </div>

    <?= $form->field($model, 'booking_person_first_name')->textInput(['placeholder' => 'First Name'])->label('First Name') ?>


    <?= $form->field($model, 'booking_person_last_name')->textInput(['placeholder' => 'Last Name'])->label('Last Name') ?>


    <?= $form->field($model, 'booking_person_email')->textInput(['placeholder' => 'Email Address'])->label('Email Address') ?>


    <?= $form->field($model, 'additional_notes')->textInput(['placeholder' => 'Addition Notes'])->label('Addition Notes') ?>


    <?= $form->field($model, 'phone')->textInput(['placeholder' => 'Phone Number'])->label('Phone Number') ?>


    <?= $form->field($model, 'car_reg1')->textInput(['placeholder' => 'e.g. AB12 XYZ', 'maxlength' => 10, 'style' => 'text-transform:uppercase'])->label('Vehicle Registration (gate)') ?>


    <?= $form->field($model, 'car_reg2')->textInput(['placeholder' => 'Optional', 'maxlength' => 10, 'style' => 'text-transform:uppercase'])->label('Second Vehicle Registration') ?>


    <?= $form->field($model, 'is_d_of_e')->dropDownList(
        ['0' => 'No', '1' => 'Yes'],
        ['prompt' => 'Select DofE'], // Change 'prompt' text to 'Select'
		 
    )->label('Select DofE'); ?>

    <?= $form->field($model, 'is_adult')->dropDownList(
        ['0' => 'No', '1' => 'Yes'],
        ['prompt' => 'Select YES Adult']
    )->label('Select Adult'); ?>


    <div class="form-group">
	  <?php
	  if($model->id)
	  { ?>	  
        <?= Html::submitButton(Yii::t('app', 'Update'), ['class' => 'btn btn-success']) ?>
	  <?php }
		else
		{ ?>
			 <?= Html::submitButton(Yii::t('app', 'Create'), ['class' => 'btn btn-success']) ?>
		<?php
		} ?>
	</div>

    <?php ActiveForm::end(); ?>

</div>

<?php 
$script = <<< JS
$(document).ready(function(){
	
		
	var now = new Date();	
	minDate = now.toISOString().substring(0,10);	
	var selected=minDate;
	$('#bookings-visit_date').attr('min', minDate);
	$("#bookings-visit_date").on("change",function(){
        selected = $(this).val();       
		$('#bookings-return_date').attr('min', selected);				
    });
	
	$("#bookings-return_date").on("click",function(){
       
	   if($('#bookings-return_date').val()=='')
			$('#bookings-return_date').val(selected);				
    });	
	
	$('#bookings-visit_date').on('change paste keyup', function () {
        var date = $(this).val();
        var isDoef = $("#bookings-is_d_of_e option:selected").val(); 
		//alert(isDoef);
		//alert(date);
		
        //checkEmptyOrNot(date, isDoef);
    });
	
	function checkEmptyOrNot(date, isDoef){
        if(isDoef== 0) {
            $.ajax({
                url: "/BlockBookingDetails/CheckBooking",
                type: 'GET',
                success: function(response) {
                    var obj = jQuery.parseJSON(response);
                    $.each(obj, function(key, value) {
                        if (date >= value.booking_block_date_from && date <= value.booking_block_date_to){
                            
                $(".modal-title").html("Booking Closed Reason");
                $(".modal-body").html(value.message);
                
                            $("#myModal").modal('show');
                             $('#Visit_Date').val('');
                             $('#Return_Date').val('');
                            return false;
                        }
                    }); 
                }
            });
        }
    }
	
	
}); 
JS;
$this->registerJs($script);
?>
