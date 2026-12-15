<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
/** @var yii\web\View $this */
/** @var common\models\BookingPrices $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="newsletter-form">

<?php $form = ActiveForm::begin(
					[
						'id' => 'product-form',
						'options' => ['class' => 'form-product','enctype' => 'multipart/form-data'],
						
					]
			); ?>
    
	<?= $form->field($model, 'product_title', [
                    'options' => ['class' => 'form-group'],  // use class form-group
                    'inputOptions' => ['placeholder' => 'product title'],
                ])->textInput()->label('product title') ?>
	<?= $form->field($model, 'product_slug', [
                    'options' => ['class' => 'form-group', 'onkeyup' => 'validate_slug();'],  // use class form-group
                    'inputOptions' => ['placeholder' => 'product slug'],
                ])->textInput()->label('product slug') ?>
	<?= $form->field($model, 'product_description', [
                    'options' => ['class' => 'form-group'],  // use class form-group
                    'inputOptions' => ['placeholder' => 'product description'],
                ])->textInput()->label('product description') ?>
	<?= $form->field($model, 'quantity', [
                    'options' => ['class' => 'form-group'],  // use class form-group
                    'inputOptions' => ['placeholder' => 'Product Quantity'],
                ])->textInput()->label('Product Quantity') ?>
				
	<?= $form->field($model, 'product_highest_price', [
                    'options' => ['class' => 'form-group'],  // use class form-group
                    'inputOptions' => ['placeholder' => 'Product Highest Price'],
                ])->textInput()->label('Product Highest Price') ?>
	
	<?= $form->field($model, 'product_lowest_price', [
                    'options' => ['class' => 'form-group'],  // use class form-group
                    'inputOptions' => ['placeholder' => 'Product Lowest Price'],
                ])->textInput()->label('Product Lowest Price') ?>
	<?= $form->field($model, 'orderNo', [
                    'options' => ['class' => 'form-group'],  // use class form-group
                    'inputOptions' => ['placeholder' => 'orderNo'],
                ])->textInput()->label('orderNo') ?>		

					
	
	<?= $form->field($model, 'product_image')->fileInput() ?>
		  <?php $siteUrl = Yii::$app->params['siteUrl']; ?>

	<?php
		if($model->id && $model->product_image)
		  { 

	  
	  ?>
	  
		<img src="<?php echo $siteUrl.'/backend/web/uploads/'.$model->product_image; ?>" width="100" height="100" />

	<?php } ?>

	<?php
	$in_stock = 1;
	$is_new = 1;
	$is_sale = 0;
	$product_status = 1;
	
	if($model->id)
	{
		
		$in_stock = $model->in_stock;
		$is_new = $model->is_new;
		$is_sale = $model->is_sale;
		if(!$model->product_status)
			$product_status = 0;
	}	
	?>	 
	 <?= $form->field($model, 'in_stock')->dropDownList(
        [ '0' => 'Out Of Stock', '1' => 'In Stock'],array('value'=> $in_stock)      		 
    )->label('Select Stock status'); ?>
	
	 <?= $form->field($model, 'is_new')->dropDownList(
        ['1' => 'Yes', '0' => 'No'],array('value'=> $is_new)		 
    )->label('Is New'); ?>
	
	 <?= $form->field($model, 'is_sale')->dropDownList(
        ['0' => 'No', '1' => 'Yes'],array('value'=> $is_sale)       		 
    )->label('Is Sale'); ?>
	
	
	 <?= $form->field($model, 'product_status')->dropDownList(
        ['1' => 'Active','0' => 'Deactive'],array('value'=> $product_status)       		 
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
	var slug = $('#products-product_slug').val();	
	var slug = $.trim(slug);
	var slug = slug.toLowerCase();
	var slug = slug.replace(/[_\W]+/g, "-");
	$('#products-product_slug').val(slug);

}

</script>