<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\ContactUs $model */

$this->title = Yii::t('app', 'Update Contact Us: {name}', [
    'name' => $model->name,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Contact Us'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>

<div class="form-layout contact-us-update">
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
