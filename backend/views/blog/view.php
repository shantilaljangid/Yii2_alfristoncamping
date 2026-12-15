<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Blog $model */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Blogs'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
$siteUrl = Yii::$app->params['siteUrl'];
?>
<div class="inner-content block-booking-detail-view">
	
	<div class="title-main">
		<div class="container">
			 <div class="sub-section">
				
				 <h1>View Blog Detail</h1>
				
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
            'title',
            'slug',
            'short_description',
			[                      
				'label' => 'Blog Image',
				'value'=>('/backend/web/uploads/blog/' . $model->image),
				'format' => ['image',['width'=>'100','height'=>'100']], 
			], 
            [ 
				'label' => 'Description',
				'format' => 'raw',
				'value' => $model->description,
			],
			[                     
				'label' => 'Blog Status',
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
