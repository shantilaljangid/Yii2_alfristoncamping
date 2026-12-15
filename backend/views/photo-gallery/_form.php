<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\editors\Summernote;
/** @var yii\web\View $this */
/** @var common\models\PhotoGallery $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="newsletter-form">

<?php $form = ActiveForm::begin(
					[
						'id' => 'photo-gallery-form',
						'options' => ['class' => 'form-photo-gallery','enctype' => 'multipart/form-data'],
					]
			); ?>
    
	<?= $form->field($model, 'title', [
                    'options' => ['class' => 'form-group'],  // use class form-group
                    'inputOptions' => ['placeholder' => 'Title','maxlength' => 50],
                ])->textInput()->label('Title') ?>
	
	<?= $form->field($model, 'short_description', [
                    'options' => ['class' => 'form-group'],  // use class form-group
                    'inputOptions' => ['placeholder' => 'Short Description','maxlength' => 200],
                ])->textInput()->label('Short Description') ?>

    <?= $form->field($model, 'image')->fileInput() ?>
	<?php $siteUrl = Yii::$app->params['siteUrl']; ?>
	<?php
		if($model->id && $model->image)
		  { 
	  ?>
		<img src="<?php echo $siteUrl.'/backend/web/uploads/photo_gallery/'.$model->image; ?>" width="100" height="100" />
	<?php } ?>	
    
	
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
				
    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>
    <?php ActiveForm::end(); ?>
</div>
