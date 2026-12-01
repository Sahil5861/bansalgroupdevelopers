<script>
    window.propertyConfig = {
        dataUrl: @json(route('admin.enquiries.index')),
        showUrl: @json(route('admin.enquiries.show', ['id' => ':id'])),
        storeUrl: @json(route('admin.properties.store')),
        typesUrl: @json(route('admin.properties.types', ['category' => '__CATEGORY__'])),
        csrf: @json(csrf_token())
    };


    $(function() {

        const config = window.propertyConfig;

        const modalElement = document.getElementById('enquiryModal');
        const enquiryModal = bootstrap.Modal.getOrCreateInstance(modalElement);


        let activeStatus = '';

        // ==========================================
        // DATATABLE SERVER SIDE
        // ==========================================

        const table = $('#enquiriesTable').DataTable({

            processing: true,
            serverSide: true,

            ajax: {
                url: config.dataUrl,
                type: 'GET',

                data: function(d) {

                    d.approval = $('#filterApproval').val();
                    d.status = activeStatus;

                },

                dataSrc: function(json) {

                    // Status tab counts
                    const counts = json.counts || {};

                    $('#countAll').text(json.totalEnquiries ?? 0);
                    $('#countPending').text(counts.pending ?? 0);
                    $('#countContacted').text(counts.contacted ?? 0);
                    $('#countNotAnswered').text(counts.not_answered ?? 0);
                    $('#countAnswered').text(counts.answered ?? 0);
                    $('#countInterested').text(counts.interested ?? 0);
                    $('#countNotInterested').text(counts.not_interested ?? 0);
                    $('#countCancelled').text(counts.cancelled ?? 0);

                    $('#enquiryResultCount').text(
                        `${json.recordsFiltered ?? 0} enquiries`
                    );

                    return json.data;
                },

                error: function(xhr) {

                    console.error('DataTable AJAX Error:', xhr.status);
                    console.error(xhr.responseText);

                }
            },

            pageLength: 10,

            lengthMenu: [10, 25, 50, 100],

            order: [
                [7, 'desc']
            ],

            columns: [

                {
                    data: 'name',
                    name: 'name',
                    orderable: true,
                    searchable: true
                },

                {
                    data: 'email',
                    name: 'email',
                    defaultContent: '-'
                },

                {
                    data: 'phone',
                    name: 'phone',
                    defaultContent: '-'
                },

                {
                    data: 'help',
                    name: 'help',
                    defaultContent: '-'
                },

                {
                    data: 'message',
                    name: 'message',
                    orderable: false,
                    searchable: true,
                    defaultContent: '-'
                },

                {
                    data: 'status',
                    name: 'status',
                    defaultContent: '-'
                },

                {
                    data: 'approval',
                    name: 'approval',
                    orderable: false,
                    searchable: false,
                    defaultContent: '-'
                },

                {
                    data: 'date',
                    name: 'created_at',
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
                processing: 'Loading enquiries...',
                emptyTable: 'No enquiries found.',
                zeroRecords: 'No matching enquiries found.'
            }

        });

        // Search
        $('#enquirySearch').on('keyup', function() {
            table.search(this.value).draw();
        });

        // Approval filter
        $('#filterApproval').on('change', function() {
            table.ajax.reload();
        });

        // Status tabs
        $('#enquiryTabs .tab-x').on('click', function() {

            $('#enquiryTabs .tab-x').removeClass('active');
            $(this).addClass('active');

            activeStatus = $(this).data('status');

            table.ajax.reload(null, false);

        });

        // Clear filters
        $('#clearEnquiryFilters').on('click', function() {

            $('#enquirySearch').val('');
            $('#filterApproval').val('').trigger('change');

            activeStatus = '';

            $('#enquiryTabs .tab-x').removeClass('active');
            $('#enquiryTabs .tab-x[data-status=""]').addClass('active');

            table.search('').ajax.reload();

        });


        function fillData(data) {

            editingPropertyId = data.id;

            // Basic details
            $('#propertyName').val(data.title || '');
            $('#propertyDesc').val(data.description || '');

            // Category and property type
            pendingPropertyTypeId = data.property_type_id || '';

            $('#category_id')
                .val(data.category_id || '')
                .trigger('change')
                .trigger('cs:refresh');

            // Other select fields
            $('[name="listing_type"]').val(data.listing_type || 'sale');
            $('[name="location"]').val(data.location);
            $('[name="property_location"]').val(data.property_location).trigger('cs:refresh');
            $('[name="ownership_type"]').val(data.ownership_type || '');
            $('[name="area_unit"]').val(data.area_unit || 'sq_ft');
            $('[name="possession_status"]').val(data.possession_status || '');
            $('[name="availability_status"]').val(data.availability_status || 'available');

            // Refresh custom select UI
            $('#propertyForm select[data-cselect]').trigger('cs:refresh');

            // Numeric fields
            $('[name="area_size"]').val(data.area_size ?? '');
            $('[name="price"]').val(data.price ?? '');

            // Checkboxes
            $('[name="negotiable"]').prop('checked', !!data.negotiable);
            $('[name="featured"]').prop('checked', !!data.featured);

            // Featured image
            featuredImageRemoved = false;

            $('#feature_image').val('');

            if (data.feature_image_url) {

                $('#featuredImagePreview img').attr('src', data.feature_image_url);

                $('#featuredImagePreview').removeClass('d-none');
                $('#featuredImagePlaceholder').addClass('d-none');

            } else {

                $('#featuredImagePreview').addClass('d-none');
                $('#featuredImagePlaceholder').removeClass('d-none');

            }

            // Existing gallery images
            renderExistingImages(data.images || []);


            // Reset all feature checkboxes
            $('.property-feature-checkbox').prop('checked', false);

            // Select existing property features
            if (data.feature_ids && data.feature_ids.length) {

                data.feature_ids.forEach(function(id) {

                    $('.property-feature-checkbox[value="' + id + '"]').prop('checked', true);

                });

            }

            // Clear newly selected images
            selectedAdditionalImages = [];
            removedAdditionalImages = [];

            $('#additional_images').val('');
            $('#newImagesPreview').empty();
        }

        window.openShowModal = function(id) {

            $('#propertyForm')[0].reset();

            $.ajax({
                url: config.showUrl.replace(':id', id),
                type: 'GET',
                dataType: 'json',

                success: function(response) {

                    if (!response.status) {
                        alert('Unable to fetch enquiry details.');
                        return;
                    }

                    let enquiry = response.data;
                    $('#update_id').val(enquiry.id || '');
                    $('#showName').val(enquiry.name || '');
                    $('#showEmail').val(enquiry.email || '');
                    $('#showPhone').val(enquiry.phone || '');
                    $('#showHelp').val(enquiry.help || '');
                    $('#showMessage').val(enquiry.message || '');

                    $('#update_status').val(
                        (enquiry.status || '')
                    ).trigger('cs:refresh');

                    $('#showApproval').val(enquiry.approval ? 'Approved' : 'Not Approved');

                    $('#showDate').val(
                        enquiry.created_at ?
                        new Date(enquiry.created_at).toLocaleString('en-IN') :
                        '-'
                    );

                    $('#showUpdate').val(
                        enquiry.updated_at ?
                        new Date(enquiry.updated_at).toLocaleString('en-IN') :
                        '-'
                    );

                    enquiryModal.show();
                    table.ajax.reload();
                },

                error: function() {
                    alert('Something went wrong while loading enquiry.');
                }
            });
        };


        window.updateStatus = function(elem){
            let val = $(elem).val();
            const id = $('#update_id').val();

            $.ajax({
                url: "{{ route('admin.enquiries.update-status') }}",
                type: 'POST',
                data: {
                    id: id,
                    status : val
                },
                success: function(response){
                    // enquiryModal.hide();

                    let message = response.message;
                    table.ajax.reload(null, false);
                    UI.toast( message || 'Changes saved');
                },
                error: function(xhr){
                    console.log(xhr);
                }
            })
        }

    });
</script>
