<script>
    window.propertyConfig = {
        dataUrl: @json(route('admin.location.index')),
        storeUrl: @json(route('admin.location.store')),
        csrf: @json(csrf_token())
    };


    $(function() {

        const config = window.propertyConfig;

        const modalElement = document.getElementById('propertyModal');
        const propertyModal = bootstrap.Modal.getOrCreateInstance(modalElement);

        let activeStatus = '';

        // ==========================================
        // DATATABLE SERVER SIDE
        // ==========================================

        const table = $('#locationTable').DataTable({

            processing: true,
            serverSide: true,

            ajax: {
                url: config.dataUrl,
                type: 'GET',

                data: function(d) {

                    d.category_id = $('#filterCategory').val();
                    d.listing_type = $('#filterListing').val();
                    d.availability_status = $('#filterAvailability').val();

                    d.tab_status = activeStatus;

                },

                error: function(xhr) {

                    console.error('DataTable AJAX Error:', xhr.status);
                    console.error(xhr.responseText);

                }
            },

            pageLength: 10,

            lengthMenu: [10, 25, 50, 100],

            order: [
                [0, 'desc']
            ],

            columns: [

                {
                    data: 'name',
                    name: 'name',
                    orderable: true,
                    searchable: true
                },

                {
                    data: 'category',
                    name: 'category',
                    orderable: true,
                    searchable: true
                },

                {
                    data: 'status',
                    name: 'status',
                    defaultContent: '-'
                },

                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                }

            ],

            language: {
                processing: 'Loading locations...',
                emptyTable: 'No locations found.',
                zeroRecords: 'No matching locations found.'
            }

        });




        // ==========================================
        // SEARCH
        // ==========================================

        $('#propertySearch').on('input', function() {

            table.search(this.value).draw();

        });


        // ==========================================
        // FILTERS
        // ==========================================

        $('#filterCategory, #filterListing, #filterAvailability').on('change', function() {

            table.ajax.reload();

        });


        // ==========================================
        // STATUS TABS
        // ==========================================

        $('#propertyTabs').on('click', '.tab-x', function() {

            $('#propertyTabs .tab-x').removeClass('active');

            $(this).addClass('active');

            activeStatus = $(this).data('status') || '';

            table.ajax.reload();

        });


        // ==========================================
        // CLEAR FILTERS
        // ==========================================

        $('#clearPropertyFilters').on('click', function() {

            $('#propertySearch').val('');

            $('#filterCategory').val('');
            $('#filterListing').val('');
            $('#filterAvailability').val('');

            activeStatus = '';

            $('#propertyTabs .tab-x').removeClass('active');
            $('#propertyTabs .tab-x:first').addClass('active');

            table.search('').draw();

        });


        // ==========================================
        // ADD PROPERTY MODAL
        // ==========================================

        $('#addProperty').on('click', function() {

            resetForm();

            $('#propertyModalLabel').text('Add Location');

            $('#saveProperty').html(`
                <i class="bi bi-plus-lg"></i>
                <span>Add location</span>
            `);
            let featurediv = document.getElementById('featureRows');
           

            const row = document.createElement('div');
            const options = featurediv.querySelector('select').innerHTML;

            row.className = 'row g-2 align-items-center feature-row mb-2';

            featurediv.innerHTML = '';
            row.innerHTML = `
            <div class="col-md-5">
                <select name="features[0][feature_id]"
                        data-cselect=""
                        class="form-control"
                        required>

                    ${options}

                </select>
                </div>

                <div class="col-md-6">
                    <input type="text"
                        name="features[0][value]"
                        class="form-control"
                        placeholder="Enter feature value"
                        required>
                </div>

                <div class="col-md-1">
                    <button type="button"
                            class="btn btn-outline-danger remove-feature">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            `;

            let select = row.querySelector('select');
            $(select).cselect();

            featurediv.appendChild(row);



            propertyModal.show();

        });



        function fillData(data) {

            editingPropertyId = data.id;

            $('[name=id]').val(data.id);

            let status = Number(data.status) === 1 ? 1 : 0;

            // Basic details
            $('#locationTitle').val(data.name || '');
            $('#locationSlug').val(data.slug || '');
            $('#propertyMeta').val(data.meta_content || '');
            $('#propertyMeta').val(data.meta_content || '');
            $('#loction_short_desc').val(data.short_desc || '');

            // Category
            $('#category_id')
                .val(data.category_id || '')
                .trigger('cs:refresh');

            // Listing For
            let listingFor = Array.isArray(data.listing_for) ?
                data.listing_for :
                [];

            $('#listing_for')
                .val(listingFor)
                .trigger('change')
                .trigger('cs:refresh');

            // Description
            $('#propertyDesc').customEditor(
                'setContent',
                data.description || '',
                true
            );

            // Status
            $('#status')
                .val(status)
                .trigger('change')
                .trigger('cs:refresh');

            // Reset file input
            $('#locationImage').val('');

            // Existing image preview
            if (data.location_image) {
                $('#imagePreview').html(`
                    <div class="position-relative d-inline-block">
                        <img src="${data.location_image}"
                            class="img-thumbnail"
                            style="width: 180px; height: 120px; object-fit: cover;">

                        <small class="d-block text-muted mt-1">
                            Current Image
                        </small>
                    </div>
                `);
            } else {
                $('#imagePreview').html('');
            }

            // =================================
            // Location Features
            // =================================

            const featureRows = document.getElementById('featureRows');

            // Get existing dropdown options before clearing rows
            const optionsHTML = featureRows.querySelector('select').innerHTML;

            // Clear existing feature rows
            featureRows.innerHTML = '';

            let features = Array.isArray(data.features) ?
                data.features :
                [];

            featureIndex = 0;

            // If no features exist, create one empty row
            if (features.length === 0) {
                features = [{
                    id: '',
                    value: ''
                }];
            }

            features.forEach(function(feature, index) {

                const row = document.createElement('div');

                row.className = 'row g-2 align-items-center feature-row mb-2';

                row.innerHTML = `
                <div class="col-md-5">
                    <select name="features[${index}][feature_id]"
                            data-cselect=""
                            class="form-control"
                            required>

                        ${optionsHTML}

                    </select>
                    </div>

                    <div class="col-md-6">
                        <input type="text"
                            name="features[${index}][value]"
                            class="form-control"
                            placeholder="Enter feature value"
                            required>
                    </div>

                    <div class="col-md-1">
                        <button type="button"
                                class="btn btn-outline-danger remove-feature">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                `;

                featureRows.appendChild(row);

                // Set selected feature
                const select = row.querySelector('select');

                select.value = feature.id || '';

                // Set feature value
                row.querySelector('input').value = feature.value || '';

                // Refresh custom select
                $(select).cselect();

                featureIndex++;
            });

        }



        // Preview selected image
        $('#locationImage').on('change', function() {

            let file = this.files[0];

            if (file) {
                let reader = new FileReader();

                reader.onload = function(e) {
                    $('#imagePreview').html(`
                        <div class="position-relative d-inline-block">
                            <img src="${e.target.result}"
                                class="img-thumbnail"
                                style="width: 180px; height: 120px; object-fit: cover;">

                            <small class="d-block text-muted mt-1">New Image Preview</small>
                        </div>
                    `);
                };

                reader.readAsDataURL(file);
            }
        });

        $('#locationTitle').on('input', function() {

            let slug = $(this).val()
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');

            $('#locationSlug').val(slug);

        });

        window.openEditModal = function(id) {

            resetForm();

            $('#locationId').val(id);

            $.ajax({

                url: '{{ route('admin.location.edit', ':id') }}'.replace(':id', id),

                type: 'GET',

                headers: {
                    'Accept': 'application/json'
                },

                success: function(response) {

                    console.log(response);


                    if (!response.status || !response.data) {
                        showToast('Location details not found.', true);
                        return;
                    }

                    fillData(response.data);

                    $('#propertyModalLabel').text('Edit Location');

                    $('#saveProperty').html(`
                        <i class="bi bi-check-lg"></i>
                        <span>Update location</span>
                    `);

                    propertyModal.show();

                },

                error: function(xhr) {

                    console.error(xhr.responseText);

                    showToast('Unable to load location details.', true);

                }

            });

        };

        window.deleteItem = function(id) {

            UI.Popup.confirm({
                title: 'Delete?',
                message: 'Do you want to delete this Location',
                tone: 'danger',
                onConfirm: () => {
                    $.ajax({
                        url: "{{ route('admin.location.delete') }}",
                        type: 'DELETE',
                        data: {
                            id: id
                        },
                        success: function(response) {
                            UI.toast('Changes saved');
                            table.ajax.reload(null, false);
                        },
                        error: function() {
                            UI.toast('Something went wrong !', {
                                type: 'error'
                            })
                        }
                    })
                }
            });
        }


        // ==========================================
        // FEATURED IMAGE PREVIEW
        // ==========================================

        let featuredImageRemoved = false;

        $('#feature_image').on('change', function() {

            const file = this.files[0];

            if (!file) return;

            if (file.size > 2 * 1024 * 1024) {
                showToast('Featured image must be less than 2 MB.', true);
                this.value = '';
                return;
            }

            if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                showToast('Only JPG, PNG and WEBP images are allowed.', true);
                this.value = '';
                return;
            }

            const reader = new FileReader();

            reader.onload = function(e) {

                $('#featuredImagePreview img').attr('src', e.target.result);

                $('#featuredImagePreview').removeClass('d-none');

                $('#featuredImagePlaceholder').addClass('d-none');

            };

            reader.readAsDataURL(file);

            featuredImageRemoved = false;

        });


        // Remove featured image preview

        $('#removeFeaturedImage').on('click', function() {

            $('#feature_image').val('');

            $('#featuredImagePreview').addClass('d-none');

            $('#featuredImagePreview img').attr('src', '');

            $('#featuredImagePlaceholder').removeClass('d-none');

            featuredImageRemoved = true;

        });


        // ==========================================
        // ADDITIONAL IMAGES PREVIEW
        // ==========================================

        let selectedAdditionalImages = [];
        let removedAdditionalImages = [];

        $('#additional_images').on('change', function() {

            const files = Array.from(this.files);

            files.forEach(function(file) {

                if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                    showToast(file.name + ': Invalid image format.', true);
                    return;
                }

                if (file.size > 2 * 1024 * 1024) {
                    showToast(file.name + ': Image must be less than 2 MB.', true);
                    return;
                }

                selectedAdditionalImages.push(file);

            });

            renderNewImages();

            // Clear input so same image can be selected again if needed
            $(this).val('');

        });


        function renderNewImages() {

            const container = $('#newImagesPreview');

            container.empty();

            selectedAdditionalImages.forEach(function(file, index) {

                const reader = new FileReader();

                reader.onload = function(e) {

                    const item = $(`
                        <div class="image-preview-item">
                            <img src="${e.target.result}" alt="Preview">

                            <button type="button" class="remove-image">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
                    `);

                    item.find('.remove-image').on('click', function() {

                        selectedAdditionalImages.splice(index, 1);

                        renderNewImages();

                    });

                    container.append(item);

                };

                reader.readAsDataURL(file);

            });

        }

        function renderExistingImages(images) {

            const container = $('#existingImages');

            container.empty();

            images.forEach(function(image) {

                const item = $(`
                <div class="image-preview-item" data-id="${image.id}">
                    <img src="${image.url}" alt="Location image">

                    <button type="button" class="remove-image remove-existing-image">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            `);

                container.append(item);

            });

        }


        // ==========================================
        // AJAX FORM SUBMIT
        // ==========================================


        $('#locationForm').on('submit', function(e) {

            e.preventDefault();

            const form = this;
            const button = $('#saveProperty');
            const isEditing = !!editingPropertyId;

            clearErrors();

            button.prop('disabled', true);

            button.html(`
                <span class="spinner-border spinner-border-sm"></span>
                Saving...
            `);

            // Create FormData
            const formData = new FormData(form);

            $.ajax({

                url: '{{ route('admin.location.store') }}',

                method: 'POST',

                data: formData,

                processData: false,
                contentType: false,

                headers: {
                    'X-CSRF-TOKEN': config.csrf,
                    'Accept': 'application/json'
                },

                success: function(response) {

                    propertyModal.hide();

                    table.ajax.reload(null, false);

                    showToast(
                        response.message || 'Location saved successfully.'
                    );

                    resetForm();

                },

                error: function(xhr) {

                    console.log(xhr.responseJSON);

                    if (xhr.status === 422) {

                        showErrors(xhr.responseJSON.errors || {});

                    } else {

                        showToast(
                            xhr.responseJSON?.message || 'Something went wrong.',
                            true
                        );

                    }

                },

                complete: function() {

                    button.prop('disabled', false);

                    button.html(isEditing ? `
                        <i class="bi bi-check-lg"></i>
                        <span>Update location</span>
                    ` : `
                        <i class="bi bi-plus-lg"></i>
                        <span>Add location</span>
                    `);

                }

            });

        });

        // ==========================================
        // HELPERS
        // ==========================================

        let pendingPropertyTypeId = null;

        function resetForm() {

            editingPropertyId = null;
            pendingPropertyTypeId = null;


            $('#locationForm')[0].reset();
            $('#locationId').val('');

            clearErrors();
        }


        function clearErrors() {

            $('#formErrors')
                .addClass('d-none')
                .empty();

            $('#locationForm .is-invalid').removeClass('is-invalid');

            $('#locationForm .invalid-feedback').remove();

        }


        function showErrors(errors) {

            const errorBox = $('#formErrors');

            errorBox.empty();

            Object.values(errors).forEach(function(messages) {

                messages.forEach(function(message) {

                    errorBox.append(
                        $('<div>').text(message)
                    );

                });

            });

            errorBox.removeClass('d-none');

            Object.keys(errors).forEach(function(field) {

                const input = $(`[name="${field}"]`);

                input.addClass('is-invalid');

                input.after(
                    $('<div>', {
                        class: 'invalid-feedback',
                        text: errors[field][0]
                    })
                );

            });

        }


        function showToast(message, error = false) {

            const toast = $('#commonToast');

            $('#toastMessage').text(message);

            toast.toggleClass('error', error);

            toast.addClass('show');

            setTimeout(function() {
                toast.removeClass('show');
            }, 3500);

        }


        let featureIndex = 1;

        document.getElementById('addFeature').addEventListener('click', function() {

            const featureRows = document.getElementById('featureRows');

            const row = document.createElement('div');

            row.className = 'row g-2 align-items-center feature-row mb-2';

            row.innerHTML = `
                <div class="col-md-5">
                    <select name="features[${featureIndex}][feature_id]" data-cselect=""
                            class="form-control" required>
                        <option value="">Select Feature</option>

                        @foreach ($features as $feature)
                            <option data-icon="{{ $feature->icon }}" value="{{ $feature->id }}">
                                {{ $feature->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <input type="text"
                        name="features[${featureIndex}][value]"
                        class="form-control"
                        placeholder="Enter feature value"
                        required>
                </div>

                <div class="col-md-1">
                    <button type="button"
                            class="btn btn-outline-danger remove-feature">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            `;

            featureRows.appendChild(row);

            // $(row).find('[data-cselect]').trigger('cs:refresh');
            $(row).find('select[data-cselect]').cselect();
            featureIndex++;
        });

        document.getElementById('featureRows').addEventListener('click', function(e) {

            const button = e.target.closest('.remove-feature');

            if (button) {
                button.closest('.feature-row').remove();
            }

        });

    });
</script>
