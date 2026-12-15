<?php

use common\models\ProductPayment;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

$this->registerCssFile("@web/css/bookings-verified.css");
$this->registerCssFile("@web/css/block-booking-detail.css");

/** @var yii\web\View $this */
/** @var common\models\ProductPaymentSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Manage Product Payment');

$this->params['breadcrumbs'][] = $this->title;
?>
<div class="inner-content block-booking-detail-index">

	<div class="title-main">
		<div class="container">
			 <div class="sub-section">
				<h1><?= Html::encode($this->title) ?></h1>
				
				<div class="create-btn">
					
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
                'attribute' => 'order_id',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
            ],
			[
                'attribute' => 'transaction_number',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
            ],
			[
                'attribute' => 'payment_amount',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
				'value' => function($model) {
                    return '£'.$model->payment_amount;
                },
				 
            ],
			[
                'attribute' => 'payment_status',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
            ],
			[
                'attribute' => 'payment_date',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
            ],
            [
                'class' => ActionColumn::className(),
				'contentOptions' => ['class' => 'actions-btns'],
				'header' => 'Actions',
				'headerOptions' => ['class' => 'header-narrow action', 'style' => 'text-align:center; white-space: normal;'],
				'buttons' => [					
					'delete' => function ($url, $model) {

						return Html::a('Delete', $url, [
						   'target' => '','class'=>'delete-icon','title'=>'Delete',
							'data' => [
								'confirm' => 'Are you sure you want to delete this payment?',
							],
						]);
					},               
                ],
                'urlCreator' => function ($action, ProductPayment $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 },
				 'visibleButtons' => [
                    'update' => function ($model) {                        
                            return false;
                    },    
					'view' => function ($model) {                        
                            return false;
                    },  		
                ],
            ],
        ],
    ]); ?>

			</div>
		</div>	
</div>
