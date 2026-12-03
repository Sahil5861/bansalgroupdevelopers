
<style>
/* Media Toolbar */

.media-search {
    width: min(100%, 380px);
}

.media-breadcrumb {
    padding: 13px 18px;
}

.breadcrumb-link {
    color: var(--c-navy);
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
}

.breadcrumb-link:hover {
    color: var(--c-accent);
}

.breadcrumb-arrow {
    font-size: 11px;
    color: #a0a8b1;
}

.breadcrumb-current {
    font-size: 13px;
    font-weight: 700;
    color: var(--c-navy);
}

/* Sections */

.media-section {
    margin-bottom: 28px;
}

.media-section-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 14px;
}

.media-section-head h5 {
    font-size: 16px;
    font-weight: 700;
    color: var(--c-navy);
    margin: 0;
}

.media-section-head h5 i {
    margin-right: 7px;
}

.media-section-head > span {
    font-size: 12px;
    color: var(--c-muted, #89929e);
}

/* Grid */

.media-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(175px, 1fr));
    gap: 15px;
}

/* Folder */

.media-folder-card {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 17px 12px;
    background: var(--c-card, #fff);
    border: 1px solid var(--c-border, #e8ebef);
    border-radius: 12px;
    min-width: 0;
    transition: .2s ease;
}

.media-folder-card:hover,
.media-file-card:hover {
    border-color: var(--c-accent, #6689a5);
    box-shadow: 0 5px 18px rgba(20, 40, 60, .07);
}

.folder-main {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
    flex: 1;
    text-decoration: none;
}

.folder-icon {
    width: 43px;
    height: 43px;
    flex-shrink: 0;
    display: grid;
    place-items: center;
    background: #fdf5e5;
    border-radius: 10px;
    color: #d5a33c;
    font-size: 24px;
}

.folder-info {
    min-width: 0;
}

.folder-info h6 {
    font-size: 13px;
    font-weight: 700;
    color: var(--c-navy);
    margin: 0 0 5px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.folder-info span {
    font-size: 11px;
    color: #89929e;
}

.folder-actions {
    margin-left: 5px;
}

.icon-btn {
    width: 30px;
    height: 30px;
    border: 0;
    background: transparent;
    border-radius: 7px;
    color: #7d8793;
}

.icon-btn:hover {
    background: #f1f3f5;
}

/* File Cards */

.media-file-card {
    min-width: 0;
    background: var(--c-card, #fff);
    border: 1px solid var(--c-border, #e8ebef);
    border-radius: 12px;
    overflow: hidden;
    transition: .2s ease;
}

.media-file-preview {
    /* height: 155px; */
    position: relative;
    overflow: hidden;
    background: #f3f5f7;
    display: flex;
    align-items: center;
    justify-content: center;
}

.file-thumbnail {
    width: 100%;
    /* height: 100%; */
    /* object-fit: cover; */
    cursor: pointer;
    transition: transform .3s ease;
    aspect-ratio: 3 / 2;
}

.media-file-card:hover .file-thumbnail {
    transform: scale(1.04);
}

.file-type-icon {
    width: 100%;
    height: 100%;
    display: grid;
    place-items: center;
    font-size: 54px;
}

.file-type-icon.pdf {
    color: #df5d5d;
    background: #fff3f3;
}

.file-type-icon.word {
    color: #4285c9;
    background: #f0f6ff;
}

.file-type-icon.excel {
    color: #26966b;
    background: #effaf4;
}

.file-type-icon.video {
    color: #8562bd;
    background: #f6f1ff;
}

.file-type-icon.default {
    color: #8593a3;
    background: #f3f5f7;
}

/* File Overlay */

.file-overlay {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: rgba(17, 30, 45, .58);
    opacity: 0;
    transition: .2s ease;
}

.media-file-card:hover .file-overlay {
    opacity: 1;
}

.file-action {
    width: 34px;
    height: 34px;
    border: 0;
    border-radius: 8px;
    display: grid;
    place-items: center;
    color: #fff;
    background: rgba(255, 255, 255, .19);
    text-decoration: none;
}

.file-action:hover {
    color: #fff;
    background: var(--c-accent, #547e9b);
}

.file-action.delete:hover {
    background: #d9534f;
}

/* File Details */

.media-file-info {
    padding: 11px 12px;
}

.file-name {
    font-size: 12px;
    font-weight: 700;
    color: var(--c-navy);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.file-meta {
    display: flex;
    justify-content: space-between;
    gap: 5px;
    margin-top: 7px;
    color: #89929e;
    font-size: 10px;
}

/* Upload */

.upload-dropzone {
    border: 2px dashed #ccd5df;
    border-radius: 12px;
    background: #f8fafc;
    padding: 35px 15px;
    text-align: center;
    cursor: pointer;
    transition: .2s ease;
}

.upload-dropzone:hover,
.upload-dropzone.dragover {
    border-color: var(--c-accent);
    background: #f1f6fa;
}

.upload-dropzone > i {
    font-size: 38px;
    color: var(--c-accent);
}

.upload-dropzone h6 {
    margin: 10px 0 4px;
    font-weight: 700;
    color: var(--c-navy);
}

.upload-dropzone p {
    margin: 0;
    font-size: 12px;
    color: #89929e;
}

.selected-files {
    margin-top: 12px;
    font-size: 12px;
    color: var(--c-navy);
}

.selected-file-item {
    display: flex;
    justify-content: space-between;
    padding: 7px 0;
    border-bottom: 1px solid #eee;
    gap: 10px;
}

/* Loading */

.media-loader,
.media-end {
    padding: 22px;
    text-align: center;
    font-size: 12px;
    color: #89929e;
}

.media-empty {
    padding: 55px 15px;
    text-align: center;
    color: #89929e;
}

.media-empty > i {
    font-size: 45px;
    color: #c5cdd6;
}

.media-empty h5 {
    color: var(--c-navy);
    margin-top: 12px;
    font-size: 16px;
    font-weight: 700;
}

.media-empty p {
    font-size: 12px;
}

#mediaSentinel {
    height: 5px;
}

/* Preview */

.preview-modal {
    background: #172331;
    border-radius: 12px;
    color: #fff;
}

.preview-image {
    max-width: 100%;
    max-height: 75vh;
    object-fit: contain;
}



/* ===== Media Explorer ===== */

.media-explorer {
    display: grid;
    grid-template-columns: 260px minmax(0, 1fr);
    min-height: 650px;
    background: #fff;
    border: 1px solid #e8ebef;
    border-radius: 12px;
    overflow: hidden;
}

/* Sidebar */

.media-sidebar {
    background: #f8fafc;
    border-right: 1px solid #e8ebef;
    padding: 18px 12px;
}

.media-sidebar-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 8px 15px;
    font-size: 14px;
    font-weight: 700;
    color: #263b50;
}

.tree-add-btn {
    border: 0;
    background: transparent;
    color: #263b50;
    width: 30px;
    height: 30px;
    border-radius: 6px;
}

.tree-add-btn:hover {
    background: #e9eef3;
}

.folder-tree {
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.tree-item {
    width: 100%;
}

.tree-row {
    display: flex;
    align-items: center;
    gap: 7px;
    min-height: 36px;
    padding: 6px 8px;
    border-radius: 6px;
    color: #526273;
    font-size: 13px;
}

.tree-row:hover {
    background: #edf1f5;
    color: #203b53;
}

.tree-row.active {
    background: #e5edf5;
    color: #203b53;
    font-weight: 600;
}

.tree-row > i {
    font-size: 15px;
}

.tree-link {
    display: flex;
    align-items: center;
    gap: 9px;
    flex: 1;
    min-width: 0;
    color: inherit;
    text-decoration: none;
}

.tree-link span {
    overflow: hidden;
    white-space: nowrap;
    text-overflow: ellipsis;
}

.folder-icon {
    color: #d4a342;
}

.tree-toggle {
    width: 18px;
    height: 22px;
    border: 0;
    padding: 0;
    background: transparent;
    color: #8995a2;
    font-size: 11px;
}

.tree-spacer {
    width: 18px;
    flex-shrink: 0;
}

.tree-children {
    margin-left: 17px;
    padding-left: 8px;
    border-left: 1px solid #e0e5eb;
}

/* Content */

.media-content {
    min-width: 0;
    padding: 22px;
}

.media-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding-bottom: 20px;
    border-bottom: 1px solid #edf0f3;
}

.media-toolbar h5 {
    margin: 0 0 7px;
    font-size: 19px;
    font-weight: 650;
    color: #243b50;
}

.media-breadcrumb {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
    color: #8995a2;
    font-size: 12px;
}

.media-breadcrumb a {
    color: #718092;
    text-decoration: none;
}

.media-breadcrumb a:hover {
    color: #203b53;
}

.media-actions {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
}

.media-searchbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding: 18px 0;
}

.media-search {
    display: flex;
    align-items: center;
    gap: 10px;
    width: min(350px, 100%);
    height: 39px;
    padding: 0 12px;
    border: 1px solid #dfe4e9;
    border-radius: 7px;
    color: #84909c;
}

.media-search input {
    width: 100%;
    border: 0;
    outline: none;
    background: transparent;
    font-size: 13px;
}

.media-view-options {
    display: flex;
    gap: 4px;
    padding: 3px;
    border: 1px solid #e5e9ed;
    border-radius: 7px;
}

.media-view-options button {
    width: 30px;
    height: 28px;
    border: 0;
    border-radius: 5px;
    background: transparent;
    color: #778493;
}

.media-view-options button.active {
    background: #e9eff5;
    color: #203b53;
}

/* Files */

.media-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 15px;
}

.media-grid .file-card {
    min-width: 0;
}

/* List view */

.media-grid.list-view {
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.media-grid.list-view .file-card {
    display: flex;
    align-items: center;
    min-height: 65px;
}

.media-grid.list-view .file-card .file-preview {
    width: 65px;
    height: 52px;
    flex-shrink: 0;
}

.media-grid.list-view .file-card .file-info {
    flex: 1;
    min-width: 0;
}


/* Hide table layout by default */
.media-table-header,
.file-table-content {
    display: none;
}

/* Grid view */
.media-grid:not(.list-view) .file-grid-content {
    display: block;
}

/* Table view */
.media-grid.list-view {
    display: block;
    border: 1px solid #e8edf1;
    border-radius: 9px;
    overflow: hidden;
}

.media-grid.list-view .file-card {
    display: block;
    border: 0;
    border-radius: 0;
    border-bottom: 1px solid #edf0f3;
    padding: 0;
    margin: 0;
}

.media-grid.list-view .file-grid-content {
    display: none;
}

.media-grid.list-view .file-table-content {
    display: grid;
    grid-template-columns: 65px minmax(180px, 2fr) 1fr 1fr 120px;
    align-items: center;
    gap: 12px;
    min-height: 58px;
    padding: 8px 16px;
    font-size: 13px;
}

.media-table-header {
    grid-template-columns: 65px minmax(180px, 2fr) 1fr 1fr 120px;
    gap: 12px;
    align-items: center;
    padding: 12px 16px;
    background: #f7f9fb;
    border: 1px solid #e8edf1;
    border-bottom: 0;
    border-radius: 9px 9px 0 0;
    color: #788594;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .4px;
}

.media-grid.list-view ~ .media-table-header {
    display: grid;
}

/* File name */
.table-file-name {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
    color: #293e52;
    font-weight: 600;
}

.table-file-name img {
    width: 36px;
    height: 36px;
    border-radius: 5px;
    object-fit: cover;
    border: 1px solid #e9edf1;
}

.file-type-icon {
    width: 36px;
    height: 36px;
    display: grid;
    place-items: center;
    background: #f0f3f7;
    border-radius: 5px;
    font-size: 19px;
}

.table-file-name span {
    overflow: hidden;
    white-space: nowrap;
    text-overflow: ellipsis;
}

.table-file-type,
.table-file-size {
    color: #718092;
    font-size: 12px;
}

/* Actions */
.table-actions {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 6px;
}

.table-actions form {
    display: inline-flex;
    margin: 0;
}

.file-action-btn {
    width: 30px;
    height: 30px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #e7ebef;
    border-radius: 5px;
    background: #fff;
    color: #526477;
    text-decoration: none;
    cursor: pointer;
}

.file-action-btn:hover {
    background: #edf3f8;
    color: #203b53;
}

.file-action-btn.delete:hover {
    background: #fff0f0;
    color: #dc3545;
}


/* ===== Media Grid Fix ===== */

#mediaGrid.media-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(190px, 1fr));
    gap: 16px;
    width: 100%;
    align-items: start;
}

/* Individual card */
#mediaGrid .file-card {
    display: block;
    width: 100%;
    min-width: 0;
    max-width: 100%;
    overflow: hidden;
    border: 1px solid #e8edf1;
    border-radius: 10px;
    background: #fff;
    padding: 0;
    margin: 0;
}

/* Grid content */
#mediaGrid .file-grid-content {
    display: flex;
    flex-direction: column;
    width: 100%;
    min-width: 0;
}

/* Image preview */
#mediaGrid .file-preview {
    position: relative;
    width: 100%;
    height: 145px;
    min-height: 145px;
    max-height: 145px;
    overflow: hidden;
    background: #f5f7f9;
    display: flex;
    align-items: center;
    justify-content: center;
}

#mediaGrid .file-preview img {
    display: block;
    width: 100% !important;
    height: 100% !important;
    max-width: 100% !important;
    max-height: 100% !important;
    object-fit: cover;
    object-position: center;
}

