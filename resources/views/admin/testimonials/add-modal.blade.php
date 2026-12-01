
{{-- Add Testimonial Modal --}}
<div class="modal fade property-modal" id="propertyModal" tabindex="-1"
    aria-labelledby="propertyModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form id="testimonialForm" enctype="multipart/form-data">
                @csrf

                <div class="modal-header">
                    <div class="modal-title-wrap">
                        <div class="modal-icon">
                            <i class="bi bi-chat-quote"></i>
                        </div>

                        <div>
                            <h5 class="modal-title" id="propertyModalLabel">
                                Add Testimonial
                            </h5>
                            <p>Fill in the testimonial details. You can edit them later.</p>
                        </div>
                    </div>

                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body overflow-body">

                    <div id="formErrors" class="alert alert-danger d-none"></div>

                    <div class="row g-3">

                        <input type="hidden" name="id" id="testimonialId">

                        {{-- Testimonial Title --}}
                        <div class="col-md-6">
                            <label class="form-label">
                                Title <span class="required">*</span>
                            </label>

                            <input type="text" name="title" class="form-control"
                                id="title" placeholder="e.g. Excellent Property Service"
                                required>
                        </div>

                        {{-- Author --}}
                        <div class="col-md-6">
                            <label class="form-label">
                                Author <span class="required">*</span>
                            </label>

                            <input type="text" name="author" class="form-control"
                                id="author" placeholder="e.g. Rahul Sharma"
                                required>
                        </div>

                        {{-- Rating --}}
                        <div class="col-md-6">
                            <label for="rating" class="form-label">
                                Rating <span class="required">*</span>
                            </label>

                            <select name="rating" id="rating"
                                class="form-control" data-cselect required>
                                <option value="5">5.0 - Excellent</option>
                                <option value="4.5">4.5 - Very Good</option>
                                <option value="4">4.0 - Very Good</option>
                                <option value="3.5">3.5 - Good</option>
                                <option value="3">3.0 - Good</option>
                                <option value="2.5">2.5 - Average</option>
                                <option value="2">2.0 - Average</option>
                                <option value="1.5">1.5 - Below Average</option>
                                <option value="1">1.0 - Poor</option>
                                <option value="0.5">0.5 - Poor</option>
                                <option value="0">0 - No Rating</option>
                            </select>
                        </div>

                        {{-- Status --}}
                        <div class="col-md-6">
                            <label for="status" class="form-label">
                                Status <span class="required">*</span>
                            </label>

                            <select name="status" id="status"
                                class="form-control" data-cselect required>
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                        {{-- Short Description --}}
                        <div class="col-md-12">
                            <label for="short_desc" class="form-label">
                                Short Description <span class="required">*</span>
                                <small>(Max 500 Characters)</small>
                            </label>

                            <div class="textarea-wrapper">
                                <textarea
                                    name="short_desc"
                                    id="short_desc"
                                    placeholder="Write testimonial description..."
                                    rows="4"
                                    maxlength="500"
                                    class="form-control"
                                    oninput="updateCharCount(this)"
                                    required
                                ></textarea>

                                <div class="char-counter">
                                    <span id="charCount">0</span>/500
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">

                    <button type="button" class="btnx btnx-ghost"
                        data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit" class="btnx" id="saveProperty">
                        <i class="bi bi-plus-lg"></i>
                        <span>Add Testimonial</span>
                    </button>

                </div>
            </form>
        </div>
    </div>
</div>
