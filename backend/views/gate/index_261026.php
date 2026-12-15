<?php

use common\models\GateCommandSearch;
use yii\grid\GridView;
use yii\helpers\Html;

$this->registerCssFile("@web/css/bookings-verified.css");
$this->registerCssFile("@web/css/block-booking-detail.css");

/** @var common\models\GateDevice[] $devices */
/** @var common\models\AnprEventSearch $searchModel */
/** @var yii\data\ActiveDataProvider $events */
/** @var common\models\GateCommandSearch $commandSearch */
/** @var yii\data\ActiveDataProvider $commands */
/** @var string $tab */
/** @var int $eventCount */
/** @var int $commandCount */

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
                    
                </div>

            </div>
        </div>
    </div>

    <!-- Flash Messages -->
    <div class="container-outer">
        <div class="container">
            <!-- Gate Devices -->
            <div class="row mb-4">

                <?php foreach ($devices as $d): ?>

                    <div class="col-md-4">
                        <div class="card p-3">

                            <?php if ($d->offline_alert_at): ?>
                                <div class="alert alert-success mb-3">
                                    <strong>
                                        <i class="bi bi-check-circle-fill"></i>
                                        Offline alert email sent successfully.
                                    </strong>
                                    <br>
                                    <small>
                                        Sent at:
                                        <?= Html::encode($d->offline_alert_at) ?>
                                    </small>
                                </div>
                            <?php endif; ?>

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

            <!-- Tabs: one table at a time (plain links, no JavaScript) -->
            <ul class="nav nav-tabs mb-3">
                <li class="nav-item">
                    <?= Html::a(
                        'Gate events <span class=\'badge bg-secondary badge-secondary\'>' . $eventCount . '</span>',
                        ['index', 'tab' => 'events'],
                        ['class' => 'nav-link' . ($tab === 'events' ? ' active' : '')]
                    ) ?>
                </li>
                <li class="nav-item">
                    <?= Html::a(
                        'Gate commands <span class=\'badge bg-secondary badge-secondary\'>' . $commandCount . '</span>',
                        ['index', 'tab' => 'commands'],
                        ['class' => 'nav-link' . ($tab === 'commands' ? ' active' : '')]
                    ) ?>
                </li>
            </ul>

            <?php if ($tab === "commands"): ?>

            <!-- <p class="mb-2">
                <small>
                    Every "Open entry gate", "Open exit gate" and "Emergency ON" click, and whether the barrier opened.
                    Pending for more than a minute = the gate PC was offline, so the command expired.
                </small>
            </p> -->

            <?= GridView::widget([
                'dataProvider' => $commands,
                'filterModel' => $commandSearch,
                'filterUrl' => ['index', 'tab' => 'commands'],
                // 'options' => ['class' => 'grid-view table-responsive'],
                'emptyText' => 'No gate commands yet.',
                'columns' => [

                    [
                        'attribute' => 'id',
                        'label' => 'ID',
                        'contentOptions' => ['class' => 'narrow-column'],
                        'headerOptions' => [
                            'class' => 'header-narrow',
                            'style' => 'text-align:center; white-space:normal; width:60px;'
                        ],
                    ],

                    [
                        'attribute' => 'created_at',
                        'label' => 'Sent at',
                        'contentOptions' => ['class' => 'narrow-column'],
                        'headerOptions' => [
                            'class' => 'header-narrow',
                            'style' => 'text-align:center; white-space:normal; width:150px;'
                        ],
                        'filter' => Html::input(
                            'date',
                            'GateCommandSearch[created_at]',
                            Yii::$app->request->get('GateCommandSearch')['created_at'] ?? '',
                            ['class' => 'form-control']
                        ),
                    ],

                    [
                        'attribute' => 'username',
                        'label' => 'By',
                        'value' => fn($c) => $c['username'] ?: '-',
                        'contentOptions' => ['class' => 'narrow-column'],
                        'headerOptions' => [
                            'class' => 'header-narrow',
                            'style' => 'text-align:center; white-space:normal; width:110px;'
                        ],
                    ],

                    [
                        'attribute' => 'gate',
                        'label' => 'Gate',
                        'format' => 'raw',
                        'filter' => Html::activeDropDownList(
                            $commandSearch,
                            'gate',
                            ['entry' => 'Entry', 'exit' => 'Exit'],
                            ['class' => 'form-control', 'prompt' => 'All']
                        ),
                        'value' => fn($c) => Html::tag(
                            'span',
                            $c['gate'] === 'exit' ? 'Exit' : 'Entry',
                            [
                                'class' => 'badge ' . ($c['gate'] === 'exit'
                                    ? 'bg-secondary badge-secondary'
                                    : 'bg-primary badge-primary'),
                            ]
                        ),
                        'contentOptions' => ['class' => 'narrow-column'],
                        'headerOptions' => [
                            'class' => 'header-narrow',
                            'style' => 'text-align:center; white-space:normal; width:80px;'
                        ],
                    ],

                    [
                        'attribute' => 'source',
                        'label' => 'From',
                        'filter' => Html::activeDropDownList(
                            $commandSearch,
                            'source',
                            GateCommandSearch::SOURCES,
                            ['class' => 'form-control', 'prompt' => 'All']
                        ),
                        'value' => fn($c) => GateCommandSearch::SOURCES[$c['source']] ?? $c['source'],
                        'contentOptions' => ['class' => 'narrow-column'],
                        'headerOptions' => [
                            'class' => 'header-narrow',
                            'style' => 'text-align:center; white-space:normal; width:140px;'
                        ],
                    ],

                    [
                        'attribute' => 'display_status',
                        'label' => 'Status',
                        'format' => 'raw',
                        'filter' => Html::activeDropDownList(
                            $commandSearch,
                            'display_status',
                            GateCommandSearch::STATUSES,
                            ['class' => 'form-control', 'prompt' => 'All']
                        ),
                        // pending = yellow, sent = blue, done = green, failed = red, expired = grey
                        'value' => function ($c) {
                            $classes = [
                                'pending' => 'bg-warning badge-warning text-dark',
                                'sent'    => 'bg-info badge-info text-dark',
                                'done'    => 'bg-success badge-success',
                                'failed'  => 'bg-danger badge-danger',
                                'expired' => 'bg-secondary badge-secondary',
                            ];
                            $s = $c['display_status'];
                            return Html::tag(
                                'span',
                                GateCommandSearch::STATUSES[$s] ?? $s,
                                ['class' => 'badge ' . ($classes[$s] ?? 'bg-secondary badge-secondary')]
                            );
                        },
                        'contentOptions' => ['class' => 'narrow-column'],
                        'headerOptions' => [
                            'class' => 'header-narrow',
                            'style' => 'text-align:center; white-space:normal; width:100px;'
                        ],
                    ],

                    [
                        'attribute' => 'result',
                        'label' => 'Result',
                        'value' => fn($c) => $c['result'] ?: '-',
                        'contentOptions' => ['class' => 'narrow-column'],
                        'headerOptions' => [
                            'class' => 'header-narrow',
                            'style' => 'text-align:center; white-space:normal;'
                        ],
                    ],

                ],
            ]); ?>

            <?php else: ?>

            <?= GridView::widget([
                'dataProvider' => $events,
                'filterModel' => $searchModel,
                'filterUrl' => ['index', 'tab' => 'events'],
                // scroll sideways on small screens instead of cutting off the last columns
                // 'options' => ['class' => 'grid-view table-responsive'],

                'columns' => [

                    [
                        'attribute' => 'id',
                        'contentOptions' => ['class' => 'narrow-column'],
                        'headerOptions' => [
                            'class' => 'header-narrow',
                            'style' => 'text-align:center; white-space:normal; width:60px;'
                        ],
                    ],

                    [
                        'attribute' => 'read_at',
                        'contentOptions' => ['class' => 'narrow-column'],
                        'headerOptions' => [
                            'class' => 'header-narrow',
                            'style' => 'text-align:center; white-space:normal; width:150px;'
                        ],
                        'filter' => Html::input(
                            'date',
                            'AnprEventSearch[read_at]',
                            Yii::$app->request->get('AnprEventSearch')['read_at'] ?? '',
                            ['class' => 'form-control']
                        ),
                    ],

                    [
                        'attribute' => 'direction',
                        'label' => 'Gate',
                        'format' => 'raw',
                        'filter' => Html::activeDropDownList(
                            $searchModel,
                            'direction',
                            ['entry' => 'Entry', 'exit' => 'Exit'],
                            ['class' => 'form-control', 'prompt' => 'All']
                        ),
                        'contentOptions' => ['class' => 'narrow-column'],
                        'headerOptions' => [
                            'class' => 'header-narrow',
                            'style' => 'text-align:center; white-space:normal; width:80px;'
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
                            'style' => 'text-align:center; white-space:normal; width:110px;'
                        ],
                    ],

                    [
                        'attribute' => 'decision',
                        'format' => 'raw',
                        'filter' => Html::activeDropDownList(
                            $searchModel,
                            'decision',
                            ['opened' => 'Opened', 'denied' => 'Denied', 'manual' => 'Manual'],
                            ['class' => 'form-control', 'prompt' => 'All']
                        ),
                        'contentOptions' => ['class' => 'narrow-column'],
                        'headerOptions' => [
                            'class' => 'header-narrow',
                            'style' => 'text-align:center; white-space:normal; width:95px;'
                        ],
                        // opened = green, denied = red, manual (admin action) = orange
                        'value' => fn($e) => Html::tag(
                            'span',
                            $e->decision,
                            [
                                'class' =>
                                    'badge ' .
                                    (
                                        [
                                            'opened' => 'bg-success badge-success',
                                            'denied' => 'bg-danger badge-danger',
                                            'manual' => 'bg-warning badge-warning text-dark',
                                        ][$e->decision] ?? 'bg-secondary badge-secondary'
                                    ),
                            ]
                        ),
                    ],

                    [
                        'attribute' => 'booking_id',
                        'contentOptions' => ['class' => 'narrow-column'],
                        'headerOptions' => [
                            'class' => 'header-narrow',
                            'style' => 'text-align:center; white-space:normal; width:90px;'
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
                            'style' => 'text-align:center; white-space:normal; width:90px;'
                        ],
                    ],

                    [
                        'attribute' => 'camera',
                        'contentOptions' => ['class' => 'narrow-column'],
                        'headerOptions' => [
                            'class' => 'header-narrow',
                            'style' => 'text-align:center; white-space:normal; width:110px;'
                        ],
                    ],

                    [
                        'label' => 'Image',
                        'format' => 'raw',
                        'filter' => false,
                        'contentOptions' => ['class' => 'narrow-column actions-btns', 'style' => 'text-align:center;'],
                        'headerOptions' => [
                            'class' => 'header-narrow',
                            'style' => 'text-align:center; white-space:normal; width:70px;'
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
                            : '-',
                    ],

                ],
            ]); ?>

            <?php endif; ?>

        </div>
    </div>

</div>