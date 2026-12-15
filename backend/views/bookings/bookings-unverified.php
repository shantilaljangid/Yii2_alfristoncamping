<?php

use common\models\Bookings;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;

$this->registerCssFile("@web/css/bookings-verified.css");
$this->registerCssFile("@web/css/customer-login-users.css");

/** @var yii\web\View $this */
/** @var common\models\BookingsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */
/**
 * @var $this yii\web\View
 * @var $model yii\base\Model
 */

$this->title = Yii::t('app', 'Not Verified Bookings');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="inner-content bookings-bookings-unverified">

	<div class="title-main">
		<div class="container">
			 <div class="sub-section">
				<h1><?= Html::encode($this->title) ?></h1>
				
				<div class="create-btn">
					<?= Html::a(Yii::t('app', 'Create New Booking'), ['create'], ['class' => 'btn btn-success align-button custom-btn']) ?>
				</div>
			 </div>	
		</div>
	</div>
	
  

    <div class="button-row__create">
        
 <div class="container">
        <?php $form = ActiveForm::begin([
            'action' => ['spreadsheet/create-spreadsheet'],
            'options' => ['class' => 'form-inline']
        ]); ?>

        
        <?= $form->field($model, 'start_spreadsheet', [
            'options' => ['class' => 'new-flex-class']
        ])->input('date', ['style' => 'width:200px;'])->label('Start') ?>
        <?= $form->field($model, 'end_spreadsheet', [
            'options' => ['class' => 'new-flex-class']
        ])->input('date', ['style' => 'width:200px;'])->label('End') ?>
		<?= Html::submitButton('Create Spreadsheet', ['class' => 'btn btn-primary custom-btn']) ?>
        <?php ActiveForm::end(); ?>
