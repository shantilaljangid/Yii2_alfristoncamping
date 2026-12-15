<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\BlockBookingDetail $model */

$this->title = Yii::t('app', 'Alfriston Campsite East Sussex Eastbourne Create Block Booking');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Block Booking '), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
exit();
?>
<div class="block-booking-detail-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
