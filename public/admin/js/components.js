/* ==========================================================
   admin/js/components.js : live demos on components.html
   ========================================================== */
$(function () {
  'use strict';

  $('#demoPopup').on('click', function () {
    UI.Popup.open({
      title: 'A simple popup', subtitle: 'Reusable for any message.', icon: 'bi-chat-square-text', size: 'md',
      content: '<p class="muted">Pass any HTML, a jQuery element or a function that returns content. Buttons are described in an array, so you never rewrite the markup.</p>',
      buttons: [{ text: 'Close', variant: 'ghost' }, { text: 'Show a toast', variant: 'primary', onClick: function () { UI.toast('Hello from a popup button'); } }]
    });
  });
  $('#demoConfirm').on('click', function () {
    UI.Popup.confirm({ title: 'Delete this listing?', message: 'It will disappear from the website straight away.', confirmText: 'Delete', tone: 'danger',
      onConfirm: function () { UI.toast('Listing deleted', { icon: 'bi-trash3' }); } });
  });
  $('#demoSuccess').on('click', function () {
    UI.Popup.open({ title: 'Listing published', icon: 'bi-check-lg', tone: 'ok', size: 'sm', center: true,
      content: '<p class="muted text-center mb-0">Visitors can now see it on the website.</p>',
      buttons: [{ text: 'Great', variant: 'primary' }] });
  });
  $('#demoForm').on('click', function () {
    UI.Popup.open({
      title: 'Invite a teammate', subtitle: 'A form popup validates before it closes.', icon: 'bi-person-plus', form: true, size: 'sm',
      content: '<div class="fld"><label for="inv">Email <span class="req">*</span></label><input class="in" id="inv" type="email" placeholder="name@company.com" required></div>' +
        '<div class="fld"><label for="invRole">Role</label><select id="invRole" data-cselect><option>Editor</option><option>Viewer</option><option>Administrator</option></select></div>',
      buttons: [{ text: 'Cancel', variant: 'ghost' }, { text: 'Send invite', variant: 'primary', submit: true, icon: 'bi-send' }],
      onSubmit: function ($f) { UI.toast('Invite sent to ' + $f.find('#inv').val(), { icon: 'bi-send-check' }); }
    });
  });
  $('#demoStack').on('click', function () {
    UI.Popup.open({ title: 'First popup', icon: 'bi-1-circle', size: 'sm', content: '<p class="muted mb-0">Popups can stack. Press Esc to close the top one.</p>',
      buttons: [{ text: 'Open another', variant: 'primary', close: false, onClick: function () {
        UI.Popup.open({ title: 'Second popup', icon: 'bi-2-circle', size: 'sm', content: '<p class="muted mb-0">On top of the first.</p>', buttons: [{ text: 'Got it', variant: 'primary' }] });
      } }] });
  });
  $('#demoToastOk').on('click', function () { UI.toast('Changes saved'); });
  $('#demoToastErr').on('click', function () { UI.toast('Something went wrong', { type: 'error' }); });

  $('#dpDemo').on('dp:change', function (e, iso) { $('#dpOut').text(iso ? iso + '  (' + UI.date.fmt(iso) + ')' : 'none'); });
  $('#msDemo').on('change', function () { $('#msOut').text(($(this).val() || []).join(', ') || 'none'); });
  $('#valForm').on('submit', function (e) { e.preventDefault(); if (UI.validate($(this))) { UI.toast('Form is valid'); } });
});
