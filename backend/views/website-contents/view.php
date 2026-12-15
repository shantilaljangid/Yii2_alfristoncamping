<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\BlockBookingDetail $model */

$this->title = $model->page_name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'View Website Contents'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="inner-content">
	<div class="title-main">
		<div class="container">
			 <div class="sub-section">
				 <h1>View Website Contents Detail #<?= Html::encode($model->page_name) ?></h1>
				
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
			   'page_name', 
						  
				[                      // the owner name of the model
					'label' => 'Page Title',
					'format' => 'raw',
					'value' => $model->page_title,
				],
				[                      // the owner name of the model
					'label' => 'Content',
					'format' => 'raw',
					'value' => $model->text,
				], 
			   'date_created'
			],
		]) ?>
		</div>
	</div>	
</div>
