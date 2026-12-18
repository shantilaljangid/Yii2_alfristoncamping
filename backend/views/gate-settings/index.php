<?php

use backend\models\GateSettingsForm;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->registerCssFile("@web/css/bookings-verified.css");
$this->registerCssFile("@web/css/block-booking-detail.css");
$this->registerCssFile("@web/css/gate-settings.css");

// WiFi password field: password-style input with a Show / Hide button
$this->registerCss('.gate-settings .gs-pw{display:flex;gap:8px;align-items:stretch}.gate-settings .gs-pw .form-control{flex:1 1 auto;min-width:0}.gate-settings .gs-pw .gs-pw-toggle{flex:0 0 auto;min-width:68px}');
// Live example: what the times do to a sample booking (same sums as AnprService::window())
$this->registerCss('.gate-settings .gs-example #gs-example-text b{font-weight:700}');
$this->registerJs(<<<'JS'
(function () {
  var box = document.getElementById('gs-example');
  var out = document.getElementById('gs-example-text');
  var from = document.getElementById('gatesettingsform-accessfromtime');
  var until = document.getElementById('gatesettingsform-accesstotime');
  var extra = document.getElementById('gatesettingsform-exitgracehours');
  if (!box || !out || !from || !until || !extra) { return; }
  var MON = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
  var grace = parseInt(box.getAttribute('data-grace'), 10) || 0;

  function day(s) { var p = s.split('-'); return Date.UTC(+p[0], +p[1] - 1, +p[2]); }
  function secs(t) {                                   // "HH:MM" or "HH:MM:SS" -> ms since midnight, or null
    var m = /^(\d{1,2}):(\d{2})(?::(\d{2}))?$/.exec(t.trim());
    return m ? ((+m[1]) * 3600 + (+m[2]) * 60 + (+(m[3] || 0))) * 1000 : null;
  }
  function two(n) { return (n < 10 ? '0' : '') + n; }
  function fmt(ms) { var d = new Date(ms); return d.getUTCDate() + ' ' + MON[d.getUTCMonth()] + ' ' + two(d.getUTCHours()) + ':' + two(d.getUTCMinutes()); }
  function b(text) { var e = document.createElement('b'); e.textContent = text; return e; }
  function add(parent, x) { parent.appendChild(typeof x === 'string' ? document.createTextNode(x) : x); }

  function update() {
    var a = day(box.getAttribute('data-arrive')), l = day(box.getAttribute('data-leave'));
    var tf = secs(from.value), tu = secs(until.value), h = parseInt(extra.value, 10);
    var r = document.querySelector('input[name="GateSettingsForm[exitPolicy]"]:checked');
    out.textContent = '';
    if (tf === null || tu === null || isNaN(h)) { out.textContent = 'fill in the times above to see an example.'; return; }
    var enterFrom = a + tf - grace * 3600000, enterTo = l + tu + grace * 3600000, leaveTo = enterTo + h * 3600000;
    var da = new Date(a), dl = new Date(l);
    var span = da.getUTCDate() + (da.getUTCMonth() !== dl.getUTCMonth() ? ' ' + MON[da.getUTCMonth()] : '') + '-' + dl.getUTCDate() + ' ' + MON[dl.getUTCMonth()];
    add(out, 'Booking '); add(out, b(span)); add(out, ': enters from '); add(out, b(fmt(enterFrom)));
    add(out, ' to '); add(out, b(fmt(enterTo)));
    if (r && r.value === 'Any') { add(out, ', and any car can leave at any time (exit rule "Any").'); }
    else { add(out, ', leaves until '); add(out, b(fmt(leaveTo))); add(out, '.'); }
  }
  document.addEventListener('input', update);
  document.addEventListener('change', update);
  update();
})();
JS
);

