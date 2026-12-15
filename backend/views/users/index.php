<?php

use common\models\Users;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;

$this->registerCssFile("@web/css/bookings-verified.css");
$this->registerCssFile("@web/css/customer-login-users.css");

/** @var yii\web\View $this */
/** @var common\models\UsersSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Manage User Login');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="inner-content users-index">
	<div class="title-main">
		<div class="container">
			<h1><?= Html::encode($this->title) ?></h1>
		</div>
	</div>
	
  
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
	<div class="container-outer">
		<div class="container">
        <?php Pjax::begin(); ?>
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
                'attribute' => 'username',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
            ],
            [
                'attribute' => 'email',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
            ],

           // 'activkey', not needed in display

            [
                'attribute' => 'created_at',
                'label' => Yii::t('app', 'Date<br>Registered'),
                'encodeLabel' => false,
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
				 'value' => function($model) {
                    return date('Y-m-d h:i:s A',$model->created_at);
                },
                'filter' => Html::input(
                    'date', 
                    'UsersSearch[created_at]', 
                    isset(Yii::$app->request->get('UsersSearch')['created_at']) 
                        ? Yii::$app->request->get('UsersSearch')['created_at'] 
                        : '', 
                    ['class' => 'form-control']
                ),
                'format' => 'raw',
            ],
            [
                'attribute' => 'lastvisit_at',
                'label' => Yii::t('app', 'Last<br>Visited'),
                'encodeLabel' => false,
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
            ],
            [
                'attribute' => 'last_login_ip',
                'label' => Yii::t('app', 'last<br>IPLogin'),
                'encodeLabel' => false,
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
            ],
            // [
            //     'attribute' => 'role',
            //     'value' => function($model) {
            //         return $model->role == 1 ? 'Yes' : 'No';
            //     },
            //     'contentOptions' => ['class' => 'narrow-column'],
            //     'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
            // ],

            [
                'attribute' => 'role',
                'value' => function($model) {
                    return $model->role == 1 ? 'Yes' : 'No';
                },
                 'filter' => ['0' => 'No', '1' => 'Yes'],
                'filterInputOptions' => [ 
                    'id' => 'role_dropdown',
                    'prompt' => 'Select',
                    'onChange' =>
                        '$.pjax.reload({
                container: "#pjaxGridView",
                data: {role: $(this).val()},
                timeout: 1000
            });'
                ],
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align: center;'],
            ],


            // [
            //     'attribute' => 'status',
            //     'value' => function($model) {
            //         return $model->status == 1 ? 'Yes' : 'No';
            //     },
            //     'contentOptions' => ['class' => 'narrow-column'],
            //     'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
            // ],

            [
                'attribute' => 'status',
                'value' => function($model) {
                    return $model->status == 10 ? 'Yes' : 'No';
                },
                 'filter' => ['9' => 'No', '10' => 'Yes'],
                'filterInputOptions' => [ 
                    'id' => 'status_dropdown',
                    'prompt' => 'Select',
                    'onChange' =>
                        '$.pjax.reload({
                container: "#pjaxGridView",
                data: {status: $(this).val()},
                timeout: 1000
            });'
                ],
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align: center;'],
            ],


            [
                'class' => ActionColumn::className(),
				'contentOptions' => ['class' => 'actions-btns'],
                'header' => 'Actions',
                'headerOptions' => ['class' => 'header-narrow action', 'style' => 'text-align:center; white-space: normal;'],				
				'buttons' => [
					'view' => function ($url, $model) {					
						 return Html::a('View', $url, ['target' => '','class'=>'view-icon']);
					}, 
					'update' => function ($url, $model) {
					  
						return Html::a('Update', $url, ['target' => '','class'=>'update-icon']);
					},
					'delete' => function ($url, $model) {

						return Html::a('Delete', $url, [
						   'target' => '','class'=>'delete-icon',
							'data' => [
								'confirm' => 'Are you sure you want to delete this user?',
								'method' => 'post',
							],
						]);
					},               
                ],			
				
                'urlCreator' => function ($action, Users $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>
<?php Pjax::end(); ?>
	</div>
	</div>
</div>
<?php 
$script = <<< JS
$(document).ready(function(){	 
	$("body").addClass("index");
}); 
JS;
$this->registerJs($script);

?>