{{-- Add Property Modal --}}
<div class="modal fade property-modal" id="propertyModal" tabindex="-1" aria-labelledby="propertyModalLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <form id="propertyForm" enctype="multipart/form-data">

                @csrf

                <div class="modal-header">

                    <div class="modal-title-wrap">

                        <div class="modal-icon">
                            <i class="bi bi-house-add"></i>
                        </div>

                        <div>
                            <h5 class="modal-title" id="propertyModalLabel">
                                Add Category
                            </h5>

                            <p>Fill in the property details. You can edit them later.</p>
                        </div>

                    </div>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

                </div>


                <div class="modal-body">

                    <div id="formErrors" class="alert alert-danger d-none"></div>

                    <div class="row g-3">

                        <input type="hidden" name="id" id="properyId">

                        {{-- Property Title --}}
                        <div class="col-12">

                            <label class="form-label">
                                Category title <span class="required">*</span>
                            </label>

                            <input type="text" name="title" class="form-control" id="categoryTitle"
                                placeholder="e.g. Industrial Properties" required>

                        </div>

                        {{-- Description --}}
                        <div class="col-12">

                            <label class="form-label">Description</label>

                            <textarea name="description" class="form-control" rows="4" id="propertyDesc"
                                placeholder="Add category details..."></textarea>

                        </div>


                        <div class="col-md-12">
                            <label for="status" class="form-label">Status*</label>
                            <select name="status" id="status" class="form-control" data-cselect>
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                    </div>

                </div>


                <div class="modal-footer">

                    <button type="button" class="btnx btnx-ghost" data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit" class="btnx" id="saveProperty">

                        <i class="bi bi-plus-lg"></i>
                        <span>Add category</span>

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>
