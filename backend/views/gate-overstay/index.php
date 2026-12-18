<?php

use common\models\GateOverstay;
use common\models\GateSetting;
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


// Check now confirmation popup
$openCount = (int) GateOverstay::find()
    ->where(['status' => GateOverstay::STATUS_OPEN])
    ->count();

$oldest = GateOverstay::find()
    ->joinWith(['booking b'])
    ->where(['gate_overstay.status' => GateOverstay::STATUS_OPEN])
    ->min('b.return_date');

$oldestDays = $oldest
    ? (new \DateTime(date('Y-m-d', strtotime($oldest))))->diff(new \DateTime('today'))->days
    : 0;

$remindedToday = (int) GateOverstay::find()
    ->where(['guest_reminder_date' => date('Y-m-d')])
    ->count();

$needFollowUp = (int) GateOverstay::find()
    ->where(['status' => GateOverstay::STATUS_OPEN])
    ->andWhere(['>=', 'guest_reminders', 3])
    ->count();

$staffAlerted = GateOverstay::find()
    ->where(['staff_alert_date' => date('Y-m-d')])
    ->exists();

$closedMonth = (int) GateOverstay::find()
    ->where(['>=', 'resolved_at', date('Y-m-01')])
    ->count();


$checkMessage = $openCount . ' vehicle' . ($openCount === 1 ? ' is' : 's are')
    . ' currently flagged as overstaying. Confirm to run the check and process the applicable staff and guest email notifications.';

$checkAttrs = [
    'class' => 'btn btn-success align-button custom-btn',
    'data-gate-confirm' => '1',
    'data-form' => 'check-now-form',
    'data-tone' => 'primary',
    'data-title' => 'Run Overstay Check',
    'data-message' => $checkMessage,
    'data-points' => 'Staff receive one summary email listing all currently overstaying vehicles.|Each eligible overstaying guest receives a reminder, limited to once per day and a maximum of three reminders.|Guests whose stay is ending soon receive a separate reminder.|Email notifications already sent today will not be sent again.',
    'data-ok' => 'Run Check Now',
];

if (!GateSetting::overstayStaffEmails()) {
    $checkAttrs['data-warning'] = 'No staff alert email address is configured in Gate Settings. Staff notifications will not be sent.';
}

// "Check now" result: read it here, before the popup code, so it is not also shown as an auto-hiding toast
$checkNowResult = Yii::$app->session->getFlash('checkNowResult');

// Confirmation popup and flash messages
$this->render('_confirm_popup');

