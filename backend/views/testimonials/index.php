<?php

use common\models\Testimonials;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

$this->registerCssFile("@web/css/bookings-verified.css");
$this->registerCssFile("@web/css/block-booking-detail.css");

/** @var yii\web\View $this */
/** @var common\models\BlockBookingDetailSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Manage Testimonials');

$this->params['breadcrumbs'][] = $this->title;
?>
<div class="inner-content block-Testimonials-detail-index">

    <div class="title-main">
		<div class="container">
		<?php if (Yii::$app->session->hasFlash('flashMsg')){ ?>
				<div class="alert alert-success">
					<!-- flash message -->		
					 <?php echo Yii::$app->session->getFlash('flashMsg'); ?>
				</div> 
			<?php } ?>
			<h1><?= Html::encode($this->title) ?></h1>
		</div>
	</div>

   

    <?php 
	global $farray;
	$farray = [];
	for($i=0;$i<11;$i++)
	{
		$farray[$i] = $i;
	}	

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
                'attribute' => 'first_name',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
				
            ],
            [
                'attribute' => 'last_name',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
				
            ],
            [
                'attribute' => 'email',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
				
            ],
            [
                'attribute' => 'review_title',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
				
            ],
            [
                'attribute' => 'review_body',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
				
            ],
            [
                'attribute' => 'review_star',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
				
            ],            
            [
                'attribute' => 'created',
                'label' => Yii::t('app', 'Created'),
                'encodeLabel' => false,
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
            ],
			
			[
                'attribute' => 'featured_position',
                'format' => 'raw',
                'filter' => $farray,
                'filterInputOptions' => [
                    'id' => 'status',
                    'prompt' => 'Select',
                    'onChange' =>
                        '$.pjax.reload({
                    container: "#pjaxGridView",
                    data: {is_seen: $(this).val()},
                    timeout: 1000
                });'
                ],
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align: center;'],
                'value' => function($model, $key, $index, $column) {
                   global $farray;
                    return Html::dropDownList(
                        'featured_position',
                        $model->featured_position,
                        $farray,
                        [
                            'class' => 'is-featured_position-dropdown', // Add a class for easier selection
                            'data-id' => $model->id, 
                            'onchange' => '
                        var dropdown = $(this);
                        $.post(
                            "'.Url::to(['testimonials/featured-position', 'id' => $model->id]).'", 
                            {position: dropdown.val()},
                            function(data) {								
								if (data.success == false ) {
									alert("You cannot change value.");
									return;
                                }
								
                                if (data.success && data.is_seen == 1) {
                                    dropdown.closest("tr").addClass("success"); // Add the class "success-row" to the closest tr element
                                }else{
                                    dropdown.closest("tr").removeClass("success"); // Add the class "success-row" to the closest tr element
                                }
                            },
                        );
                    ',
                        ]
                    );
                },
            ],
			
			[
                'attribute' => 'featured',
                'format' => 'raw',
                'filter' => [null => 'All', '0' => 'No', '1' => 'Yes'],
                'filterInputOptions' => [
                    'id' => 'is_featured_dropdown',
                    'prompt' => 'Select',
                    'onChange' =>
                        '$.pjax.reload({
                    container: "#pjaxGridView",
                    data: {is_seen: $(this).val()},
                    timeout: 1000
                });'
                ],
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align: center;'],
                'value' => function($model, $key, $index, $column) {
                   
                    return Html::dropDownList(
                        'featured',
                        $model->featured,
                        [0 => 'No', 1 => 'Yes'],
                        [
                            'class' => 'is-featured-dropdown', // Add a class for easier selection
                            'data-id' => $model->id, 
                            'onchange' => '
                        var dropdown = $(this);
                        $.post(
                            "'.Url::to(['testimonials/change-featured', 'id' => $model->id]).'", 
                            {is_seen: dropdown.val()},
                            function(data) {								
								if (data.success == false ) {
									alert("You cannot change value.");
									return;
                                }
								
                                if (data.success && data.is_seen == 1) {
                                    dropdown.closest("tr").addClass("success"); // Add the class "success-row" to the closest tr element
                                }else{
                                    dropdown.closest("tr").removeClass("success"); // Add the class "success-row" to the closest tr element
                                }
                            },
                        );
                    ',
                        ]
                    );
                },
            ],
			[
                'attribute' => 'status',
                'format' => 'raw',
                'filter' => [null => 'All', '0' => 'No', '1' => 'Yes'],
                'filterInputOptions' => [
                    'id' => 'status',
                    'prompt' => 'Select',
                    'onChange' =>
                        '$.pjax.reload({
                    container: "#pjaxGridView",
                    data: {is_seen: $(this).val()},
                    timeout: 1000
                });'
                ],
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align: center;'],
                'value' => function($model, $key, $index, $column) {
                   
                    return Html::dropDownList(
                        'status',
                        $model->status,
                        [0 => 'Pending', 1 => 'Approved'],
                        [
                            'class' => 'is-status-dropdown', // Add a class for easier selection
                            'data-id' => $model->id, 
                            'onchange' => '
                        var dropdown = $(this);
                        $.post(
                            "'.Url::to(['testimonials/change-status', 'id' => $model->id]).'", 
                            {is_seen: dropdown.val()},
                            function(data) {								
								if (data.success == false ) {
									alert("You cannot change value.");
									return;
                                }
								
                                if (data.success && data.is_seen == 1) {
                                    dropdown.closest("tr").addClass("success"); // Add the class "success-row" to the closest tr element
                                }else{
                                    dropdown.closest("tr").removeClass("success"); // Add the class "success-row" to the closest tr element
                                }
                            },
                        );
                    ',
                        ]
                    );
                },
            ],
			/* [
                'attribute' => 'featured',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
				 'value' => function($model) {
                $atext =  $model->featured == 1 ? 'Featured' : 'Unfeatured';
					
				return Html::a($atext, Url::toRoute(['change-status', 'id' => $model->id]));
					
                },
				'format' => 'raw',
				 
            ], */
            [
                'class' => ActionColumn::className(),				
				'contentOptions' => ['class' => 'actions-btns'],
				'header' => 'Actions',
				'headerOptions' => ['class' => 'header-narrow action', 'style' => 'text-align:center; white-space: normal;'],
				'buttons' => [
					'view' => function ($url, $model) {					
						 return Html::a('View', $url, ['target' => '','class'=>'view-icon','title'=>'View']);
					},
					
					'delete' => function ($url, $model) {

						return Html::a('Delete', $url, [
						   'target' => '','class'=>'delete-icon','title'=>'Delete',
							'data' => [
								'confirm' => 'Are you sure you want to delete Testimonials?',
								'method'=>'post',
							],
						]);
					},               
                ], 
                'urlCreator' => function ($action, Testimonials $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 },
				 'visibleButtons' => [
                    'update' => function ($model) {                        
                            return false;
                    },                    
                ],
            ],
        ],
    ]); ?>
		</div>
	</div>

</div>
