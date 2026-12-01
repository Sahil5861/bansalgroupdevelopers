@extends('frontend.layout')

@section('main')

    <section class="section-pad">
        <div class="container">
            <div class="row g-5">

                <!-- Contact Information -->
                <div class="col-lg-5 reveal from-left">

                    <i class="bi bi-buildings fs-2" style="color:var(--c-sea)"></i>

                    <h2 class="section-title mt-3">
                        Let's find <em>your next property.</em>
                    </h2>

                    <div class="mt-4">

                        @isset($settings->office_address)
                        <div class="info-card">
                            <i class="bi bi-geo-alt"></i>
                            <div>
                                <b>Visit Our Office</b>
                                <span>{{ $settings->office_address }}</span>
                            </div>
                        </div>
                        @endisset

                        @isset($settings->contact_phone)
                        <div class="info-card">
                            <i class="bi bi-telephone"></i>
                            <div>
                                <b>Call Us</b>
                                <a href="tel:+919876543210">+91 {{ $settings->contact_phone }}</a>

                                @isset($settings->contact_alt_phone)
                                   or <a href="tel:+91{{ $settings->contact_alt_phone }}">+91 {{ $settings->contact_alt_phone }}</a>
                                @endisset
                            </div>
                        </div>
                        @endisset

                        @isset($settings->contact_email)
                        <div class="info-card">
                            <i class="bi bi-envelope"></i>
                            <div>
                                <b>Email Us</b>
                                <a href="mailto:info@yourdomain.com">{{ $settings->contact_email }}</a>
                            </div>
                        </div>
                        @endisset

                        @isset($settings->working_hours)
                        <div class="info-card">
                            <i class="bi bi-clock"></i>
                            <div>
                                <b>Business Hours</b>
                                <span>{{ $settings->working_hours }}</span>
                            </div>
                        </div>
                        @endisset

                    </div>

                    <div class="note-box mt-4">
                        <h3>Looking for the Right Property?</h3>

                        <p class="text-muted small">
                            Tell us what you're looking for. Whether it's a residential
                            property, commercial space, industrial plot, or an investment
                            opportunity, our team is ready to assist you.
                        </p>

                        <a href="{{ route('home') }}#properties" class="link-arrow">
                            Explore Available Properties
                            <i class="bi bi-arrow-up-right"></i>
                        </a>
                    </div>

                </div>


                <div class="col-lg-7 reveal from-right">
                    <div class="form-card">
                        <h2 class="section-title" style="font-size:1.9rem">Let&rsquo;s plan something good.</h2>
                        <form id="contactForm" action="{{ route('contact.post') }}" method="POST"
                            class="row g-3 mt-2 needs-validation" novalidate>

                            @csrf

                            <div class="col-md-6">
                                <label for="cName">Your name *</label>
                                <input type="text" name="name" class="form-control" id="cName"
                                    placeholder="First and last name" required>
                                <div class="invalid-feedback">Please tell us your name.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="cPhone">Phone *</label>
                                <input type="tel" name="phone" class="form-control" id="cPhone"
                                    placeholder="+91 99xxxxxxxx" required onblur="validtePhone('phone')" minlength="10">
                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="col-md-6">
                                <label for="cEmail">Email address</label>
                                <input type="email" name="email" class="form-control" id="cEmail"
                                    placeholder="you@example.com">
                                <div class="invalid-feedback">Please enter a valid email.</div>
                            </div>

                            

                            <div class="col-md-6">
                                <label for="cTopic">What can we help with? *</label>
                                <select name="help" class="form-select custom-select" id="cTopic" required>
                                    <option value="">Choose one</option>
                                    <option value="Buy">Buy</option>
                                    <option value="Sell">Sell</option>
                                    <option value="Rent">Rent</option>
                                    <option value="Something else">Something else</option>
                                </select>
                                <div class="invalid-feedback">Please choose a topic.</div>
                            </div>

                            <div class="col-12">
                                <label for="cMsg">Your message</label>
                                <textarea name="message" class="form-control" id="cMsg" rows="5"
                                    placeholder="Tell us about your ideal home, your group, or a little question you have..." minlength="10"></textarea>
                                <div class="invalid-feedback">Please write at least 10 characters.</div>
                            </div>

                            @include('frontend.components.customcaptcha')

                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="agree" value="1"
                                        id="cAgree" required onchange="document.getElementById('contactsubmit').disabled = !this.checked;">

                                    <label class="form-check-label small fw-normal text-muted" for="cAgree" style="user-select: none; cursor:pointer;">
                                        I agree to my details being stored so {{ env('SITE_NAME') }} Real Estate Developers can reply to my enquiry.
                                    </label>

                                    <div class="invalid-feedback">Please tick to continue.</div>
                                </div>
                            </div>

                            <div class="col-12">
                                <button type="submit" class="btn btn-navy" disabled  id="contactsubmit">
                                    Send a little hello <i class="bi bi-arrow-up-right"></i>
                                </button>
                            </div>
                        </form>
                        <div class="form-success" role="status">
                            <i class="bi bi-check-circle"></i>
                            <h3 class="mt-3">Thank you, we&rsquo;ve got it.</h3>
                            <p class="text-muted">A member of our family will reply within one working day.</p>
                            <button type="button" class="btn-ghost" id="sendAnother">Send another message</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-pad bg-mist" id="faq">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4 reveal from-left">
                    <span class="eyebrow">Quick answers</span>
                    <h2 class="section-title">Things people <em>often ask.</em></h2>
                    <div class="map-box mt-4">
                        <iframe
                            src="{{ $settings->google_map_url }}"
                            width="100%"
                            height="100%"
                            style="border:0;"
                            allowfullscreen
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>

                @if ($faqs->count() > 0)
                <div class="col-lg-7 offset-lg-1 reveal from-right">
                    <div class="accordion" id="faqList">

                        @foreach ($faqs as $faq)
                        <div class="accordion-item">
                            <h3 class="accordion-header"><button class="accordion-button" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#f1">{{$faq->question}}</button></h3>
                            <div id="f1" class="accordion-collapse collapse show" data-bs-parent="#faqList">
                                <div class="accordion-body">{{$faq->answer}}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </section>
