<?php

use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\editors\Summernote;
use common\models\GlampingProperty;

/** @var yii\web\View $this */
/** @var common\models\GlampingPropertyGallery $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="newsletter-form">

	<?php $form = ActiveForm::begin(
			[
				'id' => 'photo-gallery-form',
				'options' => ['class' => 'form-photo-gallery','enctype' => 'multipart/form-data'],
			]
	); ?>

	
	<?= $form->field($model, 'glamping_property_id')->dropDownList(
        ArrayHelper::map(
            GlampingProperty::find()->where(['status' => 1])->orderBy('id ASC')->all(),'id','name'
        ),
        [
            'prompt' => 'Select Property',
            'class' => 'form-control',
        ]
    )->label('Property Name') ?>


    <?= $form->field($model, 'image')->fileInput() ?>
	<?php $siteUrl = Yii::$app->params['siteUrl']; ?>
	<?php
		if($model->id && $model->image)
		  { 
	  ?>
	  	<div style="margin-bottom: 15px;">
			<img src="<?php echo $siteUrl.'/backend/web/uploads/glamping_property_gallery/'.$model->image; ?>" width="100" height="100" />
		</div>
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