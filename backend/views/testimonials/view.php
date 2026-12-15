<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\BlockBookingDetail $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'View Testimonials'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="inner-content block-booking-detail-view">

	<div class="title-main">
		<div class="container">
			 <div class="sub-section">
				  <h1>View Testimonial Detail #<?= Html::encode($this->title) ?></h1>
				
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
					'first_name',            
					'last_name',            
					'email',            
					'review_title',            
					'review_body',            
					'review_star',            
					'created',            
					[
						'attribute' => 'featured',
						'value' => $model->featured == 1 ? 'Yes' : 'No',
					], 
					[
						'attribute' => 'status',
						'value' => $model->status == 1 ? 'Approved' : 'Pending',
					],          
				],
			]) ?>
		</div>
	</div>
</div>
