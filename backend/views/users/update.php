<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Users $model */

$this->title = Yii::t('app', 'Update Users: {name}', [
    'name' => $model->id,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Users'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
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
