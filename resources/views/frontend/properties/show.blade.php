@extends('frontend.layout')

@push('css')
    <style>
        .pos-stickey{
            position: sticky;
            top: 100px;
        }

        .featured-badge{
            position: absolute;
            z-index: 20;
            /* background: red; */
            right: 10px;
            top: 10px;
        }
        .property-detail-hero {
            padding: 65px 0 45px;
            background: #f5f8fc;
        }

        .property-detail-title {
            font-size: clamp(28px, 4vw, 46px);
            font-weight: 700;
            color: #172b45;
            margin-bottom: 12px;
            line-height: 1.2;
        }

        .property-detail-location {
            color: #697789;
            font-size: 15px;
        }

        .property-detail-location i {
            color: #2875c7;
            margin-right: 5px;
        }

        .property-code {
            display: inline-block;
            margin-top: 10px;
            font-size: 12px;
            color: #8490a0;
            letter-spacing: .5px;
        }

        .property-status-badge {
            display: inline-block;
            background: #e5f0fc;
            color: #2169ad;
            padding: 7px 16px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 600;
        }

        .property-status-badge.featured {
            background: #fff3d6;
            color: #a06a00;
            margin-right: 6px;
        }

        .property-detail-price {
            font-size: 30px;
            font-weight: 700;
            color: #183d65;
            margin-top: 10px;
        }

        .property-gallery-section {
            padding: 35px 0 10px;
        }

        .property-gallery-main {
            position: relative;
            height: 470px;
            overflow: hidden;
            border-radius: 14px;
            background: #edf1f5;
        }

        .property-gallery-main img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: opacity .25s;
        }

        .property-gallery-thumbs {
            display: flex;
            gap: 12px;
            overflow-x: auto;
            padding: 15px 0 8px;
        }

        .gallery-thumb {
            flex: 0 0 110px;
            height: 78px;
            padding: 0;
            border: 2px solid transparent;
            border-radius: 8px;
            overflow: hidden;
            background: none;
            opacity: .75;
            transition: .2s;
            cursor: pointer;
        }

        .gallery-thumb:hover {
            opacity: 1;
        }

        .gallery-thumb.active {
            border-color: #2875c7;
            opacity: 1;
        }

        .gallery-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .property-overview-section {
            padding: 40px 0 60px;
        }

        .property-info-card {
            background: #fff;
            border: 1px solid #e9edf2;
            border-radius: 12px;
            padding: 30px;
        }

        .property-info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 22px 25px;
        }

        .property-info-item {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .property-info-item>i {
            width: 44px;
            height: 44px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            background: #edf5fd;
            color: #2875c7;
            border-radius: 9px;
            font-size: 20px;
        }

        .property-info-item small,
        .property-enquiry-price small {
            display: block;
            color: #8490a0;
            font-size: 12px;
            margin-bottom: 3px;
        }

        .property-info-item strong {
            color: #253a52;
            font-size: 14px;
        }

        .property-description {
            color: #687789;
            line-height: 1.9;
        }

        .property-description img {
            max-width: 100%;
            height: auto;
        }

        .property-features-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        .property-feature-item {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #42546a;
            font-size: 14px;
            padding: 10px 14px;
            background: #f7f9fc;
            border-radius: 8px;
        }

        .property-feature-item i {
            color: #2875c7;
        }

        .property-enquiry-card {
            position: sticky;
            top: 100px;
            padding: 28px;
            background: #f5f8fc;
            border: 1px solid #e6edf5;
            border-radius: 12px;
        }

        .property-enquiry-card h3 {
            font-size: 25px;
            font-weight: 700;
            color: #183d65;
            margin: 12px 0;
        }

        .property-enquiry-card p {
            color: #728093;
            font-size: 14px;
            line-height: 1.7;
        }

        .property-enquiry-price {
            padding: 18px 0;
            margin: 20px 0;
            border-top: 1px solid #dfe7f0;
            border-bottom: 1px solid #dfe7f0;
        }

        .property-enquiry-price strong {
            display: block;
            font-size: 24px;
            color: #183d65;
        }

        .property-enquiry-price .negotiable {
            font-size: 12px;
            color: #2a8a4a;
            font-weight: 600;
        }

        .property-enquiry-card .btn-enquire {
            width: 100%;
            justify-content: center;
        }

        .property-call-link {
            display: block;
            text-align: center;
            color: #183d65;
            text-decoration: none;
            font-weight: 600;
            margin-top: 18px;
        }

        .property-bottom-cta {
            padding: 55px 0;
            background: #f5f8fc;
        }

        .property-bottom-cta-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
        }

        .property-bottom-cta h2 {
            color: #183d65;
            font-size: 30px;
            font-weight: 700;
            margin: 10px 0;
        }

        .property-bottom-cta p {
            color: #718096;
            margin: 0;
        }

        

        @media (max-width: 767px) {
            .property-detail-hero {
                padding: 40px 0 30px;
            }

            .property-detail-price {
                font-size: 24px;
            }

            .property-gallery-main {
                height: 260px;
            }

            .property-info-card {
                padding: 20px;
            }

            .property-info-grid,
            .property-features-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .property-enquiry-card {
                position: static;
            }

            .property-bottom-cta-inner {
                align-items: flex-start;
                flex-direction: column;
            }

            .property-bottom-cta h2 {
                font-size: 25px;
            }

            .enquiry-modal .modal-header,
            .enquiry-modal .modal-body {
                padding-left: 20px;
                padding-right: 20px;
            }
        }
    </style>
