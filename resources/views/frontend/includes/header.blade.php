<!-- Real Estate Navigation -->
@php
    // $site_logo = isset($settings->site_logo) ? asset('storage/'.$settings->site_logo) : asset('frontend/images/site-logo2.png');
    $site_name = isset($settings->site_name) ? $settings->site_name : env('SITE_NAME');
    $tagline = isset($settings->site_tagline) ? $settings->site_tagline : 'Real Estate Developers';
    $email = isset($settings->contact_email) ?$settings->contact_email : 'info@bansalgroups.com';
    $phone = isset($settings->contact_phone) ?$settings->contact_phone : '9999900000';
    $address = isset($settings->office_address) ? $settings->office_address : 'Bawana Road, Pooth Khurd, Delhi-110039,Bawana, Delhi';
@endphp
<header class="site-nav">
    <div class="container d-flex align-items-center justify-content-between">

        <!-- Brand -->
        <a href="{{ route('home') }}" class="brand" aria-label="{{ $site_name }} home">

            <img src="{{ $logo }}" alt="{{ $site_name }}" width="60" data-theme-logo
                class="site-logo">

            <span>
                <span class="brand-name">{{ $site_name }}</span>
                <span class="brand-sub">{{ $tagline }}</span>
            </span>
        </a>

        <!-- Desktop Navigation -->
        <nav class="d-none d-lg-block" aria-label="Main Navigation">
            <ul class="nav">

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                        {{ $site_name }}
                    </a>
                </li>

                

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">
                        About Us
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('properties') && request()->route('listingtype') == 'purchase' ? 'active' : '' }}"
                        href="{{ route('properties', ['listingtype' => 'purchase']) }}">
                        Purchase
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('properties') && request()->route('listingtype') == 'sale' ? 'active' : '' }}"
                        href="{{ route('properties', 'sale') }}">
                        Sale
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('properties') && request()->route('listingtype') == 'rent' ? 'active' : '' }}"
                        href="{{ route('properties', 'rent') }}">
                        Rent
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}"
                        href="{{ route('contact') }}">
                        Contact Us
                    </a>
                </li>

            </ul>
        </nav>

        <!-- Right Actions -->
        <div class="d-flex align-items-center gap-3">

            <a href="tel:{{ $settings->contact_phone }}" class="btn btn-navy d-none d-lg-inline-flex" style="background: #ffc107; color:#000; border: 1px solid #ffc107;">
                <i class="bi bi-telephone"></i>
                Call Now 
            </a>


            <a href="{{ route('contact') }}" class="btn btn-navy d-none d-lg-inline-flex">
                Find your property 
                <i class="bi bi-arrow-up-right"></i>
            </a>

            <button class="menu-toggle d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sideMenu"
                aria-controls="sideMenu" aria-label="Open menu">
                <i class="bi bi-list"></i>
            </button>

        </div>
    </div>
</header>
