<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Newsletter $model */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Newsletters'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<!-- <div class="newsletter-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('app', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('app', 'Delete'), ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => Yii::t('app', 'Are you sure you want to delete this item?'),
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'email:email',
            'name',
            'status',
            'create_at',
        ],
    ]) ?>

</div> -->


<div class="inner-content block-booking-detail-view">
	<div class="title-main">
		<div class="container">
			 <div class="sub-section">
				 <h1><?= Html::encode($this->title) ?></h1>
				<div class="create-btn">
					 <?= Html::a(Yii::t('app', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
					<?= Html::a(Yii::t('app', 'Delete'), ['delete', 'id' => $model->id], [
						'class' => 'btn btn-danger',
						'data' => [
							'confirm' => Yii::t('app', 'Are you sure you want to delete this item?'),
							'method' => 'post',
						],
					]) ?>
				</div>
			 </div>	
		</div>
	</div>
    
    <div class="container-outer">
		<div class="container">
            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'id',
                    'email:email',
                    'name',
                    // 'status',
                    [
                        'attribute' => 'status',
                        'label' => 'Subscribed',
                        'value' => function ($model) {
                            return $model->status == 1 ? 'Yes' : 'No';
                        },
                    ],
                    
                    // [
                    //     'attribute' => 'mailchimp_status',
                    //     'value' => function ($model) {
                    //         return !empty($model->mailchimp_status)
                    //             ? $model->mailchimp_status
                    //             : '-';
                    //     },
                    // ],

                    // [
                    //     'attribute' => 'mailchimp_synced_at',
                    //     'value' => function ($model) {
                    //         return !empty($model->mailchimp_synced_at)
                    //             ? $model->mailchimp_synced_at
                    //             : '-';
                    //     },
                    // ],

                    // [
                    //     'attribute' => 'mailchimp_error',
                    //     'value' => function ($model) {
                    //         return !empty($model->mailchimp_error)
                    //             ? $model->mailchimp_error
                    //             : '-';
                    //     },
                    // ],


                    'create_at',
                ],
            ]) ?>
		</div>
	</div>	
</div>