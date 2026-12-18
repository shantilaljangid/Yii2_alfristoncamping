<?php

use common\models\GateVehicle;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var common\models\GateVehicleSearch $searchModel */
/** @var array $counts */

$this->registerCssFile('@web/css/bookings-verified.css');
$this->registerCssFile('@web/css/block-booking-detail.css');

$this->title = 'Staff & Emergency Vehicles';
$this->params['breadcrumbs'][] = $this->title;

$date = fn($d, $empty) => $d ? date('d M Y', strtotime($d)) : $empty;
$header = ['class' => 'header-narrow', 'style' => 'text-align:center;'];
$cell = ['class' => 'narrow-column'];

// Confirm popup and result notices (this page's own copy)
$this->render('_confirm_popup');
?>

<div class="inner-content block-booking-detail-index">
    <div class="title-main">
        <div class="container">
            <div class="sub-section">
                <h1><?= Html::encode($this->title) ?></h1>
                <div class="create-btn">
                    <?= Html::a('Add vehicle', ['create'], ['class' => 'btn btn-success align-button custom-btn']) ?>
                </div>
            </div>
        </div>
    </div>

    <div class="container-outer">
        <div class="container">
            <?= $this->render('//gate/_emergency_banner') ?>
            <?= $this->render('//gate/_test_mode_banner') ?>
            <p class="gv-intro">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="16" x2="12" y2="12"></line>
                    <line x1="12" y1="8" x2="12.01" y2="8"></line>
                </svg>
                <span>Active vehicles open the entry and exit gates without a booking, within their valid dates. Changes reach the gates within about a minute.</span>
            </p>

            <div class="gv-tiles">
                <?= Html::a(
                    '<strong>' . (int) GateVehicle::find()->count() . '</strong>All',
                    ['index'],
                    [
                        'class' => 'gv-tile gv-all' . ($searchModel->status ? '' : ' selected'),
                        'title' => 'Shows all vehicles.',
                    ]
                ) ?>

                <?php
                // statuses, plus the two extra tiles (Expires today after Expiring soon, Always valid at the end)
                $tileLabels = GateVehicle::STATUSES + GateVehicle::EXTRA_FILTERS;
                $tileHelp   = GateVehicle::STATUS_HELP + GateVehicle::EXTRA_FILTER_HELP;
                $tileOrder  = ['active', 'expiring', 'today', 'scheduled', 'expired', 'off', 'nodates'];
                ?>
                <?php foreach ($tileOrder as $key): ?>
                    <?php $selected = $searchModel->status === $key; ?>
                    <?= Html::a(
                        '<strong>' . (int)($counts[$key] ?? 0) . '</strong>' . Html::encode($tileLabels[$key]),
                        $selected ? ['index'] : ['index', 'GateVehicleSearch' => ['status' => $key]],
                        [
                            'class' => "gv-tile gv-$key" . ($selected ? ' selected' : '')
                                . (($key === 'today' && (int)($counts[$key] ?? 0) > 0) ? ' gv-alert' : ''),
                            'title' => $tileHelp[$key],
                        ]
                    ) ?>
                <?php endforeach; ?>
            </div>

            <div class="table-responsive">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'emptyText' => 'No vehicles found. Add a vehicle or clear the filters.',
                'columns' => [
                    [
                        'attribute' => 'plate',
                        'format' => 'raw',
                        'headerOptions' => $header,
                        'contentOptions' => $cell,
                        'value' => fn(GateVehicle $m) => Html::tag('span', Html::encode($m->plate), ['class' => 'gv-plate']),
                    ],
                    ['attribute' => 'name', 'headerOptions' => $header, 'contentOptions' => $cell],
                    [
                        'attribute' => 'category',
                        'filter' => GateVehicle::CATEGORIES,
                        'filterInputOptions' => ['class' => 'form-control', 'prompt' => 'All'],
                        'headerOptions' => $header,
                        'contentOptions' => $cell,
                        'value' => fn(GateVehicle $m) => $m->getCategoryLabel(),
                    ],
                    [
                        'label' => 'Valid',
                        'format' => 'raw',
                        'headerOptions' => $header,
                        'contentOptions' => $cell,
                        'value' => function (GateVehicle $m) use ($date) {
                            $from = $date($m->valid_from, null);
                            $to = $date($m->valid_to, null);

                            if ($from && $to) {
                                $text = "$from to $to";
                            } elseif ($from) {
                                $text = "From $from";
                            } elseif ($to) {
                                $text = "Until $to";
                            } else {
                                return Html::tag('span', 'Always valid', ['class' => 'gv-always']);
                            }

                            if ($m->getStatusKey() === 'expiring') {
                                $days = (new \DateTime('today'))->diff(new \DateTime($m->valid_to))->days;
                                $left = $days === 0 ? 'Expires today' : $days . ($days === 1 ? ' day left' : ' days left');
                                $text .= Html::tag('small', $left, ['class' => 'gv-days-left']);
                            }

                            return $text;
                        },
                    ],

                    [
                        'attribute' => 'status',
                        'label' => 'Status',
                        'format' => 'raw',
                        'filter' => GateVehicle::STATUSES,
                        'filterInputOptions' => ['class' => 'form-control', 'prompt' => 'All'],
                        'headerOptions' => $header,
                        'contentOptions' => $cell,
                        'value' => function (GateVehicle $m) {
                            $key = $m->getStatusKey();
                            return Html::tag('span', GateVehicle::STATUSES[$key], [
                                'class' => "gv-badge gv-$key",
                                'title' => GateVehicle::STATUS_HELP[$key],
                            ]);
                        },
                    ],
                    ['attribute' => 'notes', 'headerOptions' => $header, 'contentOptions' => $cell],
                    [
                        'label' => 'Actions',
                        'format' => 'raw',
                        'headerOptions' => $header,
                        'contentOptions' => ['class' => 'actions-btns'],
                        'value' => function (GateVehicle $m) {
                            $on = (bool) $m->active;
                            $action = $on ? 'Switch off' : 'Switch on';
                            $who = "{$m->plate} ({$m->name})";

                            $toggle = [
                                'class' => 'switch-icon ' . ($on ? 'switch-on' : 'switch-off'),
                                'title' => $action,
                                'aria-label' => $action,
                                'data-gate-confirm' => '1',
                                'data-post-url' => Url::to(['toggle', 'id' => $m->id]),
                                'data-tone' => $on ? 'secondary' : 'success',
                                'data-title' => "$action Vehicle",
                                'data-message' => 'Are you sure you want to ' . strtolower($action) . " $who?",
                                'data-points' => $on
                                    ? 'This vehicle will no longer open the gates without a booking.|The change reaches the gates within about a minute.|The record is kept and can be switched on again.'
                                    : 'The vehicle can open the gates within its valid dates.|The change reaches the gates within about a minute.',
                                'data-ok' => $action,
                            ];
                            if ($on && $m->category === 'emergency') {
                                $toggle['data-warning'] = 'This is an emergency services vehicle. Switching it off may delay access to the site.';
                            }
                            if (!$on && $m->valid_to && $m->valid_to < date('Y-m-d')) {
                                $toggle['data-warning'] = 'The end date has passed. Update it, or this vehicle will show as Expired.';
                            }

                            return Html::a('Edit', ['update', 'id' => $m->id], ['class' => 'update-icon', 'title' => 'Edit'])
                                . ' ' . Html::a('<span class="switch-knob"></span>', '#', $toggle)
                                . ' ' . Html::a('Delete', '#', [
                                    'class' => 'delete-icon',
                                    'title' => 'Delete',
                                    'data-gate-confirm' => '1',
                                    'data-post-url' => Url::to(['delete', 'id' => $m->id]),
                                    'data-tone' => 'danger',
                                    'data-title' => 'Delete Vehicle',
                                    'data-message' => "Remove $who from the gate list?",
                                    'data-points' => 'The record is permanently deleted.|To stop access temporarily, switch it off instead.',
                                    'data-ok' => 'Delete Vehicle',
                                ]);
                        },
                    ],
                ],
            ]) ?>
            </div>
        </div>
    </div>
