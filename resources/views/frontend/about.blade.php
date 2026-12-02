
@extends('frontend.layout')


@section('meta')
    @isset($about_page->meta_content)
        {!! $about_page->meta_content !!}
    @endisset
@endsection
@section('main')

<!-- Page Hero -->
{{-- <section class="page-hero">
    <div class="container hero-in">

        <nav class="crumbs mb-3" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Home</a> / About Us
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


<!-- About Company -->
<section class="section-pad">
    <div class="container">

        <div class="row g-5 align-items-center">

            <div class="col-lg-6 reveal from-left">

                <div class="photo-frame">
                    <img
                        src="{{ asset('frontend/images/industial/industrialiamge.jpg') }}"
                        data-fb="images/property.jpg"
                        alt="Industrial and commercial real estate property"
                        loading="lazy"
                        onerror="this.onerror=null;this.src=this.dataset.fb;"
                    >
                </div>

                <div class="photo-note">
                    Connecting people with the right property opportunities.
                </div>

            </div>

            <div class="col-lg-5 offset-lg-1 reveal from-right">

                <span class="eyebrow">Who We Are</span>

                <h2 class="section-title">
                    Your property goals.<br>
                    <em>Our commitment.</em>
                </h2>

                <p class="mt-4 text-muted">
                    {{ env('SITE_NAME') }} is a real estate company
                    committed to helping individuals, families,
                    business owners and investors find the right
                    property opportunities.
                </p>

                <p class="text-muted">
                    From residential properties and commercial spaces
                    to industrial plots and factory buildings, we offer
                    property solutions designed around your requirements.
                </p>

                <p class="text-muted">
                    We believe real estate is more than buying or selling
                    a property. It is about making informed decisions,
                    building long-term relationships and finding spaces
                    that support your future goals.
                </p>

                <a href="{{ route('contact') }}" class="link-arrow mt-2">
                    Connect With Our Team
                    <i class="bi bi-arrow-up-right"></i>
                </a>

            </div>

        </div>

    </div>
</section>


<!-- Company Philosophy -->
<section class="bg-sand py-5">
    <div class="container reveal">

        <div class="row g-4 align-items-center">

            <div class="col-lg-6 d-flex gap-4 align-items-start">

                <i class="bi bi-buildings fs-1"
                   style="color:var(--c-navy)"></i>

                <div>
                    <span class="eyebrow mb-2">
                        Real Estate Made Simple
                    </span>

                    <h2 class="section-title mb-0">
                        The right guidance.<br>
                        <em>The right investment.</em>
                    </h2>
                </div>

            </div>

            <div class="col-lg-5 offset-lg-1">

                <p class="text-muted mb-0">
                    Finding the right property should be a confident
                    and straightforward experience. We focus on
                    understanding your needs, presenting suitable
                    opportunities and providing clear guidance
                    throughout your property journey.
                </p>

            </div>

        </div>

    </div>
</section>


<!-- Our Values -->
<section class="section-pad">

    <div class="container">

        <div class="text-center mb-5 reveal">

            <span class="eyebrow">What We Stand For</span>

            <h2 class="section-title">
                The values behind <em>every deal.</em>
            </h2>

        </div>

        <div class="row g-4">

            <div class="col-sm-6 col-lg-3 reveal">
                <div class="value-card">

                    <i class="bi bi-people"></i>

                    <h3>Client First</h3>

                    <p>
                        We understand your requirements and focus
                        on finding property solutions that match
                        your goals and expectations.
                    </p>

                </div>
            </div>

            <div class="col-sm-6 col-lg-3 reveal" style="--d:0.1s">
                <div class="value-card">

                    <i class="bi bi-shield-check"></i>

                    <h3>Honest Dealing</h3>

                    <p>
                        We believe in transparent communication,
                        clear information and building relationships
                        based on trust.
                    </p>

                </div>
            </div>

            <div class="col-sm-6 col-lg-3 reveal" style="--d:0.2s">
                <div class="value-card">

                    <i class="bi bi-graph-up-arrow"></i>

                    <h3>Smart Investments</h3>

                    <p>
                        We help buyers and investors explore
                        property opportunities with a focus on
                        their long-term objectives.
                    </p>

                </div>
            </div>

            <div class="col-sm-6 col-lg-3 reveal" style="--d:0.3s">
                <div class="value-card">

                    <i class="bi bi-house-check"></i>

                    <h3>Quality Properties</h3>

                    <p>
                        We aim to connect clients with suitable
                        residential, commercial and industrial
                        property opportunities.
                    </p>

                </div>
            </div>

        </div>

    </div>

</section>


<!-- Quote Banner -->
<section class="quote-band">

    <img
        src="{{ asset('frontend/images/hero.png') }}"
        data-fb="images/property-banner.jpg"
        alt="Modern real estate development"
        loading="lazy"
        data-parallax=".14"
        onerror="this.onerror=null;this.src=this.dataset.fb;"
    >

    <div class="reveal zoom">

        <i class="bi bi-buildings"></i>

        <h2>
            Every great future<br>
            <em class="text-white">starts with the right space.</em>
        </h2>

    </div>

</section>


<!-- Our Approach & Statistics -->
{{-- <section class="section-pad bg-mist">

    <div class="container">

        <div class="row g-5">

            <!-- Our Approach -->
            <div class="col-lg-5 reveal from-left">

                <span class="eyebrow">Our Approach</span>

                <h2 class="section-title">
                    A better way to <em>find property.</em>
                </h2>

                <p class="lead-soft mt-3">
                    We make your property journey easier with
                    a straightforward approach, suitable options
                    and dedicated assistance.
                </p>

                <p class="text-muted mt-3">
                    Whether you are searching for your dream home,
                    a commercial location for your business or
                    industrial land for expansion, we work to
                    understand what matters most to you.
                </p>

            </div>


            <!-- Process Timeline -->
            <div class="col-lg-6 offset-lg-1 reveal from-right">

                <div class="timeline">

                    <div class="tl-item">

                        <b>01 · Understand Your Requirements</b>

                        <p>
                            We begin by understanding your budget,
                            preferred location, property type
                            and objectives.
                        </p>

                    </div>

                    <div class="tl-item">

                        <b>02 · Explore Suitable Properties</b>

                        <p>
                            Discover property options that align
                            with your requirements, whether
                            residential, commercial or industrial.
                        </p>

                    </div>

                    <div class="tl-item">

                        <b>03 · Visit & Evaluate</b>

                        <p>
                            Review the shortlisted properties,
                            understand their details and make
                            an informed decision.
                        </p>

                    </div>

                    <div class="tl-item">

                        <b>04 · Move Forward With Confidence</b>

                        <p>
                            Get assistance throughout the
                            property dealing process and take
                            the next step towards your goals.
                        </p>

                    </div>

                </div>

            </div>

        </div>


        <!-- Company Statistics -->
        <div class="row g-4 mt-5">

            <div class="col-6 col-md-3 reveal">

                <div class="stat">

                    <b class="counter" data-count="150" data-suffix="+">0</b>

                    <span>Properties Listed</span>

                </div>

            </div>

            <div class="col-6 col-md-3 reveal" style="--d:.1s">

                <div class="stat">

                    <b class="counter" data-count="320" data-suffix="+">0</b>

                    <span>Happy Clients</span>

                </div>

            </div>

            <div class="col-6 col-md-3 reveal" style="--d:.2s">

                <div class="stat">

                    <b class="counter" data-count="12" data-suffix="+">0</b>

                    <span>Years of Experience</span>

                </div>

            </div>

            <div class="col-6 col-md-3 reveal" style="--d:.3s">

                <div class="stat">

                    <b class="counter" data-count="98" data-suffix="%">0</b>

                    <span>Client Satisfaction</span>

                </div>

            </div>

        </div>

    </div>

</section> --}}


<!-- CTA -->
@include('frontend.includes.cta')

@endsection
