<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\BlockBookingDetail $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'View Booking Price'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="inner-content block-booking-detail-view">
	
	<div class="title-main">
		<div class="container">
			 <div class="sub-section">
				 <h1>View Booking Prices Detail #<?= Html::encode($this->title) ?></h1>
				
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
            'version',            
			[                      // the owner name of the model
				'label' => 'Adults Price Per Head',
				'value' => '£'.$model->adults,
			],
			[                      // the owner name of the model
				'label' => 'Under 15 Price Per head',
				'value' => '£'.$model->u15,
			],
			[                      // the owner name of the model
				'label' => 'Under 5 Price Per Head',
				'value' => '£'.$model->u5,
			],
			[                      // the owner name of the model
				'label' => 'Doef Price Per head',
				'value' => '£'.$model->d_of_e,
			],
			[                      // the owner name of the model
				'label' => 'Dogs Price Per head',
				'value' => '£'.$model->dogs,
			],
			[                      // the owner name of the model
				'label' => 'Fire Pits',
				'value' => '£'.$model->fire_pits,
			],
			[                      // the owner name of the model
				'label' => 'Logs',
				'value' => '£'.$model->logs,
			],
			[                      // the owner name of the model
				'label' => 'VAT',
				'value' => $model->tax.'%',
			],
			[                      // the owner name of the model
				'label' => 'status',
				'value' => $model->status ? 'Yes' : 'No',
			],			
            'date_create',
        ],
    ]) ?>
		</div>
	</div>	
</div>