</div>		
    </div>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
	<div class="container-outer">
		<div class="container-booking-unverified">
    <?php Pjax::begin(); ?>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'rowOptions' => function ($model, $key, $index, $grid) {
            return $model->is_seen ? ['class' => 'success'] : [];
        },
        'columns' => [
            [
                'attribute' => 'id',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
            ],
            [
                'attribute' => 'visit_date',
                'label' => Yii::t('app', 'Visit<br>Date'),
                'encodeLabel' => false,
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
                'format' => ['date', 'php:d M Y'],
                'filter' => Html::input('date', 'BookingsSearch[visit_date]', isset(Yii::$app->request->get('BookingsSearch')['visit_date']) ? Yii::$app->request->get('BookingsSearch')['visit_date'] : '', ['class' => 'form-control'])
            ],

            [
                'attribute' => 'return_date',
                'label' => Yii::t('app', 'Return<br>Date'),
                'encodeLabel' => false,
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
            ],
            [
                'attribute' => 'totalNumber',
                'label' => 'Total Numbers',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
            ],
            // these columns are added to total to give totalnumber in adult column
            //'number_of_under_15',
            //'number_of_under_5',
            //**************************************** above columns not included
            [
                'attribute' => 'no_of_dogs',
                'label' => 'Dogs',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
            ],

            [
                'attribute' => 'booking_person_first_name',
                'label' => Yii::t('app', 'First<br>Name'),
                'encodeLabel' => false,
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
            ],
            [
                'attribute' => 'booking_person_last_name',
                'label' => Yii::t('app', 'Last<br>Name'),
                'encodeLabel' => false,
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
            ],
            [
                'attribute' => 'booking_person_email',
                'label' => Yii::t('app', 'Email<br>'),
                'encodeLabel' => false,
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
            ],
			
            //'booking_status', this column is not needed because all bookings are yes
            [
                'attribute' => 'additional_notes',
                'label' => Yii::t('app', 'Additional<br>Notes'),
                'encodeLabel' => false,
                'contentOptions' => ['class' => 'wide-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
            ],
            [
                'attribute' => 'phone',
                'label' => Yii::t('app', 'Phone<br>'),
                'encodeLabel' => false,
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
            ],
            [
                'attribute' => 'car_reg1',
                'label' => Yii::t('app', 'Car<br>Reg'),
                'encodeLabel' => false,
                'value' => function ($model) {
                    return trim($model->car_reg1 . ' ' . $model->car_reg2) ?: '-';
                },
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => [
                    'class' => 'header-narrow',
                    'style' => 'text-align:center; white-space:normal;'
                ],
            ],
            
            [
                'attribute' => 'anpr_meeting_status',
                'label' => Yii::t('app', 'Meeting Status'),
                'value' => function ($model) {
                    return (int)$model->anpr_meeting_status === 1 ? 'Met' : 'Not Met';
                },
                'filter' => Html::activeDropDownList(
                    $searchModel,
                    'anpr_meeting_status',
                    [
                        '1' => 'Met',
                        '0' => 'Not Met',
                    ],
                    [
                        'class' => 'form-control',
                        'prompt' => 'All',
                    ]
                ),
                'contentOptions' => [
                    'class' => 'narrow-column',
                    'style' => 'text-align:center;',
                ],
                'headerOptions' => [
                    'class' => 'header-narrow',
                    'style' => 'text-align:center; white-space:normal;',
                ],
            ],

            [
                'attribute' => 'is_d_of_e',
                'value' => function($model) {
                    return $model->is_d_of_e == 1 ? 'Yes' : 'No';
                },
                'filter' => [null => 'All', '0' => 'No', '1' => 'Yes'],
                'filterInputOptions' => [                   // <-- Add this line
                    'id' => 'is_d_of_e_dropdown',
                    'prompt' => 'Select',
                    'onChange' =>
                        '$.pjax.reload({
                container: "#pjaxGridView",
                data: {is_d_of_e: $(this).val()},
                timeout: 1000
            });'
                ],
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align: center;'],
            ],
            //'is_adult', I have not added this column because it is compulsory to tick is_adult
            [
                'attribute' => 'is_seen',
                'format' => 'raw',
                'filter' => [null => 'All', '0' => 'No', '1' => 'Yes'],
                'filterInputOptions' => [

                    'id' => 'is_seen_dropdown',
                    'prompt' => 'Select',
                    'onChange' =>
                        '$.pjax.reload({
                        container: "#pjaxGridView",
                        data: {is_seen: $(this).val()},
                        timeout: 1000
                    });'
                ],                                       // <-- Add this line
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align: center;'],
                'value' => function($model, $key, $index, $column) {
					$current_date = date('Y-m-d');  // get today's date right here
                    $booking_date = date('Y-m-d', strtotime($model->visit_date)); // format booking date
                    $return_date = date('Y-m-d', strtotime($model->return_date)); // format booking date
                    return Html::dropDownList(
                        'is_seen',
                        $model->is_seen,
                        [0 => 'No', 1 => 'Yes'],
                        [
							'disabled' => $current_date > $return_date || $current_date < $booking_date,
                            'onchange'=>'
                $.post( "'.Url::to(['bookings/update-is-seen', 'id' => $model->id]).'", 
                 {is_seen: $(this).val()} )'
                        ]
                    );
                },
            ],
            [
                'attribute' => 'payment_status',
                'label' => Yii::t('app', 'Paid<br>On<br>Website'),
                'encodeLabel' => false,
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
            ],

            [
                'attribute' => 'finalTot',
                'label' => Yii::t('app', 'Collect<br>On<br>Campsite'),
                'encodeLabel' => false,
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
                'value' => function ($model) {
                    return Yii::$app->formatter->asCurrency($model->calculateFinalTotal($model->booking_price_id), 'GBP');
                },
            ],
            [
                'attribute' => 'date_requested',
                'label' => Yii::t('app', 'Date<br>Requested'),
                'encodeLabel' => false,
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
            ],
			
            /* [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Bookings $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                }
            ], */
			[
                'class' => 'yii\grid\ActionColumn',
				'contentOptions' => ['class' => 'actions-btns'],
				'header' => 'Actions',
				'headerOptions' => ['class' => 'header-narrow action', 'style' => 'text-align:center; white-space: normal;'],
                'template' => "{view}&nbsp;{update}&nbsp;{delete}&nbsp;{movetoverified}",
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
                            'confirm' => 'Are you sure you want to delete this booking?',
							'method' => 'post',
                        ],
                    ]);
                },
                'movetoverified' => function ($url, $model) {
					
					 return Html::a('Move to Verified', $url, [
                       'target' => '','class'=>'move-to-verified-icon','title'=>'Move to Verified',
                        'data' => [
                            'confirm' => 'Are you sure you want to change to Verified booking?',
							
                        ],
                    ]);					
                    
                },
				
                ],
                'urlCreator' => function ($action, $model, $key, $index) {
					if ($action === 'view') {
						$url =Url::to(['bookings/view', 'id' => $model->id]);
						return $url;
					}	
					if ($action === 'update') {
						$url =Url::to(['bookings/update', 'id' => $model->id]);
						return $url;
					}
					if ($action === 'delete') {
						$url =Url::to(['bookings/delete', 'id' => $model->id]);
						return $url;
					}
					if ($action === 'movetoverified') {
						$url =Url::to(['bookings/move-to-verified', 'id' => $model->id]);
						return $url;
					}
					
                },
				
                 
            ],
        ],
    ]); ?>
    <?php Pjax::end(); ?>
	</div>
	</div>
</div>