@endpush

@section('main')

    @php
        $label = fn($v) => $v ? ucwords(str_replace('_', ' ', $v)) : null;

        $listingType = match ($property->listing_type) {
            'sale' => 'For Sale',
            'rent' => 'For Rent',
            'purchase' => 'For Purchase',
            'sale_and_rent' => 'Sale & Rent',
            default => ucfirst($property->listing_type ?? 'Property'),
        };

        $areaUnit = match ($property->area_unit) {
            'sq_ft' => 'Sq. Ft.',
            'sq_yd' => 'Sq. Yd.',
            'sq_m' => 'Sq. M.',
            'acre' => 'Acres',
            'hectare' => 'Hectares',
            default => $property->area_unit,
        };

        // API/DB column is area_size (not area)
        $areaValue = $property->area_size
            ? rtrim(rtrim(number_format((float) $property->area_size, 2), '0'), '.')
            : null;

        $priceText = $property->price ? '₹' . number_format((float) $property->price) : 'Price on Request';

        $locationName = $property->getlocation?->name ?? ($property->location ?? null);

        $images = collect();
        if ($property->feature_image) {
            $images->push($property->feature_image);
        }
        foreach ($property->images as $image) {
            if ($image->image_path && !$images->contains($image->image_path)) {
                $images->push($image->image_path);
            }
        }
        $images = $images->values();
    @endphp

    {{-- Property Hero --}}
    <section class="property-detail-hero">
        <div class="container">

            <nav class="crumbs mb-4" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a> /
                <a href="{{ route('properties', ['listingtype' => $slug]) }}">Properties</a> /
                {{ $property->title }}
            </nav>

            <div class="row align-items-end g-3">
                <div class="col-lg-8">
                    <span class="eyebrow">Property Details</span>

                    <h1 class="property-detail-title">{{ $property->title }}</h1>

                    <div class="property-detail-location">
                        <i class="bi bi-geo-alt"></i>
                        {{ $locationName ?? 'Location available on request' }}
                    </div>

                    @if ($property->property_code)
                        <span class="property-code">Property Code: {{ $property->property_code }}</span>
                    @endif
                </div>

                <div class="col-lg-4 text-lg-end">
                    @if ($property->featured)
                        {{-- <span class="property-status-badge featured"><i class="bi bi-star-fill"></i> Featured</span> --}}
                    @endif
                    {{-- <span class="property-status-badge">{{ $listingType }}</span> --}}

                    {{-- <div class="property-detail-price">{{ $priceText }}</div>

                    @if ($property->negotiable)
                        <small class="text-muted">Price Negotiable</small>
                    @endif --}}
                </div>
            </div>

        </div>
    </section>

    {{-- Property Gallery --}}

    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-md-12">
                <section class="property-gallery-section pos-stickey">
                    <div class="container">

                        @if ($images->count())
                            <div class="property-gallery">
                                <div class="property-gallery-main">
                                    <img src="{{ asset('storage/' . $images->first()) }}" alt="{{ $property->title }}" id="mainPropertyImage">
                                    @if ($property->featured)
                                    <span class="featured-badge property-status-badge featured"><i class="bi bi-star-fill"></i> Featured</span>
                                    @endif
                                </div>

                                @if ($images->count() > 1)
                                    <div class="property-gallery-thumbs">
                                        @foreach ($images as $image)
                                            <button type="button" class="gallery-thumb {{ $loop->first ? 'active' : '' }}"
                                                onclick="changePropertyImage(this, '{{ asset('storage/' . $image) }}')">
                                                <img src="{{ asset('storage/' . $image) }}"
                                                    alt="{{ $property->title }} image {{ $loop->iteration }}">
                                            </button>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @else
                            <div class="property-gallery-main">
                                <img src="{{ asset('frontend/images/home-1.jpg') }}" alt="{{ $property->title }}">
                            </div>
                        @endif

                    </div>
                </section>
            </div>

            <div class="col-lg-6 col-md-12">
                <section class="property-overview-section">
                    <div class="container">
                        <div class="property-info-card mb-4">
                            <span class="eyebrow">Property Overview</span>
                            {{-- <h2 class="section-title mb-4">Property <em>Information</em></h2> --}}

                            <div class="property-info-grid">

                                @if ($property->propertyType)
                                    <div class="property-info-item">
                                        <i class="bi bi-building"></i>
                                        <div><small>Property
                                                Type</small><strong>{{ $property->propertyType->name }}</strong>
                                        </div>
                                    </div>
                                @endif

                                @if ($areaValue)
                                    <div class="property-info-item">
                                        <i class="bi bi-bounding-box"></i>
                                        <div><small>Property Area</small><strong>{{ $areaValue }}
                                                {{ $areaUnit }}</strong></div>
                                    </div>
                                @endif

                                <div class="property-info-item">
                                    <i class="bi bi-tag"></i>
                                    <div><small>Listing Type</small><strong>{{ $listingType }}</strong></div>
                                </div>

                                <div class="property-info-item">
                                    <i class="bi bi-geo-alt"></i>
                                    <div><small>Location</small><strong>{{ $locationName ?? 'On Request' }}</strong>
                                    </div>
                                </div>

                                @if ($property->ownership_type)
                                    <div class="property-info-item">
                                        <i class="bi bi-file-earmark-text"></i>
                                        <div>
                                            <small>Ownership</small><strong>{{ $label($property->ownership_type) }}</strong>
                                        </div>
                                    </div>
                                @endif

                                @if ($property->possession_status)
                                    <div class="property-info-item">
                                        <i class="bi bi-key"></i>
                                        <div>
                                            <small>Possession</small><strong>{{ $label($property->possession_status) }}</strong>
                                        </div>
                                    </div>
                                @endif

                                @if ($property->availability_status)
                                    <div class="property-info-item">
                                        <i class="bi bi-check2-circle"></i>
                                        <div>
                                            <small>Availability</small><strong>{{ $label($property->availability_status) }}</strong>
                                        </div>
                                    </div>
                                @endif

                            </div>
                        </div>

                        <div class="property-info-card mb-4">
                            <span class="eyebrow">About This Property</span>
                            {{-- <h2 class="section-title mb-4">Property <em>Description</em></h2> --}}
                            <div class="property-description">{!! $property->description !!}</div>
                        </div>

                        @if ($property->features->count())
                            <div class="property-info-card mb-4">
                                <span class="eyebrow">Property Highlights</span>
                                {{-- <h2 class="section-title mb-4">Key <em>Features</em></h2> --}}

                                <div class="property-features-grid">
                                    @foreach ($property->features as $feature)
                                        <div class="property-feature-item">
                                            <i class="bi bi-check-circle-fill"></i>
                                            <span>{{ $feature->name }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div class="enquiry-btn">
                            <button type="button" class="btn btn-navy btn-enquire d-inline-flex align-items-center"
                                data-bs-toggle="modal" data-bs-target="#enquiryModal">
                                Enquire Now <i class="bi bi-arrow-up-right ms-2"></i>
                            </button>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
    {{-- <section class="property-gallery-section">
        <div class="container">

            @if ($images->count())
                <div class="property-gallery">
                    <div class="property-gallery-main">
                        <img src="{{ asset('storage/' . $images->first()) }}" alt="{{ $property->title }}"
                            id="mainPropertyImage">
                    </div>

                    @if ($images->count() > 1)
                        <div class="property-gallery-thumbs">
                            @foreach ($images as $image)
                                <button type="button" class="gallery-thumb {{ $loop->first ? 'active' : '' }}"
                                    onclick="changePropertyImage(this, '{{ asset('storage/' . $image) }}')">
                                    <img src="{{ asset('storage/' . $image) }}"
                                        alt="{{ $property->title }} image {{ $loop->iteration }}">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>
            @else
                <div class="property-gallery-main">
                    <img src="{{ asset('frontend/images/home-1.jpg') }}" alt="{{ $property->title }}">
                </div>
            @endif

        </div>
    </section> --}}

    {{-- Property Overview --}}
    {{-- <section class="property-overview-section">
        <div class="container">
            <div class="row g-4 g-lg-5">

                <div class="col-lg-8">

                    <div class="property-info-card mb-4">
                        <span class="eyebrow">Property Overview</span>
                        <h2 class="section-title mb-4">Property <em>Information</em></h2>

                        <div class="property-info-grid">

                            @if ($property->propertyType)
                                <div class="property-info-item">
                                    <i class="bi bi-building"></i>
                                    <div><small>Property Type</small><strong>{{ $property->propertyType->name }}</strong>
                                    </div>
                                </div>
                            @endif

                            @if ($areaValue)
                                <div class="property-info-item">
                                    <i class="bi bi-bounding-box"></i>
                                    <div><small>Property Area</small><strong>{{ $areaValue }}
                                            {{ $areaUnit }}</strong></div>
                                </div>
                            @endif

                            <div class="property-info-item">
                                <i class="bi bi-tag"></i>
                                <div><small>Listing Type</small><strong>{{ $listingType }}</strong></div>
                            </div>

                            <div class="property-info-item">
                                <i class="bi bi-geo-alt"></i>
                                <div><small>Location</small><strong>{{ $locationName ?? 'On Request' }}</strong></div>
                            </div>

                            @if ($property->ownership_type)
                                <div class="property-info-item">
                                    <i class="bi bi-file-earmark-text"></i>
                                    <div><small>Ownership</small><strong>{{ $label($property->ownership_type) }}</strong>
                                    </div>
                                </div>
                            @endif

                            @if ($property->possession_status)
                                <div class="property-info-item">
                                    <i class="bi bi-key"></i>
                                    <div>
                                        <small>Possession</small><strong>{{ $label($property->possession_status) }}</strong>
                                    </div>
                                </div>
                            @endif

                            @if ($property->availability_status)
                                <div class="property-info-item">
                                    <i class="bi bi-check2-circle"></i>
                                    <div>
                                        <small>Availability</small><strong>{{ $label($property->availability_status) }}</strong>
                                    </div>
                                </div>
                            @endif

                        </div>
                    </div>

                    <div class="property-info-card mb-4">
                        <span class="eyebrow">About This Property</span>
                        <h2 class="section-title mb-4">Property <em>Description</em></h2>
                        <div class="property-description">{!! $property->description !!}</div>
                    </div>

                    @if ($property->features->count())
                        <div class="property-info-card mb-4">
                            <span class="eyebrow">Property Highlights</span>
                            <h2 class="section-title mb-4">Key <em>Features</em></h2>

                            <div class="property-features-grid">
                                @foreach ($property->features as $feature)
                                    <div class="property-feature-item">
                                        <i class="bi bi-check-circle-fill"></i>
                                        <span>{{ $feature->name }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                </div>

                <div class="col-lg-4">
                    <div class="property-enquiry-card" id="property-enquiry">

                        <span class="eyebrow">Interested in this property?</span>
                        <h3>Let's Discuss Your <em>Requirements.</em></h3>

                        <p>Get in touch with our team for pricing, availability and property details.</p>

                        <div class="property-enquiry-price">
                            <small>Property Price</small>
                            <strong>{{ $priceText }}</strong>
                            @if ($property->negotiable)
                                <span class="negotiable"><i class="bi bi-check-circle"></i> Negotiable</span>
                            @endif
                        </div>

                        <button type="button" class="btn btn-navy btn-enquire d-inline-flex align-items-center"
                            data-bs-toggle="modal" data-bs-target="#enquiryModal">
                            Enquire Now <i class="bi bi-arrow-up-right ms-2"></i>
                        </button>

                        @if (!empty($settings?->contact_phone))
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings->contact_phone) }}"
                                class="property-call-link">
                                <i class="bi bi-telephone"></i> {{ $settings->contact_phone }}
                            </a>
                        @endif

                    </div>
                </div>

            </div>
        </div>
    </section> --}}

    {{-- Enquiry CTA --}}
    <section class="property-bottom-cta">
        <div class="container">
            <div class="property-bottom-cta-inner">
                <div>
                    <span class="eyebrow">Need Assistance?</span>
                    <h2>Looking for the right <em>property?</em></h2>
                    <p>Our team is here to help you find the right opportunity.</p>
                </div>

                <a href="{{ route('contact') }}" class="btn btn-navy">
                    Contact Our Team <i class="bi bi-arrow-up-right ms-2"></i>
                </a>
            </div>
        </div>
    </section>


    

    @include('frontend.includes.enquirymodal')

@endsection

@push('js')
    <script>
        function changePropertyImage(button, imageUrl) {
            document.getElementById('mainPropertyImage').src = imageUrl;
            document.querySelectorAll('.gallery-thumb').forEach(function(t) {
                t.classList.remove('active');
            });
            button.classList.add('active');
        }

        
    </script>
@endpush
