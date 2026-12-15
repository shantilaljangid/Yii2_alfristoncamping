<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \frontend\models\SignupForm $model */

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

$this->title = 'ACP Booking #ACPBK-' . $model->id;
$this->params['breadcrumbs'][] = $this->title;


?>
<div class="booking-banner">

		<div class="inner-content">

			<div class="title-wrapper">
				<?php /* <h2 class="title">CREATE YOUR ACP BOOKING</h2> */ ?>
			</div>
		</div>
	</div>

	<div class="breadcrumb">
					<div class="container">
						<ul class="breadcrumb">
						<li>
							<a href="<?= Yii::$app->urlManager->createAbsoluteUrl('bookings/userbookings');?>"> <span>My Account</span></a>
							<i class="fa fa-angle-right"></i>
						</li>
						<li>
							<span>Update Booking Note </span>
						</li>

					</ul>
					</div>
				</div>
	<section class="booking-page">
		<div class="container">
		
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
			<div class="row">
				<div class="col-md-12">
					<div class="contact-form sendnotes">
						<div class="heading">
							<div class="subtitle"><?= $this->title; ?></div>
						
						</div>
						
		<?php $form = ActiveForm::begin(['id' => 'booking-form']); ?>

					<div class="row">
						<div class="row" id="hideVisitReturnDate">
							<div class="col-md-6">
								<?= $form->field($model, 'visit_date', [
									'options' => ['class' => 'form-group'], 
									'inputOptions' => ['placeholder' => 'Arriving Date'],
								])->input('date')->label('Arriving Date:') ?>
							</div>
							
							<div class="col-md-6">
								<?= $form->field($model, 'return_date', [
										'options' => ['class' => 'form-group'], 
										'inputOptions' => ['placeholder' => 'Leaving Date'],
									])->input('date')->label('Leaving Date:') ?>
							</div>
							
							<div class="col-md-6">
								<?= $form->field($model, 'number_of_adults', [
								'options' => ['class' => 'form-group'],
								'inputOptions' => ['prompt' => 'Select Number of Adults']
								])->dropDownList(array_combine(range(1, 100), range(1, 100)))->label('Number of Adults:') ?>
							</div>
							<div class="col-md-6">
								<?= $form->field($model, 'number_of_under_15', [
									'options' => ['class' => 'form-group'],
									'inputOptions' => ['prompt' => 'Select Number of Under 15s']
								])->dropDownList(array_combine(range(0, 100), range(0, 100)))->label('Number of Under 15s:') ?>
							</div>
						</div>		
						<div class="row">	
							<div class="col-md-6">
								<?= $form->field($model, 'number_of_under_5', [
										'options' => ['class' => 'form-group'],
										'inputOptions' => ['prompt' => 'Select Number of Under 5s'],
									])->dropDownList(array_combine(range(0, 20), range(0, 20)))->label('Number of Under 5s:') ?>
							</div>
							<div class="col-md-6">
								
							</div>
						</div>	
						<div class="row">
							<div class="col-md-6">
								<?= $form->field($model, 'car_reg1',[
								'options' => ['class' => 'form-group']])->textInput(['placeholder' => 'e.g. AB12 XYZ', 'maxlength' => 10, 'style' => 'text-transform:uppercase'])->label('Vehicle Registration:') ?>
							</div>
							<div class="col-md-6">
								<?= $form->field($model, 'car_reg2',[
								'options' => ['class' => 'form-group']])->textInput(['placeholder' => 'Optional', 'maxlength' => 10, 'style' => 'text-transform:uppercase'])->label('Second Vehicle Registration:') ?>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12">
								<?= $form->field($model, 'additional_notes',[
								'options' => ['class' => 'form-group']])->textArea(['placeholder' => 'Comments (optional)'])->label('Update Note:') ?>
							</div>
						</div>		
						<div class="col-md-6" style="display:none;">
							<?= $form->field($model, 'is_d_of_e',[
							'options' => ['class' => 'form-group']])->dropDownList(['0' => 'No', '1' => 'Yes'],['prompt' => 'Select DofE'],)->label(false); ?>
							<p style="color: #0484aa">DofE groups please tick the YES option</p>
						</div>
					</div>

					<div class="update-note-btn">
										
					
						<?= Html::submitButton('Update your Booking', ['class' => 'conatct-btn', 'name' => 'booking-button']) ?>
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
<style>
.booking-page #booking-form .form-control {
  margin-bottom: 0;
  padding-right: 0;
  border: 1px solid #c2c2c2;
}
</style>

