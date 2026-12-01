<script>
    window.propertyConfig = {
        dataUrl: @json(route('admin.categories.index')),
        storeUrl: @json(route('admin.categories.store')),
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

        const table = $('#categoriesTable').DataTable({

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
                    data: 'actions',
                    name: 'actions',
                    orderable: false,
                    searchable: false
                }

            ],

            language: {
                processing: 'Loading categories...',
                emptyTable: 'No categories found.',
                zeroRecords: 'No matching categories found.'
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

            $('#propertyModalLabel').text('Add Category');

            $('#saveProperty').html(`
                <i class="bi bi-plus-lg"></i>
                <span>Add category</span>
            `);

            propertyModal.show();

        });


        function fillData(data) {

            console.log(data.name);
            
            editingPropertyId = data.id;

            $('[name=id]').val(data.id);

            let status = data.status == true ? 1 : 0;
            // Basic details
            $('#categoryTitle').val(data.name || '');
            $('#propertyDesc').val(data.description || '');
            $('#status').val(status).trigger('change')
                .trigger('cs:refresh');
        }

        window.openEditModal = function(id) {

            resetForm();

            $('#properyId').val(id);

            $.ajax({

                url: '{{ route('admin.categories.edit', ':id') }}'.replace(':id', id),

                type: 'GET',

                headers: {
                    'Accept': 'application/json'
                },

                success: function(response) {

                    if (!response.status || !response.data) {
                        showToast('Category details not found.', true);
                        return;
                    }

                    fillData(response.data);

                    $('#propertyModalLabel').text('Edit Category');

                    $('#saveProperty').html(`
                        <i class="bi bi-check-lg"></i>
                        <span>Update category</span>
                    `);

                    propertyModal.show();

                },

                error: function(xhr) {

                    console.error(xhr.responseText);

                    showToast('Unable to load category details.', true);

                }

            });

        };

        window.deleteItem = function(id){

            UI.Popup.confirm({ title: 'Delete?', message: 'Do you want to delete this Category', tone: 'danger', onConfirm: () =>{
                $.ajax({
                    url : "{{ route('admin.categories.delete') }}",
                    type: 'DELETE',
                    data: {
                        id: id
                    },
                    success: function (response){
                        UI.toast('Changes saved');
                        table.ajax.reload(null, false);
                    },
                    error: function (){
                        UI.toast('Something went wrong !',{ type: 'error' } )
                    }
                })
            } });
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
                    <img src="${image.url}" alt="Category image">

                    <button type="button" class="remove-image remove-existing-image">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            `);

                container.append(item);

            });

        }





        // ==========================================
        // CATEGORY -> PROPERTY TYPES AJAX
        // ==========================================

        $('#category_id').on('change', function() {

            const categoryId = $(this).val();
            const typeSelect = $('#property_type_id');

            typeSelect.empty();

            if (!categoryId) {

                typeSelect
                    .append('<option value="">Select category first</option>')
                    .prop('disabled', true);

                return;
            }

            typeSelect
                .append('<option value="">Loading types...</option>')
                .prop('disabled', true);

            const url = config.typesUrl.replace('__CATEGORY__', categoryId);

            $.get(url)
                .done(function(types) {

                    typeSelect.empty();

                    typeSelect.append(
                        '<option value="">Select category type</option>'
                    );

                    types.forEach(function(type) {

                        typeSelect.append(
                            $('<option>', {
                                value: type.id,
                                text: type.name
                            })
                        );

                    });

                    typeSelect.prop('disabled', false).trigger('change').trigger('cs:refresh');

                    // Edit mode: select saved category type
                    if (pendingPropertyTypeId) {

                        typeSelect.val(String(pendingPropertyTypeId)).trigger('change').trigger('cs:refresh');

                        pendingPropertyTypeId = null;

                    }

                })
                .fail(function() {

                    typeSelect
                        .empty()
                        .append('<option value="">Unable to load types</option>')
                        .prop('disabled', true);

                });

        });


        // ==========================================
        // AJAX FORM SUBMIT
        // ==========================================


        $('#propertyForm').on('submit', function(e) {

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

            // Featured image removal
            formData.append(
                'remove_feature_image',
                featuredImageRemoved ? '1' : '0'
            );

            // Existing gallery images removal
            removedAdditionalImages.forEach(function(id) {
                formData.append('remove_additional_images[]', id);
            });

            // Newly selected gallery images
            selectedAdditionalImages.forEach(function(file) {
                formData.append('additional_images[]', file);
            });

            $.ajax({

                url: '{{ route("admin.categories.store") }}',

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
                        response.message || 'Category saved successfully.'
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
                        <span>Update category</span>
                    ` : `
                        <i class="bi bi-plus-lg"></i>
                        <span>Add category</span>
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


            $('#propertyForm')[0].reset();
            $('#properyId').val('');

            clearErrors();
        }


        function clearErrors() {

            $('#formErrors')
                .addClass('d-none')
                .empty();

            $('#propertyForm .is-invalid').removeClass('is-invalid');

            $('#propertyForm .invalid-feedback').remove();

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
