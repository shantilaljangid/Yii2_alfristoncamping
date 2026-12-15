<?php
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\GlampingListingPage $model */

$this->title = Yii::t('app', 'Update Glamping Listing Page');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Glamping Listing Page'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="form-layout newsletter-update">
	<div class="container">

		<div class="create-form-block">
		<div class="blue-title">
			 <h1><?= Html::encode($this->title) ?></h1>
		 </div>

					<?= $this->render('_form', [
				'model' => $model,
			]) ?>
		</div>
	</div>

</div>
