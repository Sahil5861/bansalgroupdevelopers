@php
$theme = $settings ?? \App\Models\Setting::first();

// Fetch active presets and fonts from DB
$presets = \App\Models\ThemePreset::where('is_active', true)
    ->orderBy('sort_order')
    ->get()
    ->mapWithKeys(function ($preset) {
        return [
            $preset->key => array_merge(
                $preset->colors ?? [],
                [
                    'name' => $preset->name,
                    'subtitle' => $preset->subtitle,
                    'mode' => $preset->mode,
                    'id' => $preset->id,
                    'logo' => $preset->logo,
                ]
            )
        ];
    });

$fonts = \App\Models\ThemeFont::where('is_active', true)
    ->orderBy('sort_order')
    ->get()
    ->mapWithKeys(function ($font) {
        return [
            $font->key => [
                'name' => $font->name,
                'pair' => $font->pair,
                'display' => $font->display,
                'body' => $font->body,
                'logo' => $font->logo,
                'google_query' => $font->google_query,
            ]
        ];
    });

// Active preset
$activePresetKey = $theme?->theme_preset ?? 'bansal-classic';



$activePreset = $presets->get($activePresetKey)
    ?? $presets->get('bansal-classic')
    ?? $presets->first()
    ?? [];

// Active font
$activeFontKey = $theme?->theme_font ?? 'classic-editorial';


// Active Theme Logo
// $themeLogo = !empty($activePreset['logo']) ? asset('storage/' . $activePreset['logo']) : (isset($settings->site_logo) 
// ? asset('storage/' . $settings->site_logo) : asset('frontend/images/site-logo2.png'));


$themeLogo = !empty($activePreset['logo']) ? asset($activePreset['logo']) : '';

$activeFont = $fonts->get($activeFontKey)
    ?? $fonts->get('classic-editorial')
    ?? $fonts->first()
    ?? [];

// Mode and layout
$themeMode = in_array($theme?->theme_mode, ['light', 'dark'], true)
    ? $theme->theme_mode
    : ($activePreset['mode'] ?? 'light');

$themeLayout = in_array($theme?->theme_layout, ['full', 'boxed'], true)
    ? $theme->theme_layout
    : 'full';

// Main colors
$themePrimary = $theme?->theme_primary ?: ($activePreset['primary'] ?? '#1e4466');
$themeAccent = $theme?->theme_accent ?: ($activePreset['accent'] ?? '#2f8f8a');
$themeBackground = $theme?->theme_background ?: ($activePreset['background'] ?? '#fcfbf7');
$themeText = $theme?->theme_text ?: ($activePreset['text'] ?? '#23384c');

$isDarkTheme = $themeMode === 'dark';

// Hex luminance
$hexLum = static function (string $hex): float {
    $clean = ltrim($hex, '#');

    if (strlen($clean) !== 6) {
        return 0.2;
    }

    $channels = [
        hexdec(substr($clean, 0, 2)) / 255,
        hexdec(substr($clean, 2, 2)) / 255,
        hexdec(substr($clean, 4, 2)) / 255,
    ];

    $linear = array_map(
        static fn ($c) => $c <= 0.03928
            ? $c / 12.92
            : (($c + 0.055) / 1.055) ** 2.4,
        $channels
    );

    return 0.2126 * $linear[0]
        + 0.7152 * $linear[1]
        + 0.0722 * $linear[2];
};

// Button text colors
$btnPrimaryText = $hexLum($themePrimary) > 0.42 ? '#111827' : '#ffffff';
$btnAccentText = $hexLum($themeAccent) > 0.42 ? '#111827' : '#ffffff';

// Secondary theme colors
$themePrimaryDeep = ($activePreset['primary'] ?? null) === $themePrimary
    && isset($activePreset['primary_deep'])
        ? $activePreset['primary_deep']
        : $themePrimary;

$themeSurface = ($activePreset['background'] ?? null) === $themeBackground
    && isset($activePreset['surface'])
        ? $activePreset['surface']
        : ($isDarkTheme ? '#151c26' : '#ffffff');

$themeMist = ($activePreset['background'] ?? null) === $themeBackground
    && isset($activePreset['mist'])
        ? $activePreset['mist']
        : ($isDarkTheme ? '#121821' : '#edf5f3');

$themeSand = ($activePreset['background'] ?? null) === $themeBackground
    && isset($activePreset['sand'])
        ? $activePreset['sand']
        : ($isDarkTheme ? '#1a222d' : '#f3e8d7');

$themeMint = ($activePreset['background'] ?? null) === $themeBackground
    && isset($activePreset['mint'])
        ? $activePreset['mint']
        : ($isDarkTheme ? '#1f2833' : '#bfe6dc');

$themeMintSoft = ($activePreset['background'] ?? null) === $themeBackground
    && isset($activePreset['mint_soft'])
        ? $activePreset['mint_soft']
        : ($isDarkTheme ? '#1b242e' : '#e6f4ef');

$themeLine = ($activePreset['background'] ?? null) === $themeBackground
    && isset($activePreset['line'])
        ? $activePreset['line']
        : ($isDarkTheme ? '#283240' : '#d9e6e4');

$themeMuted = ($activePreset['text'] ?? null) === $themeText
    && isset($activePreset['muted'])
        ? $activePreset['muted']
        : ($isDarkTheme ? '#9aa5b4' : '#5f7385');

$themeStripBg = ($activePreset['primary'] ?? null) === $themePrimary
    && isset($activePreset['strip_bg'])
        ? $activePreset['strip_bg']
        : ($isDarkTheme ? '#070a0e' : $themePrimaryDeep);

