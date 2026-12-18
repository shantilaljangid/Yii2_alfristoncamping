<?php

use yii\web\View;

/**
 * Confirm popup (same look as the Open gate / Emergency popup on Gate / ANPR Events) and result notices
 * for the Gate Settings page.
 *
 * A button opens it with data-attributes:
 *   data-gate-confirm="1" data-tone="primary|secondary|danger|success" data-title data-message data-ok
 *   data-summary="1" (list what changed in the form before saving)
 */

$this->registerCss(<<<'CSS'
.gm-overlay{position:fixed;top:0;left:0;right:0;bottom:0;z-index:100000;background:rgba(17,24,39,.55);display:none;align-items:center;justify-content:center;padding:16px}
.gm-overlay.is-open{display:flex}
.gm-box{background:#fff;border-radius:14px;width:100%;max-width:600px;box-shadow:0 20px 60px rgba(0,0,0,.35);overflow:hidden;animation:gm-pop .15s ease-out}
@keyframes gm-pop{from{transform:translateY(8px) scale(.97);opacity:0}to{transform:none;opacity:1}}
.gm-head{display:flex;gap:14px;align-items:center;padding:18px 20px 6px}
.gm-icon{flex:0 0 auto;width:44px;height:44px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:24px;font-weight:700;color:#fff;background:#0d6efd}
.gm-box.t-danger .gm-icon{background:#dc3545}.gm-box.t-success .gm-icon{background:#198754}.gm-box.t-secondary .gm-icon{background:#6c757d}
.gm-title{font-size:19px;font-weight:700;margin:0;line-height:1.25}
.gm-body{padding:6px 20px 4px;color:#444;font-size:14px}
.gm-body p{margin:6px 0}
.gm-body p.gm-warn{margin:10px 0;padding:9px 12px;background:#fff4df;border:1px solid #f4d79b;border-radius:8px;color:#7a5200;font-size:13px}
.gm-points{margin:8px 0 6px;padding-left:18px;color:#555;font-size:13px}
.gm-changes{margin:10px 0 6px;border:1px solid #e3e6ea;border-radius:8px;max-height:220px;overflow:auto}
.gm-change{padding:7px 10px;font-size:13px;border-bottom:1px solid #f0f2f4}
.gm-change:last-child{border-bottom:0}
.gm-change b{display:block;font-size:11px;text-transform:uppercase;letter-spacing:.4px;color:#6c757d;font-weight:700}
.gm-change .gm-old{color:#9aa4ad;text-decoration:line-through;margin-right:6px}
.gm-change .gm-new{color:#198754;font-weight:700}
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

// flash messages of this page are shown as notices, and cleared so they are not shown twice
$gmFlashes = [];
foreach (Yii::$app->session->getAllFlashes(true) as $gmType => $gmMsgs) {
    foreach ((array)$gmMsgs as $gmMsg) {
        $gmFlashes[] = ['type' => $gmType, 'msg' => strip_tags((string)$gmMsg)];
    }
}
$this->registerJs('window.__gateFlashes = ' . \yii\helpers\Json::htmlEncode($gmFlashes) . ';', View::POS_HEAD);

$this->registerJs(<<<'JS'
(function () {
  var overlay, box, lastFocus, pending, snap = null;

  function h(tag, cls, text) { var e = document.createElement(tag); if (cls) { e.className = cls; } if (text) { e.textContent = text; } return e; }

  // ---- what did the user change in the form? ----
  function fieldName(form) {
    var names = {}, list = [];
    form.querySelectorAll('input,textarea,select').forEach(function (el) {
      if (!el.name || el.name === '_csrf' || el.type === 'hidden' || el.type === 'submit' || el.type === 'button') { return; }
      if (!names[el.name]) { names[el.name] = 1; list.push(el.name); }
    });
    return list;
  }
  function labelOf(form, name) {
    var el = form.querySelector('[name="' + name + '"]');
    var group = el && el.closest ? el.closest('.form-group') : null;
    var lab = group ? group.querySelector('label.control-label, label') : null;
    var txt = name;
    if (lab) {
      // use only the label name: leave out the "?" help icon and its tooltip text
      var copy = lab.cloneNode(true);
      var tips = copy.querySelectorAll('.gs-tip');
      for (var i = 0; i < tips.length; i++) { tips[i].parentNode.removeChild(tips[i]); }
      txt = copy.textContent.trim();
    }
    return txt || name;
  }
  function valueOf(form, name) {
    var els = Array.prototype.filter.call(form.querySelectorAll('[name="' + name + '"]'), function (e) { return e.type !== 'hidden'; });
    if (!els.length) { return ''; }
    var first = els[0];
    if (first.type === 'radio') {
      var c = els.filter(function (e) { return e.checked; })[0];
      if (!c) { return ''; }
      var l = c.closest ? c.closest('label') : null;
      return (l ? l.textContent : c.value).trim();
    }
    if (first.type === 'checkbox') { return first.checked ? 'Yes' : 'No'; }
    return (first.value || '').trim();
  }
  function takeSnapshot(form) {
    var s = {};
    fieldName(form).forEach(function (n) { s[n] = valueOf(form, n); });
    return s;
  }
  function changesOf(form) {
    var out = [];
    fieldName(form).forEach(function (n) {
      var before = snap && n in snap ? snap[n] : '', now = valueOf(form, n);
      if (before !== now) { out.push({ name: n, label: labelOf(form, n), before: before, now: now }); }
    });
    return out;
  }
  function show(v, name) {
    if (/password/i.test(name)) { return v === '' ? '(empty)' : '(hidden)'; }
    if (v === '') { return '(empty)'; }
    return v.length > 60 ? v.slice(0, 57) + '...' : v;
  }

  function close() {
    if (overlay) { overlay.classList.remove('is-open'); }
    pending = null;
    if (lastFocus && lastFocus.focus) { lastFocus.focus(); }
  }

  function open(btn) {
    lastFocus = btn; pending = btn;
    var tone = btn.getAttribute('data-tone') || 'primary';
    var changes = null;
    if (btn.getAttribute('data-summary') && btn.form) { changes = changesOf(btn.form); }
    var nothing = changes !== null && changes.length === 0;

    if (!overlay) {
      overlay = h('div', 'gm-overlay');
      overlay.addEventListener('mousedown', function (e) { if (e.target === overlay) { close(); } });
      document.body.appendChild(overlay);
    }
    overlay.innerHTML = '';
    box = h('div', 'gm-box t-' + (nothing ? 'secondary' : tone));
    box.setAttribute('role', 'dialog'); box.setAttribute('aria-modal', 'true');

    var head = h('div', 'gm-head');
    head.appendChild(h('div', 'gm-icon', nothing ? 'i' : (tone === 'danger' ? '!' : (tone === 'success' ? '\u2713' : 'i'))));
    var title = h('h3', 'gm-title', nothing ? 'Nothing has changed' : (btn.getAttribute('data-title') || 'Are you sure?'));
    title.id = 'gm-title'; box.setAttribute('aria-labelledby', 'gm-title');
    head.appendChild(title);
    box.appendChild(head);

    var body = h('div', 'gm-body');
    body.appendChild(h('p', '', nothing ? 'There is nothing new to save. Change a setting first.' : (btn.getAttribute('data-message') || '')));
    // optional warning: a hidden-or-shown element on the page (data-warning-from="<id>"); shown in the popup while it is visible
    var warnEl = btn.getAttribute('data-warning-from') ? document.getElementById(btn.getAttribute('data-warning-from')) : null;
    if (warnEl && !warnEl.hidden && !nothing) {
      body.appendChild(h('p', 'gm-warn', '⚠ ' + warnEl.textContent.replace(/\s+/g, ' ').trim()));
    }
    if (changes && changes.length) {
      var box2 = h('div', 'gm-changes');
      changes.forEach(function (c) {
        var row = h('div', 'gm-change');
        row.appendChild(h('b', '', c.label));
        row.appendChild(h('span', 'gm-old', show(c.before, c.name)));
        row.appendChild(h('span', 'gm-new', show(c.now, c.name)));
        box2.appendChild(row);
      });
      body.appendChild(box2);
    }
    box.appendChild(body);

    var foot = h('div', 'gm-foot');
    var cancel = h('button', 'gm-cancel', nothing ? 'Close' : 'Cancel'); cancel.type = 'button';
    foot.appendChild(cancel);
    var ok = null;
    if (!nothing) {
      ok = h('button', 'gm-ok', btn.getAttribute('data-ok') || 'Confirm'); ok.type = 'button';
      foot.appendChild(ok);
    }
    box.appendChild(foot);
    overlay.appendChild(box);

    cancel.addEventListener('click', close);
    if (ok) {
      ok.addEventListener('click', function () {
        if (!pending) { return; }
        ok.disabled = true; cancel.disabled = true; ok.textContent = 'Sending...';
        pending.form.submit();
      });
    }
    box.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') { close(); return; }
      if (e.key === 'Tab') {                                   // keep Tab inside the popup
        var f = box.querySelectorAll('button:not([disabled])');
        if (!f.length) { return; }
        var first = f[0], last = f[f.length - 1];
        if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
        else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
      }
    });
    overlay.classList.add('is-open');
    (ok || cancel).focus();
  }

  // remember how the form looked when the page opened
  var f0 = document.querySelector('[data-summary="1"]');
  if (f0 && f0.form) { snap = takeSnapshot(f0.form); }

  // capture phase: runs before any other click handler on the button
  document.addEventListener('click', function (e) {
    var b = e.target.closest ? e.target.closest('[data-gate-confirm]') : null;
    if (!b) { return; }
    e.preventDefault(); e.stopPropagation();
    open(b);
  }, true);

  // result notices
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
