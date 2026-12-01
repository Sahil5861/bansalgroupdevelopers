{{-- Add Property Modal --}}
<div class="modal fade property-modal" id="propertyModal" tabindex="-1" aria-labelledby="propertyModalLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-lg">

        <div class="modal-content">

            <form id="faqForm" enctype="multipart/form-data">

                @csrf

                <div class="modal-header">

                    <div class="modal-title-wrap">

                        <div class="modal-icon">
                            <i class="bi bi-house-add"></i>
                        </div>

                        <div>
                            <h5 class="modal-title" id="propertyModalLabel">
                                Add FAQs
                            </h5>

                            <p>Fill in the faq details. You can edit them later.</p>
                        </div>

                    </div>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

                </div>


                <div class="modal-body overflow-body">

                    <div id="formErrors" class="alert alert-danger d-none"></div>

                    <div class="row g-3">

                        <input type="hidden" name="id" id="faqId">

                        {{-- Property Title --}}
                        <div class="col-md-6">

                            <label class="form-label">
                                Question <span class="required">*</span>
                            </label>

                            <input type="text" name="question" class="form-control" id="question"
                                placeholder="e.g. Industrial Properties" required>

                        </div>

                        <div class="col-md-6">
                            <label for="status" class="form-label">Status*</label>
                            <select name="status" id="status" class="form-control" data-cselect>
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label for="answer" class="form-label">
                                Answer <span class="required">*</span>
                                <small>(Max 45 Characters)</small>
                            </label>
                        
                            <div class="textarea-wrapper">
                                <textarea
                                    name="answer"
                                    placeholder="FAQ Answer"
                                    id="answer"
                                    cols="30"
                                    rows="3"
                                    maxlength="45"
                                    class="form-control"
                                    oninput="updateCharCount(this)"
                                ></textarea>
                        
                                <div class="char-counter">
                                    <span id="charCount">0</span>/45
                                </div>
                            </div>
                        </div>

                        

                    </div>

                </div>


                <div class="modal-footer">

                    <button type="button" class="btnx btnx-ghost" data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit" class="btnx" id="saveProperty">

                        <i class="bi bi-plus-lg"></i>
                        <span>Add faq</span>

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>
