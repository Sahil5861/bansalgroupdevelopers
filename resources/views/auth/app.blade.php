<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>
        @yield('title')
    </title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('admin/root.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/style.css') }}" rel="stylesheet">
</head>

<body>
    @php
        $settings = \App\Models\Setting::first();
        $site_name = isset($settings->site_name) ? $settings->site_name : env('SITE_NAME');
    @endphp

    
    <div class="auth">
        <aside class="auth-visual">
            <img src="{{ asset('frontend/images/industial/industrialiamge.jpg') }}"
                data-fb="../images/hero.jpg" alt="" onerror="this.onerror=null;this.src=this.dataset.fb;">
            <a href="{{ route('home') }}"  class="brandx text-white"><i class="bi bi-water"></i><span><b>{{$site_name}}</b><small>Admin panel</small></span></a>
            <div class="auth-quote">
                <h2>Good homes.<br><em>Calm workdays.</em></h2>
                <p>Manage listings, inquiries and your team's tasks from one quiet place.</p>
            </div>
        </aside>

        <main class="auth-panel">
            <div class="auth-card">
                @yield('main')
            </div>
        </main>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="{{ asset('admin/js/ui.js') }}"></script>
    <script src="{{ asset('admin/js/app.js') }}"></script>
    <script src="{{ asset('admin/js/auth.js') }}"></script>

    @stack('js')

</body>

</html>
