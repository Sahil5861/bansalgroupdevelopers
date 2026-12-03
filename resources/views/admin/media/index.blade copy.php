
@extends('admin.app')

@push('css')
    @include('admin.media.css')
@endpush

@section('content')

<div class="page-head">
    <div>
        <h2>Media <em>Library</em></h2>
        <p>Manage your images, documents and files in folders.</p>
    </div>

    <div class="d-flex gap-2 flex-wrap">
        <button class="btnx btnx-ghost" data-bs-toggle="modal"
            data-bs-target="#folderModal">
            <i class="bi bi-folder-plus"></i>
            New Folder
        </button>

        <button class="btnx" data-bs-toggle="modal"
            data-bs-target="#uploadModal">
            <i class="bi bi-cloud-arrow-up"></i>
            Upload Files
        </button>
    </div>
</div>


{{-- Breadcrumb --}}
<div class="cardx mb-3 media-breadcrumb">

    <div class="d-flex align-items-center flex-wrap gap-2">

        <a href="{{ route('admin.media.index') }}" class="breadcrumb-link">
            <i class="bi bi-house-door"></i>
            Media Library
        </a>

        @foreach($breadcrumbs as $crumb)
            <i class="bi bi-chevron-right breadcrumb-arrow"></i>

            @if(!$loop->last)
                <a href="{{ route('admin.media.index', ['folder_id' => $crumb->id]) }}"
                   class="breadcrumb-link">
                    {{ $crumb->name }}
                </a>
            @else
                <span class="breadcrumb-current">
                    {{ $crumb->name }}
                </span>
            @endif
        @endforeach

    </div>

</div>


{{-- Search --}}
<div class="cardx mb-3 media-toolbar">

    <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap">

        <div class="fld media-search">
            <div class="in-wrap">
                <i class="bi bi-search"></i>
                <input type="search" class="in" id="mediaSearch"
                    placeholder="Search files and folders..." autocomplete="off">
            </div>
        </div>

        <div class="d-flex align-items-center gap-2">
            <span class="small-x muted" id="mediaResultCount">
                {{ $folders->count() }} folders · {{ $files->total() }} files
            </span>
        </div>

    </div>

</div>


{{-- Folders --}}
@if($folders->count())

    <div class="media-section">

        <div class="media-section-head">
            <h5>
                <i class="bi bi-folder2-open"></i>
                Folders
            </h5>
            <span>{{ $folders->count() }} folders</span>
        </div>

        <div class="media-grid" id="folderGrid">

            @foreach($folders as $folder)

                <div class="media-folder-card"
                    data-name="{{ strtolower($folder->name) }}">

                    <a href="{{ route('admin.media.index', ['folder_id' => $folder->id]) }}"
                        class="folder-main">

                        <div class="folder-icon">
                            <i class="bi bi-folder-fill"></i>
                        </div>

                        <div class="folder-info">
                            <h6>{{ $folder->name }}</h6>
                            <span>
                                {{ $folder->children()->count() }} folders ·
                                {{ $folder->files()->count() }} files
                            </span>
                        </div>

                    </a>

                    <div class="folder-actions dropdown">
                        <button class="icon-btn" data-bs-toggle="dropdown">
                            <i class="bi bi-three-dots-vertical"></i>
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <button class="dropdown-item rename-folder"
                                    data-id="{{ $folder->id }}"
                                    data-name="{{ $folder->name }}">
                                    <i class="bi bi-pencil me-2"></i> Rename
                                </button>
                            </li>

                            <li>
                                <form method="POST"
                                    action="{{ route('admin.media.folder.delete', $folder->id) }}"
                                    onsubmit="return confirm('Delete this folder and all its contents?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="dropdown-item text-danger">
                                        <i class="bi bi-trash me-2"></i> Delete
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>

                </div>

            @endforeach

        </div>

    </div>

@endif


{{-- Files --}}
<div class="media-section">

    <div class="media-section-head">
        <h5>
            <i class="bi bi-images"></i>
            Files
        </h5>

        <span id="totalFiles">{{ $files->total() }} files</span>
    </div>

    <div class="media-grid" id="mediaGrid">

        @include('admin.media.partials.file-card', [
            'files' => $files
        ])

    </div>

    {{-- Loading --}}
    <div id="mediaLoader" class="media-loader d-none">
        <span class="spinner-border spinner-border-sm"></span>
        Loading more files...
    </div>

    <div id="mediaEnd" class="media-end d-none">
        All files loaded
    </div>

    <div id="mediaEmpty"
        class="{{ $files->total() ? 'd-none' : '' }} media-empty">
        <i class="bi bi-images"></i>
        <h5>No files found</h5>
        <p>Upload images or documents to this folder.</p>
    </div>

    <div id="mediaSentinel"></div>

</div>


{{-- Create Folder Modal --}}
<div class="modal fade" id="folderModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modalx">

            <form action="{{ route('admin.media.folder.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Create New Folder</h5>
                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <label class="lbl">Folder Name</label>
                    <input type="text" name="name" class="in"
                        placeholder="Enter folder name" required maxlength="255">

                    <input type="hidden" name="parent_id"
                        value="{{ $currentFolder?->id }}">

                </div>

                <div class="modal-footer">
                    <button type="button" class="btnx btnx-ghost"
                        data-bs-dismiss="modal">Cancel</button>

                    <button type="submit" class="btnx">
                        Create Folder
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>


{{-- Upload Modal --}}
<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modalx">

            <form action="{{ route('admin.media.upload') }}"
                method="POST" enctype="multipart/form-data">

                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Upload Files</h5>
                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <input type="hidden" name="folder_id"
                        value="{{ $currentFolder?->id }}">

                    <label class="lbl">Select Files</label>

                    <div class="upload-dropzone" id="uploadDropzone">
                        <i class="bi bi-cloud-arrow-up"></i>
                        <h6>Drop files here</h6>
                        <p>or click to browse files</p>

                        <input type="file" name="files[]" id="mediaFiles"
                            multiple required hidden>
                    </div>

                    <div id="selectedFiles" class="selected-files"></div>

                    <small class="muted d-block mt-2">
                        Maximum file size: 20 MB per file.
                    </small>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btnx btnx-ghost"
                        data-bs-dismiss="modal">Cancel</button>

                    <button type="submit" class="btnx">
                        <i class="bi bi-upload"></i>
                        Upload
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>


{{-- Rename Folder Modal --}}
<div class="modal fade" id="renameFolderModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modalx">

            <form id="renameFolderForm" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title">Rename Folder</h5>
                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <label class="lbl">Folder Name</label>
                    <input type="text" name="name" id="renameFolderName"
                        class="in" required maxlength="255">
                </div>

                <div class="modal-footer">
                    <button type="button" class="btnx btnx-ghost"
                        data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btnx">Save Changes</button>
                </div>

            </form>

        </div>
    </div>
</div>


{{-- Image Preview Modal --}}
<div class="modal fade" id="imagePreviewModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content preview-modal">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="previewTitle">Image Preview</h5>
                <button type="button" class="btn-close btn-close-white"
                    data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body text-center">
                <img src="" id="previewImage" class="preview-image" alt="Preview">
            </div>
        </div>
    </div>
</div>

@endsection

@push('js')
    @include('admin.media.js')
@endpush
