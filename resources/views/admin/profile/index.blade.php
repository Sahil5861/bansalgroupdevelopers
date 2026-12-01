@extends('admin.app')

@section('section_name', 'Manage Profile')


@push('css')
<style>
    .profile-card {
        border: 1px solid #e8edf3;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 3px 15px rgba(0, 0, 0, 0.03);
    }

    .profile-card .card-header {
        background: #fff;
        border-bottom: 1px solid #edf0f4;
        padding: 20px;
    }

    .profile-card .card-header h5 {
        font-size: 16px;
        font-weight: 700;
        color: #243b53;
    }

    .profile-card .card-header small {
        color: #8492a6;
        font-size: 12px;
    }

    .profile-card .card-body {
        padding: 24px;
    }

    .profile-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        background: #eaf2ff;
        color: #24466b;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
    }

    .password-icon {
        background: #e6f5f1;
        color: #19816e;
    }

    .profile-card .form-label {
        font-size: 13px;
        font-weight: 600;
        color: #34495e;
        margin-bottom: 8px;
    }

    .profile-card .form-control {
        height: 44px;
        border: 1px solid #dce3eb;
        border-radius: 7px;
        font-size: 13px;
        box-shadow: none;
    }

    .profile-card .form-control:focus {
        border-color: #7898b8;
        box-shadow: 0 0 0 3px rgba(36, 59, 83, 0.08);
    }

    .required {
        color: #dc3545;
    }

    .password-field {
        position: relative;
    }

    .password-field .form-control {
        padding-right: 45px;
    }

    .password-toggle {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        border: none;
        background: transparent;
        color: #8492a6;
        cursor: pointer;
        font-size: 16px;
    }

    .generate-password {
        background: transparent;
        border: none;
        color: #2475ad;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .generate-password:hover {
        color: #16476c;
    }

    .password-hint {
        background: #f5f8fb;
        border-radius: 7px;
        padding: 12px;
        color: #718096;
        font-size: 12px;
        line-height: 1.6;
    }

    .password-hint i {
        color: #2475ad;
        margin-right: 5px;
    }

    .profile-card .btn-primary {
        background: #243b53;
        border-color: #243b53;
        border-radius: 7px;
        padding: 10px 18px;
        font-size: 13px;
        font-weight: 600;
    }

    .profile-card .btn-primary:hover {
        background: #172d43;
        border-color: #172d43;
    }
