<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use common\models\GlampingProperty;


$this->registerCssFile("@web/css/bookings-verified.css");
$this->registerCssFile("@web/css/block-booking-detail.css");

/** @var yii\web\View $this */
/** @var common\models\GlampingPropertySearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Manage Glamping Property');

$this->params['breadcrumbs'][] = $this->title;
?>
<div class="inner-content  block-booking-detail-index">
	<div class="title-main">
		<div class="container">
			 <div class="sub-section">
				<h1><?= Html::encode($this->title) ?></h1>
				
				<div class="create-btn">
					<?= Html::a(Yii::t('app', 'Create Property'), ['create'], ['class' => 'btn btn-success align-button custom-btn']) ?>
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
				'label' => 'Thumbnail Image',
				'attribute' => 'thumbnail_image',
				'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],				 
				'format' => 'raw',
                'value' => function($model) {
                    return '<img src="/backend/web/uploads/glamping_property/'.$model->thumbnail_image.'" width="50" height="50">';
                },
				
			],
            [
                'attribute' => 'menu_title',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
				
            ],
            
            [
                'attribute' => 'slug',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
				
            ],

            [
                'attribute' => 'name',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
				
            ],

            [
                'attribute' => 'short_description',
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
								'confirm' => 'Are you sure you want to delete property: '.$model->name.' ?',
								'method'=>'post',
							],
						]);
					},               
                ],
                'urlCreator' => function ($action, GlampingProperty $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>

	</div>
  </div>	
</div>