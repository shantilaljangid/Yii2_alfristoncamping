<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Newsletter $model */

$this->title = Yii::t('app', 'Update Newsletter: {name}', [
    'name' => $model->name,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Newsletters'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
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


