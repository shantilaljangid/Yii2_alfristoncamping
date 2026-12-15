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

$this->title = Yii::t('app', 'Verified Bookings');
$this->params['breadcrumbs'][] = $this->title;


?>

<div class="inner-content  bookings-bookings-verified">
	
	<div class="title-main">
	
		<div class="container">
			<?php if (Yii::$app->session->hasFlash('flashMsg')){ ?>
				<div class="alert alert-success">
					<!-- flash message -->		
					 <?php echo Yii::$app->session->getFlash('flashMsg'); ?>
				</div> 
			<?php } ?>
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
		<div class="container-booking-verified">
    <?php Pjax::begin(); ?>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'rowOptions' => function ($model, $key, $index, $grid) {
			
			if($model->is_seen==0 && $model->is_d_of_e==1)
			{
				return ['class' => 'is_d_of_e'];
			}
			
            if($model->booking_status==2)
			{
				return ['class' => 'refunded'];
			}	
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
                'value' => function($model) {
                    return \Yii::$app->formatter->asDate($model->visit_date, 'php:D j-n-y');
                },
                'filter' => Html::input('date', 'BookingsSearch[visit_date]', isset(Yii::$app->request->get('BookingsSearch')['visit_date']) ? Yii::$app->request->get('BookingsSearch')['visit_date'] : '', ['class' => 'form-control'])
            ],

            [
                'attribute' => 'return_date',
                'label' => Yii::t('app', 'Return<br>Date'),
                'encodeLabel' => false,
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
                'format' => 'raw',
                'value' => function($model) {
                    return \Yii::$app->formatter->asDate($model->return_date, 'php:D j-n-y');
                },
            ],
            [
                'attribute' => 'number_of_adults',
                'label' => 'Adults',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
            ],
            [
                'attribute' => 'number_of_under_15',
                'label' => Yii::t('app', 'U 15'),
                'encodeLabel' => false,
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
            ],
            [
                'attribute' => 'number_of_under_5',
                'label' => Yii::t('app', 'U 5'),
                'encodeLabel' => false,
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
            ],
            // these two columns are added to total to give total numbers in adult column
            //'number_of_under_15',
            //'number_of_under_5',
            //i have now added them back
            //**************************************** above columns not included
            [
                'attribute' => 'no_of_dogs',
                'label' => 'Dogs',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
            ],

            [
                'attribute' => 'booking_person_first_name',
                'label' => Yii::t('app', 'First Name'),
                'encodeLabel' => false,
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
            ],
            [
                'attribute' => 'booking_person_last_name',
                'label' => Yii::t('app', 'Last Name'),
                'encodeLabel' => false,
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
            ],
            [
                'attribute' => 'booking_person_email',
                'label' => Yii::t('app', 'Email'),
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
                ],
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align: center;'],
                'value' => function($model, $key, $index, $column) {
                    $current_date = date('Y-m-d');  // get today's date right here
                    $booking_date = date('Y-m-d', strtotime($model->visit_date)); // format booking date
                    $return_date = date('Y-m-d', strtotime($model->return_date)); // format booking date
					//if(strtotime($model->return_date)<=strtotime($current_date) && strtotime($model->visit_date)>=strtotime($current_date))	
                    return Html::dropDownList(
                        'is_seen',
                        $model->is_seen,
                        [0 => 'No', 1 => 'Yes'],
                        [
                            'class' => 'is-seen-dropdown', // Add a class for easier selection
                            'data-id' => $model->id, // Add data attribute to store the id for identification
                            'disabled' => $current_date > $return_date || $current_date < $booking_date || $model->booking_status==2,
                           // 'disabled' => strtotime($current_date)<strtotime($booking_date) && strtotime($current_date)>strtotime($return_date),
                            'onchange' => '
                        var dropdown = $(this);
                        $.post(
                            "'.Url::to(['bookings/update-is-seen', 'id' => $model->id]).'", 
                            {is_seen: dropdown.val()},
                            function(data) {								
								if (data.success == false ) {
									alert("You cannot alter seen before the visit date or after the return date.");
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


    // Your other attributes here

            [
                'attribute' => 'payment_status',
                 'label' => Yii::t('app', 'Paid<br>On<br>Website'),
                 'encodeLabel' => false,
                 'contentOptions' => ['class' => 'narrow-column'],
                 'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
				 'value' => function ($model) 
							{ 
								$payment_status = str_replace("paid ","£",$model->payment_status); 
								$payment_status = str_replace("pending","",$payment_status); 
								return $model->payment_status == 'pay on site' ? 
					'£0' : $payment_status;
							},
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
                'attribute' => 'fire_pits',
                'format' => 'raw',
                'label' => Yii::t('app', 'Fire<br>Pits'),
                'encodeLabel' => false,
                'filterInputOptions' => [
                    'id' => 'fire_pits_dropdown',
                    'prompt' => 'Select',
                    'onChange' =>
                        '$.pjax.reload({
        container: "#pjaxGridView",
        data: {fire_pits: $(this).val()},
        timeout: 1000
    });'
                ],
                'contentOptions' => ['class' => 'narrow-column fire_pits_editable'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align: center;'],
                'value' => function($model, $key, $index, $column){
					$current_date = date('Y-m-d');  
                    $booking_date = date('Y-m-d', strtotime($model->visit_date)); 
                    $return_date = date('Y-m-d', strtotime($model->return_date)); 
                    return Html::dropDownList(
                        'fire_pits',
                        $model->fire_pits,
                        [
                            0 => '0',
                            1 => '1',
                            2 => '2',
                            3 => '3',
                            4 => '4',
                            5 => '5',
                            6 => '6',
                            7 => '7',
                            8 => '8',
                            9 => '9',
                            10 => '10'
                        ],
                        [
                            'class' => 'fire-pits-dropdown',
                            'data-id' => $model->id,
							'disabled' => $current_date > $return_date || $current_date < $booking_date || $model->booking_status==2,
                            'onChange' => '
                    var dropdown = $(this);
                    $.post(
                        "'.Url::to(['bookings/update-editable']).'",
                        {
                           _csrf : yii.getCsrfToken(),
                           id: dropdown.data("id"),
                           value: dropdown.val(),
                           field: "fire_pits"
                        },
                        function(data) {
                            // Handle response here, for e.g.
                            if (!data) {
                                // Do something on fail
                            } else {
                                // Do something on success
                            }
                        },
                    );
                ',
                        ]
                    );
                },
            ],







            [
                'attribute' => 'logs',
                'format' => 'raw',
                'filter' => array_merge([null => 'All'], range(0, 100)),
                'filterInputOptions' => [
                    'id' => 'logs_dropdown',
                    'prompt' => 'Select',
                    'onChange' =>
                        '$.pjax.reload({
                container: "#pjaxGridView",
                data: {logs: $(this).val()},
                timeout: 1000
            });'
                ],
                'contentOptions' => ['class' => 'narrow-column logs_editable'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align: center;'],
                'value' => function($model, $key, $index, $column){
					$current_date = date('Y-m-d');  
					$booking_date = date('Y-m-d', strtotime($model->visit_date)); 
					$return_date = date('Y-m-d', strtotime($model->return_date)); 
                    return Html::dropDownList(
                        'logs',
                        $model->logs,
                        array_combine(range(0, 100), range(0, 100)),
                        [
                            'class' => 'logs-dropdown',
                            'data-id' => $model->id,
							'disabled' => $current_date > $return_date || $current_date < $booking_date || $model->booking_status==2,
                            'onChange' => '
                    var dropdown = $(this);
                    $.post(
                        "'.Url::to(['bookings/update-editable']).'",
                        {
                           _csrf : yii.getCsrfToken(),
                           id: dropdown.data("id"),
                           value: dropdown.val(),
                           field: "logs"
                        },
                        function(data) {
                            // Handle response here, for e.g.
                            if (!data) {
                                // Do something on fail
                            } else {
                                // Do something on success
                            }
                        }
                    );
                ',
                        ]
                    );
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
                'attribute' => 'booking_status',
                'label' => Yii::t('app', 'Status'),
                'encodeLabel' => false,
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
				'value' => function ($model) 
							{
								return $model->booking_status == '2' ? 
					'Refunded' : 'Verified';
							},
            ],  */
			[
                'attribute' => 'invoiced_sent',
                'label' => Yii::t('app', 'Invoice Status'),
                'encodeLabel' => false,
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
				'format' => 'raw',
				'value' => function ($model) 
							{
								
					
									if($model->invoiced_sent == 1)
										return '<b>Sent</b>';
									if($model->invoiced_sent == 0)
										return 'Not Sent';
									if($model->invoiced_sent == 2)
										return 'Paid';
							},
            ], 
            
			[
                'class' => 'yii\grid\ActionColumn',
                'contentOptions' => ['class' => 'actions-btns'],
                'header' => 'Actions',
                'headerOptions' => ['class' => 'header-narrow action', 'style' => 'text-align:center; white-space: normal;'],
                'template' => "{view}&nbsp;{update}&nbsp;{delete}&nbsp;{sendCnfmrationMail}&nbsp;{sendInvoice}&nbsp;{refundBooking}",
                'buttons' => [
                'view' => function ($url, $model) {					
				//	return Html::a('Reply', $mailtoUrl, ['target' => '','class'=>'reply-icon']);
                    return Html::a('View', $url, ['target' => '','class'=>'view-icon','title'=>'View']);
                },
 
                'update' => function ($url, $model) {
                   // return Html::a('<span class="update-icon">update</span>', $url, [
                               // 'title' => Yii::t('app', 'update'),
                   // ]);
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
                'sendCnfmrationMail' => function ($url, $model) {

                     return Html::a('Send email', $url, ['target' => '','class'=>'sendCnfmrationMail-icon','title'=>'Send Email']);

                   
                },
				 'refundBooking' => function ($url, $model) {
                     return Html::a('Refund', $url, ['target' => '',
					 'class'=>'refundbooking-icon',
					 'title'=>'Refund Booking',
					 'data' => [
                            'confirm' => 'Are you sure you want to refund Booking# '.$model->id .'?',
							'method' => 'post',
                        ],
					 ]);
				},				
				'sendInvoice' => function ($url, $model) {
                     return Html::a('Send Invoice', $url, ['target' => '','class'=>'sendInvoice-icon','title'=>'Send Invoice']);

                    //return Html::a('<span class="sendInvoice-icon">send Invoice</span>', $url, [
                       // 'title' => Yii::t('app', 'Invoice-email'),
                         
                  //  ]);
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
					if ($action === 'sendCnfmrationMail') {
						$url =Url::to(['bookings/send-confirmation-email', 'id' => $model->id]);
						return $url;
					}
					if ($action === 'sendInvoice') {
						$url =Url::to(['bookings/send-invoice', 'id' => $model->id]);
						return $url;
					}
					if ($action === 'refundBooking') {
						$url =Url::to(['bookings/refund-booking', 'id' => $model->id]);
						return $url;
					}
                },
				'visibleButtons' => [
					'sendCnfmrationMail' => function ($model) {	
						if($model->booking_status == '2')
							return false;
						else
							return true;
                    },
					'sendInvoice' => function ($model) {	
					
					if($model->booking_status == '2')
						return false;
						
						
						
						if($model->invoiced_sent == 0)
							return true;
						else
							return false;
                    },
					'refundBooking' => function ($model) {	
						if($model->booking_status == '2')
							return false;
						else
							return true;
                    },
                    'update' => function ($model) {
						
						$current_date = date('Y-m-d');
						
						
						if($model->booking_status == '2')
							return false;
						
						/* if(strtotime($current_date)<=strtotime($model->return_date))
                            return true;
                        else
                            return false; */
						
                        $current_date = date('Y-m-d');
						
						if($model->getPackageDetails(8))
							return true;
						else
							return false;	
                        //if(strtotime($model->visit_date)<strtotime($current_date))
						//if(strtotime($model->return_date)<strtotime($current_date))	
                        //    return false;
                       // else
                          //  return true;
                    },
                    'delete' => function ($model) {
						//if($model->booking_status == 1)
						if($model->booking_status == '2')
							return false;
						
						$current_date = date('Y-m-d');
                        if(strtotime($model->return_date)<strtotime($current_date))
                            return false;
                        else
                            return true;
                    },
					'refundBooking' =>function ($model) {						
							return false;					
						
                    },
                ],
                 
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
	$("body").addClass("bookings-verified");
}); 
JS;
$this->registerJs($script);

?>

