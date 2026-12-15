<?php

use common\models\Products;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

$this->registerCssFile("@web/css/bookings-verified.css");
$this->registerCssFile("@web/css/block-booking-detail.css");

/** @var yii\web\View $this */
/** @var common\models\BlockBookingDetailSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Manage Products');

$this->params['breadcrumbs'][] = $this->title;
?>
<div class="inner-content  block-booking-detail-index">
	<div class="title-main">
		<div class="container">
			 <div class="sub-section">
				<h1><?= Html::encode($this->title) ?></h1>
				
				<div class="create-btn">
					<?= Html::a(Yii::t('app', 'Create Product'), ['create'], ['class' => 'btn btn-success align-button custom-btn']) ?>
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
				'label' => 'Product Image',
				'attribute' => 'product_image',
				'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],				 
				'format' => 'raw',
                'value' => function($model) {
                    return '<img src="/backend/web/uploads/'.$model->product_image.'" width="50" height="50">';
                },
				
			],
            [
                'attribute' => 'product_title',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
				
            ],
            [
                'attribute' => 'product_description',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
				
            ],  
			[
                'attribute' => 'product_highest_price',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
				'value' => function($model) {
                    return '£'.$model->product_highest_price;
                },
				
            ],
			[
                'attribute' => 'product_lowest_price',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
				'value' => function($model) {
                    return '£'.$model->product_lowest_price;
                },
            ],	
			[
                'attribute' => 'orderNo',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
				
            ],			
			[
                'attribute' => 'product_status',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
				'value' => function($model) {
                    return $model->product_status ? 'Active' : 'Deactive';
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
								'confirm' => 'Are you sure you want to delete product: '.$model->product_title.' ?',
								'method'=>'post',
							],
						]);
					},               
                ],
                'urlCreator' => function ($action, Products $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>

	</div>
  </div>	
</div>
