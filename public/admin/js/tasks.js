/* ==========================================================
   admin/js/tasks.js : task management (list + board, search, filters)
   ========================================================== */
$(function () {
  'use strict';
  var esc = UI.esc, D = UI.date;
  var state = { q: '', tab: 'all', priority: '', project: '', assignees: [], due: '', sort: 'due', view: 'list' };
  try { var v = localStorage.getItem('dw_task_view'); if (v) { state.view = v; } } catch (e) { /* ignore */ }

  function avatars(ids) {
    var h = (ids || []).map(function (id) {
      var p = Store.person(id); return p ? '<span class="av c' + p.c + '" title="' + esc(p.name) + '">' + p.init + '</span>' : '';
    }).join('');
    return h ? '<span class="av-stack">' + h + '</span>' : '<span class="muted small-x">Unassigned</span>';
  }
  function dueText(t) {
    if (!t.due) { return '<span class="muted">No date</span>'; }
    var late = Store.isLate(t), td = D.today();
    var label = t.due === td ? 'Today' : (t.due === D.addDays(td, 1) ? 'Tomorrow' : D.fmt(t.due));
    return '<span class="t-due' + (late ? ' late' : '') + '"><i class="bi bi-' + (late ? 'exclamation-circle' : 'calendar3') + ' me-1"></i>' + label + '</span>';
  }
  function statusBdg(s) { var m = Store.statuses[s]; return '<span class="bdg ' + m.cls + '">' + m.label + '</span>'; }
  function prioBdg(p) { var m = Store.priorities[p]; return '<span class="bdg ' + m.cls + ' plain"><i class="bi bi-flag-fill" style="font-size:.65rem"></i> ' + m.label + '</span>'; }

  function filtered() {
    var td = D.today(), wk = D.addDays(td, 7), q = state.q.toLowerCase();
    var list = Store.all().filter(function (t) {
      if (state.tab !== 'all' && t.status !== state.tab) { return false; }
      if (q && (t.title + ' ' + (t.desc || '') + ' ' + t.project).toLowerCase().indexOf(q) === -1) { return false; }
      if (state.priority && t.priority !== state.priority) { return false; }
      if (state.project && t.project !== state.project) { return false; }
      if (state.assignees.length && !state.assignees.some(function (a) { return t.assignees.indexOf(a) > -1; })) { return false; }
      if (state.due === 'overdue' && !Store.isLate(t)) { return false; }
      if (state.due === 'today' && t.due !== td) { return false; }
      if (state.due === 'week' && !(t.due && t.due >= td && t.due <= wk)) { return false; }
      if (state.due === 'none' && t.due) { return false; }
      return true;
    });
    list.sort(function (a, b) {
      if (state.sort === 'priority') { return Store.priorities[b.priority].w - Store.priorities[a.priority].w; }
      if (state.sort === 'newest') { return b.id - a.id; }
      return (a.due || '9999') < (b.due || '9999') ? -1 : ((a.due || '9999') > (b.due || '9999') ? 1 : 0);
    });
    return list;
  }

  function rowHtml(t, i) {
    return '<div class="t-row' + (t.status === 'done' ? ' done' : '') + '" style="animation-delay:' + Math.min(i, 10) * 30 + 'ms" data-id="' + t.id + '">' +
      '<div class="c-chk"><label class="cx round" aria-label="Mark complete"><input type="checkbox" class="js-done"' + (t.status === 'done' ? ' checked' : '') + '><span class="cx-box"><i class="bi bi-check-lg"></i></span></label></div>' +
      '<div class="t-title"><button type="button" class="js-edit">' + esc(t.title) + '</button><small>' + (t.urgent ? '<span class="urgent-tag"><i class="bi bi-lightning-charge-fill"></i>Urgent</span>' : '') + '<span>' + esc(t.project) + '</span></small></div>' +
      '<div class="t-meta">' +
        '<div class="c-proj">' + avatars(t.assignees) + '</div>' +
        '<div>' + prioBdg(t.priority) + '</div>' +
        '<div>' + statusBdg(t.status) + '</div>' +
        '<div>' + dueText(t) + '</div>' +
      '</div>' +
      '<div class="t-acts"><button class="btn-ico js-edit" aria-label="Edit task"><i class="bi bi-pencil"></i></button><button class="btn-ico danger js-del" aria-label="Delete task"><i class="bi bi-trash3"></i></button></div>' +
    '</div>';
  }
  function cardHtml(t, i) {
    return '<div class="b-card" style="animation-delay:' + Math.min(i, 8) * 30 + 'ms" data-id="' + t.id + '">' +
      '<div class="d-flex justify-content-between align-items-center">' + prioBdg(t.priority) +
      '<label class="cx round" aria-label="Mark complete"><input type="checkbox" class="js-done"' + (t.status === 'done' ? ' checked' : '') + '><span class="cx-box"><i class="bi bi-check-lg"></i></span></label></div>' +
      '<h4 class="js-edit">' + esc(t.title) + '</h4><div class="small-x muted">' + esc(t.project) + (t.urgent ? ' &middot; <span class="urgent-tag"><i class="bi bi-lightning-charge-fill"></i>Urgent</span>' : '') + '</div>' +
      '<div class="row-b">' + dueText(t) + avatars(t.assignees) + '</div></div>';
  }

  function render() {
    var all = Store.all(), list = filtered();
    /* tab counts */
    ['all', 'todo', 'progress', 'review', 'done'].forEach(function (k) {
      $('#tabs [data-tab="' + k + '"] b').text(k === 'all' ? all.length : all.filter(function (t) { return t.status === k; }).length);
    });
    $('#tabs .tab-x').each(function () { $(this).toggleClass('active', $(this).data('tab') === state.tab); });
    $('.js-open-tasks').text(all.filter(function (t) { return t.status !== 'done'; }).length);
    $('#resultCount').text(list.length + (list.length === 1 ? ' task' : ' tasks'));
    var active = state.q || state.priority || state.project || state.assignees.length || state.due;
    $('#clearFilters').toggle(!!active);

    $('#viewList').toggle(state.view === 'list'); $('#viewBoard').toggle(state.view === 'board');
    $('#viewToggle button').each(function () { $(this).toggleClass('active', $(this).data('view') === state.view); });

    if (state.view === 'list') {
      $('#rows').html(list.length ? list.map(rowHtml).join('') :
        '<div class="empty"><i class="bi bi-inboxes"></i><b class="d-block mb-1" style="color:var(--c-navy)">No tasks match</b>Try a different search or clear the filters.</div>');
      $('#listHead').toggleClass('d-none', !list.length);
    } else {
      var html = '';
      Object.keys(Store.statuses).forEach(function (k) {
        var items = list.filter(function (t) { return t.status === k; });
        html += '<div class="b-col" data-status="' + k + '"><div class="b-col-head"><span><i class="dot" style="background:' + Store.statuses[k].color + '"></i>' + Store.statuses[k].label + '</span><em>' + items.length + '</em></div>' +
          items.map(cardHtml).join('') + '<button class="b-add js-add-col" data-status="' + k + '"><i class="bi bi-plus-lg"></i> Add task</button></div>';
      });
      $('#viewBoard').html(html);
    }
  }

  /* ---- events ---- */
  var timer;
  $('#q').on('input', function () { var v = this.value; clearTimeout(timer); timer = setTimeout(function () { state.q = v; render(); }, 150); });
  $('#fPriority').on('change', function () { state.priority = this.value; render(); });
  $('#fProject').on('change', function () { state.project = this.value; render(); });
  $('#fAssignee').on('change', function () { state.assignees = $(this).val() || []; render(); });
  $('#fDue').on('change', function () { state.due = this.value; render(); });
  $('#fSort').on('change', function () { state.sort = this.value; render(); });
  $('#tabs').on('click', '.tab-x', function () { state.tab = $(this).data('tab'); render(); });
  $('#viewToggle').on('click', 'button', function () {
    state.view = $(this).data('view'); try { localStorage.setItem('dw_task_view', state.view); } catch (e) { /* ignore */ }
    render();
  });
  $('#clearFilters').on('click', function () {
    state = $.extend(state, { q: '', priority: '', project: '', assignees: [], due: '' });
    $('#q').val('');
    $('#fPriority, #fProject, #fDue').val('').trigger('cs:refresh');
    $('#fAssignee').find('option').prop('selected', false).end().trigger('cs:refresh');
    render();
  });

  function idOf(el) { return +$(el).closest('[data-id]').data('id'); }
  function byId(id) { return Store.all().filter(function (t) { return t.id === id; })[0]; }

  $('#taskArea').on('click', '.js-edit', function () { TaskForm.open(byId(idOf(this)), render); });
  $('#taskArea').on('change', '.js-done', function () {
    var on = this.checked, t = byId(idOf(this));
    Store.update(t.id, { status: on ? 'done' : 'todo' });
    UI.toast(on ? 'Marked as done' : 'Moved back to To do', { icon: on ? 'bi-check2-circle' : 'bi-arrow-counterclockwise' });
    render();
  });
  $('#taskArea').on('click', '.js-del', function () {
    var t = byId(idOf(this));
    UI.Popup.confirm({
      title: 'Delete this task?', message: '"' + t.title + '" will be removed. This cannot be undone.',
      confirmText: 'Delete task', tone: 'danger', icon: 'bi-trash3',
      onConfirm: function () { Store.remove(t.id); UI.toast('Task deleted', { icon: 'bi-trash3' }); render(); }
    });
  });
  $('#taskArea').on('click', '.js-add-col', function () { TaskForm.open({ status: $(this).data('status') }, render); });
  $('.js-add').on('click', function () { TaskForm.open({}, render); });
  $('#resetDemo').on('click', function () {
    UI.Popup.confirm({ title: 'Reset demo tasks?', message: 'All tasks will be replaced with the original sample tasks.', confirmText: 'Reset', tone: 'warn', icon: 'bi-arrow-repeat',
      onConfirm: function () { Store.reset(); render(); UI.toast('Sample tasks restored'); } });
  });

  render();
});
