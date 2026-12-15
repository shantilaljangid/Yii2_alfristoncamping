
<?php

use common\helpers\PlateHelper;
use common\models\BookingGateHistory;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\web\View;

/** @var yii\web\View $this */
/** @var common\models\Bookings $model */

try {
    $gh = BookingGateHistory::forBooking($model, 50);
} catch (\Throwable $e) {
    Yii::error('Gate history failed for booking ' . $model->id . ': ' . $e->getMessage(), __METHOD__);
    return;
}

/** Format UK number plate */
$ghPlate = function ($plate) {
    $p = PlateHelper::normalise($plate);

    foreach ([
        '/^([A-Z]{2}[0-9]{2})([A-Z]{3})$/',
        '/^([A-Z][0-9]{1,3})([A-Z]{3})$/',
        '/^([A-Z]{3})([0-9]{1,3}[A-Z])$/'
    ] as $re) {
        if (preg_match($re, $p, $m)) {
            $p = $m[1] . ' ' . $m[2];
            break;
        }
    }

    if ($p === '') {
        return '-';
    }

    return '<span class="acp-plate acp-plate-yellow">'
        . '<span class="acp-plate-gb">GB</span>'
        . '<span class="acp-plate-text">' . Html::encode($p) . '</span>'
        . '</span>';
};

$ghTime = function ($dt) {
    $t = $dt ? strtotime($dt) : false;
    return $t ? date('Y-m-d H:i:s', $t) : '';
};

$statusText = [
    'on_site' => 'On site',
    'left'    => 'Left the site',
    'denied'  => 'Not let in',
    'none'    => 'No gate activity yet',
];

$this->registerCss(<<<'CSS'

/* Main section */
.gh-wrap {
    margin-top: 25px;
    margin-bottom: 25px;
    width: 100%;
}

.gh-wrap h3 {
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 4px;
    color: #34495e;
}

.gh-sub {
    color: #6c757d;
    font-size: 12px;
    margin-bottom: 12px;
}

/* Vehicle summary cards */
.gh-cards {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 14px;
}

.gh-card {
    flex: 1 1 220px;
    min-width: 200px;
    background: #fff;
    border: 1px solid #e1e6ea;
    border-left: 4px solid #adb5bd;
    border-radius: 6px;
    padding: 9px 12px;
}

.gh-card.is-on_site {
    border-left-color: #198754;
}

.gh-card.is-left {
    border-left-color: #6f42c1;
}

.gh-card.is-denied {
    border-left-color: #dc3545;
}

.gh-card-status {
    font-size: 13px;
    font-weight: 700;
    margin-top: 6px;
}

.gh-card.is-on_site .gh-card-status {
    color: #198754;
}

.gh-card.is-left .gh-card-status {
    color: #6f42c1;
}

.gh-card.is-denied .gh-card-status {
    color: #dc3545;
}

.gh-card small {
    display: block;
    color: #718096;
    font-size: 11px;
    margin-top: 3px;
}

/* Number plate - ANPR style */
.acp-plate {
    display: inline-flex;
    align-items: stretch;
    border: 2px solid #111;
    border-radius: 6px;
    overflow: hidden;
    font-family: Arial, sans-serif;
    font-weight: 700;
    line-height: 1;
    white-space: nowrap;
    vertical-align: middle;
    box-shadow: 0 1px 2px rgba(0,0,0,.25);
}

.acp-plate-gb {
    background: #0b3d91;
    color: #fff;
    font-size: 9px;
    padding: 0 5px;
    display: flex;
    align-items: flex-end;
    padding-bottom: 3px;
}

.acp-plate-text {
    background: #f8d800;
    color: #111;
    font-size: 12px;
    letter-spacing: 1px;
    padding: 3px 6px;
    text-transform: uppercase;
}

.gh-card .acp-plate-text {
    font-size: 14px;
}

/* Events table */
.gh-table-wrap {
    width: 100%;
    overflow-x: auto;
    background: #fff;
    border: 1px solid #dce3e8;
    border-radius: 5px;
}

.gh-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12px;
    margin: 0;
}

.gh-table th {
    background: #527583;
    color: #fff;
    text-align: center;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    padding: 7px 6px;
    white-space: nowrap;
    border: 1px solid #e2e8ed;
    line-height: 1.2;
}

.gh-table td {
    padding: 4px 6px;
    border: 1px solid #e8edf0;
    vertical-align: middle;
    color: #536b80;
    line-height: 1.2;
}

.gh-table tbody tr:nth-child(even) {
    background: #e4f7fa;
}

.gh-table tbody tr:nth-child(odd) {
    background: #fff;
}

.gh-table tbody tr:hover {
    background: #d5edf2;
}

.gh-table td:nth-child(1),
.gh-table td:nth-child(3),
.gh-table td:nth-child(4),
.gh-table td:nth-child(6),
.gh-table td:nth-child(7) {
    text-align: center;
}

/* Badges */
.gh-badge {
    display: inline-block;
    padding: 3px 7px;
    border-radius: 5px;
    color: #fff;
    font-size: 10px;
    font-weight: 700;
    line-height: 1;
    white-space: nowrap;
}

