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
    
	<?= $form->field($model, 'title', [
                    'options' => ['class' => 'form-group'],  // use class form-group
                    'inputOptions' => ['placeholder' => 'Blog Title'],
                ])->textInput()->label('Blog Title') ?>
	<?= $form->field($model, 'slug', [
                    'options' => ['class' => 'form-group', 'onkeyup' => 'validate_slug();'],  // use class form-group
                    'inputOptions' => ['placeholder' => 'Blog Slug'],
                ])->textInput()->label('Blog Slug') ?>
	<?= $form->field($model, 'short_description', [
                    'options' => ['class' => 'form-group'],  // use class form-group
                    'inputOptions' => ['placeholder' => 'Blog Short Description'],
                ])->textInput()->label('Blog Short Description') ?>

    <?= $form->field($model, 'image')->fileInput() ?>
	<?php $siteUrl = Yii::$app->params['siteUrl']; ?>
	<?php
		if($model->id && $model->image)
		  { 
	  ?>
		<img src="<?php echo $siteUrl.'/backend/web/uploads/blog/'.$model->image; ?>" width="100" height="100" />
	<?php } ?>
	
    <?php 
        echo $form->field($model, 'description', [
            'options' => ['class' => 'form-group'],
        ])->widget(Summernote::class, [
            'useKrajeePresets' => true,
            'options' => [
                'placeholder' => 'Blog Description',
            ],
        ])->label('Blog Description');
    ?>
	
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
                    'options' => ['class' => 'form-group'],  // use class form-group
                    'inputOptions' => ['placeholder' => 'Meta title'],
                ])->textInput()->label('Meta title') ?>
	
    <?= $form->field($model, 'meta_description', [
                    'options' => ['class' => 'form-group'],  // use class form-group
                    'inputOptions' => ['placeholder' => 'Meta description'],
                ])->textInput()->label('Meta description') ?>
	
	<?= $form->field($model, 'meta_keywords', [
                    'options' => ['class' => 'form-group'],  // use class form-group
                    'inputOptions' => ['placeholder' => 'Meta keywords'],
                ])->textInput()->label('Meta keywords') ?>	
				
    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>


</div>
<script>
function validate_slug(){
	var slug = $('#blog-slug').val();	
	var slug = $.trim(slug);
	var slug = slug.toLowerCase();
	var slug = slug.replace(/[_\W]+/g, "-");
	$('#blog-slug').val(slug);

}

</script>