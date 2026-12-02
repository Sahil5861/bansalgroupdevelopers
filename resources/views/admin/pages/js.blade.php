<script>
    window.propertyConfig = {
        dataUrl: @json(route('admin.site-pages.index')),
        storeUrl: @json(route('admin.site-pages.store')),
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
                    data: 'title',
                    name: 'title',
                    orderable: true,
                    searchable: true
                },

                {
                    data: 'status',
                    name: 'status',
                    orderable: true,
                    searchable: true
                },

                {
                    data: 'short_desc',
                    name: 'short_desc',
                    orderable: true,
                    searchable: true
                },

                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                }

            ],

            language: {
                processing: 'Loading Pages...',
                emptyTable: 'No Pages found.',
                zeroRecords: 'No matching Pages found.'
            }

        });




        // ==========================================
        // SEARCH
        // ==========================================

        $('#propertySearch').on('input', function() {

            table.search(this.value).draw();

        });



        // ==========================================
        // ADD PROPERTY MODAL
        // ==========================================

        $('#addProperty').on('click', function() {

            resetForm();

            $('#propertyModalLabel').text('Create page');

            $('#saveProperty').html(`
                <i class="bi bi-plus-lg"></i>
                <span>Add page</span>
            `);

            propertyModal.show();

        });



        function fillData(data) {

            editingFaqId = data.id;

            console.log('data : ', data);
            

            $('[name=id]').val(data.id);

            let status = Number(data.status) === 1 ? 1 : 0;

            // Basic details
            $('#pageTitle').val(data.title || '');
            $('#pageSlug').val(data.slug || '');

            
            $('#shortDesc').val(data.short_desc || '');
            $('#metaContent').val(data.meta_content || '');
            // Description
            $('#pageContent').customEditor( 'setContent', data.page_content || '', true);


            // Status
            $('#pageStatus').val(status).trigger('change').trigger('cs:refresh');
        }



        window.openEditModal = function(id) {

            resetForm();

            $('#sitePageId').val(id);

            $.ajax({

                url: "{{ route('admin.site-pages.edit', ':id') }}".replace(':id', id),

                type: 'GET',

                headers: {
                    'Accept': 'application/json'
                },

                success: function(response) {

                    console.log(response);


                    if (!response.status || !response.data) {
                        showToast('Page details not found.', true);
                        return;
                    }

                    fillData(response.data);

                    $('#propertyModalLabel').text('Edit Page');

                    $('#saveProperty').html(`
                        <i class="bi bi-check-lg"></i>
                        <span>Update page</span>
                    `);

                    propertyModal.show();

                },

                error: function(xhr) {

                    console.error(xhr.responseText);

                    showToast('Unable to load page details.', true);

                }

            });

        };

        window.deleteItem = function(id) {

            UI.Popup.confirm({
                title: 'Delete?',
                message: 'Do you want to delete this Page',
                tone: 'danger',
                onConfirm: () => {
                    $.ajax({
                        url: "{{ route('admin.site-pages.delete') }}",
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
        // AJAX FORM SUBMIT
        // ==========================================


        $('#sitePageForm').on('submit', function(e) {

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
                        response.message || 'Page saved successfully.'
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
                        <span>Update page</span>
                    ` : `
                        <i class="bi bi-plus-lg"></i>
                        <span>Add page</span>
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


            $('#sitePageForm')[0].reset();
            $('#sitePageId').val('');
            $('#pageContent').customEditor( 'setContent', '', true);

            clearErrors();
        }


        function clearErrors() {

            $('#formErrors')
                .addClass('d-none')
                .empty();

            $('#sitePageForm .is-invalid').removeClass('is-invalid');

            $('#sitePageForm .invalid-feedback').remove();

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
