@extends('frontend.layout')


@section('meta')
    {{-- Basic SEO --}}
    @php
        $site_name = isset($settings->site_name) ? $settings->site_name : env('SITE_NAME');
        $image = isset($settings->site_logo)
            ? asset('storage/' . $settings->site_logo)
            : asset('frontend/images/site-logo2.png');
    @endphp
    <title>{{ $site_name }} | Buy, Sell & Rent Properties</title>
    <meta name="title" content="{{ $site_name }} | Buy, Sell & Rent Properties">
    <meta name="description"
        content="Explore properties for sale and rent with {{ $site_name }}. Discover residential, commercial and investment properties, browse listings and connect with our local real estate experts.">
    <meta name="keywords"
        content="properties for sale, properties for rent, real estate, buy property, sell property, rental properties, residential properties, commercial properties">
    <meta property="og:title" content="{{ $site_name }} | Buy, Sell & Rent Properties">
    <meta property="og:description"
        content="Explore properties for sale and rent. Browse property listings and connect with local real estate experts.">


    <meta property="og:image" content="{{ $image }}">
    <meta name="twitter:image" content="{{ $image }}">
    <meta property="og:image:alt" content="{{ $site_name }} - Properties for Sale, Rent and Purchase">

    {{-- Twitter / X Cards --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $site_name }} | Buy, Sell & Rent Properties">
    <meta name="twitter:description"
        content="Explore properties for sale and rent. Browse listings and connect with local real estate experts.">

    <meta name="twitter:image:alt" content="{{ $site_name }} - Properties for Sale and Rent">
@endsection


@push('css')
    <link rel="stylesheet" href="{{ asset('frontend/slider.css') }}?v=1.2.5">
@endpush

