/* ==========================================================
   admin/js/ui.js : reusable UI components (jQuery)
   - $.fn.cselect()  custom single / multiple select
   - $.fn.dpick()    custom date picker
   - UI.Popup        reusable popup (open / confirm / form)
   - UI.toast        small notifications
   - UI.validate     simple form validation
   Everything auto-starts on [data-cselect] and [data-dpick].
   ========================================================== */
(function ($) {
  'use strict';

  var UI = window.UI = {};
  var esc = UI.esc = function (s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  };

  /* ---------- date helpers ---------- */
  var MONTHS = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
  var MS = MONTHS.map(function (m) { return m.slice(0, 3); });
  var pad = function (n) { return String(n).padStart(2, '0'); };
  var D = UI.date = {
    iso: function (y, m, d) { return y + '-' + pad(m + 1) + '-' + pad(d); },
    parse: function (s) {
      var p = String(s || '').split('-').map(Number);
      return (p.length === 3 && !p.some(isNaN)) ? { y: p[0], m: p[1] - 1, d: p[2] } : null;
    },
    fmt: function (s) { var p = D.parse(s); return p ? pad(p.d) + ' ' + MS[p.m] + ' ' + p.y : ''; },
    today: function () { var t = new Date(); return D.iso(t.getFullYear(), t.getMonth(), t.getDate()); },
    addDays: function (iso, n) { var p = D.parse(iso), t = new Date(p.y, p.m, p.d + n); return D.iso(t.getFullYear(), t.getMonth(), t.getDate()); }
  };

  /* ---------- open floating panels (selects, date pickers) ---------- */
  var closers = [];
  function closeAllPanels(except) {
    closers.slice().forEach(function (c) { if (c !== except) { c(); } });
  }
  $(document).on('mousedown touchstart', function (e) {
    if (!$(e.target).closest('.cs, .cs-panel, .dp-input, .dp-panel').length) { closeAllPanels(); }
  });
  $(document).on('keydown', function (e) { if (e.key === 'Escape') { closeAllPanels(); } });

  /* Where to attach a floating panel. Inside a Bootstrap modal it must live INSIDE the
     modal, otherwise Bootstrap's focus trap steals focus from the search box (typing fails). */
  function panelHost($el) {
    var $m = $el.closest('.modal');
    return $m.length ? $m : $('body');
  }

  function placePanel($panel, $anchor, minW) {
    var r = $anchor[0].getBoundingClientRect();
    var w = Math.max(r.width, minW || 0);
    var h = $panel.outerHeight();
    var below = window.innerHeight - r.bottom;
    var up = below < h + 14 && r.top > below;
    var left = Math.min(Math.max(8, r.left), window.innerWidth - w - 8);
    $panel.css({ left: left, width: w, top: up ? Math.max(8, r.top - h - 6) : r.bottom + 6 }).toggleClass('up', up);
  }

  /* ==========================================================
     Custom select (single + multiple)
     <select data-cselect [multiple] [data-search] [data-placeholder="..."]>
       <option value="x" data-dot="#e00" data-icon="bi-star">Label</option>
     ========================================================== */
  $.fn.cselect = function () {
    return this.each(function () {
      var sel = this, $sel = $(sel);
      if ($sel.data('csApi')) { return; }
      var multi = sel.multiple;
      var searchable = $sel.is('[data-search]');
      var placeholder = $sel.data('placeholder') || 'Select an option';
      var hl = -1, query = '', isOpen = false;

      var $cs = $('<div class="cs"></div>').toggleClass('cs-multi', multi);
      var $trig = $('<button type="button" class="cs-trigger" aria-haspopup="listbox" aria-expanded="false"><span class="cs-value"></span><i class="bi bi-chevron-down cs-caret"></i></button>');
      var $panel = $('<div class="cs-panel" tabindex="-1"></div>');
      var $search = searchable ? $('<div class="cs-search"><i class="bi bi-search"></i><input type="text" placeholder="Search..." aria-label="Search options" autocomplete="off"></div>') : $();
      var $list = $('<ul class="cs-list" role="listbox"></ul>').attr('aria-multiselectable', multi ? 'true' : null);
      var $foot = multi ? $('<div class="cs-foot"><button type="button" class="cs-clear">Clear all</button><button type="button" class="cs-done">Done</button></div>') : $();
      $cs.insertBefore($sel);
      $panel.append($search, $list, $foot).appendTo(panelHost($cs));
      $cs.append($sel.addClass('cs-native').attr({ tabindex: -1, 'aria-hidden': 'true' }), $trig);

      function options() {
        return $sel.find('option').map(function () {
          var $o = $(this);
          return { value: this.value, text: $o.text(), sel: this.selected, disabled: this.disabled,
            dot: $o.data('dot'), icon: $o.data('icon'), av: $o.data('av'), avc: $o.data('avc') };
        }).get();
      }
      function decor(o) {
        if (o.dot) { return '<span class="dot" style="background:' + esc(o.dot) + '"></span>'; }
        if (o.icon) { return '<i class="bi ' + esc(o.icon) + ' ic"></i>'; }
        if (o.av) { return '<span class="av av-sm c' + (o.avc || 0) + '">' + esc(o.av) + '</span>'; }
        return '';
      }
      function renderTrigger() {
        var o = options(), $v = $trig.find('.cs-value').empty();
        if (multi) {
          var picked = o.filter(function (x) { return x.sel && x.value !== ''; });
          if (!picked.length) { $v.append('<span class="ph">' + esc(placeholder) + '</span>'); return; }
          picked.slice(0, 2).forEach(function (x) {
            $v.append('<span class="chip">' + esc(x.text) + '<span class="chip-x" role="button" aria-label="Remove ' + esc(x.text) + '" data-v="' + esc(x.value) + '"><i class="bi bi-x"></i></span></span>');
          });
          if (picked.length > 2) { $v.append('<span class="chip more">+' + (picked.length - 2) + '</span>'); }
        } else {
          var cur = o.filter(function (x) { return x.sel; })[0];
          if (!cur || (cur.value === '' && !cur.text)) { $v.append('<span class="ph">' + esc(placeholder) + '</span>'); return; }
          $v.append(decor(cur) + '<span class="cs-text' + (cur.value === '' ? ' ph' : '') + '">' + esc(cur.text) + '</span>');
          $v.find('.ic').removeClass('ic');
        }
      }
      function renderList() {
        var q = query.toLowerCase(), html = '';
        options().forEach(function (o, i) {
          if (q && o.text.toLowerCase().indexOf(q) === -1) { return; }
          if (multi && o.value === '') { return; }
          html += '<li class="cs-opt' + (o.sel ? ' sel' : '') + (o.value === '' ? ' is-ph' : '') + (o.disabled ? ' disabled' : '') + '" role="option" aria-selected="' + o.sel + '" data-i="' + i + '">' +
            (multi ? '<span class="mini-box"><i class="bi bi-check-lg"></i></span>' : '') + decor(o) +
            '<span>' + esc(o.text) + '</span>' + (!multi && o.sel ? '<i class="bi bi-check2 ok"></i>' : '') + '</li>';
        });
        $list.html(html || '<li class="cs-empty">No options found</li>');
        hl = -1;
      }
      function refresh() {
        renderTrigger();
        if (isOpen) { renderList(); }
        $trig.prop('disabled', $sel.prop('disabled'));
      }
      function setHl(n) {
        var $o = $list.find('.cs-opt:not(.disabled)');
        if (!$o.length) { return; }
        hl = (n + $o.length) % $o.length;
        $o.removeClass('hl').eq(hl).addClass('hl')[0].scrollIntoView({ block: 'nearest' });
      }
      function open() {
        if (isOpen || $sel.prop('disabled')) { return; }
        closeAllPanels(close);
        isOpen = true; query = '';
        $search.find('input').val('');
        renderList();
        $cs.addClass('open'); $trig.attr('aria-expanded', 'true');
        $panel.addClass('show'); place();
        closers.push(close);

        // (searchable ? $search.find('input') : $panel).trigger('focus');
        if (searchable) {
            var input = $search.find('input')[0];
        
            if (input) {
                setTimeout(function () {
                    input.focus();
        
                    // Debug
                    console.log('Search focused:', document.activeElement === input);
                }, 50);
            }
        } else {
            $panel.trigger('focus');
        }


        $(window).on('resize.cs' + uid + ' scroll.cs' + uid, place);
        document.addEventListener('scroll', place, true);
      }
      function close() {
        if (!isOpen) { return; }
        isOpen = false;
        $cs.removeClass('open'); $trig.attr('aria-expanded', 'false'); $panel.removeClass('show');
        closers = closers.filter(function (c) { return c !== close; });
        $(window).off('.cs' + uid);
        document.removeEventListener('scroll', place, true);
      }
      function place() { placePanel($panel, $trig, 190); }
      function choose(i) {
        var opt = $sel.find('option')[i];
        if (!opt || opt.disabled) { return; }
        if (multi) { opt.selected = !opt.selected; } else { $sel.val(opt.value); }
        $sel.trigger('change');
        refresh();
        if (!multi) { close(); $trig.trigger('focus'); } else if (isOpen) { renderList(); }
      }
      var uid = ($.fn.cselect._n = ($.fn.cselect._n || 0) + 1);

      $trig.on('click', function () { isOpen ? close() : open(); });
      $trig.on('keydown', function (e) {
        if (['ArrowDown', 'ArrowUp', 'Enter', ' '].indexOf(e.key) > -1) { e.preventDefault(); open(); setHl(0); }
      });
      $trig.on('click', '.chip-x', function (e) {
        e.stopPropagation();
        var v = String($(this).data('v'));
        $sel.find('option').each(function () { if (this.value === v) { this.selected = false; } });
        $sel.trigger('change'); refresh();
      });
      $list.on('click', '.cs-opt', function () { choose($(this).data('i')); });
      $list.on('mousemove', '.cs-opt', function () { $list.find('.hl').removeClass('hl'); $(this).addClass('hl'); });
      $panel.on('keydown', function (e) {
        if (e.key === 'ArrowDown') { e.preventDefault(); setHl(hl + 1); }
        else if (e.key === 'ArrowUp') { e.preventDefault(); setHl(hl - 1); }
        else if (e.key === 'Enter') { e.preventDefault(); var $h = $list.find('.cs-opt.hl'); if ($h.length) { choose($h.data('i')); } else if (multi) { close(); } }
        else if (e.key === 'Escape') { e.stopPropagation(); close(); $trig.trigger('focus'); }
        else if (e.key === 'Tab') { close(); }
      });
      $search.find('input').on('input', function () { query = this.value; renderList(); place(); });
      $foot.on('click', '.cs-clear', function () { $sel.find('option').prop('selected', false); $sel.trigger('change'); refresh(); });
      $foot.on('click', '.cs-done', function () { close(); $trig.trigger('focus'); });
      $sel.on('cs:refresh', refresh);
      $sel.closest('form').on('reset', function () { setTimeout(refresh, 0); });
      $sel.attr('id') && $('label[for="' + $sel.attr('id') + '"]').on('click', function (e) { e.preventDefault(); $trig.trigger('focus'); });

      $sel.data('csApi', { open: open, close: close, refresh: refresh, destroy: function () { close(); $panel.remove(); } });
      refresh();
    });
  };

  /* ==========================================================
     Custom date picker
     <input data-dpick [data-min="today"|"2026-01-01"] [data-value="2026-11-07"] placeholder="...">
     Reads value:  $input.data('value')  -> "YYYY-MM-DD"
     Set value:    $input.trigger('dp:set', ['2026-11-30'])   (or '' to clear)
     Event:        $input.on('dp:change', function (e, iso) {})
     ========================================================== */
  $.fn.dpick = function () {
    return this.each(function () {
      var $in = $(this);
      if ($in.data('dpApi')) { return; }
      $in.attr({ readonly: true, autocomplete: 'off' }).addClass('in dp-input');
      if (!$in.parent().hasClass('in-wrap')) { $in.wrap('<div class="in-wrap"></div>').before('<i class="bi bi-calendar3"></i>'); }
      var $panel = $('<div class="dp-panel" tabindex="-1" role="dialog" aria-label="Choose a date"></div>').appendTo(panelHost($in));
      var view = null, mode = 'days', isOpen = false;
      var min = $in.data('min') === 'today' ? D.today() : ($in.data('min') || '');
      var uid = ($.fn.dpick._n = ($.fn.dpick._n || 0) + 1);

      function value() { return $in.data('value') ? String($in.data('value')) : ''; }
      function set(v, silent) {
        v = v || '';
        $in.data('value', v).val(v ? D.fmt(v) : '');
        if (!silent) { $in.trigger('dp:change', [v]); }
      }
      function render() {
        var sel = value(), td = D.today(), h = '';
        if (mode === 'days') {
          var first = new Date(view.y, view.m, 1).getDay(), dim = new Date(view.y, view.m + 1, 0).getDate(), pd = new Date(view.y, view.m, 0).getDate();
          h += '<div class="dp-head"><button type="button" class="dp-nav" data-nav="-1" aria-label="Previous month"><i class="bi bi-chevron-left"></i></button><button type="button" class="dp-title" data-mode="months">' + MONTHS[view.m] + ' ' + view.y + '</button><button type="button" class="dp-nav" data-nav="1" aria-label="Next month"><i class="bi bi-chevron-right"></i></button></div><div class="dp-grid">';
          ['Su', 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa'].forEach(function (d) { h += '<div class="dp-dow">' + d + '</div>'; });
          for (var i = 0; i < 42; i++) {
            var n = i - first + 1, y = view.y, m = view.m, out = false;
            if (n < 1) { n = pd + n; m--; out = true; } else if (n > dim) { n = n - dim; m++; out = true; }
            if (m < 0) { m = 11; y--; } else if (m > 11) { m = 0; y++; }
            var iso = D.iso(y, m, n);
            h += '<button type="button" class="dp-day' + (out ? ' out' : '') + (iso === td ? ' today' : '') + (iso === sel ? ' sel' : '') + '" data-iso="' + iso + '"' + (min && iso < min ? ' disabled' : '') + '>' + n + '</button>';
          }
          h += '</div><div class="dp-foot"><button type="button" data-act="today">Today</button><button type="button" data-act="clear">Clear</button></div>';
        } else {
          h += '<div class="dp-head"><button type="button" class="dp-nav" data-nav="-12" aria-label="Previous year"><i class="bi bi-chevron-left"></i></button><button type="button" class="dp-title" data-mode="days">' + view.y + '</button><button type="button" class="dp-nav" data-nav="12" aria-label="Next year"><i class="bi bi-chevron-right"></i></button></div><div class="dp-months">';
          MS.forEach(function (mm, i) { h += '<button type="button" class="dp-month' + (i === view.m ? ' sel' : '') + '" data-month="' + i + '">' + mm + '</button>'; });
          h += '</div>';
        }
        $panel.html(h);
      }
      function place() { placePanel($panel, $in.parent(), 292); }
      function open() {
        if (isOpen) { return; }
        closeAllPanels(close);
        var p = D.parse(value()) || D.parse(D.today());
        view = { y: p.y, m: p.m }; mode = 'days';
        render(); isOpen = true;
        $panel.addClass('show'); place(); closers.push(close);
        $(window).on('resize.dp' + uid, place);
        document.addEventListener('scroll', place, true);
      }
      function close() {
        if (!isOpen) { return; }
        isOpen = false; $panel.removeClass('show');
        closers = closers.filter(function (c) { return c !== close; });
        $(window).off('.dp' + uid);
        document.removeEventListener('scroll', place, true);
      }

      $in.on('click', open).on('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ' || e.key === 'ArrowDown') { e.preventDefault(); open(); }
        if (e.key === 'Backspace' || e.key === 'Delete') { set(''); }
      });
      $panel.on('click', '[data-nav]', function () {
        var n = +$(this).data('nav');
        if (mode === 'days') { view.m += n; if (view.m < 0) { view.m = 11; view.y--; } if (view.m > 11) { view.m = 0; view.y++; } } else { view.y += n / 12; }
        render();
      }).on('click', '[data-mode]', function () { mode = $(this).data('mode'); render(); })
        .on('click', '[data-month]', function () { view.m = +$(this).data('month'); mode = 'days'; render(); })
        .on('click', '.dp-day', function () { set($(this).data('iso')); close(); $in.trigger('focus'); })
        .on('click', '[data-act="today"]', function () { if (!min || D.today() >= min) { set(D.today()); close(); } })
        .on('click', '[data-act="clear"]', function () { set(''); close(); })
        .on('keydown', function (e) { if (e.key === 'Escape') { e.stopPropagation(); close(); $in.trigger('focus'); } });
      $in.on('dp:set', function (e, v) { set(v, true); $in.trigger('dp:change', [v || '']); });

      set(value(), true);
      $in.data('dpApi', { open: open, close: close, destroy: function () { close(); $panel.remove(); } });
    });
  };

  /* ---------- init helpers ---------- */
  UI.init = function (root) {
    var $r = $(root || document);
    $r.find('select[data-cselect]').cselect();
    $r.find('input[data-dpick]').dpick();
  };
  UI.destroy = function (root) {
    $(root).find('select[data-cselect]').each(function () { var a = $(this).data('csApi'); a && a.destroy(); });
    $(root).find('input[data-dpick]').each(function () { var a = $(this).data('dpApi'); a && a.destroy(); });
  };

  /* password show/hide : <button data-toggle-pass> inside .in-wrap next to the input */
  $(document).on('click', '[data-toggle-pass]', function () {
    var $b = $(this), $i = $b.closest('.in-wrap').find('input.in');
    var show = $i.attr('type') === 'password';
    $i.attr('type', show ? 'text' : 'password');
    $b.attr('aria-label', show ? 'Hide password' : 'Show password').find('i').attr('class', 'bi ' + (show ? 'bi-eye-slash' : 'bi-eye'));
    $i.trigger('focus');
  });

  /* ==========================================================
     Validation
     Fields need: wrapper .fld, [required], optional data-error="msg"
     ========================================================== */
  var EMAIL = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
  UI.validate = function ($form) {
    var ok = true, $first = null;
    $form.find('.fld').each(function () {
      var $f = $(this), $c = $f.find('input:not([type=checkbox]):not([type=radio]), textarea, select').first();
      var $chk = $f.find('input[type=checkbox][required]');
      var msg = '';
      if ($chk.length) { if (!$chk.prop('checked')) { msg = $chk.data('error') || 'Please tick this box to continue.'; } }
      else if ($c.length && $c.is('[required]')) {
        var v = $c.val();
        var empty = Array.isArray(v) ? !v.length : !String(v == null ? '' : v).trim() && !$c.data('value');
        if ($c.hasClass('dp-input')) { empty = !$c.data('value'); }
        if (empty) { msg = $c.data('error') || 'This field is required.'; }
      }
      if (!msg && $c.length && $c.val()) {
        if ($c.attr('type') === 'email' && !EMAIL.test($c.val())) { msg = 'Please enter a valid email address.'; }
        else if ($c.attr('minlength') && $c.val().length < +$c.attr('minlength')) { msg = 'Please enter at least ' + $c.attr('minlength') + ' characters.'; }
      }
      $f.toggleClass('is-invalid', !!msg);
      if (msg) {
        if (!$f.find('.fld-err').length) { $f.append('<div class="fld-err"></div>'); }
        $f.find('.fld-err').text(msg);
        ok = false; if (!$first) { $first = $c.length ? $c : $chk; }
      }
    });
    if ($first) { var f = $first.hasClass('cs-native') ? $first.closest('.fld').find('.cs-trigger') : $first; f.trigger('focus'); }
    return ok;
  };
  $(document).on('input change dp:change', '.fld.is-invalid input, .fld.is-invalid textarea, .fld.is-invalid select', function () {
    $(this).closest('.fld').removeClass('is-invalid');
  });

  /* ==========================================================
     Toast
     UI.toast('Saved', { type: 'success' | 'error', icon: 'bi-check-circle', duration: 3200 })
     ========================================================== */
  UI.toast = function (msg, opt) {
    opt = opt || {};
    var $wrap = $('.toasts');
    if (!$wrap.length) { $wrap = $('<div class="toasts" role="status" aria-live="polite"></div>').appendTo('body'); }
    var icon = opt.icon || (opt.type === 'error' ? 'bi-exclamation-circle' : 'bi-check-circle');
    var $t = $('<div class="toast-x ' + (opt.type || '') + '"><i class="bi ' + icon + '"></i><span>' + esc(msg) + '</span></div>').appendTo($wrap);
    setTimeout(function () { $t.addClass('out'); setTimeout(function () { $t.remove(); }, 320); }, opt.duration || 3200);
  };

  /* ==========================================================
     Popup : reusable dialog
     --------------------------------------------------------
     var p = UI.Popup.open({
       title: 'Add task', subtitle: 'optional', icon: 'bi-plus-lg', tone: '' | 'danger' | 'ok' | 'warn',
       size: 'sm' | 'md' | 'lg', center: false,
       content: '<p>html</p>' | $el | function (api) { return html },
       buttons: [{ text:'Cancel', variant:'ghost' }, { text:'Save', variant:'primary', close:false, onClick:function(api){} }],
       form: true,                         // wraps in <form>, validates required fields, Enter submits
       onSubmit: function ($form, api) {}, // return false to keep it open
       onOpen: function (api) {}, onClose: function () {},
       closeOnBackdrop: true
     });
     api: { el, close(), loading(bool), find(sel) }
     UI.Popup.confirm({ title, message, confirmText, tone:'danger', onConfirm })
     ========================================================== */
  var stack = [], ppId = 0, lastFocus = null;
  var Popup = UI.Popup = {};

  Popup.open = function (o) {
    o = $.extend({ size: 'md', tone: '', buttons: [], closeOnBackdrop: true }, o);
    var id = 'pp' + (++ppId);
    var $ov = $('<div class="pp-overlay"></div>');
    var $dlg = $(o.form ? '<form class="pp" novalidate></form>' : '<div class="pp"></div>')
      .addClass('pp-' + o.size).toggleClass('pp-center', !!o.center)
      .attr({ role: 'dialog', 'aria-modal': 'true', 'aria-labelledby': id + 't' });
    var head = '<div class="pp-head">' +
      (o.icon ? '<span class="pp-ico ' + esc(o.tone) + '"><i class="bi ' + esc(o.icon) + '"></i></span>' : '') +
      '<div><h3 id="' + id + 't">' + esc(o.title || '') + '</h3>' + (o.subtitle ? '<p>' + esc(o.subtitle) + '</p>' : '') + '</div>' +
      '<button type="button" class="btn-ico pp-x" aria-label="Close"><i class="bi bi-x-lg"></i></button></div>';
    var $body = $('<div class="pp-body"></div>');
    var $foot = $('<div class="pp-foot"></div>');
    $dlg.append(head, $body, $foot);
    $ov.append($dlg).appendTo('body');

    var api = {
      el: $dlg, overlay: $ov,
      find: function (s) { return $dlg.find(s); },
      loading: function (on) { $dlg.find('.pp-foot .btnx').prop('disabled', !!on); $dlg.find('[type=submit]').toggleClass('is-loading', !!on); },
      close: close
    };

    var c = typeof o.content === 'function' ? o.content(api) : o.content;
    $body.append(c || '');

    (o.buttons || []).forEach(function (b) {
      var cls = { primary: '', ghost: 'btnx-ghost', danger: 'btnx-danger', mint: 'btnx-mint' }[b.variant || 'ghost'];
      var $b = $('<button class="btnx ' + (cls || '') + '"></button>').attr('type', b.submit ? 'submit' : 'button')
        .html((b.icon ? '<i class="bi ' + esc(b.icon) + '"></i>' : '') + esc(b.text));
      $b.on('click', function (e) {
        var r = b.onClick ? b.onClick(api, e) : undefined;
        if (!b.submit && b.close !== false && r !== false) { close(); }
      });
      $foot.append($b);
    });

    if (o.form) {
      $dlg.on('submit', function (e) {
        e.preventDefault();
        if (!UI.validate($dlg)) { return; }
        var r = o.onSubmit ? o.onSubmit($dlg, api) : undefined;
        if (r !== false) { close(); }
      });
    }

    $dlg.find('.pp-x').on('click', function () { close(); });
    $ov.on('mousedown', function (e) { if (e.target === $ov[0] && o.closeOnBackdrop) { close(); } });

    UI.init($dlg);
    lastFocus = lastFocus || document.activeElement;
    $('body').addClass('no-scroll');
    var entry = { api: api, close: close };
    stack.push(entry);
    requestAnimationFrame(function () {
      $ov.addClass('show');
      var $f = $dlg.find('input:not([type=hidden]):not([readonly]), textarea, .cs-trigger, .btnx').first();
      setTimeout(function () { ($f.length ? $f : $dlg).trigger('focus'); }, 120);
      o.onOpen && o.onOpen(api);
    });

    var closing = false;
    function close() {
      if (closing) { return; }
      closing = true;
      $ov.removeClass('show');
      setTimeout(function () {
        UI.destroy($dlg);
        $ov.remove();
        stack = stack.filter(function (s) { return s !== entry; });
        if (!stack.length) { $('body').removeClass('no-scroll'); if (lastFocus && lastFocus.focus) { try { lastFocus.focus(); } catch (e) {} } lastFocus = null; }
        o.onClose && o.onClose();
      }, 260);
    }
    return api;
  };

  Popup.confirm = function (o) {
    o = $.extend({ title: 'Are you sure?', message: '', confirmText: 'Confirm', cancelText: 'Cancel', tone: 'warn', icon: 'bi-question-lg' }, o);
    if (o.tone === 'danger' && !o.iconSet) { o.icon = o.icon === 'bi-question-lg' ? 'bi-trash3' : o.icon; }
    return Popup.open({
      title: o.title, icon: o.icon, tone: o.tone, size: 'sm', center: true,
      content: '<p class="muted text-center mb-0">' + esc(o.message) + '</p>',
      buttons: [
        { text: o.cancelText, variant: 'ghost' },
        { text: o.confirmText, variant: o.tone === 'danger' ? 'danger' : 'primary', onClick: function (api) { o.onConfirm && o.onConfirm(api); } }
      ]
    });
  };

  Popup.closeAll = function () { stack.slice().forEach(function (s) { s.close(); }); };
  $(document).on('keydown', function (e) {
    if (!stack.length) { return; }
    var top = stack[stack.length - 1];
    if (e.key === 'Escape' && !$('.cs-panel.show, .dp-panel.show').length) { top.close(); }
    if (e.key === 'Tab') {
      var $f = top.api.el.find('a[href], button:not(:disabled), input:not([type=hidden]):not(:disabled), textarea, select:not(.cs-native)').filter(':visible');
      if (!$f.length) { return; }
      var first = $f[0], last = $f[$f.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    }
  });

  /* declarative trigger: <button data-popup-confirm data-title=".." data-message=".."> (optional helper) */

  $(function () { UI.init(document); });
})(jQuery);