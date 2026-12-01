<!-- Mobile sidebar : slides in from the right -->
@php
    $site_logo = isset($settings->site_logo) ? asset('storage/'.$settings->site_logo) : asset('frontend/images/site-logo2.png');
    $site_name = isset($settings->site_name) ? $settings->site_name : 'Bansal Groups';
    $tagline = isset($settings->site_tagline) ? $settings->site_tagline : 'Real Estate Developers';
    $email = isset($settings->contact_email) ?$settings->contact_email : 'info@bansalgroups.com';
    $phone = isset($settings->contact_phone) ?$settings->contact_phone : '9999900000';
    $address = isset($settings->office_address) ? $settings->office_address : 'Bawana Road, Pooth Khurd, Delhi-110039,Bawana, Delhi';
@endphp

<div class="offcanvas offcanvas-end side-menu" tabindex="-1" id="sideMenu" aria-labelledby="sideMenuLabel">
    <div class="offcanvas-header">
        <a href="{{ route('home') }}" class="brand" id="sideMenuLabel">
            {{-- <i class="bi bi-buildings"></i> --}}
            <img src="{{ $logo }}" alt="{{ $site_name }}"  data-theme-logo  width="40" class="site-logo" style="padding: 4px; background-color: #fff; border-radius: 20%;">
            <span>
                <span class="brand-name">{{ $site_name }}</span><span class="brand-sub">{{ $tagline }}</span>
            </span>
        </a>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close menu"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column px-4 pb-4">
        <ul class="list-unstyled m-0">
            <li class="side-menu-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">{{ $site_name }} <i class="bi bi-arrow-up-right"></i></a></li>

            <li class="side-menu-item"><a class="nav-link" href="{{ route('about') }}">About Us<i class="bi bi-arrow-up-right"></i></a></li>

            <li class="side-menu-item"><a class="nav-link {{ request()->routeIs('properties') && request()->route('listingtype') == 'purchase' ? 'active' : '' }}" 
                href="{{ route('properties', ['listingtype' => 'purchase']) }}">Purchase <i class="bi bi-arrow-up-right"></i></a></li>  


            <li class="side-menu-item"><a class="nav-link {{ request()->routeIs('properties') && request()->route('listingtype') == 'sale' ? 'active' : '' }}" 
                href="{{ route('properties', ['listingtype' => 'sale']) }}">Sale <i class="bi bi-arrow-up-right"></i></a></li>
                
            <li class="side-menu-item"><a class="nav-link {{ request()->routeIs('properties') && request()->route('listingtype') == 'rent' ? 'active' : '' }}" 
                href="{{ route('properties', ['listingtype' => 'rent']) }}">Rent <i class="bi bi-arrow-up-right"></i></a></li>


            
            <li class="side-menu-item"><a class="nav-link" href="{{ route('contact') }}">Contact <i
                        class="bi bi-arrow-up-right"></i></a></li>
        </ul>
        <div class="mt-auto pt-4 side-contact">
            <a href="{{ route('contact') }}" class="btn btn-cream w-100 justify-content-center mb-4">Find your propery <i class="bi bi-arrow-up-right"></i></a>
            <div class="mb-1"><i class="bi bi-geo-alt me-2"></i>{{ $address }}</div>
            <div class="mb-1"><i class="bi bi-telephone me-2"></i><a href="tel:+12525550148">{{ $phone }}</a></div>
            <div><i class="bi bi-envelope me-2"></i><a
                    href="mailto:hello@driftwoodhomes.example">{{ $email }}</a></div>
        </div>
    </div>
</div>
