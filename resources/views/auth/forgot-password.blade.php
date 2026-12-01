@extends('auth.app')
@section('title')
    Forgot Password | Bansal Group
@endsection

@section('main')
    <div id="fpIntro">
        <a href="{{ route('login') }}" class="small-x fw-600 d-inline-block mb-4" style="color:var(--c-sea)"><i
                class="bi bi-arrow-left"></i> Back to sign in</a><br>
        <span class="eyebrow">Reset password</span>
        <h1>Forgot your <em>password?</em></h1>
        <p class="muted mb-4">No worries. Enter the email you use for the admin panel and we will send a reset link.</p>
    </div>
    <form id="forgotForm"  novalidate>
        <div class="fld">
            <label for="femail">Email address <span class="req">*</span></label>
            <div class="in-wrap"><i class="bi bi-envelope"></i><input class="in" type="email" id="femail"
                    placeholder="you@example.com" required data-error="Please enter your email address."></div>
        </div>
        <button type="submit" id="forgotBtn" class="btnx btnx-block py-3">Send reset link <i class="bi bi-send"></i></button>
    </form>
    <div class="auth-success" id="fpDone">
        <div class="big-ico"><i class="bi bi-envelope-check"></i></div>
        <h1 style="font-size:1.8rem">Check your <em>inbox</em></h1>
        <p class="muted">If an account exists for <b id="sentTo"></b>, a reset link is on its way. It may take a minute.
        </p>
        <p class="small-x muted">Demo only: no email is actually sent.</p>
        <a href="{{ route('login') }}" class="btnx btnx-block py-3 mt-3">Back to sign in</a>
        <button type="button" class="btnx btnx-ghost btnx-block mt-2" id="fpAgain">Use a different email</button>
    </div>
@endsection


@push('js')
<script>
    const form = $('#forgotForm');
    const btn = $('#forgotBtn');

    form.on('submit', function(e) {
        e.preventDefault();

        const email = $('#femail').val();

        // Button loader
        btn.prop('disabled', true);
        btn.find('.btn-text').addClass('d-none');
        btn.find('.btn-loader').removeClass('d-none');

        $.ajax({
            url: "{{ route('password.email') }}",
            type: "POST",
            data: {
                email: email,
                _token: "{{ csrf_token() }}"
            },

            success: function(response) {
                UI.toast('success', response.message || 'Password reset link sent successfully.');
            },

            error: function(xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    console.log(xhr.responseJSON);
                    

                    if (errors && errors.email) {
                        UI.toast('error', errors.email[0]);
                    } else {
                        UI.toast('error', xhr.responseJSON.message || 'Validation failed.');
                    }
                } else {
                    UI.toast('error', xhr.responseJSON?.message || 'Something went wrong. Please try again.');
                }
            },

            complete: function() {
                // Reset button
                btn.prop('disabled', false);
                btn.find('.btn-text').removeClass('d-none');
                btn.find('.btn-loader').addClass('d-none');
            }
        });
    });
</script>
@endpush