<?php

use yii\helpers\Json;
use yii\web\View;

/**
 * Confirm popup and result notices for the Overstays page.
 * Same look and behaviour as the confirm popup of Open entry gate / Open exit gate on the Gate / ANPR Events page.
 *
 * A link opens the popup when it has data-gate-confirm="1". After Confirm either the form named in data-form is submitted,
 * or (data-post-url) a POST to that URL is sent with the CSRF token.
 * Other data-* attributes: data-tone, data-title, data-message, data-points (separated by |), data-warning, data-ok, data-user,
 * data-note="optional" (adds a note box, sent as the POST field "note"), data-chips (quick note buttons, separated by |).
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
.gm-box.t-danger .gm-icon{background:#dc3545}.gm-box.t-success .gm-icon{background:#198754}.gm-box.t-secondary .gm-icon{background:#6c757d}
.gm-title{font-size:19px;font-weight:700;margin:0;line-height:1.25}
.gm-body{padding:6px 20px 4px;color:#444;font-size:14px}
.gm-body p{margin:6px 0}
.gm-points{margin:8px 0 6px;padding-left:18px;color:#555;font-size:13px}
.gm-warn{background:#fff3cd;border:1px solid #ffe69c;color:#7a5a00;border-radius:8px;padding:8px 10px;font-size:13px;margin:8px 0}
.gm-label{display:block;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.4px;color:#6c757d;margin:10px 0 4px}
.gm-text{width:100%;border:1px solid #ced4da;border-radius:8px;padding:8px 10px;font-size:14px;resize:vertical;min-height:62px}
.gm-text:focus{outline:2px solid #86b7fe;border-color:#86b7fe}
.gm-chips{display:flex;flex-wrap:wrap;gap:6px;margin-top:6px}
.gm-chip{border:1px solid #ced4da;background:#f8f9fa;border-radius:14px;padding:2px 10px;font-size:12px;cursor:pointer}
.gm-chip:hover{background:#e9ecef}
.gm-meta{font-size:12px;color:#6c757d;margin-top:8px}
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

// flash messages of this page are shown as notices (the result of Check now / Close), and cleared so they are not shown twice
$gmFlashes = [];
foreach (Yii::$app->session->getAllFlashes(true) as $gmType => $gmMsgs) {
    foreach ((array)$gmMsgs as $gmMsg) {
        $gmFlashes[] = ['type' => $gmType, 'msg' => strip_tags((string)$gmMsg)];
    }
}
$this->registerJs('window.__gateFlashes = ' . Json::htmlEncode($gmFlashes) . ';', View::POS_HEAD);
$this->registerJs('window.__gateCsrf = ' . Json::htmlEncode([
    'param' => Yii::$app->request->csrfParam,
    'token' => Yii::$app->request->getCsrfToken(),
]) . ';', View::POS_HEAD);

$this->registerJs(<<<'JS'
(function () {
  var overlay, box, lastFocus, pending;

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
    if (!overlay) {
      overlay = h('div', 'gm-overlay');
      overlay.addEventListener('mousedown', function (e) { if (e.target === overlay) { close(); } });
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
    if (pts.length) { var ul = h('ul', 'gm-points'); pts.forEach(function (t) { ul.appendChild(h('li', '', t)); }); body.appendChild(ul); }
    if (btn.getAttribute('data-warning')) { body.appendChild(h('div', 'gm-warn', btn.getAttribute('data-warning'))); }

    // optional note (data-note="optional"), sent as the POST field "note" (data-note-name to change it)
    var ta = null;
    if (btn.getAttribute('data-note')) {
      body.appendChild(h('label', 'gm-label', 'Note (optional)'));
      ta = h('textarea', 'gm-text'); ta.maxLength = 255; ta.id = 'gm-note';
      ta.placeholder = btn.getAttribute('data-note-placeholder') || 'Add a brief note explaining how this overstay case was resolved...';
      body.appendChild(ta);
      var quick = (btn.getAttribute('data-chips') || '').split('|').filter(Boolean);
      if (quick.length) {
        var chips = h('div', 'gm-chips');
        quick.forEach(function (t) {
          var c = h('button', 'gm-chip', t); c.type = 'button';
          c.addEventListener('click', function () { ta.value = t; ta.focus(); });
          chips.appendChild(c);
        });
        body.appendChild(chips);
      }
    }
    
    box.appendChild(body);

    var foot = h('div', 'gm-foot');
    var cancel = h('button', 'gm-cancel', 'Cancel'); cancel.type = 'button';
    var ok = h('button', 'gm-ok', btn.getAttribute('data-ok') || 'Confirm'); ok.type = 'button';
    foot.appendChild(cancel); foot.appendChild(ok);
    box.appendChild(foot);
    overlay.appendChild(box);

    cancel.addEventListener('click', close);
    ok.addEventListener('click', function () {
      if (ok.disabled || !pending) { return; }
      var formId = pending.getAttribute('data-form');
      var form = formId ? document.getElementById(formId) : null;
      if (!form) {
        var url = pending.getAttribute('data-post-url');
        if (!url) { close(); return; }
        form = document.createElement('form');
        form.method = 'post'; form.action = url; form.style.display = 'none';
        var c = window.__gateCsrf || {};
        if (c.param && c.token) {
          var inp = document.createElement('input');
          inp.type = 'hidden'; inp.name = c.param; inp.value = c.token;
          form.appendChild(inp);
        }
        document.body.appendChild(form);
      }
      if (ta) {
        var noteText = ta.value.trim();
        if (noteText) {          
          var nField = pending.getAttribute('data-note-name') || 'note';
          var hid = form.querySelector('input[name="' + nField + '"]');
          if (!hid) { hid = document.createElement('input'); hid.type = 'hidden'; hid.name = nField; form.appendChild(hid); }
          hid.value = noteText;
        }
      }
      ok.disabled = true; cancel.disabled = true; ok.textContent = 'Sending...';
      form.submit();
    });
    box.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') { close(); return; }
      if (e.key === 'Tab') {                                   // keep Tab inside the popup
        var f = box.querySelectorAll('button:not([disabled]), textarea');
        if (!f.length) { return; }
        var first = f[0], last = f[f.length - 1];
        if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
        else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
      }
    });

    overlay.classList.add('is-open');
    (ta || ok).focus();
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
