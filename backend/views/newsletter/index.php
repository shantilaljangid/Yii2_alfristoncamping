<?php

use common\models\Newsletter;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

$this->registerCssFile("@web/css/bookings-verified.css");
$this->registerCssFile("@web/css/customer-login-users.css");

/** @var yii\web\View $this */
/** @var common\models\NewsletterSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Newsletters');

$this->params['breadcrumbs'][] = $this->title;
?>

<div class="inner-content newsletter-index">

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
					 <?= Html::a(Yii::t('app', 'Create Email'), ['create'], ['class' => 'btn btn-success align-button custom-btn']) ?>
					 <?= Html::a(
						'<i class="fa fa-download" style="margin-right: 5px;"></i> Export TXT',
						['export-txt'],
						[
							'class' => 'btn btn-success',
							'data' => [
								'confirm' => 'Are you sure you want to export subscribed newsletters?',
							],
						]
					) ?>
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
                'attribute' => 'email',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
            ],
            [
                'attribute' => 'name',
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
            ],
            // [
            //     'attribute' => 'status',
            //     'label' => Yii::t('app', 'Subscribed'),
            //     'encodeLabel' => false,
            //     'contentOptions' => ['class' => 'narrow-column'],
            //     'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
            //     'value' => function($model) {
            //         return $model->status ? 'Yes' : 'No';
            //     },
            // ],
			[
				'attribute' => 'status',
				'label' => Yii::t('app', 'Subscribed'),
				'encodeLabel' => false,

				'filter' => Html::activeDropDownList(
					$searchModel,
					'status',
					[
						'1' => 'Yes',
						'0' => 'No',
					],
					[
						'class' => 'form-control',
						'prompt' => 'All',
					]
				),

				'value' => function ($model) {
					return $model->status == 1 ? 'Yes' : 'No';
				},

				'contentOptions' => ['class' => 'narrow-column'],
				'headerOptions' => [
					'class' => 'header-narrow',
					'style' => 'text-align:center; white-space: normal;'
				],
			],

			// [
			// 	'attribute' => 'mailchimp_status',
			// 	'filter' => Html::activeDropDownList(
			// 		$searchModel,
			// 		'mailchimp_status',
			// 		[
			// 			'synced' => 'Synced',
			// 			'error' => 'Error',
			// 		],
			// 		[
			// 			'class' => 'form-control',
			// 			'prompt' => 'All',
			// 		]
			// 	),

			// 	'contentOptions' => [
			// 		'class' => 'narrow-column'
			// 	],

			// 	'headerOptions' => [
			// 		'class' => 'header-narrow',
			// 		'style' => 'text-align:center; white-space: normal;'
			// 	],
			// ],
			// [
			// 	'attribute' => 'mailchimp_error',
			// 	'filter' => false,

			// 	'value' => function ($model) {
			// 		return !empty($model->mailchimp_error)
			// 			? $model->mailchimp_error
			// 			: '-';
			// 	},

			// 	'contentOptions' => [
			// 		'class' => 'narrow-column',
			// 		'style' => 'max-width:250px; white-space:normal; word-break:break-word;'
			// 	],

			// 	'headerOptions' => [
			// 		'class' => 'header-narrow',
			// 		'style' => 'text-align:center; white-space:normal;'
			// 	],
			// ],
			
            [
                'attribute' => 'create_at',
                'label' => Yii::t('app', 'Created'),
                'encodeLabel' => false,
                'contentOptions' => ['class' => 'narrow-column'],
                'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
            ],
            [
                'class' => 'yii\grid\ActionColumn',
                'contentOptions' => ['class' => 'actions-btns'],
				'header' => 'Actions',
				'headerOptions' => ['class' => 'header-narrow action', 'style' => 'text-align:center; white-space: normal;'],
                'template' => "{update}&nbsp;{delete}&nbsp;{sendNewsletterMail}",
				
				'buttons' => [					
	 
					'update' => function ($url, $model) {                
						return Html::a('Update', $url, ['target' => '','class'=>'update-icon','title'=>'Update']);
					},
					'delete' => function ($url, $model) {

						return Html::a('Delete', $url, [
						   'target' => '','class'=>'delete-icon','title'=>'Delete',
							'data' => [
								'confirm' => 'Are you sure you want to delete this block?',
							],
						]);
					},    
					'sendNewsletterMail' => function ($url, $model) {
						
						return Html::a('Send Email', $url, [
						   'target' => '','class'=>'sendCnfmrationMail-icon','title'=>'Send Newsletter',
						   'data' => [
								'confirm' => 'Are you sure you want to send Newsletter Email?',
							],
						]);
						
						
					},		
                ],				
                'urlCreator' => function ($action, $model, $key, $index) {
						
					if ($action === 'update') {
						$url =Url::to(['newsletter/update', 'id' => $model->id]);
						return $url;
					}
					if ($action === 'delete') {
						$url =Url::to(['newsletter/delete', 'id' => $model->id]);
						return $url;
					}
					if ($action === 'sendNewsletterMail') {
						$url =Url::to(['newsletter/send-newsletter-email', 'id' => $model->id]);
						return $url;
					}
					
                },                 
            ],
        ],
    ]); ?>
		</div>
	</div>	

</div>

<style>
	.newsletter-index .grid-view th {
    white-space: normal !important;
    vertical-align: middle;
}

.newsletter-index .grid-view th:nth-child(4) {
    min-width: 90px;
}

.newsletter-index .grid-view th:nth-child(5) {
    min-width: 120px;
}
</style>