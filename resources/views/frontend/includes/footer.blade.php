<!-- Real Estate Footer -->
@php
    $site_logo = isset($settings->site_logo) ? asset('storage/'.$settings->site_logo) : asset('frontend/images/site-logo2.png');
    $site_name = isset($settings->site_name) ? $settings->site_name : env('SITE_NAME');
    $tagline = isset($settings->site_tagline) ? $settings->site_tagline : 'Real Estate Developers';
    $footer_bottom_text = isset($settings->site_footer_bottom_text) ? $settings->site_footer_bottom_text : 'Helping You Find the Right Property.';
    $footer_copyright = isset($settings->footer_copyright) ? $settings->footer_copyright : '2026 Bansal Group. All rights reserved.';
    
    $email = isset($settings->contact_email) ?$settings->contact_email : 'info@bansalgroups.com';
    $phone = isset($settings->contact_phone) ?$settings->contact_phone : '9999900000';
    $address = isset($settings->office_address) ? $settings->office_address : 'Bawana Road, Pooth Khurd, Delhi-110039,Bawana, Delhi';


@endphp
<footer class="site-footer">
    <div class="container">
        <div class="row g-5">

            <!-- Brand & About -->
            <div class="col-lg-4 reveal">
                <a href="{{ route('home') }}" class="brand mb-3">
                    {{-- <i class="bi bi-buildings"></i> --}}
                    <img src="{{ $logo }}"  data-theme-logo alt="{{ $site_name }}" width="60" class="site-logo" style="background-color: #fff; padding:8px; border-radius:20%;">
                    <span>
                        <span class="brand-name">{{ $site_name }}</span>
                        <span class="brand-sub">{{ $tagline }}</span>
                    </span>
                </a>

                <p class="mt-3">
                    Your trusted partner in real estate.
                    Discover the right residential, commercial,
                    and industrial properties with confidence.
                </p>

                <div class="social">
                    @isset($settings->instagram_url)
                    <a href="{{ $settings->instagram_url }}" target="__blank" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    @endisset
                    @isset($settings->facebook_url)
                    <a href="{{ $settings->facebook_url }}" target="__blank" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    @endisset
                    @isset($settings->linkedin_url)
                    <a href="{{ $settings->linkedin_url }}" target="__blank" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                    @endisset
                    @isset($settings->whatsapp_number)
                    <a href="tel:{{ $settings->whatsapp_number }}" target="__blank" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                    @endisset
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-6 col-lg-2 offset-lg-1 reveal" style="--d:.1s">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('properties', ['listingtype' => 'purchase']) }}">Purchase</a></li>
                    <li><a href="{{ route('properties', ['listingtype' => 'sale']) }}">Sale</a></li>
                    <li><a href="{{ route('properties', ['listingtype' => 'rent']) }}">Rent</a></li>
                    <li><a href="{{ route('about') }}">About Us</a></li>
                    <li><a href="{{ route('contact') }}">Contact Us</a></li>

                    @isset($pages)
                        @foreach ($pages as $page)
                        <li><a href="{{ route('slug.resolve', ['slug' => $page->slug]) }}">{{ $page->title }}</a></li>
                        @endforeach
                    @endisset
                </ul>
            </div>

            <!-- Property Categories -->
            <div class="col-6 col-lg-2 reveal" style="--d:.2s">
                <h4>Our Locations</h4>
                <ul>
                    @foreach ($locations as $location)
                        <li>
                            <a href="{{ route('slug.resolve', ['slug' => $location->slug]) }}">
                                {{ $location->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Contact CTA -->
            <div class="col-lg-3 reveal" style="--d:.3s">
                <h4>Looking for a Property?</h4>

                <p>
                    Whether you're buying, selling, or investing,
                    our team is here to help you make the right decision.
                </p>

                <a href="{{ route('contact') }}" class="link-arrow" style="color:#fcfbf7">
                    Enquire Now
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            </div>

        </div>

        <!-- Footer Bottom -->
        <div class="footer-base d-flex flex-wrap justify-content-between gap-2">
            <span>
                &copy; {{$footer_copyright}}
            </span>

            <span>{{ $footer_bottom_text }}</span>
        </div>
    </div>
</footer>

<!-- Back To Top -->
<button class="to-top" type="button" aria-label="Back to top">
    <i class="bi bi-arrow-up"></i>
</button>