<?php
$script = <<< JS
$(document).ready(function(){

	var temp_bookings_visit_date = $('#bookings-visit_date').val();
	var temp_bookings_return_date = $('#bookings-return_date').val();

	 var today = new Date();
        today.setDate(today.getDate() - 0);
        var beforeOneDay = today.toISOString().split('T')[0]; 
	
	
        if (temp_bookings_visit_date <= beforeOneDay ) {
            $('#hideVisitReturnDate').hide();
        }

	console.log("Visit Date:", temp_bookings_visit_date);
    console.log("Before One Day:", beforeOneDay);


	$('#bookings-visit_date').on('change paste keyup', function () {
		
		var date = $(this).val();
		 var isDoef = $("#bookings-is_d_of_e option:selected").val(); 
		 checkEmptyOrNot(date, isDoef);
	 });		
	 $('#bookings-return_date').on('change paste keyup', function () {
		 
		var date = $(this).val();
		 var isDoef = $("#bookings-is_d_of_e option:selected").val(); 
		 checkEmptyOrNot(date, isDoef);
	 });	
	 function checkEmptyOrNot(date, isDoef){
		 //alert(date); 
		 if(isDoef== 0) {
			 $.ajax({
				//  url: "/bookings/checkbooking",
				 url: "/bookings/checkbooking",
				 type: 'GET',
				 success: function(response) {
					 //alert(response);
					 var obj = jQuery.parseJSON(response);
					 $.each(obj, function(key, value) {
						 //alert(value.booking_block_date_from);
						 if (date >= value.booking_block_date_from && date <= value.booking_block_date_to){
							 
							 $(".modal-title").html("Booking Closed Reason");
							 $(".modal-body").html(value.message);
							 $("#myModal").addClass('booking-popup');
							 $("#myModal").modal('show');
							 
							  $('#bookings-visit_date').val(temp_bookings_visit_date);
							  $('#bookings-return_date').val(temp_bookings_return_date);
							  $(".close").on('click',function(){
								  
								 $("#myModal").modal('hide');
							  }); 
							  
							 return false;
						 }
					 }); 
				 }
			 });
		 }
	 }

	
	var now = new Date();
	
	var today = now.getTime();

	var nextday = new Date(today+86400000);
	
	var minDatenextday = nextday.toISOString().substring(0,10);
	
	
	minDate = now.toISOString().substring(0,10);

	
	var selected=minDatenextday;
	$('#bookings-visit_date').attr('min', minDate);
	$('#bookings-return_date').attr('min', minDatenextday);
	
	$("#bookings-visit_date").on("change",function(){
		$('#bookings-return_date').val('');
	});
		
		
	$("#bookings-visit_date").on("change",function(){
		$('#bookings-return_date').val('');
        var vselected = $(this).val();
		var newvselected =  new Date(vselected).valueOf();
				
		var nextday = new Date(newvselected+86400000);
		minDatenextday = nextday.toISOString().substring(0,10);
		$('#bookings-return_date').attr('min', minDatenextday);
    });
	
	$("#bookings-return_date").on("click",function(){
       
	   if($('#bookings-return_date').val()=='')
			$('#bookings-return_date').val(selected);
    });
	
	$('#bookings-is_d_of_e').val('0');
	
});
JS;
$this->registerJs($script);
?>