<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard | Bansal Group Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link rel="stylesheet"href="https://cdn.datatables.net/2.3.2/css/dataTables.dataTables.min.css">
    <link href="{{ asset('admin/root.css') }}?v=1.3" rel="stylesheet">
    <link href="{{ asset('admin/style.css') }}?v=1.2.4" rel="stylesheet">
    <link href="{{ asset('admin/css/themebutton.css') }}?v=1.2.7" rel="stylesheet">

    <link href="{{ asset('admin/css/custom-editor.css') }}?v=1.1" rel="stylesheet">
    @php
        $settings = \App\Models\Setting::first();
        $favicon = isset($settings->site_favicon)
            ? asset('storage/' . $settings->site_favicon)
            : asset('frontend/images/site-logo2.png');
    @endphp
    <link rel="icon" type="image/png" href="{{ $favicon }}">
    <style>
        .notif {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 12px 14px;
            border-bottom: 1px solid #eee;
            transition: background .2s;
        }

        .notif:hover {
            background: #f8f9fa;
        }

        .notif.unread {
            background: #f0f7ff;
        }

        .notif>i {
            font-size: 18px;
            margin-top: 2px;
        }

        .notif strong {
            display: block;
            font-size: 13px;
            margin-bottom: 4px;
        }

        .notif small {
            display: block;
            color: #777;
            font-size: 11px;
            margin-top: 5px;
        }

        .notif-dot {
            width: 8px;
            height: 8px;
            background: #0d6efd;
            border-radius: 50%;
            flex-shrink: 0;
            margin-top: 6px;
        }

        .dd-footer {
            padding: 12px;
            text-align: center;
            border-top: 1px solid #eee;
        }

        .dd-footer a {
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .btn-ico {
            position: relative;
        }

        .notification-badge {
            position: absolute;
            top: -6px;
            right: -6px;

            min-width: 18px;
            height: 18px;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 0 4px;

            background: #dc3545;
            color: #fff;

            font-size: 10px;
            font-weight: 700;

            border-radius: 50px;
            border: 2px solid #fff;
        }

        .notif.unread {
            background: #f0f7ff;
        }

        .notif {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px;
            border-bottom: 1px solid #eee;
        }

        .notif:hover {
            background: #f8f9fa;
        }

        .notif>i {
            font-size: 18px;
            margin-top: 2px;
        }

        .notif strong {
            display: block;
            font-size: 13px;
        }

        .notif small {
            display: block;
            color: #777;
            font-size: 11px;
            margin-top: 5px;
        }

        .dd-footer {
            text-align: center;
            padding: 12px;
            border-top: 1px solid #eee;
        }

        .dd-footer a {
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }
    </style>
    @stack('css')
</head>

<body data-auth="required">
    @include('admin.includes.sidebar')

    <div class="main">
        @include('admin.includes.header')
        <main class="content">
            @yield('content')
        </main>
    </div>

    @include('admin.includes.theme-customizer')

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    {{-- Bootstrap 5 --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.2/js/dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js"></script>
    <script src="{{ asset('admin/js/ui.js') }}"></script>
    <script src="{{ asset('admin/js/store.js') }}"></script>
    <script src="{{ asset('admin/js/app.js') }}"></script>
    <script src="{{ asset('admin/js/taskform.js') }}"></script>
    <script src="{{ asset('admin/js/dashboard.js') }}"></script>
    <script src="{{ asset('admin/js/custom-editor.js') }}"></script>
    <script src="{{ asset('admin/js/theme.js') }}?v=1.2.3"></script>
    @stack('js')
</body>

</html>
