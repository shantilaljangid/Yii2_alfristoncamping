<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\GlampingPropertyGallery $model */

// $this->title = $model->title;
$this->title = Yii::t('app', 'Property Gallery');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Property-Gallery'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
$siteUrl = Yii::$app->params['siteUrl'];
?>
<div class="inner-content block-booking-detail-view">
	
	<div class="title-main">
		<div class="container">
			 <div class="sub-section">
				
				 <h1>View Property Gallery Detail</h1>
				
				<div class="create-btn">
					 <?= Html::a(Yii::t('app', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
					<?= Html::a(Yii::t('app', 'Delete'), ['delete', 'id' => $model->id], [
						'class' => 'btn btn-danger',
						'data' => [
							'confirm' => Yii::t('app', 'Are you sure you want to delete Property Gallery?'),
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
			[
				'label' => 'Property Name',
				'value' => $model->glampingProperty ? $model->glampingProperty->name : '-',
			],

			[                      
				'label' => 'Image',
				'value' => $siteUrl . '/backend/web/uploads/glamping_property_gallery/' . $model->image,
				'format' => ['image', ['width' => '100', 'height' => '100']], 
			],
            
			[                     
				'label' => 'Status',
				'value' => $model->status ? 'Active' : 'Deactive',
			],	
            'created_at',
        ],
    ]) ?>
		</div>
	</div>	
</div>
