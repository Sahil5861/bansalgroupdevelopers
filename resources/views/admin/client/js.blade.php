
<script>
$(document).ready(function () {

    let approvalFilter = '';

    const table = $('#propertiesTable').DataTable({

        processing: true,
        serverSide: true,

        ajax: {
            url: "{{ route('admin.clients.index') }}",
            data: function (d) {
                d.approval = approvalFilter;
            }
        },

        columns: [
            { data: 'name', name: 'name' },
            { data: 'email', name: 'email' },
            { data: 'phone', name: 'phone' },
            { data: 'help', name: 'help' },
            { data: 'message', name: 'message' },
            { data: 'approval', name: 'approval', orderable: false },
            { data: 'date', name: 'created_at' },
            { data: 'actions', name: 'actions', orderable: false, searchable: false }
        ],

        order: [[6, 'desc']],

        pageLength: 10,

        // dom: 'rtip',

        language: {
                processing: 'Loading clients...',
                emptyTable: 'No clients found.',
                zeroRecords: 'No matching clients found.'
            }
    });


    // Search
    $('#clientSearch').on('input', function () {
        table.search(this.value).draw();
    });


    // Approval filter
    $('#filterApproval').on('change', function () {
        approvalFilter = $(this).val();
        table.ajax.reload();
    });


    // Clear filters
    $('#clearClientFilters').on('click', function () {

        $('#clientSearch').val('');
        $('#filterApproval').val('');

        approvalFilter = '';

        table.search('').draw();
        table.ajax.reload();

    });


    // Result count
    table.on('draw', function () {

        let info = table.page.info();

        $('#clientResultCount').text(
            info.recordsDisplay + ' clients'
        );

    });


    // Show Client Modal
    window.openShowModal = function (id) {

        $.ajax({

            url: "{{ route('admin.clients.show', ':id') }}".replace(':id', id),
            type: 'GET',

            success: function (response) {

                if (!response.status) {
                    UI.toast(response.message || 'Client not found!', {
                        type: 'error'
                    });
                    return;
                }

                let client = response.data;

                $('#showName').val(client.name ?? '');
                $('#showEmail').val(client.email ?? '');
                $('#showPhone').val(client.phone ?? '');
                $('#showHelp').val(client.help ?? '');
                $('#showMessage').val(client.message ?? '');

                $('#showApproval').val(
                    client.approval ? 'Approved' : 'Not Approved'
                );

                $('#showDate').val(
                    client.created_at
                    ? new Date(client.created_at).toLocaleString()
                    : ''
                );

                bootstrap.Modal.getOrCreateInstance(
                    document.getElementById('clientModal')
                ).show();

            },

            error: function () {

                UI.toast('Unable to load client details!', {
                    type: 'error'
                });

            }

        });

    };

});
</script>