</style>
@endpush
@section('content')

    <div class="page-head">
        <div>
            <h2>Manage <em>Profile</em></h2>
            <p>Manage your account information and security settings.</p>
        </div>
    </div>

    <div class="row g-4">

        {{-- UPDATE PROFILE --}}
        <div class="col-lg-6">
            <div class="card profile-card h-100">

                <div class="card-header">
                    <div class="d-flex align-items-center gap-3">
                        <div class="profile-icon">
                            <i class="bi bi-person-circle"></i>
                        </div>
                        <div>
                            <h5 class="mb-1">Profile Information</h5>
                            <small>Update your personal details</small>
                        </div>
                    </div>
                </div>

                <div class="card-body">

                    <form action="{{ route('admin.profile.update') }}" id="profileForm" method="POST">
                        <div class="ajax-message"></div>
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">
                                Full Name <span class="required">*</span>
                            </label>

                            <input type="text" name="name" class="form-control" placeholder="Enter your full name"
                                value="{{ old('name', auth()->user()->name) }}" required>

                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Email Address <span class="required">*</span>
                            </label>

                            <input type="email" name="email" class="form-control" placeholder="Enter your email"
                                value="{{ old('email', auth()->user()->email) }}" required>

                            @error('email')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- <div class="mb-4">
                            <label class="form-label">
                                Phone Number <span class="required">*</span>
                            </label>

                            <input type="tel" name="phone" class="form-control" placeholder="Enter your phone number"
                                value="{{ old('phone', auth()->user()->phone) }}" required>

                            @error('phone')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div> --}}

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary" id="profileSubmitBtn">
                                <i class="bi bi-check-circle me-1"></i>
                                Update Profile
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>


        {{-- UPDATE PASSWORD --}}
        <div class="col-lg-6">
            <div class="card profile-card h-100">

                <div class="card-header">
                    <div class="d-flex align-items-center gap-3">
                        <div class="profile-icon password-icon">
                            <i class="bi bi-shield-lock"></i>
                        </div>
                        <div>
                            <h5 class="mb-1">Change Password</h5>
                            <small>Keep your account secure</small>
                        </div>
                    </div>
                </div>

                <div class="card-body">

                    <form action="{{ route('admin.profile.update-password') }}" id="passwordForm" method="POST">
                        <div class="ajax-message"></div>
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">
                                Current Password <span class="required">*</span>
                            </label>

                            <div class="password-field">
                                <input type="password" name="current_password" id="current_password" class="form-control"
                                    placeholder="Enter current password" required>

                                <button type="button" class="password-toggle"
                                    onclick="togglePassword('current_password', this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>

                            @error('current_password')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>


                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label mb-0">
                                    New Password <span class="required">*</span>
                                </label>

                                <button type="button" class="generate-password" onclick="generatePassword()">
                                    <i class="bi bi-magic"></i>
                                    Generate Password
                                </button>
                            </div>

                            <div class="password-field">
                                <input type="password" name="password" id="password" class="form-control"
                                    placeholder="Enter new password" minlength="8" required>

                                <button type="button" class="password-toggle" onclick="togglePassword('password', this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>

                            @error('password')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>


                        <div class="mb-4">
                            <label class="form-label">
                                Confirm New Password <span class="required">*</span>
                            </label>

                            <div class="password-field">
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                    class="form-control" placeholder="Confirm new password" minlength="8" required>

                                <button type="button" class="password-toggle"
                                    onclick="togglePassword('password_confirmation', this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>


                        <div class="password-hint mb-4">
                            <i class="bi bi-info-circle"></i>
                            Use at least 8 characters with uppercase,
                            lowercase, numbers and special characters.
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary" id="passwordSubmitBtn">
                                <i class="bi bi-shield-check me-1"></i>
                                Update Password
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>

    </div>


    



    @push('js')
        <script>
            // Show / Hide Password
            function togglePassword(id, button) {
                const input = document.getElementById(id);
                const icon = button.querySelector('i');

                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.replace('bi-eye', 'bi-eye-slash');
                } else {
                    input.type = 'password';
                    icon.classList.replace('bi-eye-slash', 'bi-eye');
                }
            }


            // Generate Strong Password
            function generatePassword() {

                const uppercase = 'ABCDEFGHJKLMNPQRSTUVWXYZ';
                const lowercase = 'abcdefghijkmnopqrstuvwxyz';
                const numbers = '23456789';
                const special = '!@#$%&*';

                const all = uppercase + lowercase + numbers + special;

                function randomChar(chars) {
                    return chars[crypto.getRandomValues(new Uint32Array(1))[0] % chars.length];
                }

                let password = [
                    randomChar(uppercase),
                    randomChar(lowercase),
                    randomChar(numbers),
                    randomChar(special)
                ];

                for (let i = password.length; i < 14; i++) {
                    password.push(randomChar(all));
                }

                // Shuffle password
                for (let i = password.length - 1; i > 0; i--) {
                    const j = crypto.getRandomValues(new Uint32Array(1))[0] % (i + 1);
                    [password[i], password[j]] = [password[j], password[i]];
                }

                const generatedPassword = password.join('');

                document.getElementById('password').value = generatedPassword;
                document.getElementById('password_confirmation').value = generatedPassword;

                document.getElementById('password').type = 'text';
                document.getElementById('password_confirmation').type = 'text';

            }
        </script>
        <script>
            /* =====================================
                   AJAX FORM SUBMISSION
                ===================================== */

            async function submitAjaxForm(form, button, successText) {

                const messageBox = form.querySelector('.ajax-message');
                const originalButton = button.innerHTML;

                // Clear previous messages
                messageBox.innerHTML = '';

                // Loading state
                button.disabled = true;
                button.innerHTML = `
                    <span class="spinner-border spinner-border-sm me-2"></span>
                    Please wait...
                `;

                try {

                    const response = await fetch(form.action, {
                        method: 'POST',
                        body: new FormData(form),
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    const result = await response.json();

                    if (!response.ok) {

                        if (response.status === 422 && result.errors) {
                            const errors = Object.values(result.errors).flat();
                            showMessage(errors)
                        } else {
                            
                            showMessage(result.message || 'Something went wrong!','danger')
                        }

                        return;
                    }

                    showMessage(result.message)

                    // Clear password fields after successful update
                    if (form.id === 'passwordForm') {
                        form.reset();
                    }

                } catch (error) {

                    console.error(error);
                    showMessage('Unable to connect to server. Please try again.', 'error');

                } finally {

                    button.disabled = false;
                    button.innerHTML = originalButton;

                }
            }


            /* =====================================
               SHOW SUCCESS / ERROR MESSAGE
            ===================================== */

            function showMessage(message, type=null){
                UI.toast(message, {type: type});
            }


            /* =====================================
               PROFILE FORM
            ===================================== */

            document.getElementById('profileForm').addEventListener('submit', function(e) {

                e.preventDefault();

                submitAjaxForm(
                    this,
                    document.getElementById('profileSubmitBtn'),
                    'Profile updated successfully!'
                );

            });


            /* =====================================
               PASSWORD FORM
            ===================================== */

            document.getElementById('passwordForm').addEventListener('submit', function(e) {

                e.preventDefault();

                submitAjaxForm(
                    this,
                    document.getElementById('passwordSubmitBtn'),
                    'Password updated successfully!'
                );

            });
        </script>
    @endpush


@endsection
