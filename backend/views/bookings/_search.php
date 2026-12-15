<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\BookingsSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="bookings-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?php //$form->field($model, 'booking_price_id') ?>

    <?= $form->field($model, 'visit_date') ?>

    <?= $form->field($model, 'return_date') ?>

    <?= $form->field($model, 'number_of_adults') ?>

    <?php // echo $form->field($model, 'number_of_under_15') ?>

    <?php // echo $form->field($model, 'number_of_under_5') ?>

    <?php // echo $form->field($model, 'no_of_dogs') ?>

    <?php // echo $form->field($model, 'booking_person_first_name') ?>

    <?php // echo $form->field($model, 'booking_person_last_name') ?>

    <?php // echo $form->field($model, 'booking_person_email') ?>

    <?php // echo $form->field($model, 'payment_status') ?>

    <?php // echo $form->field($model, 'booking_status') ?>

    <?php // echo $form->field($model, 'additional_notes') ?>

    <?php // echo $form->field($model, 'phone') ?>

    <?php // echo $form->field($model, 'is_d_of_e') ?>

    <?php // echo $form->field($model, 'is_adult') ?>

    <?php // echo $form->field($model, 'is_seen') ?>

    <?php // echo $form->field($model, 'date_requested') ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Search'), ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton(Yii::t('app', 'Reset'), ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
