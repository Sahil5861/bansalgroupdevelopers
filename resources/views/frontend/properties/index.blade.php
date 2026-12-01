
@extends('frontend.layout')

@section('main')

{{-- Page Hero --}}
{{-- <section class="page-hero">
    <div class="container hero-in">

        <nav class="crumbs mb-3" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Home</a> / Properties
        </nav>

        <span class="eyebrow">Building Trust Through Real Estate</span>

        <h1 class="display-title">
            More than properties.<br>
            <em>We create opportunities.</em>
        </h1>

        <p class="lead-soft mx-auto mt-3">
            Your trusted real estate partner for residential,
            commercial and industrial properties. We bring
            opportunities, expertise and people together.
        </p>

    </div>
</section> --}}


{{-- Properties Section --}}
<section class="properties-section pb-5">
    <div class="container">

        {{-- @include('frontend.includes.searchproperty') --}}

        {{-- Section Heading --}}
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 my-4">

            <div>
                <span class="eyebrow">Explore Our Properties</span>
                <h2 class="section-title mb-0">
                    Find Your Perfect <em>Property.</em>
                </h2>
            </div>

            <div class="property-count">
                <span>{{ $properties->total() }}</span> Properties Available
            </div>

        </div>


        {{-- Property Grid --}}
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

                    $imagePath = $property->feature_image
                        ?: $property->images->first()?->image_path;

                    $imageUrl = $imagePath
                        ? asset('storage/' . $imagePath)
                        : asset('frontend/images/home-1.jpg');

                    $areaUnit = match ($property->area_unit) {
                        'sq_ft' => 'sq ft',
                        'sq_yd' => 'sq yd',
                        'sq_m' => 'sq m',
                        'acre' => 'acres',
                        'hectare' => 'hectares',
                        default => $property->area_unit,
                    };

                    $listingLabel = match ($listingType) {
                        'sale' => 'For Sale',
                        'rent' => 'For Rent',
                        'sale_and_rent' => 'Sale & Rent',
                        default => ucfirst($listingType),
                    };
                @endphp

                <div class="col-md-6 col-lg-4 prop-item reveal"
                     data-type="{{ $filterTypes }}"
                     style="--d:{{ ($index % 3) * 0.12 }}s">

                    <a href="{{ route('properties.show', [ 'listingtype' => $slug , 'slug' => $property->slug]) }}" class="link-arrow">
                    <article class="prop-card">

                        {{-- Property Image --}}
                        <div class="prop-img">

                            <img src="{{ $imageUrl }}"
                                 alt="{{ $property->title }}"
                                 loading="lazy"
                                 onerror="this.onerror=null;this.src='{{ asset('frontend/images/home-1.jpg') }}';">

                            @if ($property->featured)
                                <span class="badge-tag">Featured</span>
                            @endif

                            <span class="badge-sale {{ $listingType === 'rent' ? 'rent' : '' }}">
                                {{ $listingLabel }}
                            </span>

                            <a class="prop-go"
                               href="{{ route('properties.show', [ 'listingtype' => $slug , 'slug' => $property->slug]) }}"
                               aria-label="Enquire about {{ $property->title }}">
                                <i class="bi bi-arrow-up-right"></i>
                            </a>

                        </div>


                        {{-- Property Details --}}
                        <div class="prop-body">

                            <div class="prop-loc">
                                <i class="bi bi-geo-alt"></i>
                                {{ $property->getlocation?->name ?? 'Location available on request' }}
                            </div>

                            <h3>{{ $property->title }}</h3>


                            {{-- Property Meta --}}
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


                            {{-- Features --}}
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


                            {{-- Price & Enquiry --}}
                            <div class="prop-foot">

                                {{-- <span class="price">

                                    @if ($property->price !== null)
                                        ₹{{ number_format($property->price) }}
                                    @else
                                        Price on request
                                    @endif

                                    @if ($property->negotiable)
                                        <small>Negotiable</small>
                                    @endif

                                </span>

                                <a href="{{ route('properties.show', $property->slug) }}" class="link-arrow">
                                    Enquire
                                    <i class="bi bi-arrow-up-right"></i>
                                </a> --}}

                            </div>

                        </div>

                    </article>
                    </a>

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


        {{-- Pagination --}}
        @if ($properties->hasPages())
            <div class="d-flex justify-content-center mt-5">
                {{ $properties->links() }}
            </div>
        @endif

    </div>
</section>

@endsection