/* Non-image file icon */
#mediaGrid .file-preview > i {
    font-size: 42px;
    color: #8190a0;
}

/* File details */
#mediaGrid .file-info {
    width: 100%;
    min-width: 0;
    padding: 11px 12px;
}

#mediaGrid .file-name {
    font-size: 13px;
    font-weight: 600;
    color: #293e52;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

#mediaGrid .file-info small {
    display: block;
    margin-top: 5px;
    color: #8793a0;
    font-size: 11px;
}

/* Responsive */
@media(max-width: 768px) {
    #mediaGrid.media-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    #mediaGrid .file-preview {
        height: 120px;
        min-height: 120px;
        max-height: 120px;
    }
}

@media(max-width: 767px) {
    .media-grid.list-view .file-table-content,
    .media-table-header {
        grid-template-columns: 35px minmax(130px, 1fr) 75px 85px 90px;
        gap: 7px;
        padding: 9px;
        font-size: 11px;
    }

    .table-file-name img,
    .file-type-icon {
        width: 28px;
        height: 28px;
    }
}

/* Responsive */

@media(max-width: 767px) {
    .media-explorer {
        grid-template-columns: 1fr;
    }

    .media-sidebar {
        border-right: 0;
        border-bottom: 1px solid #e8ebef;
        max-height: 240px;
        overflow-y: auto;
    }

    .media-content {
        padding: 15px;
    }

    .media-toolbar {
        align-items: flex-start;
        flex-direction: column;
    }

    .media-actions {
        width: 100%;
    }

    .media-actions button {
        flex: 1;
    }

    .media-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

/* Responsive */

@media(max-width: 767px) {
    .media-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    /* .media-file-preview {
        height: 125px;
    } */

    .media-folder-card {
        padding: 12px 8px;
    }

    .folder-icon {
        width: 35px;
        height: 35px;
        font-size: 20px;
    }

    .folder-info h6 {
        font-size: 11px;
    }

    .folder-info span {
        font-size: 9px;
    }

    .media-search {
        width: 100%;
    }

    .file-overlay {
        opacity: 1;
        inset: auto 5px 5px auto;
        background: transparent;
    }

    .file-action {
        width: 29px;
        height: 29px;
        background: rgba(20, 30, 40, .75);
    }
}

@media(max-width: 380px) {
    .media-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    /* .media-file-preview {
        height: 105px;
    } */
}
</style>
