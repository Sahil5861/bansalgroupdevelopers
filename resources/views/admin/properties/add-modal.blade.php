{{-- Add Property Modal --}}
<div class="modal fade property-modal" id="propertyModal" tabindex="-1" aria-labelledby="propertyModalLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-xl">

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
                                Add a new property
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
                                Property title <span class="required">*</span>
                            </label>

                            <input type="text" name="title" class="form-control" id="propertyName"
                                placeholder="e.g. Industrial factory in Bawana" required>

                        </div>


                        {{-- Category --}}
                        <div class="col-md-4">

                            <label class="form-label">
                                Category <span class="required">*</span>
                            </label>

                            <select name="category_id" id="category_id" class="form-select" data-cselect required>

                                <option value="">Select category</option>

                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">
                                        {{ $category->name }}
                                    </option>
                                @endforeach

                            </select>

                        </div>


                        {{-- Property Type --}}
                        <div class="col-md-4">

                            <label class="form-label">
                                Property type <span class="required">*</span>
                            </label>

                            <select name="property_type_id" id="property_type_id" class="form-select" data-cselect
                                required disabled>

                                <option value="">Select category first</option>

                            </select>

                        </div>


                        {{-- Listing Type --}}
                        <div class="col-md-4">

                            <label class="form-label">
                                Listing type <span class="required">*</span>
                            </label>

                            <select name="listing_type" class="form-select" data-cselect required>

                                <option value="sale">For sale</option>
                                <option value="rent">For rent</option>
                                <option value="purchase">For Purchase</option>

                            </select>

                        </div>


                        {{-- Ownership --}}
                        <div class="col-md-3">

                            <label class="form-label">Ownership</label>

                            <select name="ownership_type" class="form-select" data-cselect>

                                <option value="">Select ownership</option>
                                <option value="freehold">Freehold</option>
                                <option value="leasehold">Leasehold</option>

                            </select>

                        </div>


                        {{-- Area --}}
                        <div class="col-md-4">

                            <label class="form-label">Property area</label>

                            <div class="input-group">

                                <input type="number" name="area_size" class="form-control" min="0"
                                    step="0.01" placeholder="Enter area">

                                <select name="area_unit" class="form-select area-unit">

                                    <option value="sq_ft">Sq. Ft.</option>
                                    <option value="sq_yd">Sq. Yd.</option>
                                    <option value="sq_m">Sq. M.</option>
                                    <option value="acre">Acre</option>
                                    <option value="hectare">Hectare</option>

                                </select>

                            </div>

                        </div>


                        {{-- Price --}}
                        <div class="col-md-5">

                            <label class="form-label">Price (INR)</label>

                            <input type="number" name="price" class="form-control" min="0" step="0.01"
                                placeholder="Enter property price">

                        </div>


                        {{-- Possession --}}
                        <div class="col-md-6">

                            <label class="form-label">Possession status</label>

                            <select name="possession_status" class="form-select" data-cselect>

                                <option value="">Select possession</option>
                                <option value="ready_to_move">Ready to move</option>
                                <option value="under_construction">Under construction</option>

                            </select>

                        </div>


                        {{-- Availability --}}
                        <div class="col-md-6">

                            <label class="form-label">
                                Availability <span class="required">*</span>
                            </label>

                            <select name="availability_status" class="form-select" required data-cselect>

                                <option value="available">Available</option>
                                <option value="reserved">Reserved</option>
                                <option value="sold">Sold</option>
                                <option value="rented">Rented</option>

                            </select>

                        </div>


                        <div class="col-md-6">

                            <label class="form-label">Location</label>

                           <select name="property_location" id="propperty_location_id" data-cselect data-search class="form-control">
                            <option value="">Select Location</option>
                            @foreach ($locations as $location)    
                            <option value="{{ $location->id }}">{{ $location->name }}</option>
                            @endforeach
                           </select>

                        </div>


                        <div class="col-md-6">

                            <label class="form-label">Address</label>

                            <input type="text" name="location" class="form-control" id="propertyLocation"
                                placeholder="e.g. Industrial factory in Bawana" required>

                        </div>


                        {{-- Description --}}
                        <div class="col-12">

                            <label class="form-label">Description</label>

                            <textarea name="description" class="form-control" rows="4" id="propertyDesc"
                                placeholder="Add property details..."></textarea>

                        </div>

                        {{-- Property Features --}}
                        <div class="col-12">
                            <div class="image-section">

                                <div class="image-section-heading">
                                    <div>
                                        <h6>
                                            <i class="bi bi-stars"></i> Property Features
                                        </h6>
                                        <p>Select the facilities and features available in this property.</p>
                                    </div>
                                </div>

                                <div class="row g-3 mt-1" id="propertyFeatures">

                                    @forelse($features as $feature)
                                        <div class="col-md-4 col-sm-6">
                                            {{-- <label class="feature-checkbox-card">

                                                <input type="checkbox" name="features[]" value="{{ $feature->id }}"
                                                    class="form-check-input property-feature-checkbox">

                                                <span class="feature-checkbox-content">

                                                    @if ($feature->icon)
                                                        <i class="{{ $feature->icon }}"></i>
                                                    @else
                                                        <i class="bi bi-check-circle"></i>
                                                    @endif

                                                    

                                                </span>

                                            </label> --}}

                                            <label class="property-check">

                                                <input type="checkbox" name="features[]" value="{{ $feature->id }}" class="property-feature-checkbox">
            
                                                <span class="check-box">
                                                    <i class="bi bi-check"></i>
                                                </span>
            
                                                <span>{{ $feature->name }}</span>
            
                                            </label>
                                        </div>
                                    @empty
                                        <div class="col-12">
                                            <p class="text-muted mb-0">
                                                No active features available.
                                            </p>
                                        </div>
                                    @endforelse

                                </div>

                            </div>
                        </div>



                        {{-- ================================= --}}
                        {{-- PROPERTY IMAGES --}}
                        {{-- ================================= --}}

                        <div class="col-12">

                            <div class="image-section">

                                <div class="image-section-heading">
                                    <div>
                                        <h6><i class="bi bi-images"></i> Property Images</h6>
                                        <p>Upload a featured image and additional gallery images.</p>
                                    </div>
                                </div>

                                {{-- Featured Image --}}
                                <div class="mb-4">

                                    <label class="form-label">
                                        Featured Image <span class="required">*</span>
                                    </label>

                                    <div class="featured-upload-box">

                                        <input type="file" name="feature_image" id="feature_image"
                                            accept="image/jpeg,image/png,image/webp,image/avif" hidden>

                                        <label for="feature_image" class="featured-upload-trigger">

                                            <div id="featuredImagePlaceholder">
                                                <i class="bi bi-cloud-arrow-up"></i>
                                                <strong>Choose featured image</strong>
                                                <span>JPG, PNG or WEBP (Max 2 MB)</span>
                                            </div>

                                        </label>

                                        <div id="featuredImagePreview" class="featured-preview d-none">

                                            <img src="" alt="Featured image preview">

                                            <button type="button" class="remove-featured-image"
                                                id="removeFeaturedImage">
                                                <i class="bi bi-x-lg"></i>
                                            </button>

                                        </div>

                                    </div>

                                </div>

                                {{-- Additional Images --}}
                                <div>

                                    <label class="form-label">
                                        Additional Images
                                    </label>

                                    <input type="file" name="additional_images[]" id="additional_images"
                                        accept="image/jpeg,image/png,image/webp" multiple hidden>

                                    <label for="additional_images" class="gallery-upload-trigger">
                                        <i class="bi bi-plus-circle"></i>
                                        <span>Add gallery images</span>
                                        <small>You can select multiple images (Max 2 MB each)</small>
                                    </label>

                                    {{-- Existing images during edit --}}
                                    <div id="existingImages" class="image-preview-grid mt-3"></div>

                                    {{-- Newly selected images --}}
                                    <div id="newImagesPreview" class="image-preview-grid mt-3"></div>

                                    <div class="image-upload-info">
                                        <i class="bi bi-info-circle"></i>
                                        You can add or remove images individually.
                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- Options --}}
                        <div class="col-12">

                            <div class="property-options">

                                <label class="property-check">

                                    <input type="checkbox" name="negotiable" value="1">

                                    <span class="check-box">
                                        <i class="bi bi-check"></i>
                                    </span>

                                    Price negotiable

                                </label>


                                <label class="property-check">

                                    <input type="checkbox" name="featured" value="1">

                                    <span class="check-box">
                                        <i class="bi bi-check"></i>
                                    </span>

                                    Featured property

                                </label>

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
                        <span>Add property</span>

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>
