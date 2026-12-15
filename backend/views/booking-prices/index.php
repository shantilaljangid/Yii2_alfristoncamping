<?php

use common\models\BookingPrices;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

$this->registerCssFile("@web/css/bookings-verified.css");
$this->registerCssFile("@web/css/block-booking-detail.css");

/** @var yii\web\View $this */
/** @var common\models\BlockBookingDetailSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Manage Booking Prices');

$this->params['breadcrumbs'][] = $this->title;
?>
<div class="inner-content  block-booking-detail-index">
	<div class="title-main">
		<div class="container">
			 <div class="sub-section">
				<h1><?= Html::encode($this->title) ?></h1>
				
				<div class="create-btn">
					<?= Html::a(Yii::t('app', 'Create New Booking Price'), ['create'], ['class' => 'btn btn-success align-button custom-btn']) ?>
				</div>
			 </div>	
		</div>
	</div>

   

    

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
  <div class="container-outer">
		<div class="container">
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [

            [
                'attribute' => 'id',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
            ],
            [
                'attribute' => 'version',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
				
            ],
            [
                'attribute' => 'adults',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
				'value'=>function ($model) {
                    return '£'.$model->adults;  
                },
            ],   
			[
                'attribute' => 'u15',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
				'value'=>function ($model) {
                    return '£'.$model->u15;  
                },
            ], 
			[
                'attribute' => 'u5',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
				'value'=>function ($model) {
                    return '£'.$model->u5;  
                },
            ],
			[
                'attribute' => 'd_of_e',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
				'value'=>function ($model) {
                    return '£'.$model->d_of_e;  
                },
            ],
			[
                'attribute' => 'dogs',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
				'value'=>function ($model) {
                    return '£'.$model->dogs;  
                },
            ],
			[
                'attribute' => 'fire_pits',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
				'value'=>function ($model) {
                    return '£'.$model->fire_pits;  
                },
            ],
			[
                'attribute' => 'logs',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
				'value'=>function ($model) {
                    return '£'.$model->logs;  
                },
            ],
			[
                'attribute' => 'tax',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
				'value'=>function ($model) {
                    return $model->tax.'%';  
                },
            ],
			[
                'attribute' => 'status',
                'value' => function($model) {
                    return $model->status == 1 ? 'Yes' : 'No';
                },
                'filter' => [null => 'All', '0' => 'No', '1' => 'Yes'],                
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align: center;'],
            ],
			
            [
                'attribute' => 'date_create',
                'label' => Yii::t('app', 'Created'),
                'encodeLabel' => false,
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
            ],
            [
                'class' => ActionColumn::className(),
				'contentOptions' => ['class' => 'actions-btns'],
				'header' => 'Actions',
				'headerOptions' => ['class' => 'header-narrow action', 'style' => 'text-align:center; white-space: normal;'],
				'buttons' => [
					'view' => function ($url, $model) {					
						 return Html::a('View', $url, ['target' => '','class'=>'view-icon','title'=>'View']);
					},
					'update' => function ($url, $model) {					
						 return Html::a('Update', $url, ['target' => '','class'=>'update-icon','title'=>'Update']);
					}, 
					'delete' => function ($url, $model) {
						return Html::a('Delete', $url, [
						   'target' => '','class'=>'delete-icon','title'=>'Delete',
							'data' => [
								'confirm' => 'Are you sure you want to delete Booking Price -'. $model->version .' ?',
								'method'=>'post',
							],
						]);
					},               
                ],
                'urlCreator' => function ($action, BookingPrices $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>

	</div>
  </div>	
</div>
