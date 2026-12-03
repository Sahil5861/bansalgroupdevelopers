<script>
    $(document).ready(function () {
    
        let nextPage = @json($files->hasMorePages() ? 2 : null);
        let loading = false;
        let searchTimer = null;
    
        const $section   = $('#mediaSection');
        const mediaGrid  = document.getElementById('mediaGrid');
        const $loader    = $('#mediaLoader');
        const $end       = $('#mediaEnd');
        const $empty     = $('#mediaEmpty');
        const $noResults = $('#mediaNoResults');
        const $count     = $('#mediaResultCount');
        const totalFiles = {{ (int) $files->total() }};
        const sentinel   = document.getElementById('mediaSentinel');
    
        /* ---------- Toast ---------- */
        function showToast(message) {
            $('#toastMessage').text(message);
            const toast = $('#commonToast');
            toast.addClass('show');
            setTimeout(() => toast.removeClass('show'), 3000);
        }
    
        /* ---------- Filter + serial numbers + count ---------- */
        function refreshList() {
            const term = ($('#mediaSearch').val() || '').toLowerCase().trim();
            let visible = 0;
    
            $('#mediaGrid .file-card').each(function () {
                const match = !term || String($(this).data('name') || '').includes(term);
                this.hidden = !match;
    
                if (match) {
                    visible++;
                    $(this).find('.table-serial').text(visible);
                }
            });
    
            const hasCards = $('#mediaGrid .file-card').length > 0;
    
            $noResults.prop('hidden', !(term && hasCards && visible === 0 && !nextPage));
            $empty.prop('hidden', hasCards);
    
            $count.text(term
                ? visible + ' of ' + totalFiles + ' files'
                : totalFiles + (totalFiles === 1 ? ' file' : ' files'));
    
            // searching but nothing matched yet -> keep fetching remaining pages
            if (term && visible === 0 && nextPage && !loading) {
                loadMoreFiles();
            }
        }
    
        /* ---------- Infinite scroll ---------- */
        function loadMoreFiles() {
            if (loading || !nextPage) return;
    
            loading = true;
            $loader.prop('hidden', false);
    
            const url = new URL(window.location.href);
            url.searchParams.set('page', nextPage);
            url.searchParams.set('ajax', '1');
    
            fetch(url.toString(), {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(r => {
                if (!r.ok) throw new Error('Unable to load files.');
                return r.json();
            })
            .then(data => {
                mediaGrid.insertAdjacentHTML('beforeend', data.html);
                nextPage = data.next_page;
    
                if (!nextPage) {
                    $end.prop('hidden', false);
                    observer.disconnect();
                }
            })
            .catch(err => {
                console.error(err);
                showToast('Unable to load more files.');
            })
            .finally(() => {
                loading = false;
                $loader.prop('hidden', true);
                refreshList();
            });
        }
    
        const observer = new IntersectionObserver(entries => {
            if (entries[0].isIntersecting) loadMoreFiles();
        }, { root: null, rootMargin: '200px', threshold: 0 });
    
        if (sentinel && nextPage) observer.observe(sentinel);
    
        /* ---------- Search ---------- */
        $('#mediaSearch').on('input', function () {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(refreshList, 200);
        });
    
        /* ---------- Grid / Table view (remembered) ---------- */
        function setView(view) {
            $section.toggleClass('is-list', view === 'list');
            $('.media-view-options button').removeClass('active')
                .filter('[data-view="' + view + '"]').addClass('active');
    
            try { localStorage.setItem('mediaView', view); } catch (e) {}
            refreshList();
        }
    
        $(document).on('click', '.media-view-options button', function () {
            setView($(this).data('view'));
        });
    
        let savedView = 'grid';
        try { savedView = localStorage.getItem('mediaView') || 'grid'; } catch (e) {}
        setView(savedView === 'list' ? 'list' : 'grid');
    
        /* ---------- Folder tree ---------- */
        function openBranch($item) {
            $item.children('.tree-children').show();
            $item.children('.tree-row').find('.tree-toggle').addClass('open');
        }
    
        const $active = $('.folder-tree .tree-row.active');
        $active.closest('.tree-item').each(function () { openBranch($(this)); });
        $active.parents('.tree-item').each(function () { openBranch($(this)); });
    
        $(document).on('click', '.tree-toggle', function (e) {
            e.preventDefault();
            const $btn = $(this);
            $btn.closest('.tree-item').children('.tree-children').slideToggle(180);
            $btn.toggleClass('open');
        });
    
        /* ---------- Rename folder ---------- */
        $(document).on('click', '.rename-folder', function () {
            $('#renameFolderName').val($(this).data('name'));
            $('#renameFolderForm').attr('action', "{{ url('admin/media/folder') }}/" + $(this).data('id'));
            $('#renameFolderModal').modal('show');
        });
    
        /* ---------- Image preview ---------- */
        $(document).on('click', '.preview-trigger', function () {
            $('#previewImage').attr('src', $(this).data('url'));
            $('#previewTitle').text($(this).data('name'));
            $('#imagePreviewModal').modal('show');
        });
    
        $('#imagePreviewModal').on('hidden.bs.modal', function () {
            $('#previewImage').attr('src', '');
        });
    
        /* ---------- Create folder ---------- */
        $('#folderModal form').on('submit', function (e) {
            if (!$(this).find('[name="name"]').val().trim()) e.preventDefault();
        });
    
        /* ---------- Upload dropzone ---------- */
        const dropzone  = document.getElementById('uploadDropzone');
        const fileInput = document.getElementById('mediaFiles');
    
        function escapeHtml(value) {
            return $('<div>').text(value).html();
        }
    
        function displaySelectedFiles(files) {
            const $box = $('#selectedFiles').empty();
    
            Array.from(files).forEach(file => {
                const size = (file.size / 1048576).toFixed(2);
                $box.append(`
                    <div class="selected-file-item">
                        <span><i class="bi bi-file-earmark me-2"></i>${escapeHtml(file.name)}</span>
                        <span>${size} MB</span>
                    </div>
                `);
            });
        }
    
        if (dropzone && fileInput) {
            dropzone.addEventListener('click', e => {
                if (e.target !== fileInput) fileInput.click();
            });
    
            ['dragenter', 'dragover'].forEach(ev =>
                dropzone.addEventListener(ev, e => {
                    e.preventDefault();
                    dropzone.classList.add('dragover');
                })
            );
    
            ['dragleave', 'drop'].forEach(ev =>
                dropzone.addEventListener(ev, e => {
                    e.preventDefault();
                    dropzone.classList.remove('dragover');
                })
            );
    
            dropzone.addEventListener('drop', e => {
                const transfer = new DataTransfer();
                Array.from(e.dataTransfer.files).forEach(f => transfer.items.add(f));
                fileInput.files = transfer.files;
                displaySelectedFiles(fileInput.files);
            });
    
            fileInput.addEventListener('change', function () {
                displaySelectedFiles(this.files);
            });
        }
    
        /* ---------- Upload validation ---------- */
        $('#uploadModal form').on('submit', function (e) {
            const files = fileInput.files;
    
            if (!files.length) {
                e.preventDefault();
                showToast('Please select files first.');
                return;
            }
    
            if (Array.from(files).some(f => f.size > 20 * 1024 * 1024)) {
                e.preventDefault();
                showToast('Each file must be under 20 MB.');
                return;
            }
    
            $(this).find('button[type="submit"]')
                .prop('disabled', true)
                .html('<span class="spinner-border spinner-border-sm me-2"></span>Uploading...');
        });
    
        /* ---------- Laravel flash messages ---------- */
        @if(session('success'))
            showToast(@json(session('success')));
        @endif
    
        @if($errors->any())
            showToast(@json($errors->first()));
        @endif
    
        refreshList();
    });
    </script>