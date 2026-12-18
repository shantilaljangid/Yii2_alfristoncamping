<?php

use common\helpers\PlateHelper;
use common\models\Bookings;
use common\models\GateCommandSearch;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\web\View;

$this->registerCssFile("@web/css/bookings-verified.css");

/** @var common\models\GateDevice[] $devices */
/** @var common\models\AnprEventSearch $searchModel */
/** @var yii\data\ActiveDataProvider $events */
/** @var common\models\GateCommandSearch $commandSearch */
/** @var yii\data\ActiveDataProvider $commands */
/** @var array|null $stats  from common\models\GateStats::compute() */
/** @var array $emergencyInfo  device id => ['by' => ..., 'reason' => ...] */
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
.acp-plate-text{font-size:15px;letter-spacing:1.5px;padding:3px 8px;text-transform:uppercase;color:#111}
.acp-plate-yellow .acp-plate-text{background:#f8d800}
.acp-plate-white .acp-plate-text{background:#fff}
.acp-cat{display:inline-block;padding:0 5px;border-radius:3px;font-size:9px;font-weight:700;line-height:14px;color:#fff;white-space:nowrap;vertical-align:middle}
.acp-cat-staff{background:#12997a}
.acp-cat-emergency{background:#dc3545}
.acp-cat-supplier{background:#795548}
.acp-cat-other{background:#6c757d}
CSS;

/** Staff / Emergency / Supplier / Other label, same colours on every list (type = gate_vehicle.category) */
$catBadge = function ($type) {
    $labels = ['staff' => 'Staff', 'emergency' => 'Emergency', 'supplier' => 'Supplier', 'other' => 'Other'];
    if (!isset($labels[$type])) {
        return '';
    }
    return '<span class="acp-cat acp-cat-' . $type . '">' . $labels[$type] . '</span>';
};

$this->registerCss(<<<'CSS'
.acp-stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:12px;margin-bottom:12px}
.acp-stat{display:block;background:#fff;border:1px solid #e3e6ea;border-left:5px solid #adb5bd;border-radius:8px;padding:12px 14px;
  color:#222;text-decoration:none!important;box-shadow:0 1px 3px rgba(0,0,0,.06);transition:box-shadow .15s,transform .15s}
a.acp-stat:hover{box-shadow:0 4px 12px rgba(0,0,0,.14);transform:translateY(-1px);color:#222}
.acp-stat-label{font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.6px;color:#6c757d;margin:0}
.acp-stat-num{font-size:34px;font-weight:700;line-height:1.15;margin:2px 0}
.acp-stat-num small{font-size:14px;font-weight:600;color:#6c757d;margin-left:4px}
.acp-stat-sub{font-size:12px;color:#6c757d;line-height:1.4;margin:0}
.acp-stat-sub b{color:#333}
.acp-stat.s-onsite{border-left-color:#0d6efd}.acp-stat.s-onsite .acp-stat-num{color:#0d6efd}
.acp-stat.s-arrived{border-left-color:#198754}.acp-stat.s-arrived .acp-stat-num{color:#198754}
.acp-stat.s-expected{border-left-color:#f0ad00}.acp-stat.s-expected .acp-stat-num{color:#b07d00}
.acp-stat.s-denied{border-left-color:#dc3545}.acp-stat.s-denied .acp-stat-num{color:#dc3545}
.acp-stat.s-denied.is-zero{border-left-color:#adb5bd}.acp-stat.s-denied.is-zero .acp-stat-num{color:#6c757d}
.acp-stat.s-leaving{border-left-color:#fd7e14}.acp-stat.s-leaving .acp-stat-num{color:#d6620a}
.acp-stat.s-departed{border-left-color:#6f42c1}.acp-stat.s-departed .acp-stat-num{color:#6f42c1}
.acp-stat.s-staff{border-left-color:#20c997}.acp-stat.s-staff .acp-stat-num{color:#12997a}
.acp-stat.s-emergency{border-left-color:#c2185b}.acp-stat.s-emergency .acp-stat-num{color:#c2185b}
.acp-stat.s-supplier{border-left-color:#795548}.acp-stat.s-supplier .acp-stat-num{color:#795548}
.acp-stat.s-manual{border-left-color:#6c757d}.acp-stat.s-manual .acp-stat-num{color:#495057}
.acp-late-pill{display:inline-block;background:#fff3cd;color:#7a5a00;border:1px solid #ffe69c;border-radius:10px;padding:0 7px;font-size:11px;font-weight:700;margin-left:4px}
.acp-statbar{display:flex;flex-wrap:wrap;gap:6px 16px;align-items:center;font-size:12px;color:#6c757d;margin-bottom:14px}
.acp-statbar a{font-weight:600}
.acp-panel{scroll-margin-top:110px;background:#fff;border:1px solid #e3e6ea;border-radius:8px;margin-bottom:10px;box-shadow:0 1px 3px rgba(0,0,0,.05)}
.acp-panel>summary{cursor:pointer;padding:10px 14px;font-weight:700;list-style:none;display:flex;align-items:center;gap:8px}
.acp-panel>summary::-webkit-details-marker{display:none}
.acp-panel>summary:before{content:"\25B8";font-size:13px;transition:transform .15s}
.acp-panel[open]>summary:before{transform:rotate(90deg)}
.acp-panel .acp-panel-body{padding:0 14px 12px;overflow-x:auto}
.acp-panel table{width:100%;border-collapse:collapse;font-size:13px}
.acp-panel th{text-align:left;font-size:11px;text-transform:uppercase;letter-spacing:.5px;color:#6c757d;border-bottom:1px solid #e3e6ea;padding:6px 8px}
.acp-panel td{padding:6px 8px;border-bottom:1px solid #f0f2f4;vertical-align:middle}
.acp-panel tr:last-child td{border-bottom:0}
.acp-panel .acp-plate-text{font-size:15px;padding:3px 8px}
.acp-clear-btn {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    border-radius: 6px;
    padding: 5px 12px;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
}
.meeting-actions {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 4px;
}

.meeting-actions .meeting-notes-btn {
    position: relative !important;
    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    flex: 0 0 30px;
    width: 30px;
    height: 30px;
    margin: 0 !important;
    padding: 0 !important;
    border: none !important;
    background: transparent !important;
    color: #337ab7 !important;
    cursor: pointer;
    overflow: visible !important;
}

.meeting-actions .meeting-notes-btn svg {
    display: block !important;
    width: 18px;
    height: 18px;
}

.meeting-actions .meeting-notes-btn .meeting-note-badge {
    position: absolute !important;
    top: -5px !important;
    right: -5px !important;
    left: auto !important;
    bottom: auto !important;
    display: flex !important;
    align-items: center;
    justify-content: center;
    min-width: 16px;
    height: 16px;
    padding: 0 3px;
    border-radius: 50%;
    background: #2563eb !important;
    color: #fff !important;
    border: none !important;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.18);
    font-size: 9px;
    font-weight: 600;
    line-height: 16px;
    z-index: 10;
}

/* Meeting Status Toggle Switch */
.meeting-status-switch .switch-icon,
.meeting-status-switch .switch-icon:hover,
.meeting-status-switch .switch-icon:focus {
    display: inline-block !important;
    position: relative !important;
    box-sizing: border-box !important;
    width: 46px !important;
    min-width: 46px !important;
    height: 24px !important;
    padding: 0 !important;
    margin: 0 4px !important;
    border: 0 !important;
    border-radius: 12px !important;
    vertical-align: middle;
    background-image: none !important;
    overflow: visible !important;
    transition: background-color 0.2s ease;
}

.meeting-status-switch .switch-icon::before,
.meeting-status-switch .switch-icon::after {
    content: none !important;
}

.meeting-status-switch .switch-icon .switch-knob {
    position: absolute;
    top: 3px;
    left: 3px;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: #fff;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.35);
    transition: left 0.2s ease;
}

/* Met - Green */
.meeting-status-switch .switch-icon.switch-on {
    background-color: #198754 !important;
}

.meeting-status-switch .switch-icon.switch-on .switch-knob {
    left: 25px;
}

/* Not Met - Grey */
.meeting-status-switch .switch-icon.switch-off {
    background-color: #adb5bd !important;
}

.meeting-status-switch .switch-icon:hover {
    opacity: 0.85;
}

/* the switch is a submit button inside a small form (so the confirm popup can send it) */
.meeting-status-switch form.meeting-switch-form {
    display: inline-block;
    margin: 0;
}

.meeting-status-switch button.switch-icon {
    -webkit-appearance: none;
    appearance: none;
    cursor: pointer;
}



.meeting-status-badge {
    display: inline-block;
    width: fit-content;
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 600;
    line-height: 1.4;
    border-radius: 5px;
}

.meeting-status-badge.met {
    background: #dcfce7;
    color: #15803d;
}

.meeting-status-badge.not-met {
    background: #fee2e2;
    color: #dc2626;
}

.meeting-notes-total {
    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    width: 26px;
    height: 26px;
    border-radius: 50%;
    background: #dbeafe;
    color: #1d4ed8 !important;
    font-size: 12px !important;
    font-weight: 700;
    border: 1px solid #bfdbfe;
}

.meeting-notes-btn:focus,
.meeting-notes-btn:active,
.meeting-notes-btn:focus-visible {
    outline: none !important;
    box-shadow: none !important;
}



#meetingLastDiscussion {
    display: inline-flex;
    align-items: center;
}

.last-discussion-date {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 8px;
    border-radius: 5px;
    background: #eef2f7;
    border: 1px solid #dbe2ea;
    color: #334155;
    font-size: 11px;
    font-weight: 600;
}

.last-discussion-time {
    font-size: 11px;
    font-weight: 600;
    color: #334155;
}

.meeting-notes-counter {
    flex-shrink: 0;
    text-align: right;
    font-size: 11px;
    color: #6b7280;
    font-weight: 500;
    transition: color 0.2s ease;
}


.meeting-notes-counter.warning {
    color: #d97706;
    font-weight: 600;
}

.meeting-notes-counter.danger {
    color: #dc2626;
    font-weight: 700;
}

.meeting-notes-counter.limit-reached {
    color: #b91c1c;
    font-weight: 800;
}



@media (max-width:575px){.acp-stat-num{font-size:28px}}
.acp-stats-main{grid-template-columns:repeat(4,1fr)}
.acp-stats-main .acp-stat{position:relative;padding:16px 18px;border-left-width:6px}
.acp-stats-main .acp-stat-num{font-size:44px}
.acp-stats-main .acp-stat-icon{position:absolute;top:14px;right:16px;font-size:26px;opacity:.18}
.acp-stats-sm{grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:10px}
.acp-stats-sm .acp-stat{padding:9px 12px;border-left-width:4px;box-shadow:none;background:#fbfcfd}
.acp-stats-sm .acp-stat-label{font-size:11px}
.acp-stats-sm .acp-stat-num{font-size:24px;margin:0}
.acp-stats-sm .acp-stat-num small{font-size:12px}
.acp-infobar{display:flex;flex-direction:column;gap:10px;background:#fff;border:1px solid #e3e6ea;border-radius:8px;padding:11px 16px;margin-bottom:14px;font-size:12.5px;color:#444;box-shadow:0 1px 3px rgba(0,0,0,.04)}
.acp-info-row{display:flex;align-items:center;flex-wrap:wrap;gap:8px 24px;min-width:0}
.acp-info-row-top{padding-bottom:9px;border-bottom:1px solid #edf0f2}
.acp-info-item{display:flex;align-items:center;gap:8px;flex-wrap:wrap;min-width:0}
.acp-info-label{font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.6px;color:#7b8794;white-space:nowrap}
.acp-live-label{display:inline-flex;align-items:center;gap:7px;color:#16834f;font-weight:800}
.acp-live-dot{width:11px;height:11px;display:inline-block;flex:0 0 11px;border-radius:50%;background:#16a765;border:2px solid #d9f7e7;box-shadow:0 0 0 2px rgba(22,167,101,.22),0 0 0 0 rgba(22,167,101,.5);animation:acp-live-pulse 1.8s ease-out infinite}
@keyframes acp-live-pulse{0%{box-shadow:0 0 0 2px rgba(22,167,101,.22),0 0 0 0 rgba(22,167,101,.48)}70%{box-shadow:0 0 0 2px rgba(22,167,101,.16),0 0 0 9px rgba(22,167,101,0)}100%{box-shadow:0 0 0 2px rgba(22,167,101,.12),0 0 0 0 rgba(22,167,101,0)}}
@media(prefers-reduced-motion:reduce){.acp-live-dot{animation:none}}
.acp-updated-time{font-weight:700;color:#344054;font-variant-numeric:tabular-nums}
.acp-refresh-pill{display:inline-flex;align-items:center;background:#eef6ff;color:#175cd3;border:1px solid #d1e4ff;border-radius:20px;padding:3px 9px;font-size:11px;font-weight:700;white-space:nowrap}
.acp-refresh-link{font-weight:700;text-decoration:none}
.acp-refresh-now{display:inline-flex;align-items:center;gap:6px;padding:4px 10px;border:1px solid #b8d7ff;border-radius:18px;background:#eaf3ff;color:#175cd3!important;font-weight:700;text-decoration:none!important;white-space:nowrap}
.acp-refresh-now:hover{background:#dcecff;border-color:#8bbcff}
.acp-refresh-now i{font-size:13px}
.acp-refresh-icon{font-size:17px;line-height:1;font-weight:700;display:inline-block}
.acp-settings-icon{font-size:14px;margin-right:4px;vertical-align:-1px}
.acp-settings-change{display:inline-flex;align-items:center;gap:5px;color:#475467!important;font-weight:600;text-decoration:underline;text-underline-offset:3px;white-space:nowrap}
.acp-settings-change i{font-size:11px}
.acp-read-result{display:inline-flex;align-items:center;border-radius:20px;padding:3px 9px;font-size:11px;font-weight:700;line-height:1.3}
.acp-read-result.is-opened{background:#e8f6ee;color:#18794e;border:1px solid #b7e4c7}
.acp-read-result.is-denied{background:#fdecec;color:#b42318;border:1px solid #f5c2c0}
.acp-read-result.is-manual{background:#fff4df;color:#946200;border:1px solid #f4d79b}
.acp-read-result.is-other{background:#eef1f4;color:#475467;border:1px solid #e1e5ea}
.acp-chip{display:inline-flex;align-items:center;gap:5px;background:#f1f3f5;border:1px solid #e7eaee;border-radius:20px;padding:4px 10px;margin-right:2px;font-size:11.5px;white-space:nowrap}
.acp-gate-settings-row{gap:8px 10px}
.acp-exit-warn{display:flex;flex-wrap:wrap;align-items:center;gap:4px 10px;margin-top:8px;padding:8px 12px;background:#fff4df;border:1px solid #f4d79b;border-radius:8px;color:#7a5200;font-size:12.5px}
.acp-exit-warn .acp-settings-change{margin-left:auto;color:#7a5200!important}
.acp-device{background:#fff;border:1px solid #e3e6ea;border-left:5px solid #0d6efd;border-radius:8px;padding:12px 16px;margin-bottom:14px;box-shadow:0 1px 3px rgba(0,0,0,.05)}
.acp-device.is-emergency{border-color:#dc3545;border-left-color:#dc3545;box-shadow:0 0 0 2px rgba(220,53,69,.2)}
.acp-device-row{display:flex;flex-wrap:wrap;align-items:center;gap:10px 28px}
.acp-device-info{flex:1 1 230px}
.acp-device-name{font-size:17px;font-weight:700;margin-bottom:2px}
.acp-device-actions{display:flex;gap:8px;flex-wrap:wrap}
.acp-device-actions form,.acp-device-emerg form{margin:0}
.acp-device-emerg{display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin-left:auto}
.acp-emerg-text{color:#b02a37;font-size:13px}
.acp-emerg-banner{background:#dc3545;color:#fff;border-radius:8px;padding:10px 16px;margin-bottom:12px;font-size:14px}
@media (max-width:991px){.acp-stats-main{grid-template-columns:repeat(2,1fr)}.acp-device-emerg{margin-left:0}}
@media (max-width:575px){.acp-stats-main .acp-stat-num{font-size:34px}}
CSS
);

/** Server-time value (e.g. gate_device.last_seen_at) shown in campsite time, like the rest of this page. */
$toCampsite = function ($dt) {
    if (!$dt) {
        return '';
    }
    try {
        $d = new DateTime($dt, new DateTimeZone(date_default_timezone_get()));
        $d->setTimezone(new DateTimeZone(Yii::$app->anpr->timeZone));
        return $d->format('Y-m-d H:i:s T');
    } catch (\Throwable $e) {
        return $dt;
    }
};
$campTz = (new DateTime('now', new DateTimeZone(Yii::$app->anpr->timeZone)))->format('T');

$gatePcOnline = false;

foreach ($devices as $device) {
    if ($device->isOnline()) {
        $gatePcOnline = true;
        break;
    }
}

/** "Today 14:05" or "27 Oct 14:05" */
$niceTime = function ($dt) use ($stats) {
    $t = $dt ? strtotime($dt) : false;
    if (!$t) {
        return '';
    }
    return (date('Y-m-d', $t) === ($stats['today'] ?? date('Y-m-d')) ? 'Today' : date('j M', $t)) . ' ' . date('H:i', $t);
};

/** data-* attributes that make a button open the confirm popup (script below) instead of the browser confirm. */
$gmWho = Yii::$app->user->identity->username;
$gm = function (string $tone, string $title, string $message, string $ok, array $options, $device, array $more = []) use ($gmWho) {
    $attrs = $options + [
        'data-gate-confirm' => '1',
        'data-tone'    => $tone,
        'data-title'   => $title,
        'data-message' => $message,
        'data-ok'      => $ok,
        'data-user'    => $gmWho,
        'data-device'  => $device->name,
    ];
    if (!$device->isOnline()) {
        $attrs['data-warning'] = 'The Gate PC has not checked in for over 2 minutes. The command will wait for it and expires after 60 seconds. Check the site PC.';
    }
    foreach ($more as $k => $val) {
        $attrs['data-' . $k] = $val;
    }
    return $attrs;
};

$guests = [];
// Plate badge style is needed on both tabs (stats lists + commands history)
$this->registerCss($badgeCss);


$this->registerCss(<<<'CSS'

/* Gate Events - guest name link: text colour, underlined, blue on hover (same as the Overstay Alerts links) */
.grid-view a.gate-guest-link {
    color: inherit !important;
    text-decoration: underline !important;
    text-underline-offset: 3px;
    cursor: pointer;
}

.grid-view a.gate-guest-link:hover,
.grid-view a.gate-guest-link:focus {
    color: #0d6efd !important;
}

/* Gate events / Gate commands tabs: the open tab is solid dark, the other one looks like a button */
.gate-tabs { border-bottom: 3px solid #4a6f82; gap: 10px; }
.gate-tabs .nav-link {
    background: #eef2f5;
    border: 1px solid #d5dde3;
    border-bottom: 0;
    border-radius: 6px 6px 0 0;
    color: #4b5b66;
    font-weight: 600;
    padding: 9px 18px;
    margin-bottom: 0;
}
.gate-tabs .nav-link:hover { background: #dde5ea; color: #1f353f; }
.gate-tabs .nav-link:focus-visible { outline: 2px solid #4a6f82; outline-offset: 2px; }
.gate-tabs .nav-link.active,
.gate-tabs .nav-link.active:hover,
.gate-tabs .nav-link.active:focus {
    background: #4a6f82;
    border-color: #4a6f82;
    color: #fff;
    font-weight: 700;
}
.gate-tabs .nav-link.active .badge {
    background: #fff !important;
    color: #2f4752 !important;
}

/* Tab loader: top bar, spinner in the clicked tab, and a message card in the middle of the screen */
.gate-tab-loader{position:fixed;top:0;left:0;right:0;bottom:0;z-index:100001;display:flex;align-items:center;justify-content:center;background:rgba(255,255,255,.55)}
.gate-tab-loader[hidden]{display:none}
.gate-tab-loader-card{display:flex;align-items:center;gap:12px;background:#fff;border:1px solid #d5dde3;border-radius:10px;box-shadow:0 8px 28px rgba(0,0,0,.18);padding:16px 26px;color:#2f4752;font-weight:700;font-size:15px}
.gate-spin{display:inline-block;width:22px;height:22px;border:3px solid #4a6f82;border-right-color:transparent;border-radius:50%;animation:gate-spin .7s linear infinite}
@keyframes gate-spin{to{transform:rotate(360deg)}}
#gate-loadbar{position:fixed;top:0;left:0;width:100%;height:3px;z-index:100002;overflow:hidden;display:none;background:rgba(74,111,130,.2)}
#gate-loadbar.is-on{display:block}
#gate-loadbar:before{content:"";position:absolute;top:0;bottom:0;left:-40%;width:40%;background:#4a6f82;animation:gate-bar 1s ease-in-out infinite}
@keyframes gate-bar{from{left:-40%}to{left:100%}}
.gate-tabs .nav-link.is-loading{pointer-events:none}
.gate-tabs .nav-link.is-loading:after{content:"";display:inline-block;width:12px;height:12px;margin-left:8px;border:2px solid currentColor;border-right-color:transparent;border-radius:50%;animation:gate-spin .7s linear infinite;vertical-align:-1px}
.gate-tabs.is-loading .nav-link:not(.is-loading){pointer-events:none;opacity:.6}
@media(prefers-reduced-motion:reduce){.gate-spin,.gate-tabs .nav-link.is-loading:after{animation:none}#gate-loadbar:before{animation:none;left:0;width:100%}}

/* Opened Gate Events - Full Row Highlight */
.grid-view table tbody tr.acp-row-opened > td {
    background: #eaf7ee !important;
    background-image: none !important;
    border-top: 1px solid #c3e6cf !important;
    border-bottom: 1px solid #c3e6cf !important;
    vertical-align: middle;
}

/* Green indicator on the left */
.grid-view table tbody tr.acp-row-opened > td:first-child {
    border-left: 3px solid #198754 !important;
}

/* Hover effect */
.grid-view table tbody tr.acp-row-opened:hover > td {
    background: #d9f0e1 !important;
    background-image: none !important;
}

/* Gate Events - Image column alignment */
.mid-content table.table tbody td.actions-btns {
    display: table-cell !important;
    vertical-align: middle !important;
    text-align: center !important;
}

.mid-content table.table tbody td.actions-btns a.acp-photo {
    display: block !important;
    width: 64px;
    height: 40px;
    margin: 0 auto !important;
    padding: 0 !important;
    line-height: 0 !important;
}

.mid-content table.table tbody td.actions-btns img.acp-thumb {
    display: block !important;
    width: 64px;
    height: 40px;
    margin: 0 !important;
    object-fit: cover;
    box-sizing: border-box;
}

/* Remove focus border after clicking image */
.mid-content table.table tbody td.actions-btns a.acp-photo:focus,
.mid-content table.table tbody td.actions-btns a.acp-photo:active {
    outline: none !important;
    box-shadow: none !important;
}

.mid-content table.table tbody td.actions-btns a.acp-photo:focus img,
.mid-content table.table tbody td.actions-btns a.acp-photo:active img {
    outline: none !important;
    box-shadow: none !important;
}

.meeting-notes-info-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    width: 100%;
    margin-top: -5px;
    margin-bottom: 5px;
}

.meeting-notes-message {
    flex: 1;
    min-width: 0;
    text-align: left;
    font-size: 12px;
    font-weight: 500;
}


.meeting-notes-footer {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 10px;
}

.meeting-notes-cancel {
    padding: 8px 16px;
    border: none;
    border-radius: 5px;
    background: #e9ecef;
    color: #333;
    font-size: 12px;
    cursor: pointer;
    white-space: nowrap;
}

.meeting-notes-cancel:hover {
    background: #dee2e6;
}

.meeting-notes-cancel:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

#meetingVehicleRegistration {
    display: flex !important;
    flex-direction: row !important;
    align-items: center;
    flex-wrap: nowrap !important;
    gap: 5px;
}

#meetingVehicleRegistration .vehicle-registration-item {
    display: inline-flex !important;
    width: auto !important;
    margin: 0 !important;
    padding: 3px 7px;
    background: #eef2f7;
    border: 1px solid #dbe2ea;
    border-radius: 4px;
    font-size: 11px;
    font-weight: 600;
    color: #334155;
    white-space: nowrap;
}

/* Modal Overlay */
.meeting-notes-modal {
    display: none;
    position: fixed !important;
    z-index: 99999 !important;
    inset: 0;
    background: rgba(15, 23, 42, 0.55);
    align-items: center;
    justify-content: center;
    padding: 12px;
    box-sizing: border-box;
}

.meeting-notes-modal.show {
    display: flex !important;
}

/* Modal Dialog */
.meeting-notes-dialog {
    width: 100%;
    max-width: 560px;
    max-height: 85vh;
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.18);
    display: flex;
    flex-direction: column;
}

/* Header */
.meeting-notes-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 13px 18px;
    border-bottom: 1px solid #e5e7eb;
}

.meeting-notes-header h4 {
    margin: 0 0 3px;
    font-size: 18px;
    font-weight: 600;
    color: #263445;
}

.meeting-notes-subtitle {
    font-size: 13px;
    color: #888;
}


.meeting-notes-close {
    display: flex;
    /* align-items: center; */
    justify-content: center;
    width: 30px;
    height: 30px;
    padding: 0;
    margin: 0;
    border: none;
    border-radius: 50%;
    background: #f1f5f9;
    font-size: 26px;
    font-weight: 600;
    line-height: 1;
    cursor: pointer;
    color: #475569;
    flex-shrink: 0;
    opacity: 1;
}

.meeting-notes-close:hover {
    background: #fee2e2;
    color: #dc2626;
}

/* Modal Body */
.meeting-notes-body {
    padding: 15px 18px;
    overflow-y: auto;
}

.required-star {
    color: #dc2626;
    font-size: 13px;
    font-weight: 700;
    margin-left: 0px;
}


/* .meeting-notes-booking-details {
    display: grid;
    grid-template-columns: 0.8fr 1.3fr 0.9fr 1.5fr 0.8fr;
    gap: 10px;
    padding: 12px;
    margin-bottom: 15px;
    background: #f8fafc;
    border: 1px solid #e5e7eb;
    border-radius: 7px;
    align-items: center;
} */

    .meeting-notes-booking-details {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px 12px;
    padding: 12px;
    margin-bottom: 15px;
    background: #f8fafc;
    border: 1px solid #e5e7eb;
    border-radius: 7px;
    align-items: center;
}

/* Booking ID and Customer Name */
#meetingBookingId,
#meetingCustomerName {
    display: inline-flex;
    align-items: center;
    width: fit-content;
    max-width: 100%;
    padding: 4px 8px;
    border-radius: 5px;
    background: #eef2f7;
    border: 1px solid #dbe2ea;
    color: #334155;
    font-size: 12px;
    font-weight: 600;
    overflow-wrap: anywhere;
}

/* .meeting-notes-detail {
    display: flex;
    flex-direction: column;
    gap: 5px;
    min-width: 0;
} */

    .meeting-notes-detail {
    display: flex;
    flex-direction: column;
    gap: 6px;
    min-width: 0;
}

.meeting-notes-detail strong {
    display: block;
    font-size: 12px;
    color: #333;
    overflow-wrap: anywhere;
}

.meeting-notes-detail .detail-label {
    font-size: 12px;
    color: #6b7280;
    white-space: nowrap;
}


.meeting-notes-total {
    color: #198754 !important;
}

/* Notes History */
.meeting-notes-history {
    margin-top: 12px;
}

.meeting-notes-history-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 9px;
}

.meeting-notes-history h5,
.meeting-notes-add-section h5 {
    font-size: 14px;
    font-weight: 600;
    margin: 0;
    color: #263445;
}

.meeting-notes-history-label {
    font-size: 11px;
    color: #888;
}

#meetingNotesList {
    max-height: 200px;
    overflow-y: auto;
    padding-right: 5px;
}

.meeting-note-item {
    padding: 10px 12px;
    margin-bottom: 8px;
    background: #f8fafc;
    border: 1px solid #e5e7eb;
    border-radius: 6px;
}

.meeting-note-date {
    color: #6b7280;
    font-size: 11px;
    margin-bottom: 5px;
}

.meeting-note-text {
    color: #333;
    font-size: 14px;
    line-height: 1.45;
    white-space: pre-wrap;
    overflow-wrap: anywhere;
}

/* Empty State */
.meeting-notes-empty {
    text-align: center;
    padding: 18px 12px;
    color: #6b7280;
    background: #f8fafc;
    border: 1px dashed #ddd;
    border-radius: 6px;
}

.meeting-notes-empty strong {
    display: block;
    color: #374151;
    margin-bottom: 4px;
    font-size: 13px;
}

.meeting-notes-empty p {
    margin: 0;
    font-size: 12px;
}

/* Add Note */
.meeting-notes-add-section {
    margin-top: 14px;
    padding-top: 13px;
    border-top: 1px solid #e5e7eb;
}

.meeting-notes-add-section h5 {
    margin-bottom: 9px;
}

.meeting-notes-textarea {
    width: 100%;
    min-height: 80px;
    padding: 9px 11px;
    border: 1px solid #ced4da;
    border-radius: 6px;
    font-size: 13px;
    resize: vertical;
    box-sizing: border-box;
}

.meeting-notes-textarea:focus {
    outline: none;
    border-color: #80bdff;
    box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.1);
}


.meeting-notes-save {
    padding: 8px 16px;
    border: none;
    border-radius: 5px;
    background: #198754;
    color: #fff;
    font-size: 12px;
    cursor: pointer;
    white-space: nowrap;
}

.meeting-notes-save:hover {
    background: #157347;
}

.meeting-notes-save:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}


/* Responsive */
@media (max-width: 576px) {
    .meeting-notes-dialog {
        max-height: 90vh;
    }

    .meeting-notes-body {
        padding: 12px;
    }

    .meeting-notes-booking-details {
         grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .meeting-notes-footer {
        align-items: stretch;
        flex-direction: column;
    }

    .meeting-notes-save,
    .meeting-notes-cancel {
        width: 100%;
    }
}



.gm-overlay{position:fixed;top:0;left:0;right:0;bottom:0;z-index:100000;background:rgba(17,24,39,.55);display:none;align-items:center;justify-content:center;padding:16px}
.gm-overlay.is-open{display:flex}
.gm-box{background:#fff;border-radius:14px;width:100%;max-width:460px;box-shadow:0 20px 60px rgba(0,0,0,.35);overflow:hidden;animation:gm-pop .15s ease-out}
@keyframes gm-pop{from{transform:translateY(8px) scale(.97);opacity:0}to{transform:none;opacity:1}}
.gm-head{display:flex;gap:14px;align-items:center;padding:18px 20px 6px}
.gm-icon{flex:0 0 auto;width:44px;height:44px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:24px;font-weight:700;color:#fff;background:#0d6efd}
.gm-box.t-danger .gm-icon{background:#dc3545}.gm-box.t-success .gm-icon{background:#198754}.gm-box.t-secondary .gm-icon{background:#6c757d}
.gm-title{font-size:19px;font-weight:700;margin:0;line-height:1.25}
.gm-body{padding:6px 20px 4px;color:#444;font-size:14px}
.gm-body p{margin:6px 0;white-space:pre-line}
.gm-points{margin:8px 0 6px;padding-left:18px;color:#555;font-size:13px}
.gm-warn{background:#fff3cd;border:1px solid #ffe69c;color:#7a5a00;border-radius:8px;padding:8px 10px;font-size:13px;margin:8px 0}
.gm-label{display:block;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.4px;color:#6c757d;margin:10px 0 4px}
.gm-text{width:100%;border:1px solid #ced4da;border-radius:8px;padding:8px 10px;font-size:14px;resize:vertical;min-height:62px}
.gm-text:focus{outline:2px solid #86b7fe;border-color:#86b7fe}
.gm-chips{display:flex;flex-wrap:wrap;gap:6px;margin-top:6px}
.gm-chip{border:1px solid #ced4da;background:#f8f9fa;border-radius:14px;padding:2px 10px;font-size:12px;cursor:pointer}
.gm-chip:hover{background:#e9ecef}
.gm-meta{font-size:12px;color:#6c757d;margin-top:8px}
.gm-hint{font-size:12px;margin-top:4px;color:#b02a37}
.gm-hint.is-ok{color:#198754}
.gm-foot{display:flex;justify-content:flex-end;gap:10px;padding:14px 20px 18px}
.gm-foot button{border:0;border-radius:8px;padding:9px 16px;font-size:14px;font-weight:600;cursor:pointer}
.gm-cancel{background:#e9ecef;color:#333}
.gm-ok{background:#0d6efd;color:#fff}
.gm-box.t-danger .gm-ok{background:#dc3545}.gm-box.t-success .gm-ok{background:#198754}.gm-box.t-secondary .gm-ok{background:#6c757d}
.gm-ok:disabled{opacity:.45;cursor:not-allowed}
.gt-wrap{position:fixed;top:78px;right:16px;z-index:100001;display:flex;flex-direction:column;gap:10px;max-width:380px}
.gt{display:flex;gap:10px;align-items:flex-start;background:#fff;border-left:5px solid #0d6efd;border-radius:8px;box-shadow:0 8px 24px rgba(0,0,0,.2);padding:11px 14px;font-size:13.5px;animation:gm-pop .15s ease-out}
.gt.t-success{border-left-color:#198754}.gt.t-danger{border-left-color:#dc3545}.gt.t-warning{border-left-color:#f0ad00}
.gt button{margin-left:auto;border:0;background:none;font-size:20px;line-height:1;cursor:pointer;color:#888}
CSS
);

// flash messages of this page are shown as toasts (the popup result), and cleared so they are not shown twice
$gmFlashes = [];
foreach (Yii::$app->session->getAllFlashes(true) as $gmType => $gmMsgs) {
    foreach ((array)$gmMsgs as $gmMsg) {
        $gmFlashes[] = ['type' => $gmType, 'msg' => strip_tags((string)$gmMsg)];
    }
}
$this->registerJs('window.__gateFlashes = ' . \yii\helpers\Json::htmlEncode($gmFlashes) . ';', View::POS_HEAD);
$this->registerJs(<<<'JS'
(function () {
  var REASONS_ON  = ['Fire alarm', 'Medical emergency', 'Police / security incident', 'Gate or barrier fault', 'Drill / test'];
  var REASONS_OFF = ['All clear', 'False alarm', 'Drill finished', 'Gate fault fixed'];
  var overlay, box, lastFocus, pending;
  var activeTa = null;   // the reason box of the popup that is open (null = no reason box)

  function h(tag, cls, text) { var e = document.createElement(tag); if (cls) { e.className = cls; } if (text) { e.textContent = text; } return e; }

  function close() {
    if (overlay) { overlay.classList.remove('is-open'); }
    pending = null;
    if (lastFocus && lastFocus.focus) { lastFocus.focus(); }
  }

  function open(btn) {
    lastFocus = btn;
    pending = btn;
    var tone = btn.getAttribute('data-tone') || 'primary';
    var mode = btn.getAttribute('data-reason') || '';          // '' | 'optional' | 'required'
    if (!overlay) {
      overlay = h('div', 'gm-overlay');
      // a click outside closes the popup, but not while a reason has been typed (use Cancel for that)
      overlay.addEventListener('mousedown', function (e) { if (e.target === overlay && !(activeTa && activeTa.value.trim() !== '')) { close(); } });
      document.body.appendChild(overlay);
    }
    overlay.innerHTML = '';
    box = h('div', 'gm-box t-' + tone);
    box.setAttribute('role', 'dialog'); box.setAttribute('aria-modal', 'true');

    var head = h('div', 'gm-head');
    head.appendChild(h('div', 'gm-icon', tone === 'danger' ? '!' : (tone === 'success' ? '\u2713' : 'i')));
    var title = h('h3', 'gm-title', btn.getAttribute('data-title') || 'Are you sure?');
    title.id = 'gm-title'; box.setAttribute('aria-labelledby', 'gm-title');
    head.appendChild(title);
    box.appendChild(head);

    var body = h('div', 'gm-body');
    body.appendChild(h('p', '', btn.getAttribute('data-message') || ''));
    var pts = (btn.getAttribute('data-points') || '').split('|').filter(Boolean);

    if (pts.length) {
        var ul = h('ul', 'gm-points');

        pts.forEach(function (t) {
            var li = h('li', '');

            if (t.indexOf('Records to export:') === 0) {
                var strong = document.createElement('strong');
                strong.textContent = t;
                li.appendChild(strong);
            } else {
                li.textContent = t;
            }

            ul.appendChild(li);
        });

        body.appendChild(ul);
    }
    if (btn.getAttribute('data-warning')) { body.appendChild(h('div', 'gm-warn', btn.getAttribute('data-warning'))); }

    var ta = null, ok;
    activeTa = null;
    if (mode) {
      body.appendChild(h('label', 'gm-label', btn.getAttribute('data-reason-label') || (mode === 'required' ? 'Reason (required)' : 'Note (optional)')));
      ta = h('textarea', 'gm-text'); ta.maxLength = 150; ta.id = 'gm-reason';
      ta.placeholder = btn.getAttribute('data-reason-placeholder') || (mode === 'required' ? 'Why is emergency mode needed? (min 3 characters)' : 'For example: all clear');
      body.appendChild(ta);
      activeTa = ta;
      var hint = null;
        if (mode === 'required') {
        hint = h('div', 'gm-hint', 'Minimum 3 characters needed to enable the button (0/3)');
        body.appendChild(hint);
        }
      var chips = h('div', 'gm-chips');
      var chipList = (btn.getAttribute('data-chips') || '').split('|').filter(Boolean);
      if (!chipList.length) { chipList = (mode === 'required' ? REASONS_ON : REASONS_OFF); }
      chipList.forEach(function (t) {
        var c = h('button', 'gm-chip', t); c.type = 'button';
        c.addEventListener('click', function () { ta.value = t; sync(); ta.focus(); });
        chips.appendChild(c);
      });
      body.appendChild(chips);
    }
    
    
    box.appendChild(body);

    var foot = h('div', 'gm-foot');
    var cancel = h('button', 'gm-cancel', 'Cancel'); cancel.type = 'button';
    ok = h('button', 'gm-ok', btn.getAttribute('data-ok') || 'Confirm'); ok.type = 'button';
    foot.appendChild(cancel); foot.appendChild(ok);
    box.appendChild(foot);
    overlay.appendChild(box);

    function sync() {
    var len = ta ? ta.value.trim().length : 0;
    ok.disabled = (mode === 'required' && len < 3);
    if (hint) {
        if (len < 3) {
        hint.className = 'gm-hint';
        hint.textContent = 'Minimum 3 characters needed to enable the button (' + len + '/3)';
        } else {
        hint.className = 'gm-hint is-ok';
        hint.textContent = '\u2713 Good, you can now confirm.';
        }
    }
    }
    if (ta) { ta.addEventListener('input', sync); sync(); }

    cancel.addEventListener('click', close);
    ok.addEventListener('click', function () {
    if (ok.disabled || !pending) { return; }

    var form = pending.form;

    if (ta) {
        var hid = form.querySelector('input[name="reason"]');
        if (!hid) {
            hid = document.createElement('input');
            hid.type = 'hidden';
            hid.name = 'reason';
            form.appendChild(hid);
        }
        hid.value = ta.value.trim();
    }

    // CSV download does not reload the current page
    if (pending.hasAttribute('data-download-confirm')) {
            form.submit();
            close();
            return;
        }

        ok.disabled = true;
        cancel.disabled = true;
        ok.textContent = 'Sending...';
        form.submit();
    });
    box.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') { if (!(ta && ta.value.trim() !== '')) { close(); } return; }   // Esc does not close while a reason is typed
      if (e.key === 'Tab') {                                   // keep Tab inside the popup
        var f = box.querySelectorAll('button:not([disabled]), textarea');
        if (!f.length) { return; }
        var first = f[0], last = f[f.length - 1];
        if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
        else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
      }
    });

    overlay.classList.add('is-open');
    (ta || (tone === 'danger' ? cancel : ok)).focus();
  }

  // capture phase: runs before any other click handler on the button
  document.addEventListener('click', function (e) {
    var b = e.target.closest ? e.target.closest('[data-gate-confirm]') : null;
    if (!b) { return; }
    e.preventDefault(); e.stopPropagation();
    open(b);
  }, true);

  // toasts for the result of an action
  var list = window.__gateFlashes || [];
  if (list.length) {
    var wrap = h('div', 'gt-wrap');
    list.forEach(function (f) {
      var t = h('div', 'gt t-' + f.type);
      t.setAttribute('role', 'status');
      t.appendChild(h('div', '', f.msg));
      var x = h('button', '', '\u00d7'); x.type = 'button'; x.setAttribute('aria-label', 'Close');
      x.addEventListener('click', function () { t.remove(); });
      t.appendChild(x);
      wrap.appendChild(t);
      if (f.type !== 'danger') { setTimeout(function () { t.remove(); }, 8000); }   // red ones stay until closed
    });
    document.body.appendChild(wrap);
  }
})();
JS
, View::POS_END);

// Tab loader: the tabs are normal links (the page reloads), so show that something is happening
$this->registerJs(<<<'TABJS'
(function () {
  var bar = document.getElementById('gate-loadbar');
  var box = document.getElementById('gate-tab-loader');
  var text = document.getElementById('gate-tab-loader-text');
  var tabs = document.querySelector('.gate-tabs');
  var current = null, timer = null;
  if (!bar || !box || !tabs) { return; }

  function stop() {
    bar.classList.remove('is-on');
    box.hidden = true;
    tabs.classList.remove('is-loading');
    if (current) { current.classList.remove('is-loading'); current.removeAttribute('aria-busy'); current = null; }
    if (timer) { clearTimeout(timer); timer = null; }
  }
  function start(link) {
    current = link;
    link.classList.add('is-loading');
    link.setAttribute('aria-busy', 'true');
    tabs.classList.add('is-loading');
    text.textContent = 'Loading ' + (link.getAttribute('data-gate-tab') || 'data') + '...';
    bar.classList.add('is-on');
    box.hidden = false;
    timer = setTimeout(stop, 20000);   // safety: never leave the loader stuck if the page does not load
  }

  document.addEventListener('click', function (e) {
    var a = e.target.closest ? e.target.closest('a[data-gate-tab]') : null;
    if (!a || a.classList.contains('active') || e.defaultPrevented) { return; }
    if (e.button !== 0 || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) { return; }   // new tab / window: no loader
    start(a);
  });
  // coming back with the browser Back button can show the page from cache with the loader still on
  window.addEventListener('pageshow', function (e) { if (e.persisted) { stop(); } });
})();
TABJS
, View::POS_END);

if ($tab !== 'commands') {
    $this->registerCss(<<<'CSS'
.acp-rangebar{display:flex;flex-wrap:wrap;align-items:center;gap:8px 8px;background:#fff;border:1px solid #e3e6ea;border-radius:8px;padding:8px 12px;margin-bottom:10px}
.acp-rangebar a.acp-chip{color:#333;text-decoration:none;cursor:pointer;padding:3px 11px}
.acp-rangebar a.acp-chip:hover{background:#dde3ea}
.acp-rangebar a.acp-chip.is-active{background:#0d6efd;color:#fff}
.acp-rangebar .acp-spacer{flex:1 1 auto}
.acp-custom{flex-basis:100%;display:none;align-items:center;flex-wrap:wrap;gap:8px 10px;border-top:1px dashed #e3e6ea;padding-top:8px;margin-top:2px}
.acp-custom.is-open{display:flex}
.acp-custom label{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.4px;color:#8a949e;margin:0}
.acp-custom input[type=date]{width:auto;min-width:150px}
.acp-rangenote{font-size:11.5px;color:#6c757d;margin:-4px 0 10px}
.acp-range{display:flex;flex-direction:column;gap:3px}
.acp-range small{font-size:10px;color:#8a949e;text-transform:uppercase;letter-spacing:.4px}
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

    $noteCounts = [];

    if ($bookingIds) {
        $noteCounts = \common\models\BookingMeetingNote::find()
            ->select([
                'booking_id',
                'note_count' => 'COUNT(*)',
            ])
            ->where(['booking_id' => $bookingIds])
            ->groupBy('booking_id')
            ->indexBy('booking_id')
            ->asArray()
            ->all();
    }

    if ($bookingIds) {
        $guests = Bookings::find()
            ->select(['id', 'booking_person_first_name', 'booking_person_last_name', 'visit_date', 'return_date','anpr_meeting_status'])
            ->where(['id' => $bookingIds])
            ->asArray()
            ->indexBy('id')
            ->all();
    }

    // Gate vehicle category (staff / emergency / supplier / other) for the plates on this page, read live from gate_vehicle
    $plateTypes = [];
    $pagePlateKeys = [];
    foreach ($events->getModels() as $evRow) {
        $pk = PlateHelper::matchKey((string)$evRow->plate_read);
        if ($pk !== '') {
            $pagePlateKeys[$pk] = true;
        }
    }
    if ($pagePlateKeys) {
        foreach (\common\models\GateVehicle::find()->select(['plate', 'category'])->asArray()->all() as $gvRow) {
            $gk = PlateHelper::matchKey($gvRow['plate']);
            if ($gk !== '' && isset($pagePlateKeys[$gk])) {
                $plateTypes[$gk] = $gvRow['category'];
            }
        }
    }
    $typeBadge = function ($plate) use ($plateTypes, $catBadge) {
        $type = $plateTypes[PlateHelper::matchKey((string)$plate)] ?? null;
        return $type ? '<div style="margin-top:2px;line-height:1">' . $catBadge($type) . '</div>' : '';
    };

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
            <?= $this->render('//gate/_test_mode_banner') ?>

            <?php if ($stats): ?>
                <?php
                $today = $stats['today'];
                $evUrl = function (array $f) use ($today) {
                    $q = ['index', 'tab' => 'events', 'AnprEventSearch[date_from]' => $today, 'AnprEventSearch[date_to]' => $today];
                    foreach ($f as $k => $v) {
                        $q['AnprEventSearch[' . $k . ']'] = $v;
                    }
                    return $q;
                };
                $anyEmergency = false;
                foreach ($devices as $dv) {
                    if ($dv->emergency_mode) {
                        $anyEmergency = true;
                    }
                }
                ?>

                <?php if ($anyEmergency): ?>
                    <div class="acp-emerg-banner">
                        <i class="bi bi-exclamation-octagon-fill"></i>
                        <b>EMERGENCY MODE IS ON</b> - both gates are open for every car. Switch it off in the Gate PC box below.
                        <?php foreach ($emergencyInfo ?? [] as $ei): ?>
                            <br><small>Switched on by <b><?= Html::encode($ei['by']) ?></b><?= $ei['reason'] !== '' ? ' - reason: <b>' . Html::encode($ei['reason']) . '</b>' : '' ?></small>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <!-- Live numbers: the 4 that matter most -->
                <div class="acp-stats acp-stats-main">

                    <a class="acp-stat s-onsite" href="#acp-onsite" data-open="acp-onsite" title="Vehicles inside the site right now. Click to see who.">
                        <i class="bi bi-car-front-fill acp-stat-icon"></i>
                        <p class="acp-stat-label">On site now</p>
                        <div class="acp-stat-num"><?= (int)$stats['on_site'] ?><small>vehicles</small></div>
                        <p class="acp-stat-sub"><b><?= (int)$stats['on_site_guests'] ?></b> guests &middot; <b><?= (int)$stats['on_site_dogs'] ?></b> dog<?= $stats['on_site_dogs'] == 1 ? '' : 's' ?> &middot; <?= (int)$stats['on_site_bookings'] ?> bookings</p>
                    </a>

                    <?= Html::a(
                        '<i class="bi bi-box-arrow-in-right acp-stat-icon"></i>'
                        . '<p class="acp-stat-label">Arrived today</p>'
                        . '<div class="acp-stat-num">' . (int)$stats['arrived'] . '<small>of ' . (int)$stats['expected_total'] . '</small></div>'
                        . '<p class="acp-stat-sub">bookings that have driven in</p>',
                        $evUrl(['direction' => 'entry', 'decision' => 'opened']),
                        ['class' => 'acp-stat s-arrived', 'title' => 'Show today\'s entries']
                    ) ?>

                    <a class="acp-stat s-expected" href="#acp-expected" data-open="acp-expected" title="Bookings arriving today that have not driven in yet.">
                        <i class="bi bi-hourglass-split acp-stat-icon"></i>
                        <p class="acp-stat-label">Still expected</p>
                        <div class="acp-stat-num"><?= (int)$stats['expected'] ?><small>left</small>
                            <?php if ($stats['late'] > 0): ?><span class="acp-late-pill" title="Booked for an earlier day, not arrived yet">+<?= (int)$stats['late'] ?> late</span><?php endif; ?>
                        </div>
                        <p class="acp-stat-sub"><b><?= (int)$stats['expected_guests'] ?></b> guests still to arrive today
                            <?php if ($stats['not_open_yet'] > 0): ?><br>gate opens <?= Html::encode(date('H:i', strtotime($stats['expected_first_open']))) ?> (<?= (int)$stats['not_open_yet'] ?> not yet allowed in)<?php endif; ?>
                            <?php if ($stats['missed'] > 0): ?><br><span style="color:#dc3545"><?= (int)$stats['missed'] ?> missed - entry time is over</span><?php endif; ?></p>
                    </a>

                    <?= Html::a(
                        '<i class="bi bi-slash-circle acp-stat-icon"></i>'
                        . '<p class="acp-stat-label">Denied today</p>'
                        . '<div class="acp-stat-num">' . (int)$stats['denied'] . '</div>'
                        . '<p class="acp-stat-sub"><b>' . (int)$stats['denied_plates'] . '</b> plates &middot; '
                        . (int)$stats['denied_entry'] . ' entry / ' . (int)$stats['denied_exit'] . ' exit</p>',
                        $evUrl(['decision' => 'denied']),
                        ['class' => 'acp-stat s-denied' . ($stats['denied'] ? '' : ' is-zero'), 'title' => 'Show today\'s denied reads']
                    ) ?>

                </div>

                <!-- Live numbers: the rest, smaller -->
                <div class="acp-stats acp-stats-sm">

                    <div class="acp-stat s-leaving" title="On-site vehicles whose booking ends today">
                        <p class="acp-stat-label">Leaving today</p>
                        <div class="acp-stat-num"><?= (int)$stats['leaving_today'] ?><small>vehicles</small></div>
                        <p class="acp-stat-sub"><?= (int)$stats['leaving_bookings'] ?> bookings end today</p>
                    </div>

                    <?php if ($stats['has_exit']): ?>
                        <?= Html::a(
                            '<p class="acp-stat-label">Departed today</p>'
                            . '<div class="acp-stat-num">' . (int)$stats['departed'] . '<small>vehicles</small></div>'
                            . '<p class="acp-stat-sub">drove out via exit gate</p>',
                            $evUrl(['direction' => 'exit', 'decision' => 'opened']),
                            ['class' => 'acp-stat s-departed', 'title' => 'Show today\'s exits']
                        ) ?>
                    <?php endif; ?>

                    <?php foreach ([
                        ['staff',     'Staff',                 's-staff',     'staff'],
                        ['emergency', 'Emergency vehicles',    's-emergency', 'emergency'],
                        ['supplier',  'Suppliers &amp; other', 's-supplier',  'supplier / other'],
                    ] as [$cat, $label, $cls, $what]): ?>
                        <?= Html::a(
                            '<p class="acp-stat-label">' . $label . '</p>'
                            . '<div class="acp-stat-num">' . (int)$stats[$cat . '_on_site'] . '<small>on site</small></div>'
                            . '<p class="acp-stat-sub">of <b>' . (int)$stats[$cat . '_registered'] . '</b> registered ' . $what . '</p>',
                            ['gate-vehicle/index'],
                            ['class' => 'acp-stat ' . $cls, 'title' => 'Open Staff & Emergency Vehicles']
                        ) ?>
                    <?php endforeach; ?>

                    <?= Html::a(
                        '<p class="acp-stat-label">Manual opens</p>'
                        . '<div class="acp-stat-num">' . (int)$stats['manual'] . '</div>'
                        . '<p class="acp-stat-sub"><b>' . (int)$stats['manual_entry'] . '</b> entry / <b>' . (int)$stats['manual_exit'] . '</b> exit confirmed'
                        . ($stats['manual_waiting'] ? '<br>' . (int)$stats['manual_waiting'] . ' waiting for gate PC' : '')
                        . ($stats['manual_failed'] ? '<br><span style="color:#dc3545">' . (int)$stats['manual_failed'] . ' failed</span>' : '')
                        . '</p>',
                        ['index', 'tab' => 'commands'],
                        ['class' => 'acp-stat s-manual', 'title' => 'Show gate commands']
                    ) ?>

                </div>

                <!-- UI-only layout: live status and last read on row one; gate settings on row two -->
                <div class="acp-infobar">
                    <div class="acp-info-row acp-info-row-top">
                        <div class="acp-info-item">
                            <?php if ($gatePcOnline): ?>
                                <span class="acp-live-label">
                                    <span class="acp-live-dot" aria-hidden="true"></span>LIVE
                                </span>
                            <?php else: ?>
                                <span style="color:#dc3545;font-weight:800;">OFFLINE</span>
                            <?php endif; ?>
                            
                            <span>Updated <b class="acp-updated-time"><?= Html::encode(date('H:i', strtotime($stats['generated_at']))) ?></b> <?= Html::encode($campTz) ?></span>
                            <span class="acp-refresh-pill">Auto-refresh · 1 min</span>
                            <?= Html::a('<span class="acp-refresh-icon" aria-hidden="true">↻</span> Refresh now', ['index', 'tab' => $tab], ['class' => 'acp-refresh-now']) ?>
                        </div>
                        <?php if ($stats['last_read']): $lr = $stats['last_read']; ?>
                            <div class="acp-info-item">
                                <span class="acp-info-label">Last read</span>
                                <?= $plateBadge($lr['plate_read']) ?>
                                <span><?= $lr['direction'] === 'exit' ? 'Exit' : 'Entry' ?></span>
                                <?php $readDecisionClass = strtolower((string)$lr['decision']); ?>
                                <span class="acp-read-result <?= in_array($readDecisionClass, ['opened', 'denied', 'manual'], true) ? 'is-' . $readDecisionClass : 'is-other' ?>"><?= Html::encode($lr['decision']) ?></span>
                                <span class="text-muted"><?= Html::encode($niceTime($lr['read_at'])) ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="acp-info-row acp-gate-settings-row" title="These numbers follow the values saved in Gate Settings">
                        <span class="acp-info-label"><span class="acp-settings-icon" aria-hidden="true">⚙</span> Gate settings</span>
                        <span class="acp-chip">Entry from <b><?= Html::encode(substr($stats['settings']['entry_from'], 0, 5)) ?></b></span>
                        <span class="acp-chip">Entry until <b><?= Html::encode(substr($stats['settings']['entry_until'], 0, 5)) ?></b></span>
                        <span class="acp-chip"><b>+<?= (int)$stats['settings']['extra_hours'] ?>h</b> to leave</span>
                        <span class="acp-chip">Exit rule <b><?= Html::encode($stats['settings']['exit_policy']) ?></b></span>
                        <?= Html::a('<i class="bi bi-sliders" aria-hidden="true"></i> Change', ['gate-settings/index'], ['class' => 'acp-settings-change']) ?>
                    </div>
                    <?php if ($stats['settings']['exit_policy'] === 'Booked' && (int)$stats['settings']['extra_hours'] < \backend\models\GateSettingsForm::EXIT_GRACE_WARN_BELOW): ?>
                        <div class="acp-exit-warn" role="alert">
                            <span aria-hidden="true">⚠</span>
                            <span><b>Warning:</b> exit rule is "Booked" with only <b>+<?= (int)$stats['settings']['extra_hours'] ?>h</b> to leave. A guest who leaves even a minute after <b><?= Html::encode(substr($stats['settings']['entry_until'], 0, 5)) ?></b> on the leaving day is locked out at the exit gate.</span>
                            <?= Html::a('Change', ['gate-settings/index'], ['class' => 'acp-settings-change']) ?>
                        </div>
                    <?php endif; ?>
                    <?php
                    try {
                        $overstayOpen = (int)\common\models\GateOverstay::find()->where(['status' => 'open'])->count();
                    } catch (\Throwable $e) {
                        $overstayOpen = null; // migration not run yet
                    }
                    if ($overstayOpen !== null): ?>
                        <div class="acp-info-row acp-gate-settings-row" title="Cars still on site after the stay ended">
                            <span class="acp-info-label"><span class="acp-settings-icon" aria-hidden="true">⚠</span> Overstays</span>
                            <span class="acp-chip"><b><?= $overstayOpen ?></b> still on site</span>
                            <?= Html::a('<i class="bi bi-exclamation-triangle" aria-hidden="true"></i> View', ['gate-overstay/index'], ['class' => 'acp-settings-change']) ?>
                        </div>
                    <?php endif; ?>
                    <?php if ($stats['no_reg'] > 0): ?>
                        <div class="acp-info-row" title="Not counted above because the ANPR gate cannot recognise them">
                            <span class="acp-info-label">Note</span>
                            <span><?= (int)$stats['no_reg'] ?> booking<?= $stats['no_reg'] == 1 ? '' : 's' ?> arriving today without a vehicle registration</span>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- Gate PC: status + controls in one compact bar per device -->
            <?php foreach ($devices as $d): ?>
                <div class="acp-device<?= $d->emergency_mode ? ' is-emergency' : '' ?>">

                    <?php if ($d->offline_alert_at): ?>
                        <?php $stillOffline = !$d->isOnline(); ?>
                        <!-- red = gate PC is offline right now, amber = it was offline but is back (alert clears on the next check) -->
                        <div class="alert <?= $stillOffline ? 'alert-danger' : 'alert-warning' ?> mb-3">
                            <strong>
                                <i class="bi <?= $stillOffline ? 'bi-exclamation-octagon-fill' : 'bi-exclamation-triangle-fill' ?>"></i>
                                <?= $stillOffline ? 'Gate PC is OFFLINE.' : 'Gate PC was offline - it is back online now.' ?>
                            </strong>
                            <small> Alert email sent at: <?= Html::encode($d->offline_alert_at) ?></small>
                        </div>
                    <?php endif; ?>

                    <div class="acp-device-row">
                        <div class="acp-device-info">
                            <div class="acp-device-name"><i class="bi bi-hdd-network"></i> <?= Html::encode($d->name) ?>
                                <?= $d->isOnline()
                                    ? '<span class="badge bg-success badge-success">Online</span>'
                                    : '<span class="badge bg-danger badge-danger">Offline</span>' ?>
                            </div>
                            <small class="text-muted">Last seen: <?= Html::encode($d->last_seen_at ? $toCampsite($d->last_seen_at) : 'never') ?></small>
                        </div>

                        <div class="acp-device-actions">
                            <?= Html::beginForm(['open', 'id' => $d->id, 'gate' => 'entry'], 'post') ?>
                                <?= Html::submitButton('Open entry gate', $gm('primary', 'Open the ENTRY gate?',
                                    'The entry barrier will lift once, within a few seconds.', 'Open entry gate', ['class' => 'btn btn-primary'], $d,
                                    ['reason' => 'required', 'reason-label' => 'Reason (required)',
                                     'reason-placeholder' => 'Why is the entry gate being opened? (min 3 characters)',
                                     'chips' => 'Guest without a booking|Plate not read by the camera|Delivery or contractor|Staff or emergency vehicle|Test',
                                     'points' => 'The barrier lifts once|It is logged with your name and the reason'])) ?>
                            <?= Html::endForm() ?>

                            <?php if ($hasExit): ?>
                                <?= Html::beginForm(['open', 'id' => $d->id, 'gate' => 'exit'], 'post') ?>
                                    <?= Html::submitButton('Open exit gate', $gm('secondary', 'Open the EXIT gate?',
                                        'The exit barrier will lift once, within a few seconds.', 'Open exit gate', ['class' => 'btn btn-secondary'], $d,
                                        ['reason' => 'required', 'reason-label' => 'Reason (required)',
                                         'reason-placeholder' => 'Why is the exit gate being opened? (min 3 characters)',
                                         'chips' => 'Overstay - guest paid at reception|Plate not read by the camera|Delivery or contractor leaving|Staff or emergency vehicle|Test',
                                         'points' => 'The barrier lifts once|It is logged with your name and the reason'])) ?>
                                <?= Html::endForm() ?>
                            <?php endif; ?>
                        </div>

                        <div class="acp-device-emerg">
                            <?php if ($d->emergency_mode): ?>
                                <span class="acp-emerg-text"><b>EMERGENCY MODE ON</b> since <?= Html::encode($d->emergency_set_at) ?>
                                    <?php if (!empty($emergencyInfo[$d->id])): ?><br>by <?= Html::encode($emergencyInfo[$d->id]['by']) ?><?= $emergencyInfo[$d->id]['reason'] !== '' ? ': ' . Html::encode($emergencyInfo[$d->id]['reason']) : '' ?><?php endif; ?></span>
                                <?= Html::beginForm(['emergency', 'id' => $d->id, 'on' => 0], 'post') ?>
                                    <?= Html::submitButton('Switch emergency mode OFF', $gm('success', 'Switch OFF emergency mode?',
                                        'The gates go back to normal rules.', 'Yes, switch OFF', ['class' => 'btn btn-success'], $d,
                                        ['reason' => 'optional', 'points' => 'Only booked vehicles, staff and emergency vehicles can pass again|The switch-off is logged with your name'])) ?>
                                <?= Html::endForm() ?>
                            <?php else: ?>
                                <?= Html::beginForm(['emergency', 'id' => $d->id, 'on' => 1], 'post') ?>
                                    <?= Html::submitButton('EMERGENCY: open gates for all', $gm('danger', 'Switch ON emergency mode?',
                                        'Use this only in a real emergency or a planned drill.', 'Yes, switch ON emergency mode', ['class' => 'btn btn-danger'], $d,
                                        ['reason' => 'required', 'points' => 'Both barriers open now|Every vehicle can come in and go out until you switch it off|Booking and plate checks are ignored|It is logged with your name and the reason'])) ?>
                                <?= Html::endForm() ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

            <?php if ($stats): ?>
                <!-- Who is on site -->
                <details class="acp-panel" id="acp-onsite">
                    <summary>On site now (<?= (int)$stats['on_site'] ?> vehicles, <?= (int)$stats['on_site_guests'] ?> guests, <?= (int)$stats['on_site_dogs'] ?> dog<?= $stats['on_site_dogs'] == 1 ? '' : 's' ?>)</summary>
                    <div class="acp-panel-body">
                        <?php if (!$stats['on_site_list']): ?>
                            <p class="text-muted mb-0">No vehicles on site.</p>
                        <?php else: ?>
                            <table>
                                <thead><tr><th>Vehicle(s)</th><th>Guest</th><th>Booking</th><th>Guests</th><th>Dogs</th><th>First in</th><th>Booking ends</th><th>Must leave by</th></tr></thead>
                                <tbody>
                                <?php
                                // One row per booking (a booking with 2 cars = 1 row, both plates shown); staff etc. stay one row per vehicle.
                                $onSiteRows = [];
                                foreach ($stats['on_site_list'] as $i => $v) {
                                    $rk = $v['booking_id'] ? 'b' . $v['booking_id'] : 'v' . $i;
                                    if (!isset($onSiteRows[$rk])) {
                                        $onSiteRows[$rk] = $v + ['cars' => []];
                                    }
                                    $onSiteRows[$rk]['cars'][] = ['plate' => $v['plate'], 'since' => $v['since']];
                                }
                                foreach ($onSiteRows as $v): ?>
                                    <tr>
                                        <td><?php foreach ($v['cars'] as $car): ?>
                                            <div style="margin-bottom:2px"><?= $plateBadge($car['plate']) ?>
                                                <?php if (count($v['cars']) > 1): ?><small class="text-muted"><?= Html::encode($niceTime($car['since'])) ?></small><?php endif; ?></div>
                                        <?php endforeach; ?></td>
                                        <td><?= $v['booking_id']
                                            ? Html::a(Html::encode($v['name'] !== '' ? $v['name'] : 'Booking #' . $v['booking_id']), ['bookings/view', 'id' => $v['booking_id']])
                                            : $catBadge($v['type'] ?? $v['category'])
                                                . ($v['name'] !== '' ? ' ' . Html::encode($v['name']) : '') ?></td>
                                        <td><?= $v['booking_id'] ? '#' . (int)$v['booking_id'] : '-' ?></td>
                                        <td><?= $v['booking_id'] ? (int)$v['guests'] : '-' ?></td>
                                        <td><?= !$v['booking_id'] ? '-' :  ((int)$v['dogs'] > 0 ? '<b>' . (int)$v['dogs'] . '</b>'  : '<span class="text-muted">0</span>') ?></td>
                                        <td><?= Html::encode($niceTime(min(array_column($v['cars'], 'since')))) ?></td>
                                        <td><?= $v['to'] ? Html::encode($shortDate($v['to'])) : '-' ?></td>
                                        <td><?php if ($v['exit_until']): ?>
                                            <?= Html::encode($niceTime($v['exit_until'])) ?>
                                            <?php if ($v['past_end']): ?><span class="acp-late-pill" style="background:#f8d7da;color:#842029;border-color:#f1aeb5">Stay over</span><?php endif; ?>
                                        <?php else: ?>-<?php endif; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>
                    </div>
                </details>

                <!-- Still to arrive -->
                <details class="acp-panel" id="acp-expected">
                    <summary>Still expected today (<?= (int)$stats['expected'] ?><?= $stats['late'] ? ', + ' . (int)$stats['late'] . ' late' : '' ?><?= $stats['missed'] ? ', ' . (int)$stats['missed'] . ' missed' : '' ?>)</summary>
                    <div class="acp-panel-body">
                        <?php if (!$stats['expected_list'] && !$stats['late_list'] && !$stats['missed_list']): ?>
                            <p class="text-muted mb-0">Everyone booked in for today has arrived.</p>
                        <?php else: ?>
                            <table>
                                <thead><tr><th>Vehicle</th><th>Guest</th><th>Booking</th><th>Guests</th><th>Dogs</th><th>Arrival</th><th>Can enter</th><th>Leaves</th></tr></thead>
                                <tbody>
                                <?php foreach ([['expected_list', ''], ['late_list', 'late'], ['missed_list', 'missed']] as [$listKey, $isLate]): ?>
                                    <?php foreach ($stats[$listKey] as $b): ?>
                                        <tr>
                                            <td><?php foreach ($b['plates'] as $pl) { echo $plateBadge($pl) . ' '; } ?></td>
                                            <td><?= Html::a(Html::encode($b['name'] !== '' ? $b['name'] : 'Booking #' . $b['booking_id']), ['bookings/view', 'id' => $b['booking_id']]) ?></td>
                                            <td>#<?= (int)$b['booking_id'] ?></td>
                                            <td><?= (int)$b['guests'] ?></td>
                                            <td><?= (int)$b['dogs'] > 0 ? '<b>' . (int)$b['dogs'] . '</b>' : '<span class="text-muted">0</span>' ?></td>
                                            <td><?php if ($isLate === 'late'): ?>
                                                <span class="acp-late-pill">Late - was <?= Html::encode($shortDate($b['from'])) ?></span>
                                            <?php elseif ($isLate === 'missed'): ?>
                                                <span class="acp-late-pill" style="background:#f8d7da;color:#842029;border-color:#f1aeb5">Missed</span>
                                            <?php else: ?>Today<?php endif; ?></td>
                                            <td><?= Html::encode($niceTime($b['entry_from'])) ?> - <?= Html::encode($niceTime($b['entry_to'])) ?></td>
                                            <td><?= Html::encode($shortDate($b['to'])) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>
                    </div>
                </details>

                <?php
                $this->registerJs(<<<'JS'
(function () {
  // Height of whatever is fixed/sticky at the very top of the screen (site menu), so the list title is never hidden under it.
  function topBarHeight() {
    var el = document.elementFromPoint(window.innerWidth / 2, 5);
    while (el && el !== document.body && el !== document.documentElement) {
      var pos = window.getComputedStyle(el).position;
      if (pos === 'fixed' || pos === 'sticky') { return el.getBoundingClientRect().bottom; }
      el = el.parentElement;
    }
    return 0;
  }
  // Open the list and put its title just under the top bar. The title is the anchor, so it lands in the
  // same place however many rows the list has (the rows grow downwards only).
  function openAndScroll(id) {
    var d = document.getElementById(id);
    if (!d) { return; }
    d.open = true;
    var top = d.getBoundingClientRect().top + window.pageYOffset - topBarHeight() - 12;
    window.scrollTo({ top: Math.max(0, top), behavior: 'smooth' });
  }
  // cards "On site" / "Still expected"
  document.addEventListener('click', function (e) {
    var a = e.target.closest ? e.target.closest('a[data-open]') : null;
    if (!a) { return; }
    e.preventDefault(); // no "#..." left in the address bar, so the auto-refresh never jumps back here
    openAndScroll(a.getAttribute('data-open'));
  });
  // opened from a bookmarked / shared link that still has #acp-onsite or #acp-expected
  var h = window.location.hash.replace('#', '');
  if (h === 'acp-onsite' || h === 'acp-expected') {
    if (window.history && history.replaceState) { history.replaceState(null, '', window.location.pathname + window.location.search); }
    setTimeout(function () { openAndScroll(h); }, 150);
  }
  // keep the numbers fresh: reload every 60s, but never while someone is typing, a list is open or a photo is shown
  setInterval(function () {
    var el = document.activeElement;
var typing = el && /^(INPUT|SELECT|TEXTAREA)$/.test(el.tagName);

var lb = document.getElementById('acp-lightbox');
var openList = document.querySelector('details.acp-panel[open]');

var meetingModal = document.getElementById('meetingNotesModal');
var meetingModalOpen = meetingModal && meetingModal.classList.contains('show');

// confirm popup (Open entry gate, Open exit gate, Emergency, Met status, Export CSV)
var confirmPopupOpen = document.querySelector('.gm-overlay.is-open');

if (
    !document.hidden &&
    !typing &&
    !openList &&
    !(lb && lb.classList.contains('open')) &&
    !meetingModalOpen &&
    !confirmPopupOpen
) {
    location.reload();
}
  }, 60000);
})();
JS
                , View::POS_END);
                ?>
            <?php endif; ?>

            <!-- Tabs: one table at a time (plain links, no JavaScript) -->
            <ul class="nav nav-tabs gate-tabs mb-3">
                <li class="nav-item">
                    <?= Html::a(
                        'Gate events <span class=\'badge bg-secondary badge-secondary\'>' . $eventCount . '</span>',
                        ['index', 'tab' => 'events'],
                        ['class' => 'nav-link' . ($tab === 'events' ? ' active' : ''), 'data-gate-tab' => 'Gate events']
                    ) ?>
                </li>
                <li class="nav-item">
                    <?= Html::a(
                        'Gate commands <span class=\'badge bg-secondary badge-secondary\'>' . $commandCount . '</span>',
                        ['index', 'tab' => 'commands'],
                        ['class' => 'nav-link' . ($tab === 'commands' ? ' active' : ''), 'data-gate-tab' => 'Gate commands']
                    ) ?>
                </li>
            </ul>

            <!-- Loader: shown while another tab is loading (see the script at the end of this file) -->
            <div id="gate-loadbar" aria-hidden="true"></div>
            <div id="gate-tab-content" class="gate-tab-content">
            <div id="gate-tab-loader" class="gate-tab-loader" role="status" aria-live="polite" hidden>
                <div class="gate-tab-loader-card">
                    <span class="gate-spin" aria-hidden="true"></span>
                    <span id="gate-tab-loader-text">Loading...</span>
                </div>
            </div>

            <?php if ($tab === "commands"): ?>

           
            <?= GridView::widget([
                'dataProvider' => $commands,
                'filterModel' => $commandSearch,
                'filterUrl' => ['index', 'tab' => 'commands'],
                // "Done" commands get the same green row (left line + hover) as the opened rows in Gate events
                'rowOptions' => fn($c) => ['class' => ($c['display_status'] ?? '') === 'done' ? 'acp-row-opened' : ''],
                // 'options' => ['class' => 'grid-view table-responsive'],
                'emptyText' => 'No gate commands yet.',
                'columns' => [

                    [
                        'attribute' => 'id',
                        'label' => 'ID',
                        'contentOptions' => ['class' => 'narrow-column'],
                        'headerOptions' => [
                            'class' => 'header-narrow',
                            'style' => 'text-align:center; white-space:normal; width:6%;'
                        ],
                    ],

                    [
                        'attribute' => 'created_at',
                        'label' => 'Sent at',
                        'format' => 'raw',
                        'contentOptions' => ['class' => 'narrow-column'],
                        'headerOptions' => [
                            'class' => 'header-narrow',
                            'style' => 'text-align:center; white-space:normal; width:12%;'
                        ],
                        // 10 Dec 2026, with the time under it (shown as stored, no time zone change)
                        'value' => function ($c) {
                            $t = !empty($c['created_at']) ? strtotime($c['created_at']) : false;
                            if (!$t) {
                                return '<span class="text-muted">-</span>';
                            }
                            return Html::encode(date('d M Y', $t))
                                . '<br><small class="text-muted">' . Html::encode(date('H:i:s', $t)) . '</small>';
                        },
                        'filter' => Html::input(
                            'date',
                            'GateCommandSearch[created_at]',
                            Yii::$app->request->get('GateCommandSearch')['created_at'] ?? '',
                            ['class' => 'form-control']
                        ),
                    ],

                    // "By" is hidden (there is only one admin). The username is still saved with every command;
                    // remove the comment marks below to show the column again (and update the column widths).
                    /*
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
                    */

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
                            'style' => 'text-align:center; white-space:normal; width:7%;'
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
                            'style' => 'text-align:center; white-space:normal; width:12%;'
                        ],
                    ],

                    [
                        'attribute' => 'reason',
                        'label' => 'Reason',
                        'value' => fn($c) => ($c['reason'] ?? '') !== '' ? $c['reason'] : '-',
                        'contentOptions' => ['class' => 'narrow-column', 'style' => 'white-space:normal; overflow-wrap:anywhere;'],
                        'headerOptions' => [
                            'class' => 'header-narrow',
                            'style' => 'text-align:center; white-space:normal; width:30%;'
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
                            'style' => 'text-align:center; white-space:normal; width:7%;'
                        ],
                    ],

                    [
                        'attribute' => 'result',
                        'label' => 'Result',
                        'value' => fn($c) => $c['result'] ?: '-',
                        'contentOptions' => ['class' => 'narrow-column', 'style' => 'white-space:normal; overflow-wrap:anywhere;'],
                        'headerOptions' => [
                            'class' => 'header-narrow',
                            'style' => 'text-align:center; white-space:normal; width:26%;'
                        ],
                    ],

                ],
            ]); ?>

            <?php else: ?>

            <?php
            // quick periods (campsite dates) and the CSV export of what the table is showing
            $rgAnpr  = Yii::$app->anpr;
            $rgToday = $rgAnpr->now('Y-m-d');
            $rgYest  = $rgAnpr->now('Y-m-d', '-1 day');
            $rgRanges = [
                'Today'        => [$rgToday, $rgToday],
                'Yesterday'    => [$rgYest, $rgYest],
                'Last 7 days'  => [$rgAnpr->now('Y-m-d', '-6 days'), $rgToday],
                'This month'   => [$rgAnpr->now('Y-m-01'), $rgToday],
                'Last month'   => [$rgAnpr->now('Y-m-01', 'first day of last month'), $rgAnpr->now('Y-m-d', 'last day of last month')],
            ];
            $rgFrom = \common\models\AnprEventSearch::cleanDate($searchModel->date_from);
            $rgTo   = \common\models\AnprEventSearch::cleanDate($searchModel->date_to);
            $rgQuery = Yii::$app->request->queryParams;
            unset($rgQuery['page'], $rgQuery['tab'], $rgQuery['per-page']);
            $rgQuick = false;                       // does the chosen range equal one of the quick periods?
            foreach ($rgRanges as [$qa, $qb]) {
                if ($rgFrom === $qa && $rgTo === $qb) {
                    $rgQuick = true;
                }
            }
            $rgCustom = ($rgFrom || $rgTo) && !$rgQuick;   // dates typed by hand
            $rgTotal = (int)$events->getTotalCount();
            // the one date box: a typed day, or the day of a one-day period (Today / Yesterday)
            $rgDay = \common\models\AnprEventSearch::cleanDate($searchModel->read_at) ?: (($rgFrom && $rgFrom === $rgTo) ? $rgFrom : '');
            $rgHasDay = trim((string)$searchModel->read_at) !== '';
            ?>
            <div class="acp-rangebar">
                <span class="acp-info-label">Period</span>
                <?= Html::a('All', ['index', 'tab' => 'events'], ['class' => 'acp-chip' . (!$rgFrom && !$rgTo && !$rgHasDay ? ' is-active' : '')]) ?>
                <?php foreach ($rgRanges as $label => [$a, $b]): ?>
                    <?= Html::a($label, ['index', 'tab' => 'events', 'AnprEventSearch[date_from]' => $a, 'AnprEventSearch[date_to]' => $b],
                        ['class' => 'acp-chip' . ($rgFrom === $a && $rgTo === $b ? ' is-active' : '')]) ?>
                <?php endforeach; ?>
                <a href="#" id="acp-custom-toggle" class="acp-chip<?= $rgCustom ? ' is-active' : '' ?>" role="button"
                   aria-expanded="<?= $rgCustom ? 'true' : 'false' ?>" title="Choose your own From and To dates">Custom</a>
                <span class="acp-spacer"></span>
                

                <?php if ($rgTotal > 0): ?>

                    <?= Html::beginForm(array_merge(['export'], $rgQuery), 'get', [
                        'style' => 'display:inline;',
                    ]) ?>

                        <?= Html::submitButton(
                            'Export CSV (' . number_format($rgTotal) . ')',
                            [
                                'class' => 'btn btn-success btn-sm',
                                'data-gate-confirm' => '1',
                                'data-tone' => 'success',
                                'data-title' => 'Export CSV?',
                                'data-message' => 'Are you sure you want to export the currently filtered gate events?',
                                'data-points' => 'Records to export: ' . number_format($rgTotal) . '|Only records matching the selected filters will be exported|All matching records across pages will be included|A maximum of 50,000 records can be exported per CSV file.',
                                'data-ok' => 'Yes, export CSV',
                                'data-download-confirm' => '1',
                            ]
                        ) ?>

                    <?= Html::endForm() ?>

                <?php else: ?>
                    <span class="text-muted" style="font-size:12px">Nothing to export</span>
                <?php endif; ?>

                <?= Html::beginForm(['index'], 'get', ['class' => 'acp-custom' . ($rgCustom ? ' is-open' : ''), 'id' => 'acp-custom-form']) ?>
                    <?= Html::hiddenInput('tab', 'events') ?>
                    <label for="acp-custom-from">From</label>
                    <?= Html::input('date', 'AnprEventSearch[date_from]', $rgFrom, ['class' => 'form-control form-control-sm', 'id' => 'acp-custom-from']) ?>
                    <label for="acp-custom-to">To</label>
                    <?= Html::input('date', 'AnprEventSearch[date_to]', $rgTo, ['class' => 'form-control form-control-sm', 'id' => 'acp-custom-to']) ?>
                    <?= Html::submitButton('Apply', ['class' => 'btn btn-primary btn-sm']) ?>
                    <?= Html::a(
                        '↻ Reset',
                        ['index', 'tab' => 'events'],
                        [
                            'class' => 'btn btn-outline-secondary btn-sm acp-clear-btn',
                        ]
                    ) ?>

                <?= Html::endForm() ?>
            </div>
            <?php
            $this->registerJs(<<<'JS'
            (function () {
            // typing / picking a day in the Read at box replaces the period chosen with the buttons
            var day = document.getElementById('acp-read-at');
            if (!day) { return; }
            var clear = function () {
                var f = document.getElementById('acp-date-from'), t = document.getElementById('acp-date-to');
                if (f) { f.value = ''; }
                if (t) { t.value = ''; }
            };
            day.addEventListener('input', clear);
            day.addEventListener('change', clear);
            })();
            (function () {
            // "Custom" opens / closes the From - To dates
            var t = document.getElementById('acp-custom-toggle'), f = document.getElementById('acp-custom-form');
            if (!t || !f) { return; }
            t.addEventListener('click', function (e) {
                e.preventDefault();
                var open = f.classList.toggle('is-open');
                t.setAttribute('aria-expanded', open ? 'true' : 'false');
                if (open) { var i = document.getElementById('acp-custom-from'); if (i) { i.focus(); } }
            });
            })();
            JS
            , View::POS_END);
            ?>

            <?= GridView::widget([
                'dataProvider' => $events,
                'filterModel' => $searchModel,
                'filterUrl' => ['index', 'tab' => 'events'],
                'rowOptions' => fn($e) => ['class' => $e->decision === 'opened' ? 'acp-row-opened' : ''],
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
                        'format' => 'raw',
                        // 01 Dec 2026, with the time under it (shown as stored, no time zone change)
                        'value' => function ($e) {
                            $t = $e->read_at ? strtotime($e->read_at) : false;
                            if (!$t) {
                                return '<span class="text-muted">-</span>';
                            }
                            return Html::encode(date('d M Y', $t))
                                . '<br><small class="text-muted">' . Html::encode(date('H:i:s', $t)) . '</small>';
                        },
                        'filter' => '<div class="acp-range">'
                            . Html::input('date', 'AnprEventSearch[read_at]', $rgDay, ['class' => 'form-control', 'id' => 'acp-read-at', 'aria-label' => 'Date'])
                            // the range chosen with the period buttons, kept while other filters are used
                            . Html::hiddenInput('AnprEventSearch[date_from]', (string)$searchModel->date_from, ['id' => 'acp-date-from'])
                            . Html::hiddenInput('AnprEventSearch[date_to]', (string)$searchModel->date_to, ['id' => 'acp-date-to'])
                            . '</div>',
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
                        'value' => fn($e) => $plateBadge($e->plate_read) . $typeBadge($e->plate_read),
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
                                ['target' => '', 'rel' => 'noopener', 'title' => 'Open booking', 'class' => 'gate-guest-link']
                            ) . '<br><small class="text-muted">' . $sub . '</small>';
                        },
                        'contentOptions' => ['class' => 'narrow-column', 'style' => 'text-align:center;'],
                        'headerOptions' => [
                            'class' => 'header-narrow',
                            'style' => 'text-align:center; white-space:normal; width:150px;'
                        ],
                    ],

                    [
                        'label' => 'Met Status',
                        'format' => 'raw',
                        'filter' => Html::activeDropDownList(
                            $searchModel,
                            'anpr_meeting_status',
                            ['1' => 'Met', '0' => 'Not met'],
                            ['class' => 'form-control', 'prompt' => 'All']
                        ),
                        
                        'value' => function ($e) use ($guests, $noteCounts) {

                            if (empty($e->booking_id)) {
                                return '<span class="text-muted">-</span>';
                            }

                            $booking = $guests[$e->booking_id] ?? null;

                            if (!$booking) {
                                return '<span class="text-muted">-</span>';
                            }

                            $isMet = (int)($booking['anpr_meeting_status'] ?? 0) === 1;

                            $noteCount = (int)($noteCounts[$e->booking_id]['note_count'] ?? 0);

                            // submit button inside a small POST form, so the confirm popup can send it
                            $guestName = trim(($booking['booking_person_first_name'] ?? '') . ' ' . ($booking['booking_person_last_name'] ?? ''));
                            $newLabel  = $isMet ? 'Not met' : 'Met';

                            $toggle = Html::beginForm(['meeting-status', 'id' => $e->booking_id], 'post', ['class' => 'meeting-switch-form'])
                                . Html::submitButton(
                                    '<span class="switch-knob"></span>',
                                    [
                                        'class' => $isMet
                                            ? 'switch-icon switch-on'
                                            : 'switch-icon switch-off',
                                        'title' => $isMet ? 'Met: click to switch off' : 'Not Met: click to switch on',
                                        'aria-label' => $isMet ? 'Switch off' : 'Switch on',
                                        'data-gate-confirm' => '1',
                                        'data-tone'    => 'primary',
                                        'data-title'   => 'Change meeting status to "' . $newLabel . '"?',
                                        'data-message' => 'Please confirm this change.',
                                        // shown as bullet points in the popup ("|" separates the points, so it is removed from the name)
                                        'data-points'  => 'Booking #' . (int)$e->booking_id
                                            . ($guestName !== '' ? ' (' . str_replace('|', '', $guestName) . ')' : '')
                                            . ' will be marked as "' . $newLabel . '".'
                                            . '|This applies to the whole booking, so every gate event of this booking shows the new status.',
                                        'data-ok'      => 'Yes, mark as ' . $newLabel,
                                    ]
                                )
                                . Html::endForm();

                                                       
                            $notesButton = Html::button(
                                '<svg xmlns="http://www.w3.org/2000/svg"
                                    width="18" height="18"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                    <path d="M14 2v6h6"/>
                                    <path d="M8 13h8"/>
                                    <path d="M8 17h8"/>
                                </svg>' .
                                ($noteCount > 0
                                    ? '<span class="meeting-note-badge">' . $noteCount . '</span>'
                                    : ''),
                                [
                                    'type' => 'button',
                                    'class' => 'meeting-notes-btn',
                                    'data-booking-id' => $e->booking_id,
                                    'title' => 'View / Add Meeting Notes',
                                ]
                            );


                            return '<div class="meeting-actions">' . $toggle . $notesButton . '</div>';                            
                        },
                        'contentOptions' => ['class' => 'narrow-column meeting-status-switch', 'style' => 'text-align:center; min-width:100px;'],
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
            </div><!-- /#gate-tab-content -->

        </div>
    </div>

</div>



<div id="meetingNotesModal" class="meeting-notes-modal">
    <div class="meeting-notes-dialog">

        <!-- Modal Header -->
        <div class="meeting-notes-header">

            <div class="meeting-notes-title">
                <h4>Customer Meeting Notes</h4>
                <span class="meeting-notes-subtitle">
                    Booking & Customer Discussion Record
                </span>
            </div>

            <button
                type="button"
                class="meeting-notes-close"
                id="closeMeetingNotes"
                aria-label="Close"
            >
                &times;
            </button>

        </div>

        <div class="meeting-notes-body">

            <!-- Booking Details -->
            <div class="meeting-notes-booking-details">

                <div class="meeting-notes-detail">
                    <span class="detail-label">Booking Reference</span>
                    <strong id="meetingBookingId">-</strong>
                </div>

                <div class="meeting-notes-detail">
                    <span class="detail-label">Customer Name</span>
                    <strong id="meetingCustomerName">-</strong>
                </div>

                <div class="meeting-notes-detail">
                    <span class="detail-label">Meeting Status</span>
                    <strong id="meetingMeetingStatus" class="meeting-status-badge">
                        -
                    </strong>
                </div>

                <div class="meeting-notes-detail">
                    <span class="detail-label">Vehicle Registration</span>
                    <strong id="meetingVehicleRegistration">-</strong>
                </div>

                

                <div class="meeting-notes-detail">
                    <span class="detail-label">Last Discussion</span>
                    <strong id="meetingLastDiscussion">-</strong>
                </div>

                <div class="meeting-notes-detail">
                    <span class="detail-label">Total Discussion Notes</span>
                    <strong
                        id="meetingTotalNotes"
                        class="meeting-notes-total"
                    >0</strong>
                </div>

            </div>

            <!-- Notes History -->
            <div class="meeting-notes-history">

                <div class="meeting-notes-history-header">
                    <h5>Discussion History</h5>
                    <span class="meeting-notes-history-label">
                        Newest First
                    </span>
                </div>

                <div id="meetingNotesList">
                    <div class="meeting-notes-empty">
                        Loading notes...
                    </div>
                </div>

            </div>

            <!-- Add New Note -->
            <div class="meeting-notes-add-section">
                 <h5>
                    Add Discussion Note <span class="required-star">*</span>
                </h5>

                <textarea
                    id="meetingNoteText"
                    class="meeting-notes-textarea"
                    maxlength="500"
                    placeholder="Enter your meeting discussion notes..."
                ></textarea>

                <div class="meeting-notes-info-row">

                    <div id="meetingNotesMessage"
                        class="meeting-notes-message"
                        role="status"
                        aria-live="polite"></div>

                    <div class="meeting-notes-counter">
                        <span id="meetingNoteCharCount">0</span> / 500
                    </div>

                </div>

                <div class="meeting-notes-footer">
                    <button type="button" id="cancelMeetingNote" class="meeting-notes-cancel">
                        Cancel
                    </button>
                    <button type="button" id="saveMeetingNote" class="meeting-notes-save">
                        Save Note
                    </button>
                </div>

            </div>

        </div>
    </div>
</div>



<?php

$meetingNotesUrl = \yii\helpers\Json::htmlEncode(
    \yii\helpers\Url::to(['meeting-notes'])
);

$addMeetingNoteUrl = \yii\helpers\Json::htmlEncode(
    \yii\helpers\Url::to(['add-meeting-note'])
);

$csrfToken = \yii\helpers\Json::htmlEncode(
    Yii::$app->request->csrfToken
);

$js = <<<JS

(function () {

    const modal = document.getElementById('meetingNotesModal');
    const closeBtn = document.getElementById('closeMeetingNotes');
    // const textarea = document.getElementById('meetingNoteText');
    // const charCount = document.getElementById('meetingNoteCharCount');
    const saveBtn = document.getElementById('saveMeetingNote');
    const cancelBtn = document.getElementById('cancelMeetingNote');
    const notesList = document.getElementById('meetingNotesList');
    const message = document.getElementById('meetingNotesMessage');

    const bookingIdElement = document.getElementById('meetingBookingId');
    const customerNameElement = document.getElementById('meetingCustomerName');
    const vehicleRegistrationElement = document.getElementById('meetingVehicleRegistration');
    const totalNotesElement = document.getElementById('meetingTotalNotes');
    const meetingStatusElement = document.getElementById('meetingMeetingStatus');
    const lastDiscussionElement = document.getElementById('meetingLastDiscussion');

    const notesUrl = {$meetingNotesUrl};
    const addNoteUrl = {$addMeetingNoteUrl};
    const csrfToken = {$csrfToken};

    
    const textarea = document.getElementById('meetingNoteText');
    const charCount = document.getElementById('meetingNoteCharCount');
    const counter = document.querySelector('.meeting-notes-counter');

    function updateCharacterCounter() {
        const length = textarea.value.length;

        charCount.textContent = length;

        if (!counter) return;

        counter.classList.remove('warning', 'danger', 'limit-reached');

        if (length >= 470) {
            counter.classList.add('danger', 'limit-reached');
        } else if (length >= 450) {
            counter.classList.add('danger');
        } else if (length >= 400) {
            counter.classList.add('warning');
        }
    }

    textarea.addEventListener('input', updateCharacterCounter);


    let currentBookingId = null;

    function showMessage(text, isError) {
        message.textContent = text;
        message.style.color = isError ? '#dc2626' : '#16a34a';
    }

    function openModal(bookingId) {

        currentBookingId = bookingId;

        textarea.value = '';
        updateCharacterCounter();
        message.textContent = '';

        bookingIdElement.textContent = bookingId;
        customerNameElement.textContent = 'Loading...';
        vehicleRegistrationElement.textContent = 'Loading...';
        totalNotesElement.textContent = '0';

        modal.classList.add('show');
        document.body.style.overflow = 'hidden';

        loadNotes();
    }

    function closeModal() {
        modal.classList.remove('show');
        document.body.style.overflow = '';
        currentBookingId = null;
    }

    function updateNoteCount(bookingId, count) {

        document.querySelectorAll('.meeting-notes-btn').forEach(function (button) {

            if (button.dataset.bookingId !== String(bookingId)) {
                return;
            }

            let badge = button.querySelector('.meeting-note-badge');

            if (count > 0) {
                if (!badge) {
                    badge = document.createElement('span');
                    badge.className = 'meeting-note-badge';
                    button.appendChild(badge);
                }
                badge.textContent = count;
            } else if (badge) {
                badge.remove();
            }
        });
    }

    function loadNotes() {

        if (!currentBookingId) {
            return Promise.resolve();
        }

        

        return fetch(notesUrl + '?id=' + encodeURIComponent(currentBookingId), {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(function (response) {
            return response.json().then(function (data) {
                if (!response.ok || !data.success) {
                    throw new Error(data.message || 'Unable to load notes.');
                }
                return data;
            });
        })
        .then(function (data) {

            // Booking details
            bookingIdElement.textContent = data.booking.id || '-';
            customerNameElement.textContent = data.booking.customer_name || '-';
            vehicleRegistrationElement.replaceChildren();

            // Meeting Status
            if (parseInt(data.booking.meeting_status) === 1) {
                meetingStatusElement.textContent = 'Met';
                meetingStatusElement.className = 'meeting-status-badge met';
            } else {
                meetingStatusElement.textContent = 'Not Met';
                meetingStatusElement.className = 'meeting-status-badge not-met';
            }

            const registrations = data.booking.vehicle_registration || [];

            if (registrations.length) {
                registrations.forEach(function (registration) {
                    const vehicle = document.createElement('span');
                    vehicle.className = 'vehicle-registration-item';
                    vehicle.textContent = registration;
                    vehicleRegistrationElement.appendChild(vehicle);
                });
            } else {
                vehicleRegistrationElement.textContent = '-';
            }

            
            if (data.last_discussion) {
                var dateTime = data.last_discussion.split(', ');

                lastDiscussionElement.innerHTML =
                    '<span class="last-discussion-date">' +
                    dateTime[0] + ' <span class="last-discussion-time">' +
                    (dateTime[1] || '') +
                    '</span></span>';
            } else {
                lastDiscussionElement.textContent = '-';
            }

            // Total notes
            totalNotesElement.textContent = data.count;
            updateNoteCount(currentBookingId, data.count);

            notesList.replaceChildren();

            // Show empty message only when no notes exist
            if (!data.notes || data.notes.length === 0) {

                const empty = document.createElement('div');
                empty.className = 'meeting-notes-empty';

                const title = document.createElement('strong');
                title.textContent = 'No Notes Yet';

                const description = document.createElement('p');
                description.textContent =
                    'No discussion notes have been added for this booking yet.';

                empty.appendChild(title);
                empty.appendChild(description);

                notesList.appendChild(empty);
                return;
            }

            // Latest note appears first (API returns id DESC)
            data.notes.forEach(function (note) {

                const item = document.createElement('div');
                item.className = 'meeting-note-item';

                const date = document.createElement('div');
                date.className = 'meeting-note-date';
                date.textContent = note.created_at;

                const text = document.createElement('div');
                text.className = 'meeting-note-text';
                text.textContent = note.note;

                item.appendChild(date);
                item.appendChild(text);

                notesList.appendChild(item);
            });

        })
        .catch(function (error) {

            notesList.replaceChildren();

            const errorText = document.createElement('div');
            errorText.className = 'meeting-notes-empty';
            errorText.textContent = error.message;

            notesList.appendChild(errorText);
        });
    }

    // Open notes popup
    document.addEventListener('click', function (event) {

        const button = event.target.closest('.meeting-notes-btn');

        if (!button) {
            return;
        }

        event.preventDefault();
        openModal(button.dataset.bookingId);
    });

    // Close popup
    closeBtn.addEventListener('click', closeModal);
    cancelBtn.addEventListener('click', closeModal);

    // a click outside or Esc closes the popup, but not while a note has been typed (use Cancel or the cross)
    function hasTypedNote() {
        return textarea.value.trim() !== '';
    }

    modal.addEventListener('click', function (event) {
        if (event.target === modal && !hasTypedNote()) {
            closeModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && modal.classList.contains('show') && !hasTypedNote()) {
            closeModal();
        }
    });

    // Character counter
    // Character counter and clear validation message while typing
    // Clear validation message while typing
    textarea.addEventListener('input', function () {
        if (textarea.value.trim() !== '') {
            message.textContent = '';
        }
    });

    // Save new note
    saveBtn.addEventListener('click', function () {

        const note = textarea.value.trim();

        if (!currentBookingId) {
            return;
        }

        if (!note) {
            showMessage('Please enter a note.', true);
            textarea.focus();
            return;
        }

        if (note.length > 500) {
            showMessage('Note cannot exceed 500 characters.', true);
            return;
        }

        saveBtn.disabled = true;
        cancelBtn.disabled = true;
        saveBtn.textContent = 'Saving...';
        message.textContent = '';

        const formData = new URLSearchParams();
        formData.append('booking_id', currentBookingId);
        formData.append('note', note);

        fetch(addNoteUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                'X-CSRF-Token': csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData.toString()
        })
        .then(function (response) {
            return response.json().then(function (data) {
                if (!response.ok || !data.success) {
                    throw new Error(data.message || 'Unable to save note.');
                }
                return data;
            });
        })
        .then(function (data) {

            textarea.value = '';
updateCharacterCounter();

            const successMessage = data.message || 'Note saved successfully.';

            showMessage(successMessage, false);

            // Hide success message automatically after 3 seconds
            setTimeout(function () {
                if (message.textContent === successMessage) {
                    message.textContent = '';
                }
            }, 3000);

            // Keep popup open and refresh notes history
            return loadNotes();

        })
        .catch(function (error) {
            showMessage(error.message, true);
        })
        .finally(function () {
            saveBtn.disabled = false;
            cancelBtn.disabled = false;
            saveBtn.textContent = 'Save Note';
        });
    });

})();

JS;

$this->registerJs($js, \yii\web\View::POS_END);

?>