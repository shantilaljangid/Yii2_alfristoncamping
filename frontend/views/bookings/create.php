<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \frontend\models\SignupForm $model */

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

$this->title = 'CREATE YOUR ACP BOOKING';
$this->params['breadcrumbs'][] = $this->title;

$this->title = 'Alfriston Camping Park East Sussex UK';

$this->registerMetaTag([
    'name' => 'title',
    'content' => 'Alfriston Camping Park East Sussex UK',
]);
$this->registerMetaTag([
    'name' => 'description',
    'content' => 'Afriston Camping Park, Polegate, Campsite in East Sussex UK Near Brighton, Hastings, Lewes, Newhaven Ferry, on the south coast near seaford',
]);
$this->registerMetaTag([
    'name' => 'keywords',
    'content' => 'Afriston Camping Park, Create Booking',
]);
$homeUrl = Yii::$app->homeUrl;
?>
<div class="view-banner">
		<img src="<?=$homeUrl?>/img/create_booking_banner.jpg" alt="">
		<div class="inner-content">

			<div class="title-wrapper">
				<?php /* <h2 class="title">CREATE YOUR ACP BOOKING</h2> */ ?>
			</div>
		</div>
	</div>


	<section class="booking-page">
		<div class="container">
		 <?php 
		 $firstname = '';
		$lastname =  '';
		$email='';
		 if(!empty($user))
		 {	 
			$firstname =  $user->firstname;
			$lastname =  $user->lastname;
			$email =  $user->email;
		
		 }
		?>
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
					<div class="contact-form">
						<div class="heading">
							<!-- <div class="subtitle">ALFRISTON CAMPING PARK NEAR EASTBOURNE EAST SUSSEX UK</div> -->
						<h2>CREATE YOUR ACP BOOKING</h2>

						<div>
								<span style="color:red"> DofE and School Bookings</span> <span style="color:black"> must be booked via email. Please contact <a href="mailto:bookings@alfristoncamping.com"> bookings@alfristoncamping.com </a> </span>
							 </div>
						</div>
						
		<?php $form = ActiveForm::begin(['id' => 'booking-form']); ?>
				<div class="row">
					<div class="col-md-6">
						<?= $form->field($model, 'visit_date', [
							'options' => ['class' => 'form-group'],  // use class form-group
							'inputOptions' => ['placeholder' => 'Arriving Date'],
						])->input('date')->label('Arriving Date') ?>
					</div>
					
					<div class="col-md-6">
						  <?= $form->field($model, 'return_date', [
								'options' => ['class' => 'form-group'],  // use class form-group
								'inputOptions' => ['placeholder' => 'Leaving Date'],
							])->input('date')->label('Leaving Date') ?>
					</div>
					
					
					<div class="col-md-6">
						<?= $form->field($model, 'number_of_adults', [
						'options' => ['class' => 'form-group'],
						'inputOptions' => ['prompt' => 'Select Number of Adults']
						])->dropDownList(array_combine(range(1, 100), range(1, 100)))->label(false) ?>
					</div>
					<div class="col-md-6">
						<?= $form->field($model, 'number_of_under_15', [
							'options' => ['class' => 'form-group'],
							'inputOptions' => ['prompt' => 'Select Number of Under 15s']
						])->dropDownList(array_combine(range(0, 100), range(0, 100)))->label(false) ?>
					</div>
					<div class="col-md-6">
						  <?= $form->field($model, 'number_of_under_5', [
								'options' => ['class' => 'form-group'],
								'inputOptions' => ['prompt' => 'Select Number of Under 5s'],
							])->dropDownList(array_combine(range(0, 20), range(0, 20)))->label(false) ?>
					</div>
					<div class="col-md-6">
						   <?= $form->field($model, 'no_of_dogs', [
								'options' => ['class' => 'form-group'],
								'inputOptions' => ['prompt' => 'Select Number of Dogs'],
							])->dropDownList(array_combine(range(0, 10), range(0, 10)))->label(false) ?>
					</div>
					<div class="col-md-6">
						   <?= $form->field($model, 'booking_person_first_name',[
						'options' => ['class' => 'form-group']])->textInput(['placeholder' => 'Enter First Name','value' => $firstname])->label(false) ?>

					</div>
					<div class="col-md-6">
						   <?= $form->field($model, 'booking_person_last_name',[
						'options' => ['class' => 'form-group']])->textInput(['placeholder' => 'Enter Last Name','value' => $lastname])->label(false) ?>

					</div>
					<div class="col-md-6">
						   <?= $form->field($model, 'booking_person_email',[
						'options' => ['class' => 'form-group']])->textInput(['placeholder' => 'Enter Email','value' => $email])->label(false) ?>

					</div>
					<div class="col-md-6">
						   <?= $form->field($model, 'phone',[
						'options' => ['class' => 'form-group']])->textInput(['placeholder' => 'Enter Phone'])->label(false) ?>

					</div>
					<div class="col-md-6">
						   <?= $form->field($model, 'car_reg1',[
						'options' => ['class' => 'form-group']])->textInput(['placeholder' => 'Vehicle Registration (e.g. AB12 XYZ)', 'maxlength' => 10, 'style' => 'text-transform:uppercase'])->label(false) ?>

					</div>
					<div class="col-md-6">
						   <?= $form->field($model, 'car_reg2',[
						'options' => ['class' => 'form-group']])->textInput(['placeholder' => 'Second Vehicle Registration (optional)', 'maxlength' => 10, 'style' => 'text-transform:uppercase'])->label(false) ?>

					</div>
					<div class="col-md-12 vehicle-info">
						<p>
							<i class="fas fa-info-circle"></i>
							The entrance barrier opens automatically for the vehicle registrations provided above during your stay. For gate access and site security, ANPR cameras read vehicle number plates and take photographs of vehicles entering and leaving the site.
						</p>
					</div>
					<div class="col-md-6">
						   <?= $form->field($model, 'additional_notes',[
						'options' => ['class' => 'form-group']])->textInput(['placeholder' => 'Comments (optional)'])->label(false) ?>

					</div>
					<div class="col-md-6" style="display:none;">
						   <?= $form->field($model, 'booking_status',[
						'options' => ['class' => 'form-group','value' => '0']])->textInput(['value' => '0'])->label(false) ?>

					</div>
					
					
					<div class="col-md-6" style="display:none;">
						  <?= $form->field($model, 'is_d_of_e',[
						'options' => ['class' => 'form-group']])->dropDownList(['0' => 'No', '1' => 'Yes'],['prompt' => 'Select DofE'],)->label(false); ?>
						  <p style="color: #0484aa">DofE groups please tick the YES option</p>
					</div>
							


					
					<?php if($package->package_price == 1) { ?>
					
					<div class="col-md-6">
						 <?= $form->field($model, 'is_adult',[
						'options' => ['class' => 'form-group']])->dropDownList(
								['1' => 'Yes'],
								['prompt' => 'Choose YES to confirm']
							)->label(false); ?>
						  <!-- <p> I Confirm That At Least One Person In our Booking Is 18 Or Over. </p> -->
						  <p>
							  I confirm that any Under 18s on this booking will be accompanied  by a parent/guardian throughout their stay.
						  </p>
					</div>
					<?php } ?>
					<div class="message-pera">
									<p>By updating your booking, you agree to our <a href="<?= Yii::$app->urlManager->createAbsoluteUrl('site/termsconditions');?>">Terms and Conditions</a></p>
								</div>

					<div class="col-md-12">
						<?php if ($hideCreateBookingButton): ?>
						 <div style="display: none;">
							<?= Html::submitButton('Create your Booking', ['class' => 'conatct-btn', 'name' => 'booking-button']) ?>
						 </div>	
						<?php else: ?>		
							<?= Html::submitButton('Create your Booking', ['class' => 'conatct-btn', 'name' => 'booking-button']) ?>
						<?php endif; ?>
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

	<?php 