</div>

<style>
    .gv-tiles { display: flex; flex-wrap: wrap; gap: 12px; margin-bottom: 16px; }
    .gv-tile { flex: 1 1 130px; padding: 10px 14px; border-radius: 6px; border: 2px solid transparent; }
    .gv-tile, .gv-tile:hover, .gv-tile:focus { text-decoration: none !important; }
    .gv-badge { cursor: help; }
    .gv-tile strong { display: block; font-size: 24px; }
    /* .gv-tile.selected { border-color: currentColor; } */
    
    .gv-badge { display: inline-block; padding: 3px 10px; border-radius: 12px; font-weight: 600; white-space: nowrap; }
    .gv-active    { background: #d1e7dd; color: #0a3622; }
    .gv-expiring  { background: #fff3cd; color: #664d03; }
    .gv-scheduled { background: #cfe2ff; color: #052c65; }
    .gv-expired   { background: #f8d7da; color: #58151c; }
    .gv-off       { background: #e2e3e5; color: #2b2f32; }
    .gv-today     { background: #ffe5d0; color: #7a3b00; }
    .gv-nodates   { background: #d2f4ea; color: #06483a; }
    .gv-plate { display: inline-block; padding: 2px 8px; border: 1px solid #000; border-radius: 4px;
        background: #ffd700; color: #000; font-weight: 700; letter-spacing: 1px; }

    .actions-btns a.switch-icon {
        display: inline-block !important; position: relative !important;
        width: 46px !important; min-width: 46px !important; height: 24px !important;
        padding: 0 !important; margin: 0 4px !important; border: 0 !important;
        border-radius: 12px !important; background-image: none !important; vertical-align: middle;
    }
    .actions-btns a.switch-icon::before,
    .actions-btns a.switch-icon::after { content: none !important; }
    .actions-btns a.switch-icon .switch-knob {
        position: absolute; top: 3px; left: 3px; width: 18px; height: 18px; border-radius: 50%; background: #fff;
    }
    .actions-btns a.switch-on { background-color: #198754 !important; }
    .actions-btns a.switch-on .switch-knob { left: 25px; }
    .actions-btns a.switch-off { background-color: #adb5bd !important; }
    /* .gv-all { background: #e2d9f3; color: #2c0b57; } */
    /* .gv-all, .gv-all:hover, .gv-all:focus { background: #d2f4ea; color: #06483a; } */

    .gv-all, .gv-all:hover, .gv-all:focus { background: #dde7ec; color: #2f4752; }

    .gv-all.selected { border-color: #1f353f; }

    .gv-tiles a.gv-tile { border: 1px solid transparent !important; outline: none; }
    .gv-tiles a.gv-tile.selected { border-color: #198754 !important; }
    .gv-tiles a.gv-tile:focus-visible { outline: 2px solid #4a6f82; }

    /* "Expires today" with a count above 0: red blinking border (hover and selected rules below/above still win) */
    .gv-tiles a.gv-tile.gv-alert:not(.selected) { border-color: #dc3545 !important; animation: gv-blink 1s ease-in-out infinite; }
    @keyframes gv-blink {
        0%, 100% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0); }
        50%      { box-shadow: 0 0 0 4px rgba(220, 53, 69, .65); }
    }
    @media (prefers-reduced-motion: reduce) {
        .gv-tiles a.gv-tile.gv-alert:not(.selected) { animation: none; box-shadow: 0 0 0 2px rgba(220, 53, 69, .65); }
    }

    .gv-tiles a.gv-tile:not(.selected):hover { border-color: #4a6f82 !important; }

    .gv-intro { display: flex; align-items: center; gap: 8px; }
    .gv-intro svg { flex-shrink: 0; color: #4a6f82; }

    .gv-always { color: #198754; font-weight: 700; }

    .gv-days-left { display: block; color: #a15c00; font-weight: 700; }

    .gv-tiles a.gv-all:hover { color: #2f4752; }
    .gv-tiles a.gv-active:hover { color: #0a3622; }
    .gv-tiles a.gv-expiring:hover { color: #664d03; }
    .gv-tiles a.gv-scheduled:hover { color: #052c65; }
    .gv-tiles a.gv-expired:hover { color: #58151c; }
    .gv-tiles a.gv-off:hover { color: #2b2f32; }
    .gv-tiles a.gv-today:hover { color: #7a3b00; }
    .gv-tiles a.gv-nodates:hover { color: #06483a; }

    @media (min-width: 992px) {
        .block-booking-detail-index .table-responsive,
        .block-booking-detail-index .grid-view { overflow-x: visible !important; }
    }

</style>