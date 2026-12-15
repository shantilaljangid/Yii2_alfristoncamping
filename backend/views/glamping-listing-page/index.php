<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use common\models\GlampingListingPage;


$this->registerCssFile("@web/css/bookings-verified.css");
$this->registerCssFile("@web/css/block-booking-detail.css");

/** @var yii\web\View $this */
/** @var common\models\GlampingListingPageSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Manage Glamping Listing Page');

$this->params['breadcrumbs'][] = $this->title;
?>
<div class="inner-content  block-booking-detail-index">
	<div class="title-main">
		<div class="container">
			 <div class="sub-section">
				<h1><?= Html::encode($this->title) ?></h1>
				
				<!-- <div class="create-btn">
					<?= Html::a(Yii::t('app', 'Create Listing Page'), ['create'], ['class' => 'btn btn-success align-button custom-btn']) ?>
				</div> -->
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
				'label' => 'Activities Image',
				'attribute' => 'activities_image',
				'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],				 
				'format' => 'raw',
                'value' => function($model) {
                    return '<img src="/backend/web/uploads/glamping_listing_page/'.$model->activities_image.'" width="50" height="50">';
                },
				
			],
            [
                'attribute' => 'title',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
				
            ],
            
            [
                'attribute' => 'simplifying_title',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
				
            ],
            [
                'attribute' => 'accommodation_title',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
				
            ], 
             [
                'attribute' => 'special_title',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
				
            ],   
            
            [
                'attribute' => 'status',
                'filter' => \yii\helpers\Html::activeDropDownList(
                    $searchModel,
                    'status',
                    [
                        1 => 'Active',
                        0 => 'Deactive',
                    ],
                    [
                        'class' => 'form-control',
                        'prompt' => 'All',
                    ]
                ),
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => [
                    'class' => 'header-narrow',
                    'style' => 'text-align:center; white-space: normal;'
                ],
                'value' => function($model) {
                    return $model->status == 1 ? 'Active' : 'Deactive';
                }
            ],
            [
                'class' => ActionColumn::className(),
				'contentOptions' => ['class' => 'actions-btns'],
				'header' => 'Actions',
				'headerOptions' => ['class' => 'header-narrow action', 'style' => 'text-align:center; white-space: normal;'],
				'template' => '{view} {update}',
                'buttons' => [
					'view' => function ($url, $model) {					
						 return Html::a('View', $url, ['target' => '','class'=>'view-icon','title'=>'View']);
					},
					'update' => function ($url, $model) {					
						 return Html::a('Update', $url, ['target' => '','class'=>'update-icon','title'=>'Update']);
					}, 
                ],
                'urlCreator' => function ($action, GlampingListingPage $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>

	</div>
  </div>	
</div>