<?php

use common\models\GateVehicle;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var common\models\GateVehicle $model */

$this->title = $model->isNewRecord ? 'Add staff / emergency vehicle' : 'Edit vehicle ' . $model->plate;
?>
<h1><?= Html::encode($this->title) ?></h1>

<div class="row">
    <div class="col-md-6">
        <?php $form = ActiveForm::begin(); ?>

        <?= $form->field($model, 'plate')->textInput([
            'placeholder' => 'e.g. AB12 XYZ', 'maxlength' => 10, 'style' => 'text-transform:uppercase',
        ]) ?>

        <?= $form->field($model, 'name')->textInput(['placeholder' => 'e.g. John Smith (warden), Ambulance, Fire service']) ?>

        <?= $form->field($model, 'category')->dropDownList(GateVehicle::CATEGORIES) ?>

        <div class="row">
            <div class="col-6">
                <?= $form->field($model, 'valid_from')->input('date')
                    ->hint('Leave empty for no start date.') ?>
            </div>
            <div class="col-6">
                <?= $form->field($model, 'valid_to')->input('date')
                    ->hint('Leave empty for no end date.') ?>
            </div>
        </div>

        <?= $form->field($model, 'active')->checkbox() ?>

        <?= $form->field($model, 'notes')->textInput(['placeholder' => 'Optional']) ?>

        <div class="form-group">
            <?= Html::submitButton('Save', ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