$this->registerJs(<<<JS
document.querySelectorAll('.note-toggle').forEach(function (btn) {
    var note = btn.previousElementSibling;
    btn.hidden = note.scrollHeight <= note.clientHeight;
    btn.addEventListener('click', function () {
        var open = note.classList.toggle('is-open');
        btn.textContent = open ? 'View less' : 'View more';
    });
});
JS
);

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

                    <?= Html::a('Check now', '#', $checkAttrs) ?>

                </div>

            </div>
        </div>
    </div>

    <?= Html::beginForm(['check-now'], 'post', [
        'id' => 'check-now-form',
        'style' => 'display:none;',
    ]) ?>
    <?= Html::endForm() ?>

    <div class="container-outer">
        <div class="container">
            <?= $this->render('//gate/_emergency_banner') ?>
            <?= $this->render('//gate/_test_mode_banner') ?>

            <?php if ($checkNowResult): ?>
                <div class="overstay-result" role="status">
                    <span class="overstay-result-text"><?= Html::encode($checkNowResult) ?></span>
                    <button type="button" class="overstay-result-close" aria-label="Close message"
                            onclick="this.parentNode.style.display='none';">&times;</button>
                </div>
            <?php endif; ?>

            <?php if (!$enabled): ?>
                <div class="alert alert-warning">
                    Overstay alerts are off, or there is no exit camera
                    (<code>gateExitEnabled</code>). Nothing is being checked.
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

            <div class="overstay-summary os-tiles">
                <div class="os-tile os-open has-tip" tabindex="0" data-tip="Vehicles currently flagged as overstaying.">
                    <strong><?= $openCount ?></strong>Open cases
                </div>
                <div class="os-tile os-longest has-tip" tabindex="0" data-tip="Days overdue for the oldest open case.">
                    <strong><?= $oldestDays ?> <?= $oldestDays === 1 ? 'day' : 'days' ?></strong>Longest overstay
                </div>
                <div class="os-tile os-followup has-tip <?= $needFollowUp ? 'is-urgent' : '' ?>" tabindex="0" data-tip="Open cases with 3 guest reminders sent. Please contact these guests directly.">
                    <strong><?= $needFollowUp ?></strong>Need follow-up
                </div>
                <div class="os-tile os-reminded has-tip" tabindex="0" data-tip="Cases where a guest reminder was sent today.">
                    <strong><?= $remindedToday ?></strong>Guests reminded today
                </div>
                <div class="os-tile os-staff has-tip <?= (!$staffAlerted && $openCount > 0) ? 'is-warning' : '' ?>" tabindex="0" data-tip="Shows whether a staff alert email was sent today.">
                    <strong><?= $staffAlerted ? 'Sent' : 'Not sent' ?></strong>Staff alert today
                </div>
                <div class="os-tile os-closed has-tip" tabindex="0" data-tip="Cases closed since the 1st of this month.">
                    <strong><?= $closedMonth ?></strong>Closed this month
                </div>
            </div>

            <!-- Overstays Grid -->
            <?= GridView::widget([

                'dataProvider' => $provider,
                'filterModel' => $searchModel,
                'filterUrl' => ['index', 'all' => $all],
                'emptyText' => 'No overstaying vehicles.',

                'options' => [
                    'class' => 'grid-view overstay-grid',
                ],

                'columns' => [

                    // ID
                    [
                        'attribute' => 'id',
                        'label' => 'ID',
                        'headerOptions' => [
                            'class' => 'header-narrow',
                            'style' => 'width:60px; min-width:60px; max-width:60px; text-align:center;',
                        ],
                        'contentOptions' => [
                            'class' => 'narrow-column',
                            'style' => 'width:60px;',
                        ],
                    ],

                    // Booking ID
                    [
                        'attribute' => 'booking_id',
                        'label' => 'Booking ID',
                        'format' => 'raw',
                        'headerOptions' => [
                            'class' => 'header-narrow',
                            'style' => 'width:85px; min-width:85px; max-width:85px;',
                        ],
                        'contentOptions' => [
                            'class' => 'narrow-column',
                            'style' => 'width:85px;',
                        ],
                        'value' => fn(GateOverstay $m) => Html::a(
                            (int) $m->booking_id,
                            ['bookings/view', 'id' => $m->booking_id]
                        ),
                    ],

                    // Guest
                    [
                        'attribute' => 'guest',
                        'label' => 'Guest',
                        'format' => 'raw',
                        'headerOptions' => [
                            'class' => 'header-narrow',
                            'style' => 'width:200px; min-width:200px; max-width:200px;',
                        ],
                        'contentOptions' => [
                            'class' => 'overstay-guest',
                            'style' => 'width:200px;',
                        ],
                        'value' => function (GateOverstay $m) {

                            $b = $m->booking;

                            if (!$b) {
                                return '-';
                            }

                            return Html::encode(trim(
                                $b->booking_person_first_name . ' ' .
                                $b->booking_person_last_name
                            ))
                            . '<br>' . ($b->phone
                                ? Html::a(Html::encode($b->phone), 'tel:' . preg_replace('/[^\d+]/', '', $b->phone))
                                : '')
                            . '<br>' . Html::mailto(Html::encode($b->booking_person_email), $b->booking_person_email);
                        },
                    ],

                    // Vehicle
                    [
                        'attribute' => 'plate',
                        'label' => 'Vehicle',
                        'headerOptions' => [
                            'class' => 'header-narrow',
                            'style' => 'width:110px; min-width:110px; max-width:110px;',
                        ],
                        'contentOptions' => [
                            'class' => 'narrow-column',
                            'style' => 'width:110px;',
                        ],
                    ],

                    // Return Date
                    [
                        'attribute' => 'return_date',
                        'label' => 'Return Date',
                        'format' => 'raw',
                        'headerOptions' => [
                            'class' => 'header-narrow',
                            'style' => 'width:115px; min-width:115px; max-width:115px;',
                        ],
                        'contentOptions' => [
                            'class' => 'narrow-column',
                            'style' => 'width:115px;',
                        ],
                        'filter' => Html::activeInput(
                            'date',
                            $searchModel,
                            'return_date',
                            ['class' => 'form-control']
                        ),

                        'value' => function (GateOverstay $m) {
                            if (!$m->booking) {
                                return '-';
                            }
                            $due = new \DateTime(date('Y-m-d', strtotime($m->booking->return_date)));
                            $days = (int) $due->diff(new \DateTime('today'))->format('%r%a');
                            $html = $due->format('d M Y');

                            if ($m->status === GateOverstay::STATUS_OPEN && $days > 0) {
                                $html .= '<br><small class="text-danger">' . $days
                                    . ($days === 1 ? ' day' : ' days') . ' overdue</small>';
                            }
                            return $html;
                        },
                    ],

                    // Found
                    [
                        'attribute' => 'detected_at',
                        'label' => 'Found',
                        'format' => 'raw',
                        'headerOptions' => [
                            'class' => 'header-narrow',
                            'style' => 'width:125px; min-width:125px; max-width:125px;',
                        ],
                        'contentOptions' => [
                            'class' => 'narrow-column',
                            'style' => 'width:125px;',
                        ],
                        'filter' => Html::activeInput(
                            'date',
                            $searchModel,
                            'detected_at',
                            ['class' => 'form-control']
                        ),
                        'value' => fn(GateOverstay $m) => $m->detected_at
                        ? date('d M Y', strtotime($m->detected_at)) . '<br><small>' . date('H:i:s', strtotime($m->detected_at)) . '</small>'
                        : '—',
                    ],

                    // Emails Sent
                    [
                        'label' => 'Emails Sent',
                        'headerOptions' => [
                            'class' => 'header-narrow',
                            'style' => 'width:115px; min-width:115px; max-width:115px;',
                        ],
                        'contentOptions' => [
                            'class' => 'narrow-column',
                            'style' => 'width:115px;',
                        ],
                        'format' => 'raw',
                        'value' => function (GateOverstay $m) {
                            $html = 'Staff ' . (int) $m->staff_alerts
                                . ' / Guest ' . (int) $m->guest_reminders;

                            if ($m->status === GateOverstay::STATUS_OPEN && $m->guest_reminders >= 3) {
                                // $html .= '<br><small class="text-danger">Follow-up needed</small>';
                                $html .= '<br><small class="text-danger has-tip" tabindex="0" '
                                        . 'data-tip="3 reminders sent. Please contact this guest directly.">Follow-up needed</small>';
                            }

                            return $html;
                        },
                    ],

                    // Status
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
                        'headerOptions' => [
                            'class' => 'header-narrow',
                            'style' => 'width:100px; min-width:100px; max-width:100px;',
                        ],
                        'contentOptions' => [
                            'class' => 'narrow-column',
                            'style' => 'width:100px;',
                        ],
                        'value' => function (GateOverstay $m) use ($badge) {

                            $c = $badge[$m->status] ?? 'secondary';

                            return '<span class="badge bg-' . $c . ' badge-' . $c . '">'
                                . Html::encode(ucfirst($m->status))
                                . '</span>';
                        },
                    ],

                    // Actions
                    [
                        'label' => 'Actions',
                        'format' => 'raw',
                        'headerOptions' => [
                            'class' => 'header-narrow action',
                            'style' => 'text-align:center; white-space:normal; width:150px; min-width:150px; max-width:150px;',
                        ],
                        'contentOptions' => [
                            'class' => 'actions-btns',
                            'style' => 'width:150px; min-width:150px; max-width:150px; white-space:normal;',
                        ],
                        'value' => function (GateOverstay $m) {

                            if ($m->status !== GateOverstay::STATUS_OPEN) {
                                if (!$m->note) {
                                    return '<span class="text-muted">—</span>';
                                }

                                return Html::tag('span', Html::encode($m->note), ['class' => 'overstay-note'])
                                    . Html::button('View more', ['type' => 'button', 'class' => 'note-toggle', 'hidden' => true]);
                            }

                            return Html::a('Close', '#', [
                                'class' => 'close-case-btn',
                                'title' => 'Close Overstay Alert',

                                'data-gate-confirm' => '1',

                                'data-post-url' => \yii\helpers\Url::to([
                                    'waive',
                                    'booking_id' => $m->booking_id,
                                ]),

                                'data-tone' => 'secondary',
                                'data-title' => 'Close Overstay Alert',

                                'data-message' => 'Are you sure you want to close the overstay alert for Booking '
                                    . (int) $m->booking_id
                                    . ($m->plate ? ' (Vehicle: ' . $m->plate . ')' : '')
                                    . '?',

                                'data-points' => 'No further reminder emails will be sent for this overstay case.|Use this action when the guest has left, the issue has been resolved, or the alert is no longer required.|The alert will be retained in the history with the status "Waived".',
                                'data-note' => 'optional',
                                'data-note-placeholder' => 'Add a brief note explaining how this overstay case was resolved...',
                                'data-chips' => 'Guest paid at reception|Guest has left the site|Agreed with the guest|Alert no longer required',
                                'data-ok' => 'Close Overstay Alert',
                            ]);
                        },
                    ],

                ],
            ]); ?>

        </div>
    </div>