$themeGold = $activePreset['gold'] ?? '#c99a2e';

$themeFooterBg = $isDarkTheme
    ? '#090d12'
    : ($hexLum($themePrimary) > 0.4 ? '#1e293b' : $themePrimary);

$themeHeading = $isDarkTheme ? '#f8fafc' : $themePrimary;

// Font
$googleFontQuery = $activeFont['google_query']
    ?? 'Lora:ital,wght@0,400;0,500;0,600;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700';

// Preview mode
$isThemePreview = request()->boolean('theme_preview');

@endphp
    <!doctype html>
    <html lang="en"
        data-theme-mode="{{ $themeMode }}"
        data-theme-layout="{{ $themeLayout }}"
        data-theme-preset="{{ $activePresetKey }}">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="color-scheme" content="light dark">

        @yield('meta')

        <meta name="robots" content="index, follow">
        <meta name="googlebot" content="index, follow">
        <meta name="revisit-after" content="7 days">
        <meta name="author" content="Bansal Groups">
        <meta name="language" content="English">

        {{-- Theme Color --}}
        <meta name="theme-color" content="{{ $themeBackground }}">

        <link rel="canonical" href="{{ url()->current() }}">
        {{-- Open Graph / Facebook --}} 
        <meta property="og:type" content="website">
        <meta property="og:locale" content="en_US">
        <meta property="og:site_name" content="{{ env('SITE_NAME') }}">
        <meta property="og:url" content="{{ url()->current() }}">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link id="dynamic-theme-font-link" href="https://fonts.googleapis.com/css2?{{ $googleFontQuery }}&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&display=swap" rel="stylesheet">

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
        <link href="{{ asset('frontend/root.css') }}?v=1.2" rel="stylesheet">
        <link href="{{ asset('frontend/style.css') }}?v=1.3.8" rel="stylesheet">
        <link href="{{ asset('frontend/custom-select.css') }}" rel="stylesheet">
        <link href="{{ asset('frontend/theme-runtime.css') }}?v=1.2" rel="stylesheet">

        <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-T46LMKB6"></script>
        <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        </script>

        <style>
            :root {
                color-scheme: {{ $themeMode }};
                --c-navy: {{ $themePrimary }};
                --c-navy-deep: {{ $themePrimaryDeep }};
                --c-sea: {{ $themeAccent }};
                --c-accent: {{ $themeAccent }};
                --c-cream: {{ $themeBackground }};
                --c-text: {{ $themeText }};
                --c-muted: {{ $themeMuted }};
                --c-surface: {{ $themeSurface }};
                --c-mist: {{ $themeMist }};
                --c-sand: {{ $themeSand }};
                --c-mint: {{ $themeMint }};
                --c-mint-soft: {{ $themeMintSoft }};
                --c-line: {{ $themeLine }};
                --c-gold: {{ $themeGold }};
                --c-strip-bg: {{ $themeStripBg }};
                --c-heading: {{ $themeHeading }};
                --c-btn-primary-text: {{ $btnPrimaryText }};
                --c-btn-accent-text: {{ $btnAccentText }};
                --c-nav-bg: {{ $themeBackground }};
                --c-footer-bg: {{ $themeFooterBg }};
                --c-cta-bg: {{ $themeMint }};
                --f-display: {!! $activeFont['display'] ?? "'Lora', Georgia, 'Times New Roman', serif" !!};
                --f-body: {!! $activeFont['body'] ?? "'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif" !!};
                --f-logo: {!! $activeFont['logo'] ?? "'Montserrat', sans-serif" !!};
                --bs-body-font-family: var(--f-body);
            }
        </style>

        @php
            $favicon = isset($settings->site_favicon) ? asset('storage/'.$settings->site_favicon) : asset('frontend/images/site-logo2.png');
        @endphp
        <link rel="icon" type="image/png" href="{{ $themeLogo }}">

        @stack('css')
        <noscript>
            <style>
                #splash {
                    display: none
                }

                body.is-loading {
                    overflow: auto
                }

                .reveal,
                .hero-in>* {
                    opacity: 1;
                    transform: none
                }
            </style>
        </noscript>
    </head>

    <body class="{{ $isThemePreview ? 'is-ready' : '' }}">
        @if (!$isThemePreview)
            @include('frontend.includes.splash', [
                'logo' => $themeLogo
            ])
        @endif

        @php
            $address = isset($settings->office_address) ? $settings->office_address : 'Bawana Road, Pooth Khurd, Delhi-110039,Bawana, Delhi';
        @endphp

        <div class="top-strip">
            <div class="container d-flex justify-content-between align-items-center gap-3">
                <span>Locally rooted. Property focused. Always a little closer to home.</span>
                <span class="loc d-none d-md-inline">{{ $address }}</span>
            </div>
        </div>

        @include('frontend.includes.header', [
            'logo' => $themeLogo
        ])
        @include('frontend.includes.sidebar', [
            'logo' => $themeLogo
        ])

        <main>
            @yield('main')
        </main>

        @include('frontend.includes.footer', [
            'logo' => $themeLogo
        ])

        @if ($isThemePreview)
            <script>
                window.BANSAL_THEME_RUNTIME = @json([
                    'presets' => $presets,
                    'fonts' => $fonts,
                ]);
            </script>
        @endif

        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="{{ asset('frontend/script.js') }}"></script>
        <script src="{{ asset('frontend/custom-select.js') }}?v=1.7"></script>
        @if ($isThemePreview)
            <script src="{{ asset('frontend/theme-preview.js') }}?v=1.2"></script>
        @endif
        @stack('js')

    </body>

    </html>