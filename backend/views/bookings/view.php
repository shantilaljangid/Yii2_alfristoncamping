<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Bookings $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Bookings'), 'url' => ['bookings/bookings-verified']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="inner-content bookings-view">

    <div class="title-main">
		<div class="container">
			 <div class="sub-section">
				 <h1>View Booking Detail # <?= Html::encode($this->title) ?></h1>
				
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
            'booking_price_id',
            'visit_date',
            'return_date',
            'number_of_adults',
            'number_of_under_15',
            'number_of_under_5',
            'no_of_dogs',
            'booking_person_first_name',
            'booking_person_last_name',
            'booking_person_email:email',
            'payment_status',
			[
                'attribute' => 'payment_status',
				'label' => 'PayPal Payment History',
				'format' => 'raw',
                'value' => function ($model) {
                    return $model->getPaymenthistory($model->id) ;  // transform 1/0 to Verified/Not Verified
                },
            ],
            [
                'attribute' => 'booking_status',
                'value' => function ($model) {
                    return $model->booking_status ? 'Verified' : 'Not Verified';  // transform 1/0 to Verified/Not Verified
                },
            ],
            'additional_notes',
            'phone',
            'car_reg1',
            'car_reg2',
            
            [
                'attribute' => 'anpr_meeting_status',
                'value' => function ($model) {
                    return (int)$model->anpr_meeting_status === 1 ? 'Met' : 'Not Met';
                },
            ],
        
            [
                'attribute' => 'is_adult',
                'value' => function ($model) {
                    return $model->is_adult ? 'Yes' : 'No';  // transform 1/0 to Yes/No
                },
            ],
            'fire_pits',
            'logs',
            [
                'attribute' => 'is_seen',
                'value' => function ($model) {
                    return $model->is_d_of_e ? 'Yes' : 'No';  // transform 1/0 to Yes/No
                },
            ],
            'date_requested',
        ],
    ]) ?>

    <?= $this->render('_gate_history', ['model' => $model]) ?>
		</div>
	</div>	
</div>
<style>
.bptmts  {
border: 2px solid aliceblue; 
}
.bptmts td {
  color: #fff !important;
  background: #085b01;
  border: 1px solid aliceblue;

}

</style>