.gh-entry {
    background: #0d6efd;
}

.gh-exit {
    background: #6c757d;
}

.gh-opened {
    background: #198754;
}

.gh-denied {
    background: #dc3545;
}

.gh-manual {
    background: #ffc107;
    color: #212529;
}

.gh-conf-high {
    background: #198754;
}

.gh-conf-medium {
    background: #ffc107;
    color: #212529;
}

.gh-conf-low {
    background: #dc3545;
}

/* Image thumbnail */
.gh-thumb {
    width: 54px;
    height: 34px;
    object-fit: cover;
    border-radius: 3px;
    border: 1px solid #cbd3d9;
    background: #eee;
    cursor: zoom-in;
}

/* Lightbox - ANPR index style */
#acp-lightbox {
    position: fixed;
    inset: 0;
    z-index: 99999;
    background: rgba(0,0,0,.88);
    display: none;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    padding: 45px 15px 20px;
}

#acp-lightbox.open {
    display: flex;
}

#acp-lightbox img {
    max-width: 92vw;
    max-height: 76vh;
    object-fit: contain;
    border-radius: 5px;
    background: #111;
}

#acp-lightbox .acp-lb-cap {
    background: rgba(0,0,0,.88);
    color: #fff;
    padding: 12px 18px;
    width: min(92vw, 900px);
    text-align: center;
    font-size: 13px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    gap: 9px;
    border-radius: 0 0 5px 5px;
}

#acp-lightbox .acp-plate-text {
    font-size: 15px;
}

#acp-lightbox button {
    position: absolute;
    border: 0;
    cursor: pointer;
    color: #fff;
    background: rgba(255,255,255,.15);
    border-radius: 50%;
    width: 40px;
    height: 40px;
    font-size: 25px;
    line-height: 1;
}

#acp-lightbox .acp-lb-close {
    top: 14px;
    right: 18px;
}

#acp-lightbox .acp-lb-prev {
    left: 18px;
    top: 50%;
}

#acp-lightbox .acp-lb-next {
    right: 18px;
    top: 50%;
}

.gh-table tbody tr:hover td {
    background-color: #fff !important;
}



@media(max-width:767px) {
    .gh-table {
        min-width: 720px;
    }

    .gh-card {
        flex-basis: 100%;
    }

    #acp-lightbox .acp-lb-prev {
        left: 5px;
    }

    #acp-lightbox .acp-lb-next {
        right: 5px;
    }
}

CSS
);

?>

<div class="gh-wrap">

    <h3>Gate history</h3>

    <div class="gh-sub">
        Vehicle entry and exit activity recorded by the ANPR camera for this booking.
    </div>

    <?php if ($gh['plates']): ?>

        <div class="gh-cards">

            <?php foreach ($gh['plates'] as $p): ?>

                <div class="gh-card is-<?= Html::encode($p['status']) ?>">

                    <?= $ghPlate($p['plate']) ?>

                    <div class="gh-card-status">
                        <?= Html::encode($statusText[$p['status']] ?? 'Unknown') ?>
                    </div>

                    <?php if ($p['time']): ?>
                        <small>
                            <?= $p['status'] === 'left' ? 'Left' : 'Came in' ?>
                            <?= Html::encode($ghTime($p['time'])) ?>
                        </small>
                    <?php endif; ?>

                    <?php if ($p['denied'] > 0): ?>
                        <small>
                            <?= (int)$p['denied'] ?>
                            time<?= $p['denied'] == 1 ? '' : 's' ?>
                            refused at the gate
                        </small>
                    <?php endif; ?>

                </div>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <p class="text-muted">
            This booking has no vehicle registration, so the gate cannot read it.
        </p>

    <?php endif; ?>


    <?php if (!$gh['events']): ?>

        <p class="text-muted">No gate reads for this booking yet.</p>

    <?php else: ?>

        <div class="gh-table-wrap">

            <table class="gh-table">

                <thead>
                    <tr>
                        <th>Read At</th>
                        <th>Vehicle</th>
                        <th>Gate</th>
                        <th>Decision</th>
                        <th>Reason</th>
                        <th>Confidence</th>
                        <th>Image</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach ($gh['events'] as $e): ?>

                    <?php
                    $dec = [
                        'opened' => 'gh-opened',
                        'denied' => 'gh-denied',
                        'manual' => 'gh-manual',
                    ][$e->decision] ?? 'bg-secondary';

                    $c = $e->confidence;
                    $conf = ($c === null || $c === '') ? null : (int)$c;

                    $confCls = $conf === null
                        ? ''
                        : ($conf >= 90
                            ? 'gh-conf-high'
                            : ($conf >= 70 ? 'gh-conf-medium' : 'gh-conf-low'));
                    ?>

                    <tr>

                        <td>
                            <?= Html::encode($ghTime($e->read_at)) ?>
                        </td>

                        <td>
                            <?= $ghPlate($e->plate_read) ?>
                        </td>

                        <td>
                            <span class="gh-badge <?= $e->direction === 'exit' ? 'gh-exit' : 'gh-entry' ?>">
                                <?= $e->direction === 'exit' ? 'Exit' : 'Entry' ?>
                            </span>
                        </td>

                        <td>
                            <span class="gh-badge <?= $dec ?>">
                                <?= Html::encode($e->decision) ?>
                            </span>
                        </td>

                        <td>
                            <?= Html::encode((string)$e->reason) ?>
                        </td>

                        <td>
                            <?php if ($conf === null): ?>
                                -
                            <?php else: ?>
                                <span class="gh-badge <?= $confCls ?>">
                                    <?= $conf ?>%
                                </span>
                            <?php endif; ?>
                        </td>

                        <td>

                            <?php if ($e->image_path): ?>

                                <a href="<?= Html::encode(Url::to(['gate/image', 'id' => $e->id])) ?>"
                                   class="gh-photo"
                                   target="_blank"
                                   data-info="<?= Html::encode(($e->direction === 'exit' ? 'Exit' : 'Entry') . ' | ' . $e->decision . ' | ' . $e->read_at) ?>"
                                   data-plate="<?= Html::encode(PlateHelper::normalise($e->plate_read)) ?>">

                                    <img class="gh-thumb"
                                         loading="lazy"
                                         alt="Plate photo"
                                         src="<?= Html::encode(Url::to(['gate/image', 'id' => $e->id])) ?>">

                                </a>

                            <?php else: ?>

                                -

                            <?php endif; ?>

                        </td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

        <div class="gh-sub" style="margin-top:8px">

            Showing the latest <?= count($gh['events']) ?>
            of <?= (int)$gh['total'] ?>
            read<?= $gh['total'] == 1 ? '' : 's' ?>.

            <?= Html::a(
                'Open in Gate / ANPR Events',
                ['gate/index', 'tab' => 'events', 'AnprEventSearch[booking_id]' => $model->id]
            ) ?>

        </div>

    <?php endif; ?>

