<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Users $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Users'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="inner-content users-view">

	<div class="title-main">
		<div class="container">
			 <div class="sub-section">
				 <h1>View Booking Prices Detail #<?= Html::encode($this->title) ?></h1>
				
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
					'username',
					// 'password',
					'email:email',
					// 'activkey',
					[
						'attribute' => 'created_at',
						'value' => function($model){
							return date('Y-m-d H:i:s', $model->created_at);
						}
					],
					'lastvisit_at',
					'last_login_ip',
					// 'superuser',
					// 'status',

					[
						'attribute' => 'superuser',
						'value' => function($model) {
							return $model->role == 1 ? 'Yes' : 'No';
						},
					],

					[
						'attribute' => 'status',
						'value' => function($model) {
							return $model->status == 10 ? 'Yes' : 'No';
						},
					],
					
				],
			]) ?>
		</div>
	</div>	
</div>
