<section class="section-pad">
    <div class="container">

        <!-- About / Property Expertise Section -->
        <div class="row g-5 align-items-center">

            <div class="col-lg-4 reveal from-left">
                <div class="d-flex justify-content-start align-items-center gap-3">
                    <i class="bi bi-buildings fs-2 text-secondary d-block mb-3"></i>

                    <span class="eyebrow">Your Property. Our Expertise.</span>
                </div>

                <h2 class="section-title">
                    More than just properties.<br>
                    <em>We build possibilities.</em>
                </h2>

                <p class="lead-soft mt-3">
                    From residential spaces to commercial buildings and
                    industrial properties, we help you discover the right
                    opportunities with trusted guidance and local market
                    knowledge.
                </p>

                <a href="{{ route('about') }}" class="link-arrow">
                    Know More About Us
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            </div>

            <div class="col-md-6 col-lg-4 reveal" style="--d:.1s">
                <div class="img-tile">
                    <img src="{{ asset('frontend/images/industial/industrual-image.webp') }}"
                        data-fb="images/property.jpg" alt="Industrial property and factory building" loading="lazy"
                        onerror="this.onerror=null;this.src=this.dataset.fb;">
                    <span class="round-btn">
                        <i class="bi bi-arrow-up-right"></i>
                    </span>
                </div>

                <div class="tile-cap">
                    <small>01 / Industrial Properties</small>
                    <h3>Strategic spaces for business and industry.</h3>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 reveal" style="--d:.2s">
                <div class="img-tile">
                    <img src="{{ asset('frontend/images/industial/industrialiamge2.jpeg') }}"
                        data-fb="images/commercial-property.jpg" alt="Modern commercial property building"
                        loading="lazy" onerror="this.onerror=null;this.src=this.dataset.fb;">
                    <span class="round-btn">
                        <i class="bi bi-arrow-up-right"></i>
                    </span>
                </div>

                <div class="tile-cap">
                    <small>02 / Commercial Properties</small>
                    <h3>The right location for your next big move.</h3>
                </div>
            </div>

        </div>

    </div>
</section>