</div>

<?php

$this->registerJs(<<<'JS'

(function () {

    var box = document.createElement('div');

    box.id = 'acp-lightbox';
    box.setAttribute('role', 'dialog');
    box.setAttribute('aria-modal', 'true');

    box.innerHTML =
        '<button type="button" class="acp-lb-close" aria-label="Close">&times;</button>' +
        '<button type="button" class="acp-lb-prev" aria-label="Previous photo">&#8249;</button>' +
        '<img alt="Plate photo">' +
        '<button type="button" class="acp-lb-next" aria-label="Next photo">&#8250;</button>' +
        '<div class="acp-lb-cap"></div>';

    document.body.appendChild(box);

    var img = box.querySelector('img');
    var cap = box.querySelector('.acp-lb-cap');

    var links = [];
    var idx = -1;

    function show(i) {

        if (i < 0 || i >= links.length) {
            return;
        }

        idx = i;

        var a = links[i];

        img.removeAttribute('src');
        img.alt = 'Plate photo';
        img.src = a.href;

        img.onerror = function () {
            cap.textContent = 'Photo not found.';
        };

        cap.innerHTML = '';

        var plate = a.getAttribute('data-plate');

        if (plate) {

            var p = document.createElement('span');
            p.className = 'acp-plate acp-plate-yellow';

            var gb = document.createElement('span');
            gb.className = 'acp-plate-gb';
            gb.textContent = 'GB';

            var tx = document.createElement('span');
            tx.className = 'acp-plate-text';

            tx.textContent = plate.replace(
                /^([A-Z]{2}[0-9]{2})([A-Z]{3})$/,
                '$1 $2'
            );

            p.appendChild(gb);
            p.appendChild(tx);

            cap.appendChild(p);
        }

        cap.appendChild(
            document.createTextNode(a.getAttribute('data-info') || '')
        );

        box.querySelector('.acp-lb-prev').style.display =
            i > 0 ? '' : 'none';

        box.querySelector('.acp-lb-next').style.display =
            i < links.length - 1 ? '' : 'none';

        box.classList.add('open');
    }

    function close() {
        box.classList.remove('open');
        img.removeAttribute('src');
    }

    document.addEventListener('click', function (e) {

        var a = e.target.closest
            ? e.target.closest('a.gh-photo')
            : null;

        if (!a || e.button !== 0 || e.ctrlKey || e.metaKey || e.shiftKey) {
            return;
        }

        e.preventDefault();

        links = Array.prototype.slice.call(
            document.querySelectorAll('a.gh-photo')
        );

        show(links.indexOf(a));

    });

    box.addEventListener('click', function (e) {

        if (
            e.target === box ||
            e.target.classList.contains('acp-lb-close')
        ) {
            close();
        }
        else if (e.target.classList.contains('acp-lb-prev')) {
            show(idx - 1);
        }
        else if (e.target.classList.contains('acp-lb-next')) {
            show(idx + 1);
        }

    });

    document.addEventListener('keydown', function (e) {

        if (!box.classList.contains('open')) {
            return;
        }

        if (e.key === 'Escape') {
            close();
        }
        else if (e.key === 'ArrowLeft') {
            show(idx - 1);
        }
        else if (e.key === 'ArrowRight') {
            show(idx + 1);
        }

    });

})();

JS
, View::POS_END);