$script = <<< JS
$(document).ready(function(){
	
	$('#bookings-visit_date').on('blur', function () {
		
       var date = $(this).val();
        var isDoef = $("#bookings-is_d_of_e option:selected").val(); 
        checkEmptyOrNot(date, isDoef);
    });		
	$('#bookings-return_date').on('blur', function () {
		
       var date = $(this).val();
        var isDoef = $("#bookings-is_d_of_e option:selected").val(); 
        checkEmptyOrNot(date, isDoef);
    });	
	function checkEmptyOrNot(date, isDoef){
		//alert(date); 
        if(isDoef== 0) {
            $.ajax({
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
                            
                             $('#bookings-visit_date').val('');
                             $('#bookings-return_date').val('');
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
	//$('.form-group.field-bookings-is_adult').addClass('required');
	//$('#bookings-is_adult').addClass('is-invalid');
	//$('#bookings-is_adult').attr('aria-required', true);
	//$('#bookings-is_adult').attr('aria-invalid', true);
	
	$('#bookings-is_d_of_e').val('0');
	
}); 
JS;
$this->registerJs($script);
?>

<style>
	/* Vehicle registration information */
	.vehicle-info {
		margin-top: -15px;
		margin-bottom: 8px;
		padding-top: 0;
		padding-bottom: 0;
	}

	.vehicle-info p {
		margin: 0;
		padding: 0;
		line-height: 1.4;
		font-size: 13px;
		color: #526579;
	}
	.vehicle-info i {
		color: #007bff;
		margin-right: 3px;
	}
</style>