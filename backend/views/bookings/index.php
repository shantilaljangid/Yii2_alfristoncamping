<?php

use common\models\Bookings;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var common\models\BookingsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Bookings');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="bookings-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('app', 'Create Bookings'), ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            //'booking_price_id',
            'visit_date',
            'return_date',
            'number_of_adults',
            //'number_of_under_15',
            //'number_of_under_5',
            //'no_of_dogs',
            //'booking_person_first_name',
            //'booking_person_last_name',
            //'booking_person_email:email',
            //'payment_status',
            //'booking_status',
            //'additional_notes',
            //'phone',
            //'is_doef',
            //'is_adult',
            //'is_seen',
            //'date_requested',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Bookings $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
