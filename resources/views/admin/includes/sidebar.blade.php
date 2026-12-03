@php
    $site_name = isset($settings->site_name) ? $settings->site_name :  env('ADMIN_NAME');
    $is = fn (string ...$patterns) => request()->routeIs(...$patterns) ? 'active' : '';
@endphp

<aside class="sidebar" id="sidebar" aria-label="Sidebar">

    <div class="sb-brand">
        <a href="{{ route('admin.dashboard') }}" class="brandx" style="color:var(--c-cream)">
            <i class="bi bi-buildings"></i>
            <span><b>{{ $site_name }}</b><small>Admin panel</small></span>
        </a>
    </div>

    <nav class="sb-nav">

        <div class="sb-label">Manage</div>
        <a class="sb-link {{ $is('admin.dashboard') }}" href="{{ route('admin.dashboard') }}">
            <i class="bi bi-grid-1x2"></i> Dashboard
        </a>
        {{-- <a class="sb-link {{ $is('admin.tasks.*') }}" href="{{ route('admin.tasks.index') }}">
            <i class="bi bi-check2-square"></i> Tasks
        </a> --}}

        <div class="sb-label">Property Management</div>
        {{-- <a class="sb-link {{ $is('admin.properties.*') }}" href="{{ route('admin.properties.index') }}">
            <i class="bi bi-buildings"></i> Properties
        </a> --}}
        <a class="sb-link {{ $is('admin.location.*') }}" href="{{ route('admin.location.index') }}">
            <i class="bi bi-map"></i> Locations
        </a>
        {{-- <a class="sb-link {{ $is('admin.property-categories.index') }}" href="{{ route('admin.categories.index') }}">
            <i class="bi bi-tags"></i> Property Categories
        </a> --}}
        {{-- <a class="sb-link {{ $is('admin.property-types.*') }}" href="{{ route('admin.property-types.index') }}">
            <i class="bi bi-house-door"></i> Property Types
        </a> --}}

        <div class="sb-label">Client Management</div>
        <a class="sb-link {{ $is('admin.clients.*') }}" href="{{ route('admin.clients.index') }}">
            <i class="bi bi-people"></i> Clients
        </a>
        {{-- <a class="sb-link {{ $is('admin.client-documents.*') }}" href="{{ route('admin.client-documents.index') }}">
            <i class="bi bi-file-earmark-person"></i> Client Documents
        </a> --}}

        <div class="sb-label">Enquiry Management</div>
        <a class="sb-link {{ $is('admin.enquiries.*') }}" href="{{ route('admin.enquiries.index') }}">
            <i class="bi bi-chat-left-text"></i> Enquiries
        </a>
        
        <a class="sb-link {{ $is('admin.location-enquiries.*') }}" href="{{ route('admin.location-enquiries.index') }}">
            <i class="bi bi-geo-alt"></i> Location Enquiries
        </a>
        {{-- <a class="sb-link {{ $is('admin.enquiry-followups.*') }}" href="{{ route('admin.enquiry-followups.index') }}">
            <i class="bi bi-clock-history"></i> Enquiry Follow-ups
        </a>
        <a class="sb-link {{ $is('admin.property-visits.*') }}" href="{{ route('admin.property-visits.index') }}">
            <i class="bi bi-calendar-check"></i> Property Visits
        </a> --}}

        <div class="sb-label">Site Settings</div>
        <a class="sb-link {{ $is('admin.banner-images.*') }}"
            href="{{ route('admin.banner-images.index') }}">
            <i class="bi bi-images"></i> Banner Images
        </a>
        <a class="sb-link {{ $is('admin.faqs.index') }}"
            href="{{ route('admin.faqs.index') }}">
            <i class="bi bi-question-circle"></i> FAQs
        </a>

        <a class="sb-link {{ $is('admin.testimonials.index') }}"
            href="{{ route('admin.testimonials.index') }}">
            <i class="bi bi-chat-quote"></i> Testimonials
        </a>

        <a class="sb-link {{ $is('admin.site-pages.*') }}"
        href="{{ route('admin.site-pages.index') }}">
            <i class="bi bi-file-earmark-text"></i> Site Pages
        </a>

        <div class="sb-label">Other Settings</div>
        <a class="sb-link {{ $is('admin.settings.*') }}" href="{{ route('admin.settings.index') }}">
            <i class="bi bi-gear"></i> Settings
        </a>

        <a class="sb-link {{ $is('admin.media.*') }}"
            href="{{ route('admin.media.index') }}">
            <i class="bi bi-images"></i> Media Library
        </a>


        {{-- <a class="sb-link {{ $is('admin.components.*') }}" href="{{ route('admin.components') }}">
            <i class="bi bi-gear"></i> Components
        </a> --}}

        

    </nav>

    <div class="sb-foot">
        <div class="sb-user">
            <span class="av av-lg c0">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>
            <div>
                <b>{{ auth()->user()->name }}</b>
                <small>Administrator</small>
            </div>
        </div>

        <button type="button" class="sb-link" data-logout>
            <i class="bi bi-box-arrow-left"></i> Log out
        </button>
    </div>
</aside>

<div class="sb-overlay"></div>

{{-- Real logout (POST + CSRF) --}}
<form id="logout-form" method="POST" action="{{ route('admin.logout') }}" class="d-none">@csrf</form>