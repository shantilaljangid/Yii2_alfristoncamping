<?php

use common\helpers\PlateHelper;
use common\models\Bookings;
use common\models\GateCommandSearch;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\web\View;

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

/** "ab12xyz" -> "AB12 XYZ" (uses only PlateHelper::normalise(), which already exists) */
$plateFormat = function ($plate) {
    $p = PlateHelper::normalise($plate);
    foreach (['/^([A-Z]{2}[0-9]{2})([A-Z]{3})$/', '/^([A-Z][0-9]{1,3})([A-Z]{3})$/', '/^([A-Z]{3})([0-9]{1,3}[A-Z])$/'] as $re) {
        if (preg_match($re, $p, $m)) {
            return $m[1] . ' ' . $m[2];
        }
    }
    return $p;
};

/** UK number-plate look: yellow (rear, default) or white (front) badge */
$plateBadge = function ($plate, $variant = 'yellow') use ($plateFormat) {
    $text = $plateFormat($plate);
    if ($text === '') {
        return '-';
    }
    return '<span class="acp-plate acp-plate-' . ($variant === 'white' ? 'white' : 'yellow') . '">'
        . '<span class="acp-plate-gb">GB</span>'
        . '<span class="acp-plate-text">' . Html::encode($text) . '</span></span>';
};

$badgeCss = <<<'CSS'
.acp-plate{display:inline-flex;align-items:stretch;border:2px solid #111;border-radius:6px;overflow:hidden;
  font-family:"Charles Wright","Arial Narrow",Arial,sans-serif;font-weight:700;line-height:1;white-space:nowrap;
  box-shadow:0 1px 2px rgba(0,0,0,.25);vertical-align:middle}
