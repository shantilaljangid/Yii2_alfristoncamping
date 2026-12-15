<?php

use yii\grid\GridView;
use yii\helpers\Html;

$this->registerCssFile("@web/css/bookings-verified.css");
$this->registerCssFile("@web/css/block-booking-detail.css");

/** @var common\models\GateDevice[] $devices */
/** @var yii\data\ActiveDataProvider $events */

$this->title = 'Gate / ANPR Events';
$hasExit = !empty(Yii::$app->params['gateExitEnabled']);

$this->params['breadcrumbs'][] = $this->title;
?>

<div class="inner-content block-booking-detail-index">

    <!-- Page Header -->
    <div class="title-main">
        <div class="container">
            <div class="sub-section">

                <h1><?= Html::encode($this->title) ?></h1>

                <div class="create-btn">
                    <?= Html::a(
                        'Staff &amp; emergency vehicles',
                        ['/gate-vehicle/index'],
                        ['class' => 'btn btn-success align-button custom-btn']
                    ) ?>

                    <?= Html::a(
                        'Gate settings',
                        ['/gate-settings/index'],
                        ['class' => 'btn btn-success align-button custom-btn']
                    ) ?>
                </div>

            </div>
        </div>
    </div>

    <!-- Flash Messages -->
    <div class="container-outer">
        <div class="container">

            <?php foreach (Yii::$app->session->getAllFlashes() as $type => $msg): ?>
                <div class="alert alert-<?= Html::encode($type) ?>">
                    <?= Html::encode($msg) ?>
                </div>
            <?php endforeach; ?>

            <!-- Gate Devices -->
            <div class="row mb-4">

                <?php foreach ($devices as $d): ?>

                    <div class="col-md-4">
                        <div class="card p-3">

                            <h4><?= Html::encode($d->name) ?></h4>

                            <p>
                                Status:

                                <?= $d->isOnline()
                                    ? '<span class="badge bg-success badge-success">Online</span>'
                                    : '<span class="badge bg-danger badge-danger">Offline</span>'
                                ?>

                                <br>

                                <small>
                                    Last seen:
                                    <?= Html::encode($d->last_seen_at ?: 'never') ?>
                                </small>
                            </p>

                            <!-- Gate Open Buttons -->
                            <div>

                                <?= Html::beginForm(
                                    ['open', 'id' => $d->id, 'gate' => 'entry'],
                                    'post',
                                    ['style' => 'display:inline-block']
                                ) ?>

                                    <?= Html::submitButton('Open entry gate', [
                                        'class' => 'btn btn-primary',
                                        'data-confirm' => 'Open the ENTRY barrier now?',
                                    ]) ?>

                                <?= Html::endForm() ?>


                                <?php if ($hasExit): ?>

                                    <?= Html::beginForm(
                                        ['open', 'id' => $d->id, 'gate' => 'exit'],
                                        'post',
                                        ['style' => 'display:inline-block']
                                    ) ?>

                                        <?= Html::submitButton('Open exit gate', [
                                            'class' => 'btn btn-secondary',
                                            'data-confirm' => 'Open the EXIT barrier now?',
                                        ]) ?>

                                    <?= Html::endForm() ?>

                                <?php endif; ?>

                            </div>

                            <hr>

                            <!-- Emergency Mode -->
                            <?php if ($d->emergency_mode): ?>

                                <div class="alert alert-danger mb-2">

                                    <strong>EMERGENCY MODE ON</strong>
                                    - both gates open for every car.

                                    <br>

                                    <small>
                                        Since
                                        <?= Html::encode($d->emergency_set_at) ?>
                                    </small>

                                </div>

                                <?= Html::beginForm(
                                    ['emergency', 'id' => $d->id, 'on' => 0],
                                    'post'
                                ) ?>

                                    <?= Html::submitButton(
                                        'Switch emergency mode OFF',
                                        [
                                            'class' => 'btn btn-success',
                                            'data-confirm' => 'Return the gates to normal?',
                                        ]
                                    ) ?>

                                <?= Html::endForm() ?>

                            <?php else: ?>

                                <?= Html::beginForm(
                                    ['emergency', 'id' => $d->id, 'on' => 1],
                                    'post'
                                ) ?>

                                    <?= Html::submitButton(
                                        'EMERGENCY: open gates for all',
                                        [
                                            'class' => 'btn btn-danger',
                                            'data-confirm' =>
                                                'Open both barriers now and let EVERY car in and out until you switch this off?',
                                        ]
                                    ) ?>

                                <?= Html::endForm() ?>

                            <?php endif; ?>

                        </div>
                    </div>

                <?php endforeach; ?>

            </div>

            <?= GridView::widget([
                'dataProvider' => $events,

                'columns' => [

                    [
                        'attribute' => 'read_at',
                        'contentOptions' => ['class' => 'narrow-column'],
                        'headerOptions' => [
                            'class' => 'header-narrow',
                            'style' => 'text-align:center; white-space:normal;'
                        ],
                    ],

                    [
                        'attribute' => 'direction',
                        'label' => 'Gate',
                        'format' => 'raw',
                        'contentOptions' => ['class' => 'narrow-column'],
                        'headerOptions' => [
                            'class' => 'header-narrow',
                            'style' => 'text-align:center; white-space:normal;'
                        ],
                        'value' => fn($e) => Html::tag(
                            'span',
                            $e->direction === 'exit' ? 'Exit' : 'Entry',
                            [
                                'class' =>
                                    'badge ' .
                                    (
                                        $e->direction === 'exit'
                                            ? 'bg-secondary badge-secondary'
                                            : 'bg-primary badge-primary'
                                    ),
                            ]
                        ),
                    ],

                    [
                        'attribute' => 'plate_read',
                        'contentOptions' => ['class' => 'narrow-column'],
                        'headerOptions' => [
                            'class' => 'header-narrow',
                            'style' => 'text-align:center; white-space:normal;'
                        ],
                    ],

                    [
                        'attribute' => 'decision',
                        'format' => 'raw',
                        'contentOptions' => ['class' => 'narrow-column'],
                        'headerOptions' => [
                            'class' => 'header-narrow',
                            'style' => 'text-align:center; white-space:normal;'
                        ],
                        'value' => fn($e) => Html::tag(
                            'span',
                            $e->decision,
                            [
                                'class' =>
                                    'badge ' .
                                    (
                                        $e->decision === 'denied'
                                            ? 'bg-danger badge-danger'
                                            : 'bg-success badge-success'
                                    ),
                            ]
                        ),
                    ],

                    [
                        'attribute' => 'booking_id',
                        'contentOptions' => ['class' => 'narrow-column'],
                        'headerOptions' => [
                            'class' => 'header-narrow',
                            'style' => 'text-align:center; white-space:normal;'
                        ],
                    ],

                    [
                        'attribute' => 'reason',
                        'contentOptions' => ['class' => 'narrow-column'],
                        'headerOptions' => [
                            'class' => 'header-narrow',
                            'style' => 'text-align:center; white-space:normal;'
                        ],
                    ],

                    [
                        'attribute' => 'confidence',
                        'contentOptions' => ['class' => 'narrow-column'],
                        'headerOptions' => [
                            'class' => 'header-narrow',
                            'style' => 'text-align:center; white-space:normal;'
                        ],
                    ],

                    [
                        'attribute' => 'camera',
                        'contentOptions' => ['class' => 'narrow-column'],
                        'headerOptions' => [
                            'class' => 'header-narrow',
                            'style' => 'text-align:center; white-space:normal;'
                        ],
                    ],

                    [
                        'label' => 'Image',
                        'format' => 'raw',
                        'contentOptions' => ['class' => 'narrow-column'],
                        'headerOptions' => [
                            'class' => 'header-narrow',
                            'style' => 'text-align:center; white-space:normal;'
                        ],
                        'value' => fn($e) => $e->image_path
                            ? Html::a(
                                'View',
                                ['image', 'id' => $e->id],
                                [
                                    'target' => '_blank',
                                    'class' => 'view-icon',
                                    'title' => 'View Image',
                                ]
                            )
                            : '',
                    ],

                ],
            ]); ?>

        </div>
    </div>

</div>