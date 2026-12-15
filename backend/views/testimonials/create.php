<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Bookings $model */

$this->title = Yii::t('app', 'Create Booking Price');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Booking Price'), 'url' => ['booking-prices']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="bookings-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>

