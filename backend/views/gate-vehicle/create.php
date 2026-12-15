<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\GateVehicle $model */

$this->title = Yii::t('app', 'Add Staff / Emergency Vehicle');

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Staff & Emergency Vehicles'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="form-layout">
    <div class="container">
        <div class="create-form-block">
            <div class="blue-title">
                <h1><?= Html::encode($this->title) ?></h1>
            </div>

            <?= $this->render('_form', ['model' => $model]) ?>
        </div>
    </div>
</div>