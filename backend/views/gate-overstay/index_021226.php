<?php

use common\models\GateOverstay;
use yii\grid\GridView;
use yii\helpers\Html;

$this->registerCssFile("@web/css/bookings-verified.css");
$this->registerCssFile("@web/css/block-booking-detail.css");

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $provider */
/** @var int $all */
/** @var bool $enabled */

$this->title = 'Overstay Alerts';

$this->params['breadcrumbs'][] = $this->title;

$badge = [
    GateOverstay::STATUS_OPEN     => 'danger',
    GateOverstay::STATUS_LEFT     => 'success',
    GateOverstay::STATUS_EXTENDED => 'info',
    GateOverstay::STATUS_WAIVED   => 'secondary',
];

$headerOptions = [
    'class' => 'header-narrow',
    'style' => 'text-align:center; white-space:normal;',
];
?>

<div class="inner-content block-booking-detail-index">

    <!-- Page Header -->
    <div class="title-main">
        <div class="container">
            <div class="sub-section">

                <h1><?= Html::encode($this->title) ?></h1>

                

                <div class="create-btn">
                    <?= Html::a(
                        $all ? 'Show open only' : 'Show history',
                        ['index', 'all' => $all ? 0 : 1],
                        ['class' => 'btn btn-success align-button custom-btn']
                    ) ?>
                    <?= Html::a(
                        'Check now',
                        ['check-now'],
                        [
                            'class' => 'btn btn-success align-button custom-btn',
                            'data' => ['method' => 'post'],
                        ]
                    ) ?>
                </div>

            </div>
        </div>
    </div>

    <div class="container-outer">
        <div class="container">

            <?php foreach (['success', 'danger'] as $k): if (Yii::$app->session->hasFlash($k)): ?>
                <!-- <div class="alert alert-<?= $k ?>"><?= Html::encode(Yii::$app->session->getFlash($k)) ?></div> -->
            <?php endif; endforeach; ?>

            <?php if (!$enabled): ?>
                <div class="alert alert-warning">
                    Overstay alerts are off, or there is no exit camera (<code>gateExitEnabled</code>). Nothing is being checked.
                </div>
            <?php endif; ?>

            <!-- Description -->
            <!-- <div class="mb-3">
                <p>
                    Vehicles still on site after the stay ended (return date + entry-until time + exit extra hours).
                    To let a guest stay longer, update the booking dates: the case closes by itself.
                    Settings are in <?= Html::a('Gate Settings', ['gate-settings/index']) ?>.
                </p>
            </div> -->

            <!-- Overstays Grid -->
            <?= GridView::widget([
                'dataProvider' => $provider,
                'emptyText' => 'No overstaying vehicles.',
                'columns' => [
                    
                    [
                        'attribute' => 'id',
                        'label' => 'ID',
                        'contentOptions' => ['class' => 'narrow-column'],
                        'headerOptions' => [
                            'class' => 'header-narrow',
                            'style' => 'text-align:center; white-space:normal; width:70px;',
                        ],
                    ],

                    [
                        'label' => 'Booking Id',
                        'format' => 'raw',
                        'contentOptions' => ['class' => 'narrow-column'],
                        'headerOptions' => $headerOptions,
                        'value' => fn(GateOverstay $m) => Html::a(
                            (int)$m->booking_id,
                            ['bookings/view', 'id' => $m->booking_id]
                        ),
                    ],

                    [
                        'label' => 'Guest',
                        'format' => 'raw',
                        'contentOptions' => ['class' => 'narrow-column'],
                        'headerOptions' => $headerOptions,
                        'value' => function (GateOverstay $m) {
                            $b = $m->booking;
                            if (!$b) {
                                return '-';
                            }
                            return Html::encode(trim($b->booking_person_first_name . ' ' . $b->booking_person_last_name))
                                . '<br>' . Html::encode($b->phone)
                                . '<br>' . Html::encode($b->booking_person_email);
                        },
                    ],

                    [
                        'attribute' => 'plate',
                        'label' => 'Vehicle',
                        'contentOptions' => ['class' => 'narrow-column'],
                        'headerOptions' => $headerOptions,
                    ],

                    [
                        'label' => 'Return date',
                        'contentOptions' => ['class' => 'narrow-column'],
                        'headerOptions' => $headerOptions,
                        'value' => fn(GateOverstay $m) => $m->booking
                            ? date('D j M Y', strtotime($m->booking->return_date))
                            : '-',
                    ],

                    [
                        'attribute' => 'detected_at',
                        'label' => 'Found',
                        'contentOptions' => ['class' => 'narrow-column'],
                        'headerOptions' => $headerOptions,
                    ],

                    [
                        'label' => 'Emails Sent',
                        'contentOptions' => ['class' => 'narrow-column'],
                        'headerOptions' => $headerOptions,
                        'value' => fn(GateOverstay $m) => 'Staff ' . (int)$m->staff_alerts
                            . ' / Guest ' . (int)$m->guest_reminders,
                    ],

                    [
                        'label' => 'Status',
                        'format' => 'raw',
                        'contentOptions' => ['class' => 'narrow-column'],
                        'headerOptions' => $headerOptions,
                        'value' => function (GateOverstay $m) use ($badge) {
                            $c = $badge[$m->status] ?? 'secondary';
                            return '<span class="badge bg-' . $c . ' badge-' . $c . '">'
                                . Html::encode(ucfirst($m->status)) . '</span>';
                        },
                    ],

                    [
                        'label' => 'Actions',
                        'format' => 'raw',
                        'contentOptions' => ['class' => 'actions-btns'],
                        'headerOptions' => [
                            'class' => 'header-narrow action',
                            'style' => 'text-align:center; white-space:normal;',
                        ],
                        'value' => function (GateOverstay $m) {
                            if ($m->status !== GateOverstay::STATUS_OPEN) {
                                return $m->note ? Html::encode($m->note) : '';
                            }

                            return Html::a(
                                'Close',
                                ['waive', 'booking_id' => $m->booking_id],
                                [
                                    'class' => 'close-case-btn',
                                    'title' => 'Close this case',
                                    'data' => [
                                        'method' => 'post',
                                        'confirm' => 'Close this overstay for ACPBK-' . (int)$m->booking_id
                                            . '? No more emails will be sent for it.',
                                    ],
                                ]
                            );
                        },
                    ],

                ],
            ]); ?>

        </div>
    </div>

</div>

<style>
    

    /* Close button for an open overstay case */
    .actions-btns a.close-case-btn,
    .actions-btns a.close-case-btn:hover,
    .actions-btns a.close-case-btn:focus {
        display: inline-block !important;
        padding: 4px 14px !important;
        border: 1px solid #6c757d !important;
        border-radius: 4px !important;
        background: #fff !important;
        background-image: none !important;
        color: #495057 !important;
        font-size: 14px;
        text-decoration: none !important;
        width: auto !important;
        height: auto !important;
    }

    .actions-btns a.close-case-btn:hover {
        background: #6c757d !important;
        color: #fff !important;
    }
</style>