</div>

<style>
/* "Check now" result banner: stays until the user closes it */
.overstay-result {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    margin: 0 0 16px;
    padding: 12px 16px;
    background: #e8f6ee;
    border: 1px solid #b7e1c8;
    border-left: 4px solid #198754;
    border-radius: 6px;
    color: #14532d;
    font-size: 14px;
    line-height: 1.5;
}
.overstay-result-close {
    flex: 0 0 auto;
    background: none;
    border: 0;
    padding: 0 4px;
    font-size: 22px;
    line-height: 1;
    color: #14532d;
    cursor: pointer;
}
.overstay-result-close:hover { opacity: .65; }
    .overstay-grid { width: 100%; overflow-x: auto; }

    .overstay-grid table {
        width: 100%;
        min-width: 1100px;          /* chhoti screen par horizontal scroll */
        table-layout: fixed;
    }

    /* Sabhi cells normal table cell rahen */
    .overstay-grid table th,
    .overstay-grid table td {
        display: table-cell !important;
        min-width: 0 !important;
        max-width: none !important;
        vertical-align: middle;
        white-space: normal !important;
        overflow-wrap: break-word;
    }

    .overstay-grid table th { text-align: center; }
    .overstay-grid table td { width: auto !important; line-height: 1.5; }

    /* Column widths, total 100% */
    .overstay-grid thead tr:first-child th:nth-child(1) { width: 5% !important; }   /* ID */
    .overstay-grid thead tr:first-child th:nth-child(2) { width: 8% !important; }   /* Booking ID */
    .overstay-grid thead tr:first-child th:nth-child(3) { width: 20% !important; }  /* Guest */
    .overstay-grid thead tr:first-child th:nth-child(4) { width: 9% !important; }   /* Vehicle */
    .overstay-grid thead tr:first-child th:nth-child(5) { width: 11% !important; }  /* Return Date */
    .overstay-grid thead tr:first-child th:nth-child(6) { width: 12% !important; }  /* Found */
    .overstay-grid thead tr:first-child th:nth-child(7) { width: 11% !important; }  /* Emails */
    .overstay-grid thead tr:first-child th:nth-child(8) { width: 9% !important; }   /* Status */
    .overstay-grid thead tr:first-child th:nth-child(9) { width: 15% !important; }  /* Actions */

    /* ID, Booking ID, Status, Actions center mein */
    .overstay-grid tbody td:nth-child(1),
    .overstay-grid tbody td:nth-child(2),
    .overstay-grid tbody td:nth-child(8),
    .overstay-grid tbody td:nth-child(9) { text-align: center; }

    .overstay-grid .filters .form-control { width: 100%; min-width: 0; }

    .overstay-grid .overstay-guest { overflow-wrap: anywhere; }

    /* Summary cards: wrapping row of soft coloured blocks (same look as Staff & Emergency Vehicles) */
    .os-tiles { display: flex; flex-wrap: wrap; gap: 12px; margin: 24px 0; }  /* top margin merges with the intro's mb-3 (16px), so it must be larger than 16px to show */
    .os-tile {
        flex: 1 1 150px;
        padding: 10px 14px;
        border: 1px solid transparent;
        border-radius: 6px;
        font-size: 13px;
        line-height: 1.3;
    }
    .os-tile strong { display: block; font-size: 24px; white-space: nowrap; }  /* "Not sent" / "13 days" stay on one line */

    .overstay-note {
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 3;
        overflow: hidden;
        text-align: left;
        overflow-wrap: anywhere;
        line-height: 1.4;
    }
    .overstay-note.is-open { display: block; }
    .note-toggle { border: 0; background: none; padding: 0; text-decoration: underline; font-size: 13px; }
    .note-toggle:hover { color: #0d6efd; }

    .actions-btns a.close-case-btn {
        display: inline-block !important;
        width: auto !important;
        height: auto !important;
        padding: 4px 14px !important;
        border: 1px solid #6c757d !important;
        border-radius: 4px !important;
        background: #fff !important;
        color: #495057 !important;
        font-size: 14px;
        text-decoration: none !important;
    }

    .actions-btns a.close-case-btn:hover {
        background: #6c757d !important;
        color: #fff !important;
    }

    .actions-btns a.close-case-btn:focus-visible {
        outline: 2px solid #4a6f82;
        outline-offset: 2px;
    }

    .gate-overstay-intro { display: flex; align-items: center; gap: 8px; margin-bottom: 0; }
    .gate-overstay-intro-icon { flex-shrink: 0; color: #4a6f82; }

    
    .overstay-grid .overstay-guest a {
        color: inherit !important;
        text-decoration: underline !important;
        text-underline-offset: 3px;
        cursor: pointer;
    }

    .overstay-grid .overstay-guest a:hover,
    .overstay-grid .overstay-guest a:focus {
        color: #0d6efd !important;
    }

    .overstay-grid .overstay-guest a,
    .overstay-grid tbody td:nth-child(2) a {
        color: inherit !important;
        text-decoration: underline !important;
        text-underline-offset: 3px;
        cursor: pointer;
    }

    .overstay-grid .overstay-guest a:hover,
    .overstay-grid .overstay-guest a:focus,
    .overstay-grid tbody td:nth-child(2) a:hover,
    .overstay-grid tbody td:nth-child(2) a:focus {
        color: #0d6efd !important;
    }

    .has-tip { position: relative; cursor: help; }

    .has-tip:hover::after,
    .has-tip:focus::after {
        content: attr(data-tip);
        position: absolute;
        top: calc(100% + 6px);
        left: 0;
        right: 0;
        z-index: 20;
        padding: 6px 8px;
        background: #2f4752;
        color: #fff;
        border-radius: 4px;
        font-size: 12px;
        line-height: 1.4;
        text-align: left;
        white-space: normal;
    }

    /* Table ke andar tooltip upar khule, taaki aakhri row mein na kate */
    .overstay-grid small.has-tip { display: inline-block; }
    .overstay-grid small.has-tip::after {
        top: auto;
        bottom: calc(100% + 6px);
        right: auto;
        width: 180px;
    }

    .os-open     { background: #f8d7da; color: #58151c; }  /* Open cases: soft red */
    .os-longest  { background: #ffe5d0; color: #7a3b00; }  /* Longest overstay: soft orange */
    .os-followup { background: #f7d9ee; color: #5c1349; }  /* Need follow-up: soft pink */
    .os-reminded { background: #cfe2ff; color: #052c65; }  /* Guests reminded: soft blue */
    .os-staff    { background: #cff1f5; color: #05434d; }  /* Staff alert: soft teal */
    .os-closed   { background: #d1e7dd; color: #0a3622; }  /* Closed: soft green */

    /* Need follow-up with a count above 0: solid red border */
    .os-tile.is-urgent { border-color: #dc3545; animation: os-blink 1s ease-in-out infinite; }
    @keyframes os-blink {
        0%, 100% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0); }
        50%      { box-shadow: 0 0 0 4px rgba(220, 53, 69, .65); }
    }

    /* Staff alert "Not sent" while cases are open: steady amber warning (no blinking) */
    .os-tile.os-staff.is-warning { background: #ffe8b3; color: #664d03; border-color: #e0a800; }

    @media (prefers-reduced-motion: reduce) {
        .os-tile.is-urgent { animation: none; box-shadow: 0 0 0 2px rgba(220, 53, 69, .65); }
    }


</style>
