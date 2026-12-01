/* ==========================================================
   admin/js/taskform.js : "Add / Edit task" popup
   Built on the reusable UI.Popup. Used by the Tasks page and the Dashboard.
   TaskForm.open({ status: 'review' }, function (savedTask) {})   -> add
   TaskForm.open(existingTask, callback)                          -> edit
   ========================================================== */
(function (w, $) {
  'use strict';
  var esc = UI.esc;

  function opts(list, cur) {
    return list.map(function (o) {
      return '<option value="' + esc(o.v) + '"' + (o.v === cur ? ' selected' : '') + (o.dot ? ' data-dot="' + o.dot + '"' : '') + (o.icon ? ' data-icon="' + o.icon + '"' : '') + '>' + esc(o.t) + '</option>';
    }).join('');
  }

  function html(t) {
    var projects = Store.projects.map(function (p) { return { v: p, t: p, icon: { Listings: 'bi-house-door', Inquiries: 'bi-chat-dots', Website: 'bi-globe2', Marketing: 'bi-megaphone' }[p] || 'bi-folder' }; });
    var prios = Object.keys(Store.priorities).map(function (k) { return { v: k, t: Store.priorities[k].label, dot: Store.priorities[k].color }; });
    var stats = Object.keys(Store.statuses).map(function (k) { return { v: k, t: Store.statuses[k].label, dot: Store.statuses[k].color }; });
    var people = Store.people.map(function (p) {
      var on = (t.assignees || []).indexOf(p.id) > -1;
      return '<option value="' + p.id + '" data-av="' + p.init + '" data-avc="' + p.c + '"' + (on ? ' selected' : '') + '>' + esc(p.name) + '</option>';
    }).join('');

    return '' +
      '<div class="fld"><label for="tfTitle">Task title <span class="req">*</span></label>' +
        '<input class="in" id="tfTitle" name="title" maxlength="90" placeholder="e.g. Upload photos for Dune House" value="' + esc(t.title || '') + '" required data-error="Please give the task a title."></div>' +
      '<div class="fld"><label for="tfDesc">Description</label>' +
        '<textarea class="in" id="tfDesc" name="desc" rows="3" placeholder="Add a few details (optional)">' + esc(t.desc || '') + '</textarea></div>' +
      '<div class="row g-3">' +
        '<div class="col-sm-6"><div class="fld"><label for="tfProject">Project</label><select id="tfProject" name="project" data-cselect>' + opts(projects, t.project || 'Listings') + '</select></div></div>' +
        '<div class="col-sm-6"><div class="fld"><label for="tfPriority">Priority</label><select id="tfPriority" name="priority" data-cselect>' + opts(prios, t.priority || 'medium') + '</select></div></div>' +
        '<div class="col-sm-6"><div class="fld"><label for="tfStatus">Status</label><select id="tfStatus" name="status" data-cselect>' + opts(stats, t.status || 'todo') + '</select></div></div>' +
        '<div class="col-sm-6"><div class="fld"><label for="tfDue">Due date</label><input class="in" id="tfDue" name="due" data-dpick placeholder="Pick a date" data-value="' + esc(t.due || '') + '"></div></div>' +
      '</div>' +
      '<div class="fld"><label for="tfAssign">Assign to</label><select id="tfAssign" name="assignees" multiple data-cselect data-placeholder="Choose team members">' + people + '</select></div>' +
      '<div class="d-flex flex-wrap gap-4 mb-3">' +
        '<label class="tg tg-sm"><input type="checkbox" id="tfUrgent" name="urgent"' + (t.urgent ? ' checked' : '') + '><span class="tg-track"></span><span>Mark as urgent</span></label>' +
        '<label class="cx"><input type="checkbox" id="tfNotify" name="notify" checked><span class="cx-box"><i class="bi bi-check-lg"></i></span><span>Notify assignees</span></label>' +
      '</div>';
  }

  w.TaskForm = {
    open: function (task, onSaved) {
      task = task || {};
      var edit = !!task.id;
      UI.Popup.open({
        title: edit ? 'Edit task' : 'Add a new task',
        subtitle: edit ? 'Change the details and save.' : 'Fill in the details. You can edit them later.',
        icon: edit ? 'bi-pencil' : 'bi-plus-lg', size: 'md', form: true,
        content: html(task),
        buttons: [
          { text: 'Cancel', variant: 'ghost' },
          { text: edit ? 'Save changes' : 'Add task', variant: 'primary', submit: true, icon: edit ? 'bi-check2' : 'bi-plus-lg' }
        ],
        onSubmit: function ($f) {
          var data = {
            title: $.trim($f.find('#tfTitle').val()),
            desc: $.trim($f.find('#tfDesc').val()),
            project: $f.find('#tfProject').val(),
            priority: $f.find('#tfPriority').val(),
            status: $f.find('#tfStatus').val(),
            due: $f.find('#tfDue').data('value') || '',
            assignees: $f.find('#tfAssign').val() || [],
            urgent: $f.find('#tfUrgent').prop('checked')
          };
          var saved;
          if (edit) { Store.update(task.id, data); saved = $.extend({}, task, data); }
          else { saved = Store.add(data); }
          UI.toast(edit ? 'Task updated' : 'Task added', { icon: edit ? 'bi-pencil-square' : 'bi-check-circle' });
          onSaved && onSaved(saved);
        }
      });
    }
  };
})(window, jQuery);
