<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\BlockBookingDetail $model */

$this->title = $model->product_title;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'View Products'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
$siteUrl = Yii::$app->params['siteUrl'];
?>
<div class="inner-content block-booking-detail-view">
	
	<div class="title-main">
		<div class="container">
			 <div class="sub-section">
				 <h1>View Product Detail - <?= Html::encode($this->title) ?></h1>
				
				<div class="create-btn">
					 <?= Html::a(Yii::t('app', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
					<?= Html::a(Yii::t('app', 'Delete'), ['delete', 'id' => $model->id], [
						'class' => 'btn btn-danger',
						'data' => [
							'confirm' => Yii::t('app', 'Are you sure you want to delete this item?'),
							'method' => 'post',
						],
					]) ?>
				</div>
			 </div>	
		</div>
	</div>
    
<div class="container-outer">
		<div class="container">
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'product_title',
            'product_slug',
            'product_description',
			[                      
				'label' => 'Product Image',
				'value'=>('/backend/web/uploads/' . $model->product_image),
				'format' => ['image',['width'=>'100','height'=>'100']], 
			], 
            'quantity',   
			[                      
				'label' => 'Product Highest Pice',
				'value' => '£'.$model->product_highest_price,
			],
			[                     
				'label' => 'Product Lowest Pice',
				'value' => '£'.$model->product_lowest_price,
			],
			'orderNo',			
			[                      
				'label' => 'In Stock',
				'value' => $model->in_stock ? 'In Stock' : 'Out Of Stock',
			],	
			[                     
				'label' => 'Is New',
				'value' => $model->is_new ? 'Yes' : 'No',
			],	
			[                     
				'label' => 'Is Sale',
				'value' => $model->is_sale ? 'Yes' : 'No',
			],
			[                     
				'label' => 'Product Status',
				'value' => $model->product_status ? 'Active' : 'Deactive',
			],			
			'meta_title',
			'meta_description',
			'meta_keywords',
            'date_created',
        ],
    ]) ?>
		</div>
	</div>	
</div>
