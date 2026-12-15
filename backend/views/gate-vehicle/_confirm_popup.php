<?php

use yii\helpers\Json;
use yii\web\View;

/**
 * Confirm popup and result notices for the Staff & Emergency Vehicles page only.
 *
 * A link opens the popup when it has data-gate-confirm="1". Confirm sends a POST to data-post-url with the CSRF token.
 * Other data-* attributes: data-tone, data-title, data-message, data-points (separated by |), data-warning, data-ok.
 *
 * @var yii\web\View $this
 */

$this->registerCss(<<<'CSS'
.gm-overlay{position:fixed;top:0;left:0;right:0;bottom:0;z-index:100000;background:rgba(17,24,39,.55);display:none;align-items:center;justify-content:center;padding:16px}
.gm-overlay.is-open{display:flex}
.gm-box{background:#fff;border-radius:14px;width:100%;max-width:460px;box-shadow:0 20px 60px rgba(0,0,0,.35);overflow:hidden;animation:gm-pop .15s ease-out}
@keyframes gm-pop{from{transform:translateY(8px) scale(.97);opacity:0}to{transform:none;opacity:1}}
.gm-head{display:flex;gap:14px;align-items:center;padding:18px 20px 6px}
.gm-icon{flex:0 0 auto;width:44px;height:44px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:24px;font-weight:700;color:#fff;background:#0d6efd}
.gm-title{font-size:19px;font-weight:700;margin:0;line-height:1.25}
.gm-body{padding:6px 20px 4px;color:#444;font-size:14px}
.gm-body p{margin:6px 0}
.gm-points{margin:8px 0 6px;padding-left:18px;color:#555;font-size:13px}
.gm-warn{background:#fff3cd;border:1px solid #ffe69c;color:#7a5a00;border-radius:8px;padding:8px 10px;font-size:13px;margin:8px 0}
.gm-foot{display:flex;justify-content:flex-end;gap:10px;padding:14px 20px 18px}
.gm-foot button{border:0;border-radius:8px;padding:9px 16px;font-size:14px;font-weight:600;cursor:pointer}
.gm-cancel{background:#e9ecef;color:#333}
.gm-ok{background:#0d6efd;color:#fff}
.gm-box.t-danger .gm-icon,.gm-box.t-danger .gm-ok{background:#dc3545}
.gm-box.t-success .gm-icon,.gm-box.t-success .gm-ok{background:#198754}
.gm-box.t-secondary .gm-icon,.gm-box.t-secondary .gm-ok{background:#6c757d}
.gm-foot button:disabled{opacity:.45;cursor:not-allowed}
.gt-wrap{position:fixed;top:78px;right:16px;z-index:100001;display:flex;flex-direction:column;gap:10px;max-width:380px}
.gt{display:flex;gap:10px;align-items:flex-start;background:#fff;border-left:5px solid #0d6efd;border-radius:8px;box-shadow:0 8px 24px rgba(0,0,0,.2);padding:11px 14px;font-size:13.5px;animation:gm-pop .15s ease-out}
.gt.t-success{border-left-color:#198754}.gt.t-danger{border-left-color:#dc3545}.gt.t-warning{border-left-color:#f0ad00}
.gt button{margin-left:auto;border:0;background:none;font-size:20px;line-height:1;cursor:pointer;color:#888}
CSS
);

// flash messages are shown as notices, and cleared so they are not shown twice
$flashes = [];
foreach (Yii::$app->session->getAllFlashes(true) as $type => $messages) {
    foreach ((array) $messages as $message) {
        $flashes[] = ['type' => $type, 'msg' => strip_tags((string) $message)];
    }
}
$this->registerJs('window.__vehicleFlashes = ' . Json::htmlEncode($flashes) . ';', View::POS_HEAD);
$this->registerJs('window.__vehicleCsrf = ' . Json::htmlEncode([
    'param' => Yii::$app->request->csrfParam,
    'token' => Yii::$app->request->getCsrfToken(),
]) . ';', View::POS_HEAD);

$this->registerJs(<<<'JS'
(function () {
  var overlay, lastFocus;

  function h(tag, cls, text) { var e = document.createElement(tag); if (cls) { e.className = cls; } if (text) { e.textContent = text; } return e; }

  function close() {
    overlay.classList.remove('is-open');
    if (lastFocus) { lastFocus.focus(); }
  }

  function open(link) {
    lastFocus = link;
    var get = function (name) { return link.getAttribute('data-' + name) || ''; };
    var tone = get('tone') || 'primary';
    if (!overlay) {
      overlay = h('div', 'gm-overlay');
      overlay.addEventListener('mousedown', function (e) { if (e.target === overlay) { close(); } });
      overlay.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') { close(); return; }
        if (e.key === 'Tab') {   // keep Tab inside the popup
          e.preventDefault();
          var b = overlay.querySelectorAll('button');
          (document.activeElement === b[0] ? b[1] : b[0]).focus();
        }
      });
      document.body.appendChild(overlay);
    }
    overlay.innerHTML = '';

    var box = h('div', 'gm-box t-' + tone);
    box.setAttribute('role', 'dialog');
    box.setAttribute('aria-modal', 'true');
    box.setAttribute('aria-label', get('title'));

    var head = h('div', 'gm-head');
    head.appendChild(h('div', 'gm-icon', tone === 'danger' ? '!' : (tone === 'success' ? '\u2713' : 'i')));
    head.appendChild(h('h3', 'gm-title', get('title') || 'Are you sure?'));

    var body = h('div', 'gm-body');
    body.appendChild(h('p', '', get('message')));
    var points = get('points').split('|').filter(Boolean);
    if (points.length) {
      var ul = h('ul', 'gm-points');
      points.forEach(function (t) { ul.appendChild(h('li', '', t)); });
      body.appendChild(ul);
    }
    if (get('warning')) { body.appendChild(h('div', 'gm-warn', get('warning'))); }

    var foot = h('div', 'gm-foot');
    var cancel = h('button', 'gm-cancel', 'Cancel'); cancel.type = 'button';
    var ok = h('button', 'gm-ok', get('ok') || 'Confirm'); ok.type = 'button';
    foot.appendChild(cancel);
    foot.appendChild(ok);

    cancel.addEventListener('click', close);
    ok.addEventListener('click', function () {
      var form = h('form');
      form.method = 'post';
      form.action = get('post-url');
      var input = h('input');
      input.type = 'hidden';
      input.name = window.__vehicleCsrf.param;
      input.value = window.__vehicleCsrf.token;
      form.appendChild(input);
      document.body.appendChild(form);
      ok.disabled = true; cancel.disabled = true; ok.textContent = 'Please wait...';
      form.submit();
    });

    box.appendChild(head);
    box.appendChild(body);
    box.appendChild(foot);
    overlay.appendChild(box);
    overlay.classList.add('is-open');
    // delete: focus starts on Cancel, so Enter does not delete by mistake
    (tone === 'danger' ? cancel : ok).focus();
  }

  document.addEventListener('click', function (e) {
    var link = e.target.closest('[data-gate-confirm]');
    if (!link) { return; }
    e.preventDefault();
    e.stopPropagation();
    open(link);
  }, true);

  var list = window.__vehicleFlashes || [];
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
      if (f.type !== 'danger') { setTimeout(function () { t.remove(); }, 8000); }
    });
    document.body.appendChild(wrap);
  }
})();
JS
, View::POS_END);