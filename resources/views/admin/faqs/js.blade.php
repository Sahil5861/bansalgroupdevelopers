<script>
    window.propertyConfig = {
        dataUrl: @json(route('admin.faqs.index')),
        storeUrl: @json(route('admin.faqs.store')),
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
                    data: 'question',
                    name: 'question',
                    orderable: true,
                    searchable: true
                },

                {
                    data: 'answer',
                    name: 'answer',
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
                processing: 'Loading faqs...',
                emptyTable: 'No faqs found.',
                zeroRecords: 'No matching faqs found.'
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
                <span>Add faq</span>
            `);

            propertyModal.show();

        });



        function fillData(data) {

            editingFaqId = data.id;

            $('[name=id]').val(data.id);

            let status = Number(data.status) === 1 ? 1 : 0;

            // Basic details
            $('#question').val(data.question || '');
            $('#answer').val(data.answer || '');


            // Status
            $('#status').val(status).trigger('change').trigger('cs:refresh');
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

                url: '{{ route('admin.faqs.edit', ':id') }}'.replace(':id', id),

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
                        <span>Update faq</span>
                    `);

                    propertyModal.show();

                },

                error: function(xhr) {

                    console.error(xhr.responseText);

                    showToast('Unable to load faq details.', true);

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
                        url: "{{ route('admin.faqs.delete') }}",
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


        window.updateCharCount = function(textarea) {
            const maxLength = 45;
            const currentLength = textarea.value.length;

            const counter = document.getElementById('charCount');
            const counterWrapper = counter.parentElement;

            counter.textContent = currentLength;

            if (currentLength >= maxLength) {
                counterWrapper.classList.add('limit-reached');
            } else {
                counterWrapper.classList.remove('limit-reached');
            }
        }


        // ==========================================
        // AJAX FORM SUBMIT
        // ==========================================


        $('#faqForm').on('submit', function(e) {

            e.preventDefault();

            const form = this;
            const button = $('#saveProperty');
            const isEditing = !!editingFaqId;

            clearErrors();

            button.prop('disabled', true);

            button.html(`
                <span class="spinner-border spinner-border-sm"></span>
                Saving...
            `);

            // Create FormData
            const formData = new FormData(form);

            $.ajax({

                url: config.storeUrl,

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
                        <span>Update faq</span>
                    ` : `
                        <i class="bi bi-plus-lg"></i>
                        <span>Add faq</span>
                    `);

                }

            });

        });






        // ==========================================
        // HELPERS
        // ==========================================

        let pendingPropertyTypeId = null;

        function resetForm() {

            editingFaqId = null;
            pendingPropertyTypeId = null;


            $('#faqForm')[0].reset();
            $('#locationId').val('');

            clearErrors();
        }


        function clearErrors() {

            $('#formErrors')
                .addClass('d-none')
                .empty();

            $('#faqForm .is-invalid').removeClass('is-invalid');

            $('#faqForm .invalid-feedback').remove();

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

    });
</script>
