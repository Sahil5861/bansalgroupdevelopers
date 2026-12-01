<!-- Splash screen -->
<div id="splash" aria-hidden="true">
    {{-- <i class="bi bi-water splash-waves"></i> --}}

    @php
        $site_logo = isset($settings->site_logo) ? asset('storage/'.$settings->site_logo) : asset('frontend/images/site-logo2.png');
        $site_name = isset($settings->site_name) ? $settings->site_name : 'Bansal Groups';

        $tagline = isset($settings->site_tagline) ? $settings->site_tagline : 'Real Estate Developers';
    @endphp

    <img src="{{ $logo }}" alt="{{ env('SITE_NAME') }}" data-theme-logo width="200" class="splasscreenLogo">

    <div class="splash-brand">
        @foreach(mb_str_split($site_name) as $index => $letter)
            <span style="animation-delay: {{ 0.15 + ($index * 0.05) }}s">
                {{ $letter === ' ' ? "\u{00A0}" : $letter }}
            </span>
        @endforeach
    </div>

    <div class="splash-sub">{{ $tagline }}</div>

    <div class="splash-bar">
        <i></i>
    </div>
</div>