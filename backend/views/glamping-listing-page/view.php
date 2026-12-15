<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\GlampingListingPage $model */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Glamping Listing Page'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
$siteUrl = Yii::$app->params['siteUrl'];
?>
<div class="inner-content block-booking-detail-view">
	
	<div class="title-main">
		<div class="container">
			 <div class="sub-section">
				
				 <h1>View Glamping Listing Page Detail</h1>
				
				<div class="create-btn">
					 <?= Html::a(Yii::t('app', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
					<!-- <?= Html::a(Yii::t('app', 'Delete'), ['delete', 'id' => $model->id], [
						'class' => 'btn btn-danger',
						'data' => [
							'confirm' => Yii::t('app', "Are you sure you want to delete listing page:  $model->title ?"),
							'method' => 'post',

							
						],
					]) ?> -->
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
            'title',
			'simplifying_title',
			[ 
				'label' => 'Simplifying Description',
				'format' => 'ntext',
				'value' => $model->simplifying_description,
			],
			'accommodation_title',
			[ 
				'label' => 'Accommodation Description',
				'format' => 'ntext',
				'value' => $model->accommodation_description,
			],
			'special_title',
			[ 
				'label' => 'Special Description',
				'format' => 'ntext',
				'value' => $model->special_description,
			],
			'activities_title',
			[                      
				'label' => 'Activities Image',
				'value'=>('/backend/web/uploads/glamping_listing_page/' . $model->activities_image),
				'format' => ['image',['width'=>'100','height'=>'100']], 
			], 
			[ 
				'label' => 'Activities Description',
				'format' => 'ntext',
				'value' => $model->activities_description,
			],
			'outdoors_title',
			[                      
				'label' => 'Outdoors Image',
				'value'=>('/backend/web/uploads/glamping_listing_page/' . $model->outdoors_image),
				'format' => ['image',['width'=>'100','height'=>'100']], 
			], 
			[ 
				'label' => 'Outdoors Description',
				'format' => 'ntext',
				'value' => $model->outdoors_description,
			],
			'local_area_title',
			[                      
				'label' => 'Local Area Image',
				'value'=>('/backend/web/uploads/glamping_listing_page/' . $model->local_area_image),
				'format' => ['image',['width'=>'100','height'=>'100']], 
			], 
			[ 
				'label' => 'Local Area Description',
				'format' => 'ntext',
				'value' => $model->local_area_description,
			],
			'location_title',
			[ 
				'label' => 'Location Description',
				'format' => 'ntext',
				'value' => $model->location_description,
			],
			[                     
				'label' => 'Status',
				'value' => $model->status ? 'Active' : 'Deactive',
			],			
			'meta_title',
			'meta_description',
			'meta_keywords',
            'created_at',
        ],
    ]) ?>
		</div>
	</div>	
</div>