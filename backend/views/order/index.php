<?php

use common\models\Order;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use common\models\OrderSearch;

/** @var yii\web\View $this */
/** @var common\models\OrderSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Manage Orders ');

$this->params['breadcrumbs'][] = $this->title;

//$searchobj = new OrderSearch();
?>
<div class="inner-content  block-booking-detail-index">
	<div class="title-main">
		<div class="container">
			 <div class="sub-section">
				<h1><?= Html::encode($this->title) ?></h1>				
			 </div>	
		</div>
	</div>

   

    

    <?php 

	// echo $this->render('_search', ['model' => $searchModel]); ?>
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
				'label' => 'User Email',
				'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
				'value' => function($model){				
					return $model->getuseremail($model->user_id);
				},
			],   
			[
				'label' => 'Ordered Item',
				'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
				'format' => 'raw', 
				'value' => function($model){				
					return $model->getproductdata($model->id,$model->product_id);
				},
			], 	
            [
				'label' => 'Transaction Number',
				'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
				'value' => function($model){				
					return $model->gettransactionnumber($model->payment_id);
				},
			],
			[
				'label' => 'Payment',
				'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
				'value' => function($model){				
					return "£".$model->getpaymentamount($model->payment_id);
				},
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
								'confirm' => 'Are you sure you want to delete this Order?',
								'method' => 'post',
							],
						]);
					},
                
                ],
				
				
                'urlCreator' => function ($action, Order $model, $key, $index, $column) {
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
