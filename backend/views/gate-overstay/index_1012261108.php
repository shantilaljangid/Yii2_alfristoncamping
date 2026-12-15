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
            <div class="mb-3">
                <p class="gate-overstay-intro">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        width="18"
                        height="18"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        class="gate-overstay-intro-icon">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="16" x2="12" y2="12"></line>
                        <line x1="12" y1="8" x2="12.01" y2="8"></line>
                    </svg>

                    <span>
                        Vehicles remaining on site beyond their booked return date are flagged here.
                        Staff and guest alerts are sent automatically, and cases can be closed manually.
                    </span>
                </p>
            </div>

            <!-- Overstays Grid -->
            <?= GridView::widget([
                'dataProvider' => $provider,
                'filterModel' => $searchModel,
                'filterUrl' => ['index', 'all' => $all],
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
                        'attribute' => 'booking_id',
                        'label' => 'Booking ID',
                        'format' => 'raw',
                        'contentOptions' => ['class' => 'narrow-column'],
                        'headerOptions' => $headerOptions,
                        'value' => fn(GateOverstay $m) => Html::a(
                            (int)$m->booking_id,
                            ['bookings/view', 'id' => $m->booking_id]
                        ),
                    ],
                    
                    [
                        'attribute' => 'guest',
                        'label' => 'Guest',
                        'format' => 'raw',
                        'contentOptions' => ['class' => 'narrow-column'],
                        'headerOptions' => $headerOptions,
                        'value' => function (GateOverstay $m) {
                            $b = $m->booking;

                            if (!$b) {
                                return '-';
                            }

                            return Html::encode(trim(
                                $b->booking_person_first_name . ' ' .
                                $b->booking_person_last_name
                            ))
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
                        'attribute' => 'return_date',
                        'label' => 'Return Date',
                        'format' => 'raw',
                        'contentOptions' => ['class' => 'narrow-column'],
                        'headerOptions' => $headerOptions,
                        'filter' => Html::activeInput(
                            'date',
                            $searchModel,
                            'return_date',
                            ['class' => 'form-control']
                        ),
                        'value' => fn(GateOverstay $m) => $m->booking
                        ? date('Y-m-d', strtotime($m->booking->return_date))
                        : '-',
                    ],
                    

                    [
                        'attribute' => 'detected_at',
                        'label' => 'Found',
                        'format' => 'raw',
                        'contentOptions' => ['class' => 'narrow-column'],
                        'headerOptions' => $headerOptions,
                        'filter' => Html::activeInput(
                            'date',
                            $searchModel,
                            'detected_at',
                            ['class' => 'form-control']
                        ),
                    ],

                    [
                        'label' => 'Emails Sent',
                        'contentOptions' => ['class' => 'narrow-column'],
                        'headerOptions' => $headerOptions,
                        'value' => fn(GateOverstay $m) => 'Staff ' . (int)$m->staff_alerts
                            . ' / Guest ' . (int)$m->guest_reminders,
                    ],

                    [
                        'attribute' => 'status',
                        'label' => 'Status',
                        'format' => 'raw',
                        'filter' => [
                            GateOverstay::STATUS_OPEN => 'Open',
                            GateOverstay::STATUS_LEFT => 'Left',
                            GateOverstay::STATUS_EXTENDED => 'Extended',
                            GateOverstay::STATUS_WAIVED => 'Waived',
                        ],
                        'filterInputOptions' => [
                            'class' => 'form-control',
                            'prompt' => 'All',
                        ],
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

    
    .gate-overstay-intro {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 0;
    }

    .gate-overstay-intro-icon {
        width: 18px;
        height: 18px;
        flex-shrink: 0;
        color: #4a6f82;
    }



</style>
