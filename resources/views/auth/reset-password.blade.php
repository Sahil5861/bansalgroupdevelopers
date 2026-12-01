@extends('auth.app')

@section('title')
    Reset Password | Bansal Group
@endsection

@section('main')
    <div id="rpIntro">
        <a href="{{ route('login') }}" class="small-x fw-600 d-inline-block mb-4" style="color:var(--c-sea)">
            <i class="bi bi-arrow-left"></i> Back to sign in
        </a>
        <br>

        <span class="eyebrow">Password recovery</span>
        <h1>Reset your <em>password</em></h1>

        <p class="muted mb-4">
            Create a new password for your admin account.
        </p>
    </div>

    <form id="resetForm" novalidate>

        <input type="hidden" name="token" value="{{ $token }}">
        <input type="hidden" name="email" value="{{ $email }}">

        <div class="fld">
            <label for="password">
                New password <span class="req">*</span>
            </label>

            <div class="in-wrap">
                <i class="bi bi-lock"></i>
                <input
                    class="in"
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter new password"
                    required
                    autocomplete="new-password">
            </div>
        </div>

        <div class="fld">
            <label for="password_confirmation">
                Confirm password <span class="req">*</span>
            </label>

            <div class="in-wrap">
                <i class="bi bi-lock"></i>
                <input
                    class="in"
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Confirm new password"
                    required
                    autocomplete="new-password">
            </div>
        </div>

        <button type="submit" id="resetBtn" class="btnx btnx-block py-3">
            Reset password <i class="bi bi-check-circle"></i>
        </button>
    </form>

    <div class="auth-success" id="resetDone">
        <div class="big-ico">
            <i class="bi bi-shield-check"></i>
        </div>

        <h1 style="font-size:1.8rem">
            Password <em>updated!</em>
        </h1>

        <p class="muted">
            Your password has been successfully reset.
            You can now sign in using your new password.
        </p>

        <a href="{{ route('login') }}" class="btnx btnx-block py-3 mt-3">
            Sign in <i class="bi bi-arrow-right"></i>
        </a>
    </div>
@endsection

@push('js')
<script>
$(document).ready(function () {

    $('#resetDone').hide();

    $('#resetForm').on('submit', function (e) {
        e.preventDefault();

        let form = $(this);
        let btn = $('#resetBtn');

        // Clear previous errors
        $('.in').removeClass('is-invalid');
        $('.field-error').remove();
        
        btn.prop('disabled', true)
            .html('Resetting password <i class="bi bi-arrow-repeat"></i>');

        $.ajax({
            url: "{{ route('password.update') }}",
            type: "POST",
            data: form.serialize(),
            success: function (response) {

                if (response.success) {
                    $('#rpIntro').hide();
                    $('#resetForm').hide();
                    $('#resetDone').fadeIn();

                    return;
                }

                btn.prop('disabled', false)
                    .html('Reset password <i class="bi bi-check-circle"></i>');
            },
            error: function (xhr) {

                btn.prop('disabled', false)
                    .html('Reset password <i class="bi bi-check-circle"></i>');

                if (xhr.status === 422) {

                    let errors = xhr.responseJSON.errors;

                    $.each(errors, function (field, messages) {

                        let input = $('[name="' + field + '"]');

                        input.addClass('is-invalid');

                        input.closest('.fld').append(
                            '<div class="field-error text-danger small mt-1">' +
                            messages[0] +
                            '</div>'
                        );
                    });

                } else if (xhr.responseJSON && xhr.responseJSON.message) {

                    alert(xhr.responseJSON.message);

                } else {
                    alert('Something went wrong. Please try again.');
                }
            }
        });
    });

});
</script>
@endpush
