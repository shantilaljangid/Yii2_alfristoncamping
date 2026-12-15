<?php

use common\models\Packages;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;



/** @var yii\web\View $this */
/** @var common\models\PaymentsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Manage Packages');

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
                'attribute' => 'package_name',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
            ],
            [
                'attribute' => 'package_description',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
            ],   
			[
                'attribute' => 'package_price',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
            ], 	
            [
                'attribute' => 'create_at',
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
					'update' => function ($url, $model) {					
						 return Html::a('Update', $url, ['target' => '','class'=>'update-icon','title'=>'Update']);
					},
	 
					            
                ],
                'urlCreator' => function ($action, Packages $model, $key, $index, $column) {					
						return Url::toRoute([$action, 'id' => $model->id]);
                 },
				 'visibleButtons' => [
                    'view' => function ($model) {                        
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
