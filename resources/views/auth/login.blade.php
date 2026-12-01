@extends('auth.app')

@section('title')
    Login | Bansal Group
@endsection

@section('main')
    <div class="d-lg-none mb-4" style="color:var(--c-navy)"><a href="../index.html" class="brandx"><i
                class="bi bi-water"></i><span><b>{{ env('SITE_NAME') }}</b><small>Admin panel</small></span></a></div>
    <span class="eyebrow">Welcome back</span>
    <h1>Sign in to your <em>dashboard</em></h1>
    <p class="muted mb-4">Enter your email and password to continue.</p>

    <div class="auth-alert" id="authAlert" role="alert"><i class="bi bi-exclamation-circle"></i><span></span></div>

    <form id="loginForm" novalidate>
        <div class="fld">
            <label for="email">Email address <span class="req">*</span></label>
            <div class="in-wrap">
                <i class="bi bi-envelope"></i>
                <input class="in" type="email" id="email"
                    name="email" placeholder="you@example.com" autocomplete="username" required autofocus data-error="Please enter your email address.">
                </div>
        </div>
        <div class="fld">
            <label for="password">Password <span class="req">*</span></label>
            <div class="in-wrap"><i class="bi bi-lock"></i><input class="in" type="password" id="password"
                    name="password" placeholder="Enter your password" autocomplete="current-password" required
                    minlength="6" data-error="Please enter your password.">
                <button type="button" class="btn-ico eye" data-toggle-pass aria-label="Show password"><i
                        class="bi bi-eye"></i></button>
            </div>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <label class="cx"><input type="checkbox" id="remember" checked><span class="cx-box"><i
                        class="bi bi-check-lg"></i></span><span>Remember me</span></label>
            <a href="{{ route('forgotPassword') }}" class="small-x fw-600" style="color:var(--c-sea)">Forgot password?</a>
        </div>
        <button type="submit" class="btnx btnx-block py-3">Sign in <i class="bi bi-arrow-right"></i></button>
    </form>

    {{-- <div class="demo-box">
        <b class="d-block mb-1"><i class="bi bi-info-circle me-1"></i>Demo access</b>
        <span class="muted">Email <code>admin@driftwoodhomes.example</code><br>Password <code>Admin@123</code></span>
        <div class="mt-2"><button type="button" id="fillDemo" class="btnx btnx-ghost btnx-sm">Fill demo login</button>
        </div>
    </div> --}}
    <p class="text-center small-x muted mt-4 mb-0"><a href="{{ route('home') }}"><i class="bi bi-arrow-left"></i> Back to
            website</a></p>
@endsection
