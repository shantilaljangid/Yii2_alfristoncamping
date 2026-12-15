<?php

use common\models\Payments;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;




/** @var yii\web\View $this */
/** @var common\models\PaymentsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Manage Payments');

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
		'rowOptions' => function ($model, $key, $index, $grid) {
            if($model->payment_status=='Refunded')
			{
				return ['class' => 'refunded'];
			}	
           
        },
        'columns' => [

            [
                'attribute' => 'id',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
            ],
            [
                'attribute' => 'booking_id',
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
            // [
            //     'attribute' => 'payment_date',
            //     'encodeLabel' => false,
            //     'contentOptions' => ['class' => 'narrow-column'],
            //     'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
            // ],

            [
                'attribute' => 'payment_date',
                'encodeLabel' => false,
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
                'filter' => Html::input('date', 'PaymentsSearch[payment_date]', isset(Yii::$app->request->get('PaymentsSearch')['payment_date']) ? Yii::$app->request->get('PaymentsSearch')['payment_date'] : '', ['class' => 'form-control'])
                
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
	 
					            
                ],
                'urlCreator' => function ($action, Payments $model, $key, $index, $column) {
					if ($action === 'view') {
						$url =Url::to(['bookings/view', 'id' => $model->booking_id]);
						return $url;
					}
					else
						return Url::toRoute([$action, 'id' => $model->id]);
                 },
				 'visibleButtons' => [
                    'update' => function ($model) {                        
                            return false;
                    },  
					'delete' => function ($model) {                        
                            return false;
                    },					
                ],
            ],
        ],
    ]); ?>

			</div>
		</div>	
</div>
