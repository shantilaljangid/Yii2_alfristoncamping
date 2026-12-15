<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
/** @var yii\web\View $this */
/** @var common\models\GlampingListingPage $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="newsletter-form">

<?php $form = ActiveForm::begin(
					[
						'id' => 'glamping-listing-page-form',
						'options' => ['class' => 'form-glamping-listing-page','enctype' => 'multipart/form-data'],
					]
			); ?>

	<?= $form->field($model, 'title', [
                    'options' => ['class' => 'form-group'],
                    'inputOptions' => ['placeholder' => 'Page Title','maxlength' => 255],
                ])->textInput()->label('Page Title') ?>

	<?= $form->field($model, 'simplifying_title', [
                    'options' => ['class' => 'form-group'],
                    'inputOptions' => ['placeholder' => 'Simplifying Title','maxlength' => 255],
                ])->textInput()->label('Simplifying Title') ?>

	<?= $form->field($model, 'simplifying_description', [
                    'options' => ['class' => 'form-group'],
                ])->textArea(['rows' => 5, 'placeholder' => 'Simplifying Description'])->label('Simplifying Description') ?>

	<?= $form->field($model, 'accommodation_title', [
                    'options' => ['class' => 'form-group'],
                    'inputOptions' => ['placeholder' => 'Accommodation Title','maxlength' => 255],
                ])->textInput()->label('Accommodation Title') ?>

	<?= $form->field($model, 'accommodation_description', [
                    'options' => ['class' => 'form-group'],
                ])->textArea(['rows' => 5, 'placeholder' => 'Accommodation Description'])->label('Accommodation Description') ?>

	<?= $form->field($model, 'special_title', [
                    'options' => ['class' => 'form-group'],
                    'inputOptions' => ['placeholder' => 'Special Title','maxlength' => 255],
                ])->textInput()->label('Special Title') ?>

	<?= $form->field($model, 'special_description', [
                    'options' => ['class' => 'form-group'],
                ])->textArea(['rows' => 5, 'placeholder' => 'Special Description'])->label('Special Description') ?>

	<?= $form->field($model, 'activities_title', [
                    'options' => ['class' => 'form-group'],
                    'inputOptions' => ['placeholder' => 'Activities Title','maxlength' => 50],
                ])->textInput()->label('Activities Title') ?>

    <?= $form->field($model, 'activities_image')->fileInput() ?>
	<?php $siteUrl = Yii::$app->params['siteUrl']; ?>
	<?php
		if($model->id && $model->activities_image)
		  { 
	  ?>
        <div style="margin-bottom: 15px;">
		    <img src="<?php echo $siteUrl.'/backend/web/uploads/glamping_listing_page/'.$model->activities_image; ?>" width="100" height="100" />
        </div>
	<?php } ?>

	<?= $form->field($model, 'activities_description', [
                    'options' => ['class' => 'form-group'],
                ])->textArea(['rows' => 5, 'placeholder' => 'Activities Description','maxlength' => 255])->label('Activities Description') ?>

	<?= $form->field($model, 'outdoors_title', [
                    'options' => ['class' => 'form-group'],
                    'inputOptions' => ['placeholder' => 'Outdoors Title','maxlength' => 50],
                ])->textInput()->label('Outdoors Title') ?>

    <?= $form->field($model, 'outdoors_image')->fileInput() ?>
	<?php $siteUrl = Yii::$app->params['siteUrl']; ?>
	<?php
		if($model->id && $model->outdoors_image)
		  { 
	  ?>
        <div style="margin-bottom: 15px;">
		    <img src="<?php echo $siteUrl.'/backend/web/uploads/glamping_listing_page/'.$model->outdoors_image; ?>" width="100" height="100" />
        </div>
	<?php } ?>

	<?= $form->field($model, 'outdoors_description', [
                    'options' => ['class' => 'form-group'],
                ])->textArea(['rows' => 5, 'placeholder' => 'Outdoors Description','maxlength' => 255])->label('Outdoors Description') ?>

	<?= $form->field($model, 'local_area_title', [
                    'options' => ['class' => 'form-group'],
                    'inputOptions' => ['placeholder' => 'Local Area Title','maxlength' => 50],
                ])->textInput()->label('Local Area Title') ?>

    <?= $form->field($model, 'local_area_image')->fileInput() ?>
	<?php $siteUrl = Yii::$app->params['siteUrl']; ?>
	<?php
		if($model->id && $model->local_area_image)
		  { 
	  ?>
        <div style="margin-bottom: 15px;">
		    <img src="<?php echo $siteUrl.'/backend/web/uploads/glamping_listing_page/'.$model->local_area_image; ?>" width="100" height="100" />
        </div>
	<?php } ?>

	<?= $form->field($model, 'local_area_description', [
                    'options' => ['class' => 'form-group'],
                ])->textArea(['rows' => 5, 'placeholder' => 'Local Area Description','maxlength' => 255])->label('Local Area Description') ?>

	<?= $form->field($model, 'location_title', [
                    'options' => ['class' => 'form-group'],
                    'inputOptions' => ['placeholder' => 'Location Title','maxlength' => 50],
                ])->textInput()->label('Location Title') ?>

	<?= $form->field($model, 'location_description', [
                    'options' => ['class' => 'form-group'],
                ])->textArea(['rows' => 5, 'placeholder' => 'Location Description'])->label('Location Description') ?>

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
                    'inputOptions' => ['placeholder' => 'Meta title','maxlength' => 255],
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