@section('main')
    <!-- Hero -->

    <!-- Real Estate Hero Section -->
    {{-- <section class="hero">

        <img src="{{ asset('frontend/images/hero.png') }}" data-fb="images/hero.jpg"
            alt="Premium residential, commercial and industrial properties" class="hero-bg" loading="eager" data-parallax=".18"
            onerror="this.onerror=null;this.src=this.dataset.fb;">

        <div class="container">
            <div class="hero-in">

                <span class="eyebrow line">
                    Find the Right Property. Make the Right Move.
                </span>

                <h1>
                    Your Journey,<br>
                    <em>Our Expertise.</em>
                </h1>

                <p class="mt-3 mb-4">
                    Explore premium residential, commercial and industrial
                    properties. Whether you're looking to buy, sell or invest,
                    we're here to help you find the right opportunity.
                </p>

                <a href="#properties" class="btn btn-cream">
                    Explore Properties
                    <i class="bi bi-arrow-up-right"></i>
                </a>

            </div>
        </div>

        <span class="hero-coords">
            Residential &middot; Commercial &middot; Industrial
        </span>

    </section> --}}


    @include('frontend.includes.hero-slider')


    <!-- Search -->
    {{-- @include('frontend.includes.searchproperty') --}}


    <!-- Welcome -->
    <section class="section py-5">
        <div class="container">
            <div class="row g-5 align-items-center">

                <div class="col-lg-6 reveal from-left">
                    <span class="eyebrow">Welcome to
                        {{ isset($settings->site_name) ? $settings->site_name : env('SITE_NAME') }}</span>

                    <h1 class="section-title">
                        More than just property.<br>
                        <em>A foundation for growth.</em>
                    </h1>

                    <p class="lead-soft mt-4">
                        We help individuals, businesses and investors find the right
                        real estate opportunities. From industrial spaces and commercial
                        properties to residential developments, we bring together
                        the right locations, reliable guidance and opportunities
                        built for the future.
                    </p>

                    <a href="{{ route('about') }}" class="link-arrow mt-3">
                        Discover Our Journey
                        <i class="bi bi-arrow-up-right"></i>
                    </a>
                </div>

                <div class="col-lg-5 offset-lg-1 reveal from-right">

                    <div class="feature-row">
                        <i class="bi bi-buildings"></i>
                        <div>
                            <h3>Industrial & Commercial Spaces</h3>
                            <p>
                                Strategic locations and properties designed
                                to support business growth and development.
                            </p>
                        </div>
                    </div>

                    <div class="feature-row">
                        <i class="bi bi-house-check"></i>
                        <div>
                            <h3>Properties You Can Trust</h3>
                            <p>
                                Carefully presented property opportunities
                                with a focus on transparency and reliability.
                            </p>
                        </div>
                    </div>

                    <div class="feature-row">
                        <i class="bi bi-graph-up-arrow"></i>
                        <div>
                            <h3>Opportunities for the Future</h3>
                            <p>
                                Real estate solutions that align with your
                                investment goals and long-term vision.
                            </p>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>



    <!-- Properties -->
    {{-- <section class="section-pad bg-mist" id="properties">
        <div class="container">

            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5 reveal">
                <div>
                    <span class="eyebrow">Explore Our Properties</span>
                    <h2 class="section-title mb-0">
                        Find Your Perfect <em>Space.</em>
                    </h2>
                </div>

                <div class="filter-tabs" role="group" aria-label="Filter properties">
                    <button type="button" class="active" data-filter="all">
                        All properties
                    </button>
                    <button type="button" data-filter="sale">
                        For sale
                    </button>
                    <button type="button" data-filter="rent">
                        For rent
                    </button>
                </div>
            </div>

            <div class="row g-4" id="propGrid">

                @forelse($properties as $index => $property)
                    @php
                        $listingType = $property->listing_type;

                        $filterTypes = match ($listingType) {
                            'sale' => 'sale',
                            'rent' => 'rent',
                            'sale_and_rent' => 'sale rent',
                            default => '',
                        };

                        $imagePath = $property->feature_image ?: $property->images->first()?->image_path;

                        $imageUrl = $imagePath ? asset('storage/' . $imagePath) : asset('frontend/images/home-1.jpg');

                        $areaUnit = match ($property->area_unit) {
                            'sq_ft' => 'sq ft',
                            'sq_yd' => 'sq yd',
                            'sq_m' => 'sq m',
                            'acre' => 'acres',
                            'hectare' => 'hectares',
                            default => $property->area_unit,
                        };

                        $listingLabel = match ($listingType) {
                            'sale' => 'For sale',
                            'rent' => 'For rent',
                            'sale_and_rent' => 'Sale & Rent',
                            default => ucfirst($listingType),
                        };
                    @endphp

                    <div class="col-md-6 col-lg-4 prop-item reveal" data-type="{{ $filterTypes }}"
                        style="--d:{{ ($index % 3) * 0.12 }}s">

                        <article class="prop-card">

                            <div class="prop-img">

                                <img src="{{ $imageUrl }}" alt="{{ $property->title }}" loading="lazy"
                                    onerror="this.onerror=null;this.src='{{ asset('frontend/images/home-1.jpg') }}';">

                                @if ($property->featured)
                                    <span class="badge-tag">Featured</span>
                                @endif

                                <span class="badge-sale {{ $listingType === 'rent' ? 'rent' : '' }}">
                                    {{ $listingLabel }}
                                </span>

                                <a class="prop-go" href="{{ route('contact') }}"
                                    aria-label="Enquire about {{ $property->title }}">
                                    <i class="bi bi-arrow-up-right"></i>
                                </a>

                            </div>

                            <div class="prop-body">

                                <div class="prop-loc">
                                    <i class="bi bi-geo-alt"></i>
                                    {{ $property->location ?: 'Location available on request' }}
                                </div>

                                <h3>{{ $property->title }}</h3>

                                <div class="prop-meta">

                                    @if ($property->propertyType)
                                        <span>
                                            <i class="bi bi-house"></i>
                                            {{ $property->propertyType->name }}
                                        </span>
                                    @endif

                                    @if ($property->area_size)
                                        <span>
                                            <i class="bi bi-arrows-fullscreen"></i>
                                            {{ number_format($property->area_size, 2) }}
                                            {{ $areaUnit }}
                                        </span>
                                    @endif

                                </div>

                                @if ($property->features->isNotEmpty())
                                    <div class="prop-meta mt-2">
                                        @foreach ($property->features->take(2) as $feature)
                                            <span>
                                                <i class="bi bi-check-circle"></i>
                                                {{ $feature->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif

                                <div class="prop-foot">

                                    <span class="price">
                                        @if ($property->price !== null)
                                            ₹{{ number_format($property->price) }}
                                        @else
                                            Price on request
                                        @endif

                                        @if ($property->negotiable)
                                            <small>Negotiable</small>
                                        @endif
                                    </span>

                                    <a href="{{ route('contact') }}" class="link-arrow">
                                        Enquire
                                        <i class="bi bi-arrow-up-right"></i>
                                    </a>

                                </div>

                            </div>

                        </article>

                    </div>

                @empty

                    <div class="col-12 text-center py-5">
                        <i class="bi bi-houses fs-1 text-muted"></i>
                        <h4 class="mt-3">No Properties Available</h4>
                        <p class="text-muted">
                            New properties will be listed here soon.
                        </p>
                    </div>
                @endforelse

            </div>

            @if ($properties->isNotEmpty())
                <p class="text-center text-muted small mt-5 mb-0">
                    Showing {{ $properties->count() }} available properties.
                </p>
            @endif

        </div>
    </section> --}}

    {{-- @include('frontend.includes.numbers') --}}
    <!-- Local guide -->
    {{-- @include('frontend.includes.local-guide') --}}

    <!-- Quote band -->

    <!-- Real Estate Quote Banner -->
    <section class="quote-band">
        <img src="{{ asset('frontend/images/industial/industrialiamge.jpg') }}" data-fb="images/property-banner.jpg"
            alt="Modern industrial and commercial real estate property" loading="lazy" data-parallax=".12"
            onerror="this.onerror=null;this.src=this.dataset.fb;">

        <div class="reveal zoom">
            <i class="bi bi-buildings"></i>

            <h2>
                Every great investment<br>
                <em class="text-white">starts with the right property.</em>
            </h2>
        </div>
    </section>


    <!-- Reviews -->

    @if ($testimonials->count() > 0)
        <section class="section-pad bg-sand">
            <div class="container">
                <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5 reveal">
                    <div><span class="eyebrow">Good times, in their own words</span>
                        <h2 class="section-title mb-0">A little love <em>from our families.</em></h2>
                    </div>
                    <a href="{{ route('contact') }}" class="link-arrow">Share your story <i
                            class="bi bi-arrow-up-right"></i></a>
                </div>
                <div class="row g-0">


                    @foreach ($testimonials as $review)
                        <div class="col-md-4 reveal">
                            <div class="review">

                                <div class="stars">
                                    @php
                                        $rating = (float) $review->rating;
                                        $fullStars = (int) floor($rating);
                                        $hasHalfStar = $rating - $fullStars >= 0.5;
                                        $emptyStars = 5 - $fullStars - ($hasHalfStar ? 1 : 0);
                                    @endphp

                                    {{-- Full Stars --}}
                                    @for ($i = 0; $i < $fullStars; $i++)
                                        <i class="bi bi-star-fill"></i>
                                    @endfor

                                    {{-- Half Star --}}
                                    @if ($hasHalfStar)
                                        <i class="bi bi-star-half"></i>
                                    @endif

                                    {{-- Empty Stars --}}
                                    @for ($i = 0; $i < $emptyStars; $i++)
                                        <i class="bi bi-star"></i>
                                    @endfor
                                </div>

                                <h3>{{ $review->title }}</h3>

                                <p>&ldquo;{{ $review->short_desc }}&rdquo;</p>

                                <div class="who">{{ $review->author }}</div>

                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        </section>
    @endif
    @include('frontend.includes.cta')
@endsection

@push('js')
    <script src="{{ asset('frontend/slider.js') }}"></script>
@endpush
