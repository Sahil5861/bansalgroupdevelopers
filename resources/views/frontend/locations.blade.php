
@extends('frontend.layout')

@section('main')

@php
    $listingLabel = match ($slug) {
        'sale' => 'Properties for Sale',
        'purchase' => 'Properties for Purchase',
        'rent' => 'Properties for Rent',
        default => 'Explore Locations',
    };
@endphp

{{-- Locations Section --}}
<section class="properties-section pb-5">

    <div class="container">

        {{-- Section Heading --}}
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 my-4">

            <div>
                <span class="eyebrow">Explore Our Locations</span>

                <h1 class="section-title mb-2">
                    {{ $listingLabel }}
                </h1>

                <p class="text-muted mb-0">
                    Explore available locations and find the right
                    opportunity for your business.
                </p>
            </div>

            <div class="property-count">
                <span>{{ $locations->total() }}</span>
                Locations Available
            </div>

        </div>


        {{-- Location Grid --}}
        <div class="row g-4" id="locationGrid">

            @forelse($locations as $index => $location)

                @php
                    $imageUrl = $location->location_image
                        ? asset('storage/' . $location->location_image)
                        : asset('frontend/images/home-1.jpg');

                    $listingTypes = is_array($location->listing_for)
                        ? $location->listing_for
                        : [];

                    $listingNames = collect($listingTypes)->map(
                        fn($type) => ucfirst($type)
                    );
                @endphp

                <div class="col-md-6 col-md-4 col-lg-3 col-xl-3 reveal"
                     style="--d:{{ ($index % 3) * 0.12 }}s">

                    <article class="prop-card location-card">

                        <a href="{{ route('slug.resolve', ['slug' => $location->slug]) }}">
                            {{-- Location Image --}}
                            <div class="prop-img">
    
                                <img src="{{ $imageUrl }}"
                                     alt="{{ $location->name }}"
                                     loading="lazy"
                                     onerror="this.onerror=null;this.src='{{ asset('frontend/images/home-1.jpg') }}';">
    
                                <span class="badge-sale">
                                    {{ ucfirst($slug) }}
                                </span>
    
                                <a href="{{ route('slug.resolve', ['slug' => $location->slug]) }}"
                                   class="prop-go"
                                   aria-label="Explore {{ $location->name }}">
                                    <i class="bi bi-arrow-up-right"></i>
                                </a>
    
                            </div>
    
    
                            {{-- Location Details --}}
                            <div class="prop-body">
    
                                <div class="prop-loc">
                                    <i class="bi bi-geo-alt"></i>
                                    {{ $location->category?->name ?? 'Property Location' }}
                                </div>
    
                                <h3>{{ $location->name }}</h3>
    
                                @if($location->description)
                                    <p class="text-muted mt-2" style="font-size: 12px;">
                                        {{ \Illuminate\Support\Str::limit(
                                            strip_tags($location->short_desc),
                                            110
                                        ) }}
                                    </p>
                                @endif
    
    
                                {{-- Listing Types --}}
                                <div class="prop-meta mt-3">
    
                                    @foreach($listingNames as $type)
                                        <span>
                                            <i class="bi bi-check-circle"></i>
                                            {{ $type }}
                                        </span>
                                    @endforeach
    
                                </div>
    
    
                                {{-- Footer --}}
                                <div class="prop-foot mt-3">
    
                                    <a href="{{ url($location->slug) }}"
                                       class="link-arrow">
                                        Explore Location
                                        <i class="bi bi-arrow-up-right"></i>
                                    </a>
    
                                </div>
    
                            </div>
                        </a>

                    </article>

                </div>

            @empty

                <div class="col-12 text-center py-5">

                    <i class="bi bi-geo-alt fs-1 text-muted"></i>

                    <h4 class="mt-3">No Locations Available</h4>

                    <p class="text-muted">
                        New locations will be added here soon.
                    </p>

                    <a href="{{ route('home') }}" class="btn btn-dark mt-2">
                        Back to Home
                    </a>

                </div>

            @endforelse

        </div>


        {{-- Pagination --}}
        @if($locations->hasPages())

            <div class="d-flex justify-content-center mt-5">
                {{ $locations->links() }}
            </div>

        @endif

    </div>

</section>

@endsection
