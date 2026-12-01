{{-- Add Site Page Modal --}}
<div class="modal fade property-modal" id="propertyModal" tabindex="-1" aria-labelledby="propertyModalLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-lg">

        <div class="modal-content">

            <form id="sitePageForm" enctype="multipart/form-data">

                @csrf

                <div class="modal-header">

                    <div class="modal-title-wrap">

                        <div class="modal-icon">
                            <i class="bi bi-file-earmark-plus"></i>
                        </div>

                        <div>
                            <h5 class="modal-title" id="propertyModalLabel">
                                Add Site Page
                            </h5>

                            <p>Fill in the page details. You can edit them later.</p>
                        </div>

                    </div>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

                </div>


                <div class="modal-body overflow-body">

                    <div id="formErrors" class="alert alert-danger d-none"></div>

                    <div class="row g-3">

                        <input type="hidden" name="id" id="sitePageId">

                        {{-- Page Title --}}
                        <div class="col-md-6">

                            <label class="form-label">
                                Page Title <span class="required">*</span>
                            </label>

                            <input type="text" name="title" class="form-control" id="pageTitle"
                                placeholder="e.g. About Us" required>

                        </div>

                        {{-- Slug --}}
                        <div class="col-md-6">

                            <label class="form-label">
                                Slug <small>(Leave blank for auto generate)</small>
                            </label>

                            <input type="text" name="slug" class="form-control" id="pageSlug" placeholder="e.g. about-us">

                        </div>

                        {{-- Status --}}
                        <div class="col-md-6">

                            <label for="pageStatus" class="form-label">Status*</label>

                            <select name="status" id="pageStatus" class="form-control" data-cselect>
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>

                        </div>

                        {{-- Short Description --}}
                        <div class="col-md-12">

                            <label class="form-label">
                                Short Description
                            </label>

                            <textarea name="short_desc" class="form-control" rows="3"
                                id="shortDesc" placeholder="Add a short page description..."></textarea>

                        </div>

                        {{-- Page Content --}}
                        <div class="col-12">

                            <label class="form-label">Page Content</label>

                            @include('admin.components.rich-editor', [
                                'name' => 'page_content',
                                'id' => 'pageContent',
                                'directory' => 'site-pages',
                                'height' => 500,
                                'placeholder' => 'Add page content...',
                            ])

                        </div>

                        {{-- Meta Content --}}
                        <div class="col-12">

                            <label class="form-label">Meta Content</label>

                            <textarea name="meta_content" class="form-control" rows="10"
                                id="metaContent" placeholder="Add SEO meta tags/content..."></textarea>

                        </div>

                    </div>

                </div>


                <div class="modal-footer">

                    <button type="button" class="btnx btnx-ghost" data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit" class="btnx" id="saveProperty">

                        <i class="bi bi-plus-lg"></i>
                        <span>Add Page</span>

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>