// Exit warning (rule "Booked" + few extra hours): shown / hidden live while the form is changed
$this->registerCss('.gate-settings .gs-exit-warning{margin:4px 0 20px;padding:12px 16px;background:#fff4df;border:1px solid #f4d79b;border-radius:6px;color:#7a5200;font-size:14px;line-height:1.5}');
$this->registerJs('
(function () {
  var warn = document.getElementById("gs-exit-warning");
  var hours = document.getElementById("gatesettingsform-exitgracehours");
  var until = document.getElementById("gatesettingsform-accesstotime");
  if (!warn || !hours) { return; }
  var limit = ' . (int)GateSettingsForm::EXIT_GRACE_WARN_BELOW . ';
  function update() {
    var r = document.querySelector("input[name=\"GateSettingsForm[exitPolicy]\"]:checked");
    var h = parseInt(hours.value, 10);
    var show = !!r && r.value === "Booked" && !isNaN(h) && h < limit;
    warn.hidden = !show;
    var a = warn.querySelector("[data-gs-hours]"); if (a) { a.textContent = isNaN(h) ? "" : h; }
    var b = warn.querySelector("[data-gs-until]"); if (b && until) { b.textContent = until.value; }
  }
  document.addEventListener("input", update);
  document.addEventListener("change", update);
})();
');
$this->registerCss('
.gate-settings .gs-tip{position:relative;display:inline-block;width:18px;height:18px;line-height:18px;margin-left:6px;border-radius:50%;background:#78909c;color:#fff;font-size:12px;font-weight:700;text-align:center;cursor:help;vertical-align:middle;text-transform:none;letter-spacing:0}
.gate-settings .gs-tip:hover,.gate-settings .gs-tip:focus,.gate-settings .gs-tip.is-open{background:#4a6f82;outline:0}
.gate-settings .gs-tip-box{display:none;position:absolute;z-index:50;left:calc(100% + 10px);top:50%;transform:translateY(-50%);width:300px;max-width:80vw;padding:10px 14px;border-radius:4px;background:#333;color:#fff;font-size:13px;font-weight:400;line-height:1.45;text-align:left;text-transform:none;letter-spacing:0;cursor:default;box-shadow:0 2px 8px rgba(0,0,0,.25)}
.gate-settings .gs-tip-box b{display:block;margin-bottom:2px;font-size:13px}
.gate-settings .gs-tip:hover .gs-tip-box,.gate-settings .gs-tip:focus .gs-tip-box,.gate-settings .gs-tip.is-open .gs-tip-box{display:block}
@media (max-width:767px){.gate-settings .gs-tip-box{left:0;top:calc(100% + 8px);transform:none;width:260px}}
');
$this->registerJs(<<<'JS'
(function () {
  // "?" icon: a tap toggles the tooltip (touch screens); the click must not activate the label
  document.addEventListener('click', function (e) {
    var t = e.target.closest ? e.target.closest('.gs-tip') : null;
    var open = document.querySelectorAll('.gs-tip.is-open');
    for (var i = 0; i < open.length; i++) { if (open[i] !== t) { open[i].classList.remove('is-open'); } }
    if (t) { e.preventDefault(); t.classList.toggle('is-open'); }
  });
  document.addEventListener('click', function (e) {
    var b = e.target.closest ? e.target.closest('.gs-pw-toggle') : null;
    if (!b) { return; }
    var input = b.parentNode.querySelector('input');
    if (!input) { return; }
    var show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    b.textContent = show ? 'Hide' : 'Show';
    b.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    b.setAttribute('aria-pressed', show ? 'true' : 'false');
  });
})();
JS
);

/** @var backend\models\GateSettingsForm $model */
// Label text + a small "?" icon. The hint text shows in a tooltip on hover / keyboard focus / tap (instead of under the field).
$tip = function ($attr, $text) use ($model) {
    $label = Html::encode($model->getAttributeLabel($attr));
    return $label . ' <span class="gs-tip" tabindex="0" role="button" aria-label="Help: ' . $label . '">?'
        . '<span class="gs-tip-box" role="tooltip"><b>' . $label . '</b>' . Html::encode($text) . '</span></span>';
};
/** @var yii\data\ActiveDataProvider $log */

$this->title = 'Gate Settings';

$this->params['breadcrumbs'][] = $this->title;

$labels = [
    'accessFromTime' => 'Entry from',
    'accessToTime'   => 'Entry until',
    'exitGraceHours' => 'Exit extra hours',
    'exitPolicy'     => 'Exit rule',
    'alertEmail'     => 'Offline alert email',
    'guestMailEnabled'    => 'Guest emails on/off',
    'guestMailTestTo'     => 'Guest email test address',
    'guestQuietHours'     => 'Quiet hours',
    'guestWifiName'       => 'WiFi name',
    'guestWifiPassword'   => 'WiFi password',
    'guestEmergencyPhone' => 'Emergency / reception phone',
    'guestEmergencyNote'  => 'Emergency note',
    'guestMapUrl'         => 'Site map link',
    'guestReviewUrl'      => 'Review link',
    'guestExtraNote'      => 'Welcome email extra note',
    'overstayEnabled'        => 'Overstay alerts on/off',
    'overstayPreHours'       => 'Stay ends soon email (hours before)',
    'overstayStaffEmail'     => 'Overstay staff alert email',
    'overstayGuestReminder'  => 'Overstay guest reminder on/off',
    'overstayGuestNote'      => 'Overstay reminder extra note',
];

// History Old / New value: long text shows 3 lines, then a "View more" button (same idea as the Overstay Alerts notes)
$clampCell = function ($text) {
    return Html::tag('span', Html::encode((string)$text), ['class' => 'gs-val'])
        . Html::button('View more', ['type' => 'button', 'class' => 'gs-val-toggle', 'hidden' => true]);
};
$this->registerCss('
.gate-settings .gs-val{display:-webkit-box;-webkit-box-orient:vertical;-webkit-line-clamp:3;overflow:hidden;overflow-wrap:anywhere;line-height:1.4}
.gate-settings .gs-val.is-open{display:block}
.gate-settings .gs-val-toggle{border:0;background:none;padding:0;margin-top:2px;text-decoration:underline;font-size:13px;color:inherit}
.gate-settings .gs-val-toggle:hover{color:#0d6efd}
');
$this->registerJs(<<<'JS'
document.querySelectorAll('.gs-val-toggle').forEach(function (btn) {
  var val = btn.previousElementSibling;
  btn.hidden = val.scrollHeight <= val.clientHeight;
  btn.addEventListener('click', function () {
    var open = val.classList.toggle('is-open');
    btn.textContent = open ? 'View less' : 'View more';
  });
});
JS
);

// Shared header options for the history grid
$headerOptions = [
    'class' => 'header-narrow',
    'style' => 'text-align:center; white-space:normal;',
];
?>

<div class="inner-content block-booking-detail-index gate-settings">

    <!-- Page Header -->
    <div class="title-main">
        <div class="container">
            <div class="sub-section">
                <h1><?= Html::encode($this->title) ?></h1>
            </div>
        </div>
    </div>

    <div class="container-outer">
        <div class="container">
            <?= $this->render('//gate/_emergency_banner') ?>
            <?= $this->render('//gate/_test_mode_banner', ['onSettingsPage' => true]) ?>

            <!-- Description and Change History Link -->
            <div class="gs-intro-row">
                <p class="gs-intro">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        width="18" height="18"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        class="gs-intro-icon">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="16" x2="12" y2="12"></line>
                        <line x1="12" y1="8" x2="12.01" y2="8"></line>
                    </svg>

                    These settings control when booked cars can enter and leave.
                    Changes reach the gates within about a minute.
                </p>

                <a href="#change-history"
                class="gs-back-top gs-jump-btn">
                    View change history &darr;
                </a>
            </div>

            <!-- Gate Settings Form -->
            <div class="row justify-content-center">
                <div class="col-lg-7 col-md-9">
                    <div class="gs-card">
                        <!-- <div class="gs-section-divider"></div> -->
                        <h3 class="gs-section-title">
                            Booking access settings
                        </h3>

                        <?php $form = ActiveForm::begin(); ?>

                        <div class="row">
                            <div class="col-sm-6">
                                <?= $form->field($model, 'accessFromTime')
                                    ->label($tip('accessFromTime', '00:00 = from midnight. Use your check-in time, e.g. 12:00.'))
                                    ->input('time', ['step' => 60]) ?>
                            </div>

                            <div class="col-sm-6">
                                <?= $form->field($model, 'accessToTime')
                                    ->label($tip('accessToTime', '23:59 = until midnight. Use your check-out time, e.g. 11:00.'))
                                    ->input('time', ['step' => 60]) ?>
                            </div>
                        </div>

                        <?= $form->field($model, 'exitGraceHours')
                            ->label($tip('exitGraceHours', '0 to 48. Extra hours after the "Entry until" time on the leaving day. For example, 12 means booked cars can still leave until 12 hours after that time.'))
                            ->input('number', ['min' => 0, 'max' => 48]) ?>

                        <?= $form->field($model, 'exitPolicy')->radioList(
                            GateSettingsForm::POLICIES,
                            [
                                'class' => 'gs-radio-list',
                                'item'  => function ($index, $label, $name, $checked, $value) {
                                    $id = 'exitPolicy_' . $index;
                                    return '<label class="gs-radio" for="' . $id . '">'
                                        . Html::radio($name, $checked, ['value' => $value, 'id' => $id])
                                        . '<span>' . Html::encode($label) . '</span>'
                                        . '</label>';
                                },
                            ]
                        ) ?>

                        <?php $exitWarnOn = $model->exitPolicy === 'Booked' && (int)$model->exitGraceHours < GateSettingsForm::EXIT_GRACE_WARN_BELOW; ?>
                        <div id="gs-exit-warning" class="gs-exit-warning" role="alert" <?= $exitWarnOn ? '' : 'hidden' ?>>
                            <b>Warning:</b> the exit rule is "Booked" and "Exit extra hours" is only <b data-gs-hours><?= (int)$model->exitGraceHours ?></b>.
                            A guest who leaves even a minute after the "Entry until" time (<b data-gs-until><?= Html::encode($model->accessToTime) ?></b>) on the leaving day
                            will be locked out at the exit gate. We suggest at least <?= GateSettingsForm::EXIT_GRACE_WARN_BELOW ?> hours.
                        </div>

                        <?php
                        // sample stay for the live example: arrives tomorrow, leaves two days later (UK dates, not a real booking)
                        $exArrive = Yii::$app->anpr->now('Y-m-d', '+1 day');
                        $exLeave  = Yii::$app->anpr->now('Y-m-d', '+3 days');
                        ?>
                        <div class="alert alert-info gs-example" id="gs-example"
                             data-arrive="<?= Html::encode($exArrive) ?>"
                             data-leave="<?= Html::encode($exLeave) ?>"
                             data-grace="<?= (int)Yii::$app->anpr->graceHours ?>">
                            <strong>Example with the values above:</strong>
                            <span id="gs-example-text"></span>
                            <br>
                            &bull; Staff and emergency vehicles follow their own dates.
                            Emergency mode ignores these rules.
                        </div>

                        <?= $form->field($model, 'alertEmail')
                            ->label($tip('alertEmail', 'An email is sent here when the gate PC has not checked in for 15 minutes, and again when it is back online. Separate more than one address with commas. Leave empty to switch the alert off.'))
                            ->textarea([
                                'rows'        => 3,
                                'style'       => 'height:auto;',
                                'placeholder' => 'e.g. manager@example.com, owner@example.com',
                            ]) ?>

                        
                        <div class="gs-section-divider"></div>
                        <h3 class="gs-section-title">
                            Guest emails (welcome and thank you)
                        </h3>
                        <p class="text-muted" style="margin-bottom:14px;">
                            When the gate opens for a guest's vehicle, the guest gets an email: a <b>welcome</b> email the first time they
                            come in, and a <b>thank-you</b> email when they leave on their last day. Only vehicles on a booking, and each
                            email is sent once per booking. Email only, no SMS.
                        </p>

                        <?= $form->field($model, 'guestMailEnabled')->checkbox(['label' => 'Send the welcome and thank-you emails']) ?>

                        <?= $form->field($model, 'guestMailTestTo')
                            ->label($tip('guestMailTestTo', 'While testing, put your own address here: every guest email then goes to you only (the subject shows the real guest). Leave empty to send to the guests.'))
                            ->textInput(['placeholder' => 'e.g. you@example.com']) ?>

                        <?= $form->field($model, 'guestQuietHours')->textInput(['placeholder' => 'e.g. 10:30 pm to 7:30 am']) ?>
                        <?= $form->field($model, 'guestWifiName')->textInput() ?>
                        <?= $form->field($model, 'guestWifiPassword', [
                            'template' => "{label}\n<div class=\"gs-pw\">{input}<button type=\"button\" class=\"btn btn-outline-secondary gs-pw-toggle\" aria-label=\"Show password\" aria-pressed=\"false\">Show</button></div>\n{hint}\n{error}",
                        ])->label($tip('guestWifiPassword', 'Shown to the guest in the welcome email. It is not saved in the change history.'))
                          ->passwordInput(['autocomplete' => 'new-password']) ?>
                        <?= $form->field($model, 'guestEmergencyPhone')
                            ->label($tip('guestEmergencyPhone', 'Shown in the welcome email (emergency) and the thank-you email (lost property). The email always tells guests to call 999 first.'))
                            ->textInput(['placeholder' => 'e.g. 01234 567890']) ?>
                        <?= $form->field($model, 'guestEmergencyNote')->textarea(['rows' => 2, 'style' => 'height:auto;', 'placeholder' => 'e.g. Warden on site 24 hours. Fire point is by the shower block.']) ?>
                        <?= $form->field($model, 'guestMapUrl')->label($tip('guestMapUrl', 'A link to the site map (PDF or web page). Leave empty to leave the map out.'))->textInput(['placeholder' => 'https://...']) ?>
                        <?= $form->field($model, 'guestReviewUrl')->label($tip('guestReviewUrl', 'For example your Google review page. Leave empty to leave it out.'))->textInput(['placeholder' => 'https://...']) ?>
                        <?= $form->field($model, 'guestExtraNote')->textarea(['rows' => 3, 'style' => 'height:auto;', 'placeholder' => 'e.g. Dogs must be on a lead. Campfires are not allowed.']) ?>

                        
                        <div class="gs-section-divider"></div>
                        <h3 class="gs-section-title">
                            Overstay alerts
                        </h3>
                        <p class="text-muted" style="margin-bottom:14px;">
                            If a guest's car is still on site after the stay is over (leaving day + <b>Exit extra hours</b> above), staff get an alert email and
                            the guest gets a reminder email. Open cases are listed under 
                            <!-- <br> <b>Gate &gt;Overstay Alert</b>. -->
                             <?= Html::a(
                                'Overstay Alert.',
                                ['/gate-overstay/index'],
                                ['class' => 'gate-overstay-link']
                            ) ?>
                        </p>
                        
                        <?= $form->field($model, 'overstayEnabled')->checkbox(['label' => 'Check for overstaying vehicles and send alerts']) ?>
                        <?= $form->field($model, 'overstayPreHours')
                            ->label($tip('overstayPreHours', 'Guest gets a "your stay ends soon" email this many hours before the leaving day time in "Entry allowed until". 0 = no early email. After that time the guest still has the "Exit extra hours" above to leave; when those run out it counts as an overstay.'))
                            ->textInput(['type' => 'number', 'min' => 0, 'max' => 12]) ?>
                        <?= $form->field($model, 'overstayStaffEmail')
                            ->label($tip('overstayStaffEmail', 'Staff alert addresses, separated by commas. Leave empty to use the gate PC offline alert address. One email when a car is first found, then once a day while it is still there.'))
                            ->textInput(['placeholder' => 'e.g. manager@example.com, owner@example.com']) ?>
                        <?= $form->field($model, 'overstayGuestReminder')->checkbox(['label' => 'Email the guest a reminder (max 3, once a day)']) ?>
                        <?= $form->field($model, 'overstayGuestNote')->textarea(['rows' => 2, 'style' => 'height:auto;', 'placeholder' => 'e.g. Please call reception if you need more time.']) ?>

                        <div class="form-group mb-0">
                            <?= Html::submitButton('Save settings', [
                                'class'             => 'btn btn-primary',
                                'data-gate-confirm' => '1',
                                'data-tone'         => 'primary',
                                'data-title'        => 'Save gate settings?',
                                'data-message'      => 'The new settings apply at the gates within about a minute.',
                                'data-ok'           => 'Yes, save settings',
                                'data-summary'      => '1',   // the popup lists what changed
                                'data-warning-from' => 'gs-exit-warning',   // and repeats the exit warning while it is shown
                            ]) ?>

                            <?= Html::a('Reset', Yii::$app->request->url, [
                                'class' => 'btn btn-outline-secondary',
                            ]) ?>
                        </div>

                        <?php ActiveForm::end(); ?>

                        <div style="margin-top:22px;padding-top:16px;border-top:1px solid #e3e6ea;">
                            <b>Send a test email</b>
                            <span class="text-muted">(uses the saved settings; goes to the test address above, or the offline alert address if there is none)</span>
                            <div style="margin-top:8px;">
                                <?= Html::beginForm(['test-mail', 'type' => 'welcome'], 'post', ['style' => 'display:inline-block']) ?>
                                    <?= Html::submitButton('Send test welcome email', ['class' => 'btn btn-outline-primary btn-sm',
                                        'data-gate-confirm' => '1', 'data-tone' => 'primary', 'data-title' => 'Send a test welcome email?',
                                        'data-message' => 'A sample email is sent to the saved test address (or the offline alert address). Nothing is sent to guests.',
                                        'data-ok' => 'Send test email']) ?>
                                <?= Html::endForm() ?>
                                <?= Html::beginForm(['test-mail', 'type' => 'thanks'], 'post', ['style' => 'display:inline-block']) ?>
                                    <?= Html::submitButton('Send test thank-you email', ['class' => 'btn btn-outline-primary btn-sm',
                                        'data-gate-confirm' => '1', 'data-tone' => 'primary', 'data-title' => 'Send a test thank-you email?',
                                        'data-message' => 'A sample email is sent to the saved test address (or the offline alert address). Nothing is sent to guests.',
                                        'data-ok' => 'Send test email']) ?>
                                <?= Html::endForm() ?>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            
            <div class="gs-section-divider"></div>
            <div class="gs-history-heading" id="change-history">
                <h3 class="gs-section-title">
                    Change History
                </h3>

                <a href="#top" class="gs-back-top"
                onclick="window.scrollTo({top:0,behavior:'smooth'});return false;">
                    &uarr; Back to settings
                </a>
            </div>

            <div class="gs-card gs-card-flush">
                <?= GridView::widget([
                    'dataProvider' => $log,
                    'tableOptions' => ['class' => 'table table-striped gs-history-table'],
                    'columns' => [
                        [
                            'attribute' => 'id',
                            'label' => 'ID',
                            // 'contentOptions' => ['style' => 'width:70px; white-space:nowrap;'],
                            // 'headerOptions' => ['style' => 'width:70px;'],
                        ],
                        [
                            'attribute'      => 'changed_at',
                            'label'          => 'When',
                            'format'         => 'raw',
                            // 10 Dec 2026, with the time under it (shown as stored, no time zone change)
                            'value'          => function ($r) {
                                $t = !empty($r['changed_at']) ? strtotime($r['changed_at']) : false;
                                if (!$t) {
                                    return '<span class="text-muted">-</span>';
                                }
                                return Html::encode(date('d M Y', $t))
                                    . '<br><small class="text-muted">' . Html::encode(date('H:i:s', $t)) . '</small>';
                            },
                            // 'contentOptions' => ['style' => 'width:170px; white-space:nowrap;'],
                            // 'headerOptions'  => ['style' => 'width:170px;'],
                        ],
                        // "Changed by" is hidden (there is only one admin). The username is still saved in the log;
                        // remove the comment marks below to show the column again (and update the column widths in the CSS).
                        /*
                        [
                            'attribute'      => 'username',
                            'label'          => 'Changed by',
                            'value'          => fn($r) => $r['username'] ?: '-',
                        ],
                        */
                        [
                            'attribute'      => 'name',
                            'label'          => 'Setting',
                            // 'contentOptions' => ['style' => 'width:170px;'],
                            // 'headerOptions'  => ['style' => 'width:170px;'],
                            'value'          => fn($r) => $labels[$r['name']] ?? $r['name'],
                        ],
                        [
                            'attribute'      => 'old_value',
                            'label'          => 'Old value',
                            'format'         => 'raw',
                            'contentOptions' => ['class' => 'gs-wrap'],
                            // secret settings (WiFi password) are never shown: old value "-", new value "Changed"
                            'value'          => fn($r) => $clampCell(in_array($r['name'], \common\models\GateSetting::SECRET_KEYS, true)
                                ? '-'
                                : ($r['old_value'] ?? '(default)')),
                        ],
                        [
                            'attribute'      => 'new_value',
                            'label'          => 'New value',
                            'format'         => 'raw',
                            'contentOptions' => ['class' => 'gs-wrap'],
                            'value'          => fn($r) => $clampCell(in_array($r['name'], \common\models\GateSetting::SECRET_KEYS, true)
                                ? 'Changed'
                                : $r['new_value']),
                        ],
                    ],
                ]); ?>
            </div>

        </div>
    </div>

</div>

<style>
    /* =========================================================
    Gate Settings page  ->  web/css/gate-settings.css
    All rules are scoped under .gate-settings
    ========================================================= */

    
/* Description and history button in one row */
.gate-settings .gs-intro-row {
    display: grid;
    grid-template-columns: 1fr auto 1fr;
    align-items: center;
    margin: 24px 0 20px;
}

.gate-settings .gs-intro {
    grid-column: 2;
    margin: 0;
    text-align: center;
}

.gate-settings .gs-intro {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}


.gate-settings .gs-intro-icon {
    width: 18px;
    height: 18px;
    color: #4a6f82;
    flex-shrink: 0;
}

.gate-settings .gs-jump-btn {
    grid-column: 3;
    justify-self: end;
    white-space: nowrap;
}


.gate-settings .gs-section-divider {
    border: 0;
    border-top: 2px solid #dce5e9;
    margin: 30px 0 22px;
}

.gate-settings .gs-section-title {
    font-size: 20px;
    font-weight: 700;
    color: #2f4858;
    margin: 0 0 10px;
    padding-left: 12px;
    border-left: 4px solid #4a6f82;
    line-height: 1.4;
}


.gate-settings .gs-history-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 18px;
}

.gate-settings .gs-history-heading .gs-section-title {
    margin: 0;
}


.gate-overstay-link {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    color: #475467 !important;
    font-weight: 600;
    text-decoration: underline;
    text-underline-offset: 3px;
    white-space: nowrap;
}
                        

@media (max-width: 576px) {
    .gate-settings .gs-history-heading {
        align-items: flex-start;
        flex-direction: column;
    }
}


/* Mobile responsive */
@media (max-width: 767px) {
    .gate-settings .gs-intro-row {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .gate-settings .gs-intro {
        text-align: center;
    }

    .gate-settings .gs-jump-btn {
        align-self: flex-end;
    }
}


    .gate-settings {
        --gs-accent: #4a6f82;
        --gs-accent-soft: #eef4f7;
        --gs-ink: #2f4858;
        --gs-muted: #78909c;
        --gs-line: #cfd8dc;
    }

    .gate-settings .gs-intro {
        color: var(--gs-ink);
    }

    /* ---------- Cards ---------- */
    .gate-settings .gs-card {
        background: #fff;
        border-radius: 8px;
        padding: 24px 20px;
        box-shadow: 0 1px 4px rgba(0, 0, 0, .08);
        margin-bottom: 24px;
    }
    .gate-settings .gs-card-flush {
        padding: 0;
        overflow: hidden;
    }

    /* ---------- Form spacing ---------- */
    .gate-settings .form-group {
        margin-bottom: 22px;
    }
    .gate-settings .form-group.mb-0 {
        margin-bottom: 0;
    }
    .gate-settings .control-label,
    .gate-settings label.control-label {
        display: block;
        font-weight: 600;
        color: var(--gs-ink);
        margin-bottom: 6px;
    }
    .gate-settings .form-control {
        height: 44px;
        border: 1px solid var(--gs-line);
        border-radius: 6px;
        font-size: 15px;
        transition: border-color .15s, box-shadow .15s;
    }
    .gate-settings .form-control:focus {
        border-color: var(--gs-accent);
        box-shadow: 0 0 0 3px rgba(74, 111, 130, .18);
        outline: 0;
    }

    /* The number field does not need full width */
    .gate-settings #gatesettingsform-exitgracehours {
        max-width: 160px;
    }

    /* ---------- Hints & errors ---------- */
    .gate-settings .hint-block,
    .gate-settings .form-text {
        display: block;
        margin-top: 6px;
        font-size: 13px;
        line-height: 1.45;
        color: var(--gs-muted);
    }
    .gate-settings .invalid-feedback,
    .gate-settings .help-block {
        font-size: 13px;
        color: #d32f2f;
    }

    /* ---------- Radio option cards ---------- */
    .gate-settings .gs-radio-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .gate-settings .gs-radio {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin: 0;
        padding: 12px 14px;
        border: 1px solid var(--gs-line);
        border-radius: 6px;
        cursor: pointer;
        font-weight: 400;
        line-height: 1.4;
        transition: border-color .15s, background .15s;
    }
    .gate-settings .gs-radio:hover {
        border-color: var(--gs-accent);
    }
    .gate-settings .gs-radio input {
        margin-top: 3px;
        flex-shrink: 0;
    }
    .gate-settings .gs-radio:has(input:checked) {
        border-color: var(--gs-accent);
        background: var(--gs-accent-soft);
    }
    .gate-settings .gs-radio:has(input:focus-visible) {
        box-shadow: 0 0 0 3px rgba(74, 111, 130, .25);
    }

    /* ---------- Example box ---------- */
    .gate-settings .gs-example {
        margin: 4px 0 24px;
        padding: 14px 18px;
        border-radius: 6px;
        font-size: 14px;
        line-height: 1.6;
    }

    /* ---------- Save button ---------- */
    .gate-settings .btn-primary {
        font-weight: 600;
        border-radius: 6px;
    }

    /* ---------- Change history ---------- */
    .gate-settings .gs-history-title {
        font-size: 22px;
        margin: 32px 0 12px;
        color: var(--gs-ink);
    }
    .gate-settings .summary {
        padding: 10px 16px 0;
        font-size: 12px;
        color: var(--gs-muted);
        text-align: right;
    }
    .gate-settings .table {
        margin: 0;
    }
    .gate-settings .table thead th {
        background: var(--gs-accent);
        color: #fff;
        border: 0;
        padding: 12px 14px;
        font-size: 12px;
        letter-spacing: .5px;
        text-transform: uppercase;
        text-align: left !important;
    }
    .gate-settings .table thead th a {
        color: #fff;
    }
    .gate-settings .table td {
        padding: 10px 14px;
        font-size: 13px;
        vertical-align: middle;
        border-color: #eceff1;
    }
    .gate-settings .table-striped tbody tr:nth-of-type(odd) {
        background: #f7fafb;
    }

    /* History table: header and cells share the same padding/alignment, long values wrap */
    .gate-settings .gs-history-table {
        table-layout: fixed;
        width: 100%;
    }
    .gate-settings .gs-history-table thead th,
    .gate-settings .gs-history-table tbody td {
        padding: 10px 14px !important;
        text-align: left !important;
        vertical-align: middle;
    }
    .gate-settings .gs-history-table td.gs-wrap {
        white-space: normal !important;
        word-break: normal !important;
        overflow-wrap: anywhere !important;
        overflow: visible !important;
        text-overflow: clip !important;
        max-width: none;
    }
    /* Change History column widths (ID, When, Setting, Old value, New value) */
    .gate-settings .gs-history-table thead th:nth-child(1) { width: 8%; }
    .gate-settings .gs-history-table thead th:nth-child(2) { width: 17%; }
    .gate-settings .gs-history-table thead th:nth-child(3) { width: 25%; }
    .gate-settings .gs-history-table thead th:nth-child(4),
    .gate-settings .gs-history-table thead th:nth-child(5) { width: 25%; }

    /* ---------- Jump link / back link ---------- */
    html { scroll-behavior: smooth; }
    
    .gate-settings .gs-history-heading {
        scroll-margin-top: 130px;
    }
    .gate-settings .gs-back-top {
        float: right;
        font-size: 15px;
        font-weight: 400;
        color: var(--gs-accent);
    }

    /* ---------- Form actions ---------- */
    .gate-settings .gs-actions {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .gate-settings .btn-outline-secondary {
        /* padding: 10px 24px; */
        font-weight: 600;
        border-radius: 6px;
        color: var(--gs-ink);
        border: 1px solid var(--gs-line);
        background: #fff;
    }
    .gate-settings .btn-outline-secondary:hover {
        border-color: var(--gs-accent);
        background: var(--gs-accent-soft);
        color: var(--gs-ink);
    }

    /* ---------- Mobile ---------- */
    @media (max-width: 767px) {
        .gate-settings .gs-card {
            padding: 18px;
        }
        .gate-settings #gatesettingsform-exitgracehours {
            max-width: 100%;
        }
        .gate-settings .gs-card-flush {
            overflow-x: auto;
        }
    }
</style>



<?= $this->render('_confirm_popup') ?>
<script>
    // Paging/sorting the history reloads the page: land back on the history, not at the top.
    if (/[?&](page|sort)=/.test(location.search)) {
        window.addEventListener('load', function () {
            var el = document.getElementById('change-history');
            if (el) { el.scrollIntoView(); }
        });
    }
</script>
