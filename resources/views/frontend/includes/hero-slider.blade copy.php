@php
    $slides = \App\Models\BannerImage::where('status',1)->orderBy('order', 'asc')->get();
@endphp

<section class="hero hero-slider" id="heroSlider" aria-roledescription="carousel">

    @php
        $count = 0;
    @endphp

    {{-- SLIDES --}}
    @foreach ($slides as $key => $slide)
    @php
        $tag = $key == 0 ? 'h1' : 'h2';
        $title = $slide->slide_title;
        $parts = explode(',', $title);

        $primary = trim($parts[0]);
        $secondary = trim(end($parts));

        $count += 1;
    @endphp
        <div class="hero-slide {{ $key == 0 ? 'is-active' : '' }}">
            <img src="{{ asset('storage').'/'.$slide->banner_image }}" data-fb="images/hero.jpg" alt="Premium properties"
                class="hero-bg" loading="eager" onerror="this.onerror=null;this.src=this.dataset.fb;">
            <div class="container">
                <div class="hero-in">

                    @isset($slide->slide_tagline)
                    <span class="eyebrow line">{{ $slide->slide_tagline }}</span>
                    @endisset
                    {{-- {!! $slide->slide_title !!} --}}
                    <{{ $tag }}>{{ $primary }} <br> <em>{{ $secondary }} </em> </{{ $tag }}>
                    

                    {{-- {{ $slide->slide_title }} --}} 
                    <p class="mt-3 mb-4">
                        {{$slide->slide_description}}
                    </p>

                    @isset($slide->slide_button_btn_text)
                    <a href="{{ $slide->slide_btn_url}}" class="btn btn-cream">
                        {{ $slide->slide_button_btn_text }} <i class="bi bi-arrow-up-right"></i>
                    </a>
                    @endisset
                </div>
            </div>
        </div>
    @endforeach

    @if ($count > 1)
    {{-- CONTROLS --}}
    <button type="button" class="hero-nav hero-prev" aria-label="Previous slide">
        <i class="bi bi-arrow-left"></i>
    </button>
    <button type="button" class="hero-nav hero-next" aria-label="Next slide">
        <i class="bi bi-arrow-right"></i>
    </button>
    @endif

    <div class="hero-dots" role="tablist"></div>

    {{-- <span class="hero-coords">Residential &middot; Commercial &middot; Industrial</span> --}}
</section>
