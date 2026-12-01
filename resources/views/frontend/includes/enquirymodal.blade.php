{{-- Enquiry Modal --}}
<div class="modal fade enquiry-modal" id="enquiryModal" tabindex="-1" aria-labelledby="enquiryModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title" id="enquiryModalLabel">Property Enquiry</h5>
                    <p class="modal-sub">Share your details and our team will get back to you shortly.</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div class="selected-property">
                    <i class="bi bi-building"></i> {{ $location->name }}
                </div>

                <div id="enquiryAlert" class="enquiry-alert" role="alert"></div>

                <form id="enquiryForm" action="{{ route('location.enquiry.store', $location->id) }}" method="POST"
                    novalidate>
                    @csrf

                    {{-- honeypot (bots fill this) --}}
                    <input type="text" name="website" class="enquiry-hp" tabindex="-1" autocomplete="off">
                    <input type="hidden" name="id" value="{{ $location->id }}">

                    <div class="mb-3">
                        <label class="form-label" for="enq_name">Full Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="enq_name" name="name"
                            placeholder="Your name">
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label" for="enq_phone">Phone <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control" id="enq_phone" name="phone"
                                placeholder="10-digit mobile number">
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="enq_email">Email</label>
                            <input type="email" class="form-control" id="enq_email" name="email"
                                placeholder="you@example.com">
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label" for="enq_message">Message</label>
                        <textarea class="form-control" id="enq_message" name="message" rows="3"
                            placeholder="Tell us about your requirement..."></textarea>
                        <div class="invalid-feedback"></div>
                    </div>

                    <button type="submit"
                        class="btn btn-navy w-100 justify-content-center d-inline-flex align-items-center"
                        id="enquirySubmit">
                        <span class="btn-text">Submit Enquiry</span>
                        <span class="spinner-border spinner-border-sm ms-2 d-none" role="status"
                            aria-hidden="true"></span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
