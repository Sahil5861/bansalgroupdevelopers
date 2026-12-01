$(function () {
  'use strict';

  const $form = $('#loginForm');
  const $btn = $form.find('[type=submit]');

  $form.on('submit', function (e) {
    e.preventDefault();

    $('#authAlert').removeClass('show ok');

    if (!UI.validate($form)) {
      return;
    }

    const originalText = $btn.html();

    $btn.addClass('is-loading')
      .html('<span class="spin"></span> Signing in...')
      .prop('disabled', true);

    $.ajax({
      url: "/login",
      type: "POST",

      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },

      data: {
        email: $('#email').val(),
        password: $('#password').val(),
        remember: $('#remember').prop('checked') ? 1 : 0
      },

      success: function (response) {

        $btn.html('<i class="bi bi-check2"></i> Welcome back');

        console.log(response);

        // return;
        

        setTimeout(function () {
          window.location.href = response.redirect;
        }, 500);
      },

      error: function (xhr) {

        $btn.removeClass('is-loading')
          .prop('disabled', false)
          .html(originalText);

        let message = 'Invalid email or password. Please try again.';

        if (xhr.responseJSON?.errors?.email) {
          message = xhr.responseJSON.errors.email[0];
        }

        $('#authAlert')
          .removeClass('ok')
          .addClass('show')
          .find('span')
          .text(message);

        $('#authAlert i')
          .attr('class', 'bi bi-exclamation-circle');

        $('#password').val('').trigger('focus');
      }
    });
  });


  $('#forgotForm').on('submit', function (e) {

    e.preventDefault();

    const $form = $(this);

    if (!UI.validate($form)) {
      return;
    }

    const $btn = $form.find('[type=submit]');
    const originalText = $btn.html();

    $btn.addClass('is-loading')
      .prop('disabled', true)
      .html('<span class="spin"></span> Sending...');

    $.ajax({
      url: "{{ route('password.email') }}",
      type: "POST",

      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },

      data: {
        email: $('#femail').val()
      },

      success: function (response) {

        $('#sentTo').text($('#femail').val());

        $form.add('#fpIntro').hide();

        $('#fpDone').fadeIn(350);
      },

      error: function (xhr) {

        $btn.removeClass('is-loading')
          .prop('disabled', false)
          .html(originalText);

        let message = 'Unable to send password reset link.';

        if (xhr.responseJSON?.message) {
          message = xhr.responseJSON.message;
        }

        $('#authAlert')
          .removeClass('ok')
          .addClass('show')
          .find('span')
          .text(message);
      }
    });
  });
});