.acp-plate-gb{background:#0b3d91;color:#fff;font-size:9px;letter-spacing:.5px;padding:0 5px;display:flex;align-items:flex-end;padding-bottom:3px}
.acp-plate-text{font-size:18px;letter-spacing:1.5px;padding:5px 10px;text-transform:uppercase;color:#111}
.acp-plate-yellow .acp-plate-text{background:#f8d800}
.acp-plate-white .acp-plate-text{background:#fff}
CSS;

$guests = [];
if ($tab !== 'commands') {
    $this->registerCss($badgeCss . <<<'CSS'
.acp-thumb{width:64px;height:40px;object-fit:cover;border-radius:4px;border:1px solid #ccc;background:#eee;cursor:zoom-in;vertical-align:middle}
#acp-lightbox{position:fixed;top:0;left:0;right:0;bottom:0;z-index:99999;background:rgba(0,0,0,.9);display:none;
  flex-direction:column;align-items:center;justify-content:center;padding:16px}
#acp-lightbox.open{display:flex}
#acp-lightbox img{max-width:92vw;max-height:76vh;border-radius:6px;background:#222;box-shadow:0 4px 24px rgba(0,0,0,.6)}
#acp-lightbox .acp-lb-cap{color:#fff;margin-top:14px;text-align:center;font-size:14px;line-height:1.6}
#acp-lightbox .acp-lb-cap .acp-plate{margin-right:8px}
#acp-lightbox button{position:absolute;border:0;background:rgba(255,255,255,.15);color:#fff;cursor:pointer;border-radius:50%;
  width:44px;height:44px;font-size:28px;line-height:1;padding:0}
#acp-lightbox button:hover{background:rgba(255,255,255,.3)}
#acp-lightbox .acp-lb-close{top:14px;right:14px}
#acp-lightbox .acp-lb-prev{left:14px;top:50%;margin-top:-22px}
#acp-lightbox .acp-lb-next{right:14px;top:50%;margin-top:-22px}
CSS
    );

    // one query for every guest shown on this page (instead of one query per row)
    $bookingIds = array_values(array_unique(array_filter(ArrayHelper::getColumn($events->getModels(), 'booking_id'))));
    if ($bookingIds) {
        $guests = Bookings::find()
            ->select(['id', 'booking_person_first_name', 'booking_person_last_name', 'visit_date', 'return_date'])
            ->where(['id' => $bookingIds])
            ->asArray()
            ->indexBy('id')
            ->all();
    }

    $this->registerJs(<<<'JS'
(function () {
  var box = document.createElement('div');
  box.id = 'acp-lightbox';
  box.setAttribute('role', 'dialog');
  box.setAttribute('aria-modal', 'true');
  box.innerHTML = '<button type="button" class="acp-lb-close" aria-label="Close">&times;</button>'
    + '<button type="button" class="acp-lb-prev" aria-label="Previous photo">&#8249;</button>'
    + '<img alt="Plate photo">'
    + '<button type="button" class="acp-lb-next" aria-label="Next photo">&#8250;</button>'
    + '<div class="acp-lb-cap"></div>';
  document.body.appendChild(box);

  var img = box.querySelector('img'), cap = box.querySelector('.acp-lb-cap');
  var links = [], idx = -1;

  function show(i) {
    if (i < 0 || i >= links.length) { return; }
    idx = i;
    var a = links[i];
    img.removeAttribute('src');
    img.alt = 'Plate photo';
    img.src = a.href;
    img.onerror = function () { cap.textContent = 'Photo not found.'; };
    cap.textContent = '';
    var plate = a.getAttribute('data-plate');
    if (plate) {
      var p = document.createElement('span');
      p.className = 'acp-plate acp-plate-yellow';
      var gb = document.createElement('span'); gb.className = 'acp-plate-gb'; gb.textContent = 'GB';
      var tx = document.createElement('span'); tx.className = 'acp-plate-text'; tx.textContent = plate;
      p.appendChild(gb); p.appendChild(tx);
      cap.appendChild(p);
    }
    cap.appendChild(document.createTextNode(a.getAttribute('data-info') || ''));
    box.querySelector('.acp-lb-prev').style.display = i > 0 ? '' : 'none';
    box.querySelector('.acp-lb-next').style.display = i < links.length - 1 ? '' : 'none';
    box.classList.add('open');
  }
  function close() { box.classList.remove('open'); img.removeAttribute('src'); }

  document.addEventListener('click', function (e) {
    var a = e.target.closest ? e.target.closest('a.acp-photo') : null;
    if (!a || e.button !== 0 || e.ctrlKey || e.metaKey || e.shiftKey) { return; } // ctrl-click still opens a new tab
    e.preventDefault();
    links = Array.prototype.slice.call(document.querySelectorAll('a.acp-photo'));
    show(links.indexOf(a));
  });
  box.addEventListener('click', function (e) {
    if (e.target === box || e.target.classList.contains('acp-lb-close')) { close(); }
    else if (e.target.classList.contains('acp-lb-prev')) { show(idx - 1); }
    else if (e.target.classList.contains('acp-lb-next')) { show(idx + 1); }
  });
  document.addEventListener('keydown', function (e) {
    if (!box.classList.contains('open')) { return; }
    if (e.key === 'Escape') { close(); }
    else if (e.key === 'ArrowLeft') { show(idx - 1); }
    else if (e.key === 'ArrowRight') { show(idx + 1); }
  });
})();
JS
    , View::POS_END);
}

/** "24 Oct" from a booking date (any format strtotime understands). */
$shortDate = function ($d) {
    $t = $d ? strtotime($d) : false;
    return $t ? date('j M', $t) : '';
};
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
                                <?php $stillOffline = !$d->isOnline(); ?>
                                <!-- red = gate PC is offline right now, amber = it was offline but is back (alert clears on the next check) -->
                                <div class="alert <?= $stillOffline ? 'alert-danger' : 'alert-warning' ?> mb-3">
                                    <strong>
                                        <i class="bi <?= $stillOffline ? 'bi-exclamation-octagon-fill' : 'bi-exclamation-triangle-fill' ?>"></i>
                                        <?= $stillOffline
                                            ? 'Gate PC is OFFLINE.'
                                            : 'Gate PC was offline - it is back online now.' ?>
                                    </strong>
                                    <br>
                                    <small>
                                        Alert email sent at:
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
                        'format' => 'raw',
                        'value' => fn($e) => $plateBadge($e->plate_read),
                        'contentOptions' => ['class' => 'narrow-column', 'style' => 'text-align:center;'],
                        'headerOptions' => [
                            'class' => 'header-narrow',
                            'style' => 'text-align:center; white-space:normal; width:150px;'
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
                        'label' => 'Guest',
                        'format' => 'raw',
                        'filterInputOptions' => ['class' => 'form-control', 'placeholder' => 'Booking #'],
                        'value' => function ($e) use ($guests, $shortDate) {
                            if (!$e->booking_id) {
                                return '<span class="text-muted">-</span>';
                            }
                            $g = $guests[$e->booking_id] ?? null;
                            $name = $g
                                ? trim($g['booking_person_first_name'] . ' ' . $g['booking_person_last_name'])
                                : '';
                            $dates = $g ? trim($shortDate($g['visit_date']) . ' - ' . $shortDate($g['return_date']), ' -') : '';
                            $sub = $e->booking_id . ($dates !== '' ? ' &middot; ' . Html::encode($dates) : '');

                            return Html::a(
                                Html::encode($name !== '' ? $name : 'Booking #' . $e->booking_id),
                                ['bookings/view', 'id' => $e->booking_id],
                                ['target' => '_blank', 'rel' => 'noopener', 'title' => 'Open booking']
                            ) . '<br><small class="text-muted">' . $sub . '</small>';
                        },
                        'contentOptions' => ['class' => 'narrow-column', 'style' => 'text-align:center;'],
                        'headerOptions' => [
                            'class' => 'header-narrow',
                            'style' => 'text-align:center; white-space:normal; width:150px;'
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
                        'format' => 'raw',
                        'filter' => Html::activeDropDownList(
                            $searchModel,
                            'confidence',
                            \common\models\AnprEventSearch::confidenceOptions(),
                            ['class' => 'form-control', 'prompt' => 'All']
                        ),
                        // 90%+ green, 70-89% amber, below 70% red
                        'value' => function ($e) {
                            if ($e->confidence === null || $e->confidence === '') {
                                return '-';
                            }
                            $c = (int)$e->confidence;
                            if ($c >= 90) {
                                $cls = 'bg-success badge-success';
                                $tip = 'High confidence';
                            } elseif ($c >= 70) {
                                $cls = 'bg-warning badge-warning text-dark';
                                $tip = 'Medium confidence - check the photo';
                            } else {
                                $cls = 'bg-danger badge-danger';
                                $tip = 'Low confidence - plate may be misread';
                            }
                            return Html::tag('span', $c . '%', ['class' => 'badge ' . $cls, 'title' => $tip]);
                        },
                        'contentOptions' => ['class' => 'narrow-column', 'style' => 'text-align:center;'],
                        'headerOptions' => [
                            'class' => 'header-narrow',
                            'style' => 'text-align:center; white-space:normal; width:120px;'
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
                            'style' => 'text-align:center; white-space:normal; width:90px;'
                        ],
                        // thumbnail; click opens the pop-up (JS above). Without JS / ctrl-click it opens the photo in a new tab.
                        'value' => fn($e) => $e->image_path
                            ? Html::a(
                                Html::img(['image', 'id' => $e->id], ['alt' => 'Plate photo', 'loading' => 'lazy', 'class' => 'acp-thumb']),
                                ['image', 'id' => $e->id],
                                [
                                    'class' => 'acp-photo',
                                    'target' => '_blank',
                                    'title' => 'Click to enlarge',
                                    'data-plate' => $plateFormat($e->plate_read),
                                    'data-info' => ($e->direction === 'exit' ? 'Exit' : 'Entry') . ' | ' . $e->decision . ' | ' . $e->read_at,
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