<style>
    /* =========================================================
       MEDIA LIBRARY  (one theme for Card view + Table view)
       ========================================================= */
    
    .media-explorer {
        --m-navy: var(--c-navy, #243b50);
        --m-accent: var(--c-accent, #547e9b);
        --m-accent-soft: #eaf1f7;
        --m-border: var(--c-border, #e8ebef);
        --m-card: var(--c-card, #fff);
        --m-soft: #f7f9fb;
        --m-muted: #8995a2;
        --m-text: #526273;
        --m-radius: 12px;
        --m-ease: cubic-bezier(.4, 0, .2, 1);
        --m-shadow: 0 8px 22px rgba(20, 40, 60, .09);
    
        display: grid;
        grid-template-columns: 260px minmax(0, 1fr);
        min-height: 650px;
        background: var(--m-card);
        border: 1px solid var(--m-border);
        border-radius: var(--m-radius);
        overflow: hidden;
    }
    
    .media-explorer [hidden] { display: none !important; }
    
    /* ---------- Sidebar ---------- */
    
    .media-sidebar {
        background: var(--m-soft);
        border-right: 1px solid var(--m-border);
        padding: 18px 12px;
    }
    
    .media-sidebar-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 8px 14px;
        font-size: 14px;
        font-weight: 700;
        color: var(--m-navy);
    }
    
    .tree-add-btn {
        width: 30px;
        height: 30px;
        border: 0;
        border-radius: 7px;
        background: transparent;
        color: var(--m-navy);
        transition: background .2s var(--m-ease);
    }
    .tree-add-btn:hover { background: #e4ebf2; }
    
    .folder-tree { display: flex; flex-direction: column; gap: 3px; }
    .tree-item { width: 100%; }
    
    .tree-row {
        display: flex;
        align-items: center;
        gap: 7px;
        min-height: 36px;
        padding: 6px 8px;
        border-radius: 8px;
        color: var(--m-text);
        font-size: 13px;
        text-decoration: none;
        transition: background .2s var(--m-ease), color .2s var(--m-ease);
    }
    .tree-row:hover { background: #edf1f5; color: var(--m-navy); }
    .tree-row.active { background: var(--m-accent-soft); color: var(--m-navy); font-weight: 600; }
    .tree-row > i { font-size: 15px; }
    
    .tree-link {
        display: flex;
        align-items: center;
        gap: 9px;
        flex: 1;
        min-width: 0;
        color: inherit;
        text-decoration: none;
    }
    .tree-link span { overflow: hidden; white-space: nowrap; text-overflow: ellipsis; }
    
    .folder-icon { color: #d4a342; }
    
    .tree-toggle {
        width: 18px;
        height: 22px;
        padding: 0;
        border: 0;
        background: transparent;
        color: var(--m-muted);
        font-size: 11px;
    }
    .tree-toggle i { display: inline-block; transition: transform .2s var(--m-ease); }
    .tree-toggle.open i { transform: rotate(90deg); }
    .tree-spacer { width: 18px; flex-shrink: 0; }
    
    .tree-children {
        display: none;                 /* JS opens the active branch */
        margin-left: 17px;
        padding-left: 8px;
        border-left: 1px solid #e0e5eb;
    }
    
    /* ---------- Content header ---------- */
    
    .media-content { min-width: 0; padding: 22px; }
    
    .media-toolbar {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 15px;
        padding-bottom: 18px;
        border-bottom: 1px solid #edf0f3;
    }
    .media-toolbar h5 { margin: 0 0 7px; font-size: 19px; font-weight: 700; color: var(--m-navy); }
    
    .media-breadcrumb {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        color: var(--m-muted);
        font-size: 12px;
    }
    .media-breadcrumb a { color: #718092; text-decoration: none; transition: color .2s; }
    .media-breadcrumb a:hover { color: var(--m-navy); }
    
    .media-count {
        font-size: 12px;
        color: var(--m-muted);
        background: var(--m-soft);
        border: 1px solid var(--m-border);
        padding: 5px 11px;
        border-radius: 20px;
        white-space: nowrap;
    }
    
    .media-searchbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 16px 0;
    }
    
    .media-search {
        display: flex;
        align-items: center;
        gap: 10px;
        width: min(350px, 100%);
        height: 40px;
        padding: 0 12px;
        background: var(--m-card);
        border: 1px solid #dfe4e9;
        border-radius: 9px;
        color: var(--m-muted);
        transition: border-color .2s var(--m-ease), box-shadow .2s var(--m-ease);
    }
    .media-search:focus-within {
        border-color: var(--m-accent);
        box-shadow: 0 0 0 3px rgba(84, 126, 155, .14);
    }
    .media-search input {
        width: 100%;
        border: 0;
        outline: none;
        background: transparent;
        font-size: 13px;
        color: var(--m-navy);
    }
    
    .media-view-options {
        display: flex;
        gap: 4px;
        padding: 3px;
        background: var(--m-card);
        border: 1px solid var(--m-border);
        border-radius: 9px;
    }
    .media-view-options button {
        width: 32px;
        height: 30px;
        border: 0;
        border-radius: 6px;
        background: transparent;
        color: #778493;
        transition: background .2s var(--m-ease), color .2s var(--m-ease);
    }
    .media-view-options button:hover { background: #f1f4f7; }
    .media-view-options button.active { background: var(--m-accent-soft); color: var(--m-navy); }
    
    /* ---------- Shared pieces (card + table) ---------- */
    
    .file-name {
        font-size: 13px;
        font-weight: 600;
        color: var(--m-navy);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    .file-type-icon {
        display: grid;
        place-items: center;
        color: #8593a3;
        background: #f3f5f7;
    }
    .file-type-icon.kind-pdf     { color: #df5d5d; background: #fff3f3; }
    .file-type-icon.kind-word    { color: #4285c9; background: #f0f6ff; }
    .file-type-icon.kind-excel   { color: #26966b; background: #effaf4; }
    .file-type-icon.kind-video   { color: #8562bd; background: #f6f1ff; }
    .file-type-icon.kind-archive { color: #d5883c; background: #fff7ed; }
    
    .file-action-btn {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        border: 1px solid var(--m-border);
        border-radius: 8px;
        background: var(--m-card);
        color: #526477;
        font-size: 14px;
        text-decoration: none;
        cursor: pointer;
        transition: background .2s var(--m-ease), color .2s var(--m-ease), border-color .2s var(--m-ease);
    }
    .file-action-btn:hover { background: var(--m-accent-soft); color: var(--m-navy); border-color: #cfdbe6; }
    .file-action-btn.delete:hover { background: #fff0f0; color: #dc3545; border-color: #f3c7cb; }
    
    .file-actions { display: flex; align-items: center; gap: 6px; }
    .file-actions form { display: inline-flex; margin: 0; }
    
    /* ---------- Files wrapper ---------- */
    
    .media-files-section { position: relative; }
    
    .file-card {
        position: relative;
        min-width: 0;
        background: var(--m-card);
        border: 1px solid var(--m-border);
        overflow: hidden;
        animation: mediaFadeUp .35s var(--m-ease) both;
        animation-delay: calc(var(--i, 0) * 28ms);
    }
    .file-card[hidden] { display: none !important; }
    
    @keyframes mediaFadeUp {
        from { opacity: 0; transform: translateY(8px); }
        to   { opacity: 1; transform: none; }
    }
    
    .media-table-header { display: none; }
    .file-table-content { display: none; }
    
    /* ---------- CARD VIEW (default) ---------- */
    
    .media-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 16px;
        align-items: start;
    }
    
    .media-grid .file-card {
        border-radius: 12px;
        transition: transform .25s var(--m-ease), box-shadow .25s var(--m-ease), border-color .25s var(--m-ease);
    }
    .media-grid .file-card:hover {
        transform: translateY(-3px);
        border-color: var(--m-accent);
        box-shadow: var(--m-shadow);
    }
    
    .file-grid-content { display: flex; flex-direction: column; min-width: 0; }
    
    .file-preview {
        position: relative;
        /* height: 145px; */
        overflow: hidden;
        background: #f3f5f7;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .file-preview > img {
        width: 100%;
        /* height: 100%; */
        /* object-fit: cover; */
        cursor: zoom-in;
        transition: transform .4s var(--m-ease);
        aspect-ratio: 3/2;
    }
    .file-card:hover .file-preview > img { transform: scale(1.06); }
    .file-preview .file-type-icon { width: 100%; height: 100%; font-size: 52px; }
    
    .file-overlay {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: rgba(17, 30, 45, .5);
        opacity: 0;
        pointer-events: none;
        transition: opacity .25s var(--m-ease);
    }
    .file-card:hover .file-overlay { opacity: 1; pointer-events: auto; }
    .file-overlay .file-action-btn {
        background: rgba(255, 255, 255, .92);
        border-color: transparent;
        transform: translateY(6px);
        transition: transform .25s var(--m-ease), background .2s, color .2s;
    }
    .file-card:hover .file-overlay .file-action-btn { transform: none; }
    
    .file-info { padding: 11px 13px 12px; min-width: 0; }
    .file-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        margin-top: 6px;
        font-size: 11px;
        color: var(--m-muted);
    }
    .file-badge {
        padding: 2px 7px;
        border-radius: 5px;
        background: var(--m-accent-soft);
        color: var(--m-accent);
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .3px;
    }
    
    /* ---------- TABLE VIEW ---------- */
    
    .is-list .media-table-header,
    .is-list .file-table-content {
        display: grid;
        grid-template-columns: 56px minmax(180px, 2fr) 90px 100px 120px;
        align-items: center;
        gap: 12px;
    }
    
    .is-list .media-table-header {
        padding: 12px 16px;
        background: var(--m-soft);
        border: 1px solid var(--m-border);
        border-bottom: 0;
        border-radius: 10px 10px 0 0;
        color: #788594;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
    }
    
    .is-list .media-grid {
        display: block;
        border: 1px solid var(--m-border);
        border-radius: 0 0 10px 10px;
        overflow: hidden;
        background: var(--m-card);
    }
    
    .is-list .media-grid .file-card {
        border: 0;
        border-bottom: 1px solid #edf0f3;
        border-radius: 0;
        box-shadow: none;
        transform: none;
        transition: background .2s var(--m-ease);
    }
    .is-list .media-grid .file-card:last-child { border-bottom: 0; }
    .is-list .media-grid .file-card:hover { background: var(--m-soft); }
    
    .is-list .file-grid-content { display: none; }
    
    .is-list .file-table-content {
        min-height: 60px;
        padding: 8px 16px;
        font-size: 13px;
    }
    
    .table-serial { color: var(--m-muted); font-size: 12px; }
    
    .table-file-name {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 0;
        color: var(--m-navy);
        font-weight: 600;
    }
    .table-file-name > img,
    .table-file-name > .file-type-icon {
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        border-radius: 8px;
        border: 1px solid var(--m-border);
        object-fit: cover;
        font-size: 19px;
        cursor: pointer;
    }
    .table-file-name > span {
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
    }
    
    .table-file-type,
    .table-file-size { color: #718092; font-size: 12px; }
    
    .is-list .file-actions { justify-content: flex-end; }
    
    /* ---------- Loader / empty ---------- */
    
    .media-loader, .media-end {
        padding: 22px;
        text-align: center;
        font-size: 12px;
        color: var(--m-muted);
    }
    
    .media-empty {
        padding: 60px 15px;
        text-align: center;
        color: var(--m-muted);
    }
    .media-empty > i { font-size: 46px; color: #c5cdd6; }
    .media-empty h5 { margin-top: 12px; font-size: 16px; font-weight: 700; color: var(--m-navy); }
    .media-empty p { margin: 0; font-size: 12px; }
    
    #mediaSentinel { height: 5px; }
    
    /* ---------- Upload ---------- */
    
    .upload-dropzone {
        border: 2px dashed #ccd5df;
        border-radius: 12px;
        background: var(--m-soft, #f8fafc);
        padding: 35px 15px;
        text-align: center;
        cursor: pointer;
        transition: border-color .2s var(--m-ease, ease), background .2s var(--m-ease, ease), transform .2s;
    }
    .upload-dropzone:hover,
    .upload-dropzone.dragover {
        border-color: var(--c-accent, #547e9b);
        background: #f1f6fa;
    }
    .upload-dropzone.dragover { transform: scale(1.01); }
    .upload-dropzone > i { font-size: 38px; color: var(--c-accent, #547e9b); }
    .upload-dropzone h6 { margin: 10px 0 4px; font-weight: 700; color: var(--c-navy, #243b50); }
    .upload-dropzone p { margin: 0; font-size: 12px; color: #89929e; }
    
    .selected-files { margin-top: 12px; font-size: 12px; color: var(--c-navy, #243b50); }
    .selected-file-item {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        padding: 7px 0;
        border-bottom: 1px solid #eee;
    }
    
    /* ---------- Preview modal ---------- */
    
    .preview-modal { background: #172331; border-radius: 12px; color: #fff; }
    .preview-image { max-width: 100%; max-height: 75vh; object-fit: contain; border-radius: 8px; }
    
    /* ---------- Responsive ---------- */
    
    @media (max-width: 767px) {
        .media-explorer { grid-template-columns: 1fr; }
    
        .media-sidebar {
            border-right: 0;
            border-bottom: 1px solid var(--m-border);
            max-height: 240px;
            overflow-y: auto;
        }
    
        .media-content { padding: 15px; }
        .media-toolbar { align-items: flex-start; flex-direction: column; }
        .media-search { width: 100%; }
    
        .media-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
        /* .file-preview { height: 120px; } */
    
        /* no hover on touch: keep actions visible */
        .file-overlay {
            inset: auto 6px 6px auto;
            background: transparent;
            opacity: 1;
            pointer-events: auto;
        }
        .file-overlay .file-action-btn { width: 29px; height: 29px; transform: none; }
    
        .is-list .media-table-header,
        .is-list .file-table-content {
            grid-template-columns: 28px minmax(0, 1fr) 70px 96px;
            gap: 8px;
            padding-left: 10px;
            padding-right: 10px;
        }
        .is-list .media-table-header > :nth-child(3),
        .is-list .file-table-content > :nth-child(3) { display: none; }
        .is-list .file-table-content { grid-template-columns: 28px minmax(0, 1fr) 70px 96px; }
        .table-file-name > img,
        .table-file-name > .file-type-icon { width: 30px; height: 30px; font-size: 16px; }
        .file-action-btn { width: 28px; height: 28px; }
    }
    
    @media (prefers-reduced-motion: reduce) {
        .file-card, .file-card * { animation: none !important; transition: none !important; }
    }
    </style>