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
						'id' => 'glamping-property-form',
						'options' => ['class' => 'form-glamping-property','enctype' => 'multipart/form-data'],
					]
			); ?>
    <?= $form->field($model, 'menu_title', [
        'options' => ['class' => 'form-group'],
        'inputOptions' => ['placeholder' => 'Navbar Menu Title'],
    ])->textInput()->label('Navbar Menu Title') ?>    
    
    <?= $form->field($model, 'slug', [
                    'options' => ['class' => 'form-group', 'onkeyup' => 'validate_slug();'],  // use class form-group
                    'inputOptions' => ['placeholder' => 'Property Slug'],
                ])->textInput()->label('Property Slug') ?>
                
	<?= $form->field($model, 'name', [
                    'options' => ['class' => 'form-group'],  // use class form-group
                    'inputOptions' => ['placeholder' => 'Property Name'],
                ])->textInput()->label('Property Name') ?>
	
	<?= $form->field($model, 'short_description', [
                    'options' => ['class' => 'form-group'],  // use class form-group
                    'inputOptions' => ['placeholder' => 'Property Short Description'],
                ])->textInput()->label('Property Short Description') ?>

    <?= $form->field($model, 'thumbnail_image')->fileInput() ?>
	<?php $siteUrl = Yii::$app->params['siteUrl']; ?>
	<?php
		if($model->id && $model->thumbnail_image)
		  { 
	  ?>
         <div style="margin-bottom: 15px;">
		    <img src="<?php echo $siteUrl.'/backend/web/uploads/glamping_property/'.$model->thumbnail_image; ?>" width="100" height="100" />
        </div>
	<?php } ?>

    <?= $form->field($model, 'banner_image')->fileInput() ?>
	<?php $siteUrl = Yii::$app->params['siteUrl']; ?>
	<?php
		if($model->id && $model->banner_image)
		  { 
	  ?>
        <div style="margin-bottom: 15px;">
		    <img src="<?php echo $siteUrl.'/backend/web/uploads/glamping_property/'.$model->banner_image; ?>" width="100" height="100" />
        </div>
	<?php } ?>
	
    <?php 
        echo $form->field($model, 'about_description', [
            'options' => ['class' => 'form-group'],
        ])->widget(Summernote::class, [
            'useKrajeePresets' => true,
            'options' => [
                'placeholder' => 'About Description',
            ],
        ])->label('About Description');
    ?>

    <?= $form->field($model, 'sleeps', [
        'options' => ['class' => 'form-group'],
    ])->dropDownList(
        array_combine(range(1, 10), range(1, 10)),
        ['prompt' => 'Select Sleeps']
    )->label('Sleeps') ?>

    <?= $form->field($model, 'toilet_shower_info', [
        'options' => ['class' => 'form-group'],
        'inputOptions' => ['placeholder' => 'Toilet & Shower Information'],
    ])->textInput()->label('Toilet & Shower Information') ?>

    <?= $form->field($model, 'host_name', [
        'options' => ['class' => 'form-group'],
        'inputOptions' => ['placeholder' => 'Host Name'],
    ])->textInput()->label('Host Name') ?>

    <?= $form->field($model, 'host_image')->fileInput() ?>
	<?php $siteUrl = Yii::$app->params['siteUrl']; ?>
	<?php
		if($model->id && $model->host_image)
		  { 
	  ?>
        <div style="margin-bottom: 15px;">
		    <img src="<?php echo $siteUrl.'/backend/web/uploads/glamping_property/'.$model->host_image; ?>" width="100" height="100" />
        </div>
	<?php } ?>

    <?= $form->field($model, 'host_since', [
        'options' => ['class' => 'form-group'],
        'inputOptions' => ['placeholder' => 'Host Since'],
    ])->textInput()->label('Host Since') ?>

    <?= $form->field($model, 'check_in_time', [
        'options' => ['class' => 'form-group'],
        'inputOptions' => ['placeholder' => 'Check In Time'],
    ])->textInput()->label('Check In Time') ?>

    <?= $form->field($model, 'check_out_time', [
        'options' => ['class' => 'form-group'],
        'inputOptions' => ['placeholder' => 'Check Out Time'],
    ])->textInput()->label('Check Out Time') ?>
	
    <?php
	$status = 1;
	if($model->id)
	{
		if(!$model->status)
		$status = 0;
	}	
	?>	
	
	 <?= $form->field($model, 'status')->dropDownList(
        ['1' => 'Active','0' => 'Deactive'],array('value'=> $status)       		 
    )->label('Select status'); ?>
		
	<?= $form->field($model, 'meta_title', [
                    'options' => ['class' => 'form-group'],
                    'inputOptions' => ['placeholder' => 'Meta title'],
                ])->textInput()->label('Meta title') ?>
	
    <?= $form->field($model, 'meta_description', [
                    'options' => ['class' => 'form-group'],
                    'inputOptions' => ['placeholder' => 'Meta description'],
                ])->textInput()->label('Meta description') ?>
	
	<?= $form->field($model, 'meta_keywords', [
                    'options' => ['class' => 'form-group'],
                    'inputOptions' => ['placeholder' => 'Meta keywords'],
                ])->textInput()->label('Meta keywords') ?>	
				
    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
<script>
function validate_slug(){
	var slug = $('#glampingproperty-slug').val();	
	var slug = $.trim(slug);
	var slug = slug.toLowerCase();
	var slug = slug.replace(/[_\W]+/g, "-");
	$('#glampingproperty-slug').val(slug);
}
</script>