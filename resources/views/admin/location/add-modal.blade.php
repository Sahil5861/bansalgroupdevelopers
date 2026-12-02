{{-- Add Property Modal --}}
<div class="modal fade property-modal" id="propertyModal" tabindex="-1" aria-labelledby="propertyModalLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-lg">

        <div class="modal-content">

            <form id="locationForm" enctype="multipart/form-data">

                @csrf

                <div class="modal-header">

                    <div class="modal-title-wrap">

                        <div class="modal-icon">
                            <i class="bi bi-house-add"></i>
                        </div>

                        <div>
                            <h5 class="modal-title" id="propertyModalLabel">
                                Add Location
                            </h5>

                            <p>Fill in the location details. You can edit them later.</p>
                        </div>

                    </div>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

                </div>


                <div class="modal-body overflow-body">

                    <div id="formErrors" class="alert alert-danger d-none"></div>

                    <div class="row g-3">

                        <input type="hidden" name="id" id="locationId">

                        {{-- Property Title --}}
                        <div class="col-md-4">

                            <label class="form-label">
                                Location title <span class="required">*</span>
                            </label>

                            <input type="text" name="title" class="form-control" id="locationTitle"
                                placeholder="e.g. Industrial Properties" required>

                        </div>


                        <div class="col-md-4">

                            <label class="form-label" for="locationSlug">
                                Slug <span class="required">*</span>
                            </label>

                            <input type="text" name="slug" class="form-control" id="locationSlug"
                                placeholder="e.g. dsiidc-bawana" required>

                            <small class="text-muted">
                                URL-friendly version of the location title.
                            </small>

                        </div>

                        {{-- Property Title --}}
                        <div class="col-md-4">

                            <label class="form-label">
                                Location Category <span class="required">*</span>
                            </label>

                            <select name="category_id" id="category_id" data-cselect="" class="form-control">
                                <option value="">Select Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>

                        </div>

                        <div class="col-md-6">
                            <label class="form-label">
                                Listing For <span class="required">*</span>
                            </label>

                            <select name="listing_for[]" id="listing_for" data-cselect="" class="form-control" multiple
                                required>

                                <option value="sale">Sale</option>
                                <option value="purchase">Purchase</option>
                                <option value="rent">Rent</option>

                            </select>
                        </div>


                        <div class="col-md-6">
                            <label for="status" class="form-label">Status*</label>
                            <select name="status" id="status" class="form-control" data-cselect>
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>




                        <div class="col-md-12">
                            <label for="locationImage" class="form-label">
                                Location Image <span class="required">*</span>
                            </label>

                            <input type="file" id="locationImage" name="locationImage" class="form-control"
                                accept="image/*">

                            <div class="preview-section mt-3" id="imagePreview"></div>
                        </div>

                        <div class="col-md-12">
                            <label for="short_desc">Short Desc*</label>
                            <textarea name="short_desc" id="loction_short_desc" cols="30" rows="2" class="form-control" placeholder="Short Description"></textarea>
                        </div>

                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <h6 class="mb-1">Location Features</h6>
                                    <small class="text-muted">
                                        Add features and their values for this location.
                                    </small>
                                </div>

                                <button type="button" class="btnx btnx-ghost" id="addFeature">
                                    <i class="bi bi-plus-lg"></i> Add Feature
                                </button>
                            </div>

                            <div id="featureRows">

                                <div class="row g-2 align-items-center feature-row mb-2">

                                    <div class="col-md-5">
                                        <select name="features[0][feature_id]" class="form-control" required data-cselect="">
                                            <option value="">Select Feature</option>
                                            @foreach ($features as $feature)
                                                <option data-icon="{{ $feature->icon }}" value="{{ $feature->id }}">
                                                    {{ $feature->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <input type="text" name="features[0][value]" class="form-control"
                                            placeholder="Enter feature value" required>
                                    </div>

                                    <div class="col-md-1">
                                        <button type="button" class="btn btn-outline-danger remove-feature">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>

                                </div>

                            </div>
                        </div>


                        {{-- Description --}}
                        <div class="col-12">

                            {{-- <label class="form-label">Description</label>

                            <textarea name="description" class="form-control" rows="4" id="propertyDesc"
                                placeholder="Add location details..."></textarea> --}}

                            @include('admin.components.rich-editor', [
                                'name' => 'description',
                                'id' => 'propertyDesc',
                                'directory' => 'location',
                                'height' => 500,
                                'placeholder' => 'Add location details...',
                            ])

                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Meta Content</label>

                            <textarea name="meta_content" class="form-control" rows="10" id="propertyMeta"
                                placeholder="Add Meta content..."></textarea>
                        </div>



                    </div>

                </div>


                <div class="modal-footer">

                    <button type="button" class="btnx btnx-ghost" data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit" class="btnx" id="saveProperty">

                        <i class="bi bi-plus-lg"></i>
                        <span>Add location</span>

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>
