<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Blog $model */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Property'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
$siteUrl = Yii::$app->params['siteUrl'];
?>
<div class="inner-content block-booking-detail-view">
	
	<div class="title-main">
		<div class="container">
			 <div class="sub-section">
				
				 <h1>View Glamping Property Detail</h1>
				
				<div class="create-btn">
					 <?= Html::a(Yii::t('app', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
					<?= Html::a(Yii::t('app', 'Delete'), ['delete', 'id' => $model->id], [
						'class' => 'btn btn-danger',
						'data' => [
							'confirm' => Yii::t('app', "Are you sure you want to delete property:  $model->name ?"),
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
			'menu_title',
            'slug',
            'name',
            'short_description',
			[                      
				'label' => 'Thumbnail Image',
				'value'=>('/backend/web/uploads/glamping_property/' . $model->thumbnail_image),
				'format' => ['image',['width'=>'100','height'=>'100']], 
			], 

			[                      
				'label' => 'Banner Image',
				'value'=>('/backend/web/uploads/glamping_property/' . $model->banner_image),
				'format' => ['image',['width'=>'100','height'=>'100']], 
			], 
			'sleeps',
			'toilet_shower_info',
			[ 
				'label' => 'About Description',
				'format' => 'raw',
				'value' => $model->about_description,
			],
			'host_name',

			[                      
				'label' => 'Host Image',
				'value'=>('/backend/web/uploads/glamping_property/' . $model->host_image),
				'format' => ['image',['width'=>'100','height'=>'100']], 
			], 

			'host_since',
			'check_in_time',
			'check_out_time',
			
            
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