@endsection


@push('js')
    <script>
        const $form = $('#contactForm');
        const $btn = $('#contactsubmit');


    function validtePhone(field){
        var $input = $form.find('[name="' + field + '"]');
        let val = $($input).val();

        $input.removeClass('is-invalid');
        $input.next('.invalid-feedback').text('');

        if (val.length !== 10) {
            $input.addClass('is-invalid');
            $input.next('.invalid-feedback').text('Phone number must be minimum 10 digits');

            return false;
        }

        if (val[0] == 0) {
            $input.addClass('is-invalid');
            $input.next('.invalid-feedback').text('Phone number should not start with 0');

            return false;
        }

        return true;
    }

    // Refresh CAPTCHA
    function refreshCaptcha() {
        $.ajax({
            url: "/contact/refresh-captcha",
            type: "GET",
            success: function(data) {
                $('#captchaQuestion').text(data.num1 + ' + ' + data.num2 + ' = ?');

                $('#captcha').val('').removeClass('is-invalid');
                $('#captchaFeedback').text('Please enter the correct answer.');
            },
            error: function() {
                console.log('Unable to refresh CAPTCHA.');
            }
        });
    }

    $('#refreshCaptcha').on('click', function() {
        refreshCaptcha();
    });

    // Form submission
    $form.on('submit', function(e) {

        e.preventDefault();

        var form = this;
        var $form = $(form);
        var originalBtnText = $btn.html();

        // Clear previous errors
        $form.find('.is-invalid').removeClass('is-invalid');

        // Bootstrap validation
        if (!form.checkValidity()) {
            $form.addClass('was-validated');
            return;
        }

        // Disable button
        $btn.prop('disabled', true).html(
            '<span class="spinner-border spinner-border-sm me-2"></span> Sending...'
        );

        $.ajax({
            url: $form.attr('action'),
            type: 'POST',
            data: $form.serialize(),
            dataType: 'json',

            success: function(response) {

                if (response.status) {

                    $form.fadeOut(300, function() {

                        $('.form-success')
                            .find('p')
                            .text(response.message);

                        $('.form-success').fadeIn(400);
                    });
                    refreshCaptcha();

                } else {
                    refreshCaptcha();
                }
            },

            error: function(xhr) {

                if (xhr.status === 422) {

                    var errors = xhr.responseJSON.errors;

                    $.each(errors, function(field, messages) {

                        var $input = $form.find('[name="' + field + '"]');

                        $input.addClass('is-invalid');

                        if (field === 'agree') {
                            $('#cAgree').addClass('is-invalid');
                        }

                        if (field === 'captcha') {
                            $('#captchaFeedback').text(messages[0]);
                        } else {
                            $input.next('.invalid-feedback').text(messages[0]);
                        }

                    });

                    // CAPTCHA is single-use, so generate a new one
                    refreshCaptcha();

                } else {
                    alert('Something went wrong. Please try again.');
                    refreshCaptcha();
                }
            },

            complete: function() {

                $btn.html(originalBtnText);

                // Enable only when consent checkbox is checked
                $btn.prop('disabled', !$('#cAgree').is(':checked'));
            }
        });

    });
    </script>
@endpush