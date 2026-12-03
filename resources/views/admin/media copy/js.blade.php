
<script>
$(document).ready(function () {

    let nextPage = @json($files->hasMorePages() ? 2 : null);
    let loading = false;
    let searchTimer = null;

    const mediaGrid = document.getElementById('mediaGrid');
    const mediaLoader = $('#mediaLoader');
    const mediaEnd = $('#mediaEnd');
    const mediaSentinel = document.getElementById('mediaSentinel');

    // Toast
    function showToast(message) {
        $('#toastMessage').text(message);

        const toast = $('#commonToast');

        toast.addClass('show');

        setTimeout(function () {
            toast.removeClass('show');
        }, 3000);
    }


    // Infinite Scroll
    function loadMoreFiles() {

        if (loading || !nextPage) return;

        loading = true;

        mediaLoader.removeClass('d-none');

        const url = new URL(window.location.href);

        url.searchParams.set('page', nextPage);
        url.searchParams.set('ajax', '1');

        fetch(url.toString(), {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Unable to load files.');
            }

            return response.json();
        })
        .then(data => {

            mediaGrid.insertAdjacentHTML('beforeend', data.html);

            nextPage = data.next_page;

            if (!nextPage) {
                mediaEnd.removeClass('d-none');
                observer.disconnect();
            }

            filterMedia($('#mediaSearch').val());

        })
        .catch(error => {
            console.error(error);
            showToast('Unable to load more files.');
        })
        .finally(() => {

            loading = false;
            mediaLoader.addClass('d-none');

        });
    }


    // Intersection Observer
    const observer = new IntersectionObserver(function (entries) {

        if (entries[0].isIntersecting) {
            loadMoreFiles();
        }

    }, {
        root: null,
        rootMargin: '200px',
        threshold: 0
    });

    if (mediaSentinel && nextPage) {
        observer.observe(mediaSentinel);
    }


    // Search Files and Folders
    function filterMedia(value) {

        const search = (value || '').toLowerCase().trim();

        $('.media-folder-card').each(function () {

            const name = $(this).data('name') || '';

            $(this).toggle(name.includes(search));

        });

        $('.media-file-card').each(function () {

            const name = $(this).data('name') || '';

            $(this).toggle(name.includes(search));

        });

    }


    $('#mediaSearch').on('input', function () {

        clearTimeout(searchTimer);

        const value = $(this).val();

        searchTimer = setTimeout(function () {
            filterMedia(value);
        }, 200);

    });


    // Create Folder
    $('#folderModal form').on('submit', function () {

        const name = $(this).find('[name="name"]').val().trim();

        if (!name) {
            return false;
        }

    });


    // Rename Folder
    $(document).on('click', '.rename-folder', function () {

        const id = $(this).data('id');
        const name = $(this).data('name');

        $('#renameFolderName').val(name);

        $('#renameFolderForm').attr(
            'action',
            "{{ url('admin/media/folder') }}/" + id
        );

        $('#renameFolderModal').modal('show');

    });


    // Image Preview
    $(document).on('click', '.preview-trigger', function () {

        const url = $(this).data('url');
        const name = $(this).data('name');

        $('#previewImage').attr('src', url);
        $('#previewTitle').text(name);

        $('#imagePreviewModal').modal('show');

    });


    // Upload Dropzone
    const dropzone = document.getElementById('uploadDropzone');
    const fileInput = document.getElementById('mediaFiles');

    if (dropzone && fileInput) {

        dropzone.addEventListener('click', function () {
            fileInput.click();
        });

        ['dragenter', 'dragover'].forEach(event => {

            dropzone.addEventListener(event, function (e) {
                e.preventDefault();
                dropzone.classList.add('dragover');
            });

        });

        ['dragleave', 'drop'].forEach(event => {

            dropzone.addEventListener(event, function (e) {
                e.preventDefault();
                dropzone.classList.remove('dragover');
            });

        });

        dropzone.addEventListener('drop', function (e) {

            const transfer = new DataTransfer();

            Array.from(e.dataTransfer.files).forEach(file => {
                transfer.items.add(file);
            });

            fileInput.files = transfer.files;

            displaySelectedFiles(fileInput.files);

        });

        fileInput.addEventListener('change', function () {
            displaySelectedFiles(this.files);
        });

    }


    // Selected Files
    function displaySelectedFiles(files) {

        const container = $('#selectedFiles');

        container.empty();

        if (!files.length) return;

        Array.from(files).forEach(file => {

            const size = (file.size / 1048576).toFixed(2);

            container.append(`
                <div class="selected-file-item">
                    <span>
                        <i class="bi bi-file-earmark me-2"></i>
                        ${escapeHtml(file.name)}
                    </span>
                    <span>${size} MB</span>
                </div>
            `);

        });

    }


    function escapeHtml(value) {
        return $('<div>').text(value).html();
    }


    // Upload Validation
    $('#uploadModal form').on('submit', function (e) {

        const files = fileInput.files;

        if (!files.length) {
            e.preventDefault();
            showToast('Please select files first.');
            return;
        }

        let invalid = false;

        Array.from(files).forEach(file => {

            if (file.size > 20 * 1024 * 1024) {
                invalid = true;
            }

        });

        if (invalid) {
            e.preventDefault();
            showToast('Each file must be under 20 MB.');
            return;
        }

        const submitBtn = $(this).find('button[type="submit"]');

        submitBtn.prop('disabled', true);
        submitBtn.html(
            '<span class="spinner-border spinner-border-sm me-2"></span>Uploading...'
        );

    });


    // Close preview image source
    $('#imagePreviewModal').on('hidden.bs.modal', function () {
        $('#previewImage').attr('src', '');
    });


    // Success / Error messages from Laravel
    @if(session('success'))
        showToast(@json(session('success')));
    @endif

    @if($errors->any())
        showToast(@json($errors->first()));
    @endif

});


// Folder tree expand / collapse
$(document).on('click', '.tree-toggle', function (e) {
    e.preventDefault();

    let button = $(this);
    let children = button.closest('.tree-item').children('.tree-children');

    children.slideToggle(150);
    button.find('i').toggleClass('bi-chevron-right bi-chevron-down');
});

// Grid / List view
$(document).on('click', '.media-view-options button', function () {

    let view = $(this).data('view');

    $('.media-view-options button').removeClass('active');
    $(this).addClass('active');

    let grid = $('#mediaGrid');

    grid.toggleClass('list-view', view === 'list');

    $('.media-table-header').css(
        'display',
        view === 'list' ? 'grid' : 'none'
    );

    updateMediaSerialNumbers();
});

function updateMediaSerialNumbers() {
    $('#mediaGrid .file-card').each(function (index) {
        $(this).find('.table-serial').text(index + 1);
    });
}
</script>
