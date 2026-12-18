<?php

use yii\helpers\Html;
use yii\helpers\Json;
use yii\helpers\Url;
use yii\web\View;

/** @var yii\web\View $this */
/** @var bool $mock */
/** @var string[] $examples */

// Same page frame as the other gate admin pages (Staff & Emergency Vehicles, Overstay Alerts)
$this->registerCssFile('@web/css/bookings-verified.css');
$this->registerCssFile('@web/css/block-booking-detail.css');

$this->title = 'AI Assistant (Gate)';
$this->params['breadcrumbs'][] = $this->title;

$this->registerJs('window.AI_CFG = ' . Json::htmlEncode([
    'url'   => Url::to(['ai-assistant/ask']),
    'param' => Yii::$app->request->csrfParam,
    'token' => Yii::$app->request->csrfToken,
]) . ';', View::POS_END);

$this->registerJs(<<<'JS'
(function () {
    var cfg = window.AI_CFG;
    var box = document.getElementById('ai-log');
    var form = document.getElementById('ai-form');
    var input = document.getElementById('ai-input');
    var btn = document.getElementById('ai-send');

    function add(kind, text, meta) {
        var row = document.createElement('div');
        row.className = 'ai-msg ai-' + kind;
        var body = document.createElement('div');
        body.className = 'ai-body';
        body.textContent = text;            // textContent: the answer is never treated as HTML
        row.appendChild(body);
        if (meta) {
            var m = document.createElement('div');
            m.className = 'ai-meta';
            m.textContent = meta;
            row.appendChild(m);
        }
        box.appendChild(row);
        box.scrollTop = box.scrollHeight;
        return row;
    }

    function send(q) {
        q = (q || '').trim();
        if (q.length < 3 || btn.disabled) { return; }
        add('user', q);
        input.value = '';
        btn.disabled = true;
        var wait = add('bot', 'Looking that up...');
        var fd = new FormData();
        fd.append('question', q);
        fd.append(cfg.param, cfg.token);
        fetch(cfg.url, { method: 'POST', body: fd, credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function (r) {
                return r.json().catch(function () { return { ok: false, error: 'Unexpected response (' + r.status + '). Try reloading the page.' }; });
            })
            .then(function (d) {
                box.removeChild(wait);
                if (d.ok) {
                    add('bot', d.answer, d.tools && d.tools.length ? 'Source: ' + d.tools.join(', ') : '');
                } else {
                    add('error', d.error || 'Something went wrong.');
                }
            })
            .catch(function () {
                box.removeChild(wait);
                add('error', 'Could not reach the server.');
            })
            .then(function () { btn.disabled = false; input.focus(); });
    }

    form.addEventListener('submit', function (e) { e.preventDefault(); send(input.value); });
    document.querySelectorAll('.ai-example').forEach(function (b) {
        b.addEventListener('click', function () { send(b.getAttribute('data-q')); });
    });
})();
JS, View::POS_END);
?>

<div class="inner-content block-booking-detail-index">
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

            <div class="ai-wrap">
                <p class="ai-intro">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="16" x2="12" y2="12"></line>
                        <line x1="12" y1="8" x2="12.01" y2="8"></line>
                    </svg>
                    <span>
                        Ask about gate events, who is on site, staff vehicles, gate settings and overstay alerts.
                        It only reads data: it cannot open gates, change settings or send emails.
                    </span>
                </p>

                <p>
                    <?php if ($mock): ?>
                        <span class="ai-badge ai-badge-mock">Mock mode: no AI model is connected, answers are plain read-outs.</span>
                    <?php else: ?>
                        <span class="ai-badge ai-badge-live">AI model connected</span>
                    <?php endif; ?>
                </p>

                <div class="ai-examples">
                    <?php foreach ($examples as $ex): ?>
                        <button type="button" class="ai-example" data-q="<?= Html::encode($ex) ?>"><?= Html::encode($ex) ?></button>
                    <?php endforeach; ?>
                </div>

                <div id="ai-log" class="ai-log" aria-live="polite"></div>

                <form id="ai-form" class="ai-form" autocomplete="off">
                    <input id="ai-input" type="text" class="form-control" maxlength="500" placeholder="Type your question..." aria-label="Your question">
                    <button id="ai-send" type="submit" class="btn btn-success align-button custom-btn">Ask</button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    /* Chat block sits in the middle of the page, like the other gate pages' content */
    .ai-wrap { max-width: 860px; margin: 0 auto; }
    .ai-intro { display: flex; align-items: center; gap: 8px; }
    .ai-intro svg { flex-shrink: 0; color: #4a6f82; }

    .ai-badge { display: inline-block; padding: 3px 10px; border-radius: 12px; font-weight: 600; }
    .ai-badge-mock { background: #fff3cd; color: #664d03; }
    .ai-badge-live { background: #d1e7dd; color: #0a3622; }

    .ai-examples { margin-bottom: 12px; }
    .ai-example { margin: 0 8px 8px 0; padding: 4px 12px; border: 1px solid #4a6f82; border-radius: 16px; background: #fff; color: #2f4752; cursor: pointer; }
    .ai-example:hover { background: #dde7ec; }

    .ai-log { border: 1px solid #d0d5dd; border-radius: 8px; background: #fff; height: 420px; overflow-y: auto; padding: 12px; margin-bottom: 12px; }
    .ai-msg { margin-bottom: 10px; max-width: 85%; }
    .ai-body { padding: 8px 12px; border-radius: 8px; white-space: pre-wrap; word-wrap: break-word; }
    .ai-user { margin-left: auto; }
    .ai-user .ai-body { background: #e8f0fe; }
    .ai-bot .ai-body { background: #f2f4f7; }
    .ai-error .ai-body { background: #f8d7da; color: #58151c; }
    .ai-meta { font-size: 12px; color: #667085; margin-top: 2px; padding-left: 4px; }

    .ai-form { display: flex; gap: 8px; }
    .ai-form input { flex: 1; }
</style>
