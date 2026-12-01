<style>
    /* =========================================
   PROPERTY MANAGEMENT
========================================= */

    .property-filter-card {
        padding: 18px;
    }

    .property-table-card {
        padding: 0;
        overflow: hidden;
    }

    .property-table-wrap {
        width: 100%;
        padding: 0 18px 18px;
        overflow-x: auto;
    }


    /* =========================================
   DATATABLE
========================================= */

    #propertiesTable {
        width: 100% !important;
        border-collapse: collapse;
        margin-top: 12px !important;
    }

    #propertiesTable thead th {
        background: #f8fafb;
        color: #73869d;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .06em;
        border-bottom: 1px solid #dce5e9;
        padding: 15px 14px;
        white-space: nowrap;
    }

    #propertiesTable tbody td {
        padding: 14px;
        border-bottom: 1px solid #e3e9ed;
        color: #29415b;
        font-size: 13px;
        vertical-align: middle;
    }

    #propertiesTable tbody tr {
        transition: background .2s ease;
    }

    #propertiesTable tbody tr:hover {
        background: #f7fafb;
    }

    #propertiesTable tbody tr:last-child td {
        border-bottom: 0;
    }


    /* =========================================
   PROPERTY TITLE
========================================= */

    .property-title-cell {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 210px;
    }

    .property-thumb {
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eaf2f3;
        color: #5f9298;
        border-radius: 9px;
        font-size: 18px;
    }

    .property-title-cell strong {
        display: block;
        color: var(--c-navy, #243c56);
        font-size: 13px;
        font-weight: 600;
        line-height: 1.4;
    }

    .property-title-cell small {
        display: block;
        color: #8798a9;
        font-size: 11px;
        margin-top: 3px;
    }


    /* =========================================
   BADGES
========================================= */

    .listing-badge {
        display: inline-flex;
        align-items: center;
        padding: 5px 9px;
        border-radius: 7px;
        background: #edf3f7;
        color: #526b84;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .status-available,
    .status-active {
        color: #399674;
        background: #e3f3eb;
    }

    .status-reserved {
        color: #b77d23;
        background: #fff1d9;
    }

    .status-sold {
        color: #687b90;
        background: #e9eef3;
    }

    .status-rented {
        color: #4b83bb;
        background: #e4f0fb;
    }

    .status-inactive {
        color: #a65a58;
        background: #fbe9e7;
    }


    /* =========================================
   ACTION BUTTONS
========================================= */

    .property-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
    }

    .property-action {
        width: 30px;
        height: 30px;
        border: 0;
        border-radius: 7px;
        background: transparent;
        color: #8294a8;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all .2s ease;
    }

    .property-action:hover {
        background: #eaf1f5;
        color: var(--c-navy, #243c56);
    }


    /* =========================================
   DATATABLE CONTROLS
========================================= */

    .dt-container {
        color: #73869d;
        font-size: 12px;
    }

    .dt-container .dt-length,
    .dt-container .dt-search {
        display: none;
    }

    .dt-container .dt-info {
        padding-top: 18px;
        color: #7b8ea2;
        font-size: 12px;
    }

    .dt-container .dt-paging {
        padding-top: 14px;
    }

    .dt-container .dt-paging-button {
        border: 1px solid #dce5e9 !important;
        background: #fff !important;
        color: #51677f !important;
        border-radius: 7px !important;
        margin-left: 4px !important;
        padding: 6px 11px !important;
        font-size: 12px;
    }

    .dt-container .dt-paging-button.current {
        background: var(--c-navy, #243c56) !important;
        color: #fff !important;
        border-color: var(--c-navy, #243c56) !important;
    }

    .dt-container .dt-paging-button:hover {
        background: #edf3f7 !important;
        color: var(--c-navy, #243c56) !important;
    }

    .dt-container .dt-paging-button.disabled {
        opacity: .45;
    }

    .textarea-wrapper {
        position: relative;
    }

    .char-counter {
        position: absolute;
        bottom: 8px;
        right: 12px;
        font-size: 12px;
        color: #777;
        background: #fff;
        padding: 2px 5px;
        border-radius: 4px;
    }

    .char-counter.limit-reached {
        color: #dc3545;
        font-weight: 600;
    }


    /* =========================================
   MODAL
========================================= */

    .property-modal .modal-dialog {
        max-width: 760px;
    }


    .property-modal .modal-dialog.modal-xl {
        max-width: 65% !important;
        width: 65%;
    }

    .property-modal .modal-content {
        border: 0;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 25px 80px rgba(20, 40, 60, .18);
    }

    .property-modal .modal-header {
        padding: 24px;
        border-bottom: 1px solid #e3e9ed;
        display: flex;
        align-items: flex-start;
    }

    .modal-title-wrap {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .modal-icon {
        width: 46px;
        height: 46px;
        border-radius: 50%;
        background: #e7f3f0;
        color: #5e9696;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .property-modal .modal-title {
        font-family: Georgia, serif;
        color: var(--c-navy, #243c56);
        font-size: 24px;
        font-weight: 400;
        margin: 0;
    }

    .property-modal .modal-header p {
        color: #8092a5;
        font-size: 13px;
        margin: 4px 0 0;
    }

    .property-modal .modal-body {
        padding: 24px;
    }

    .property-modal .modal-footer {
        padding: 18px 24px;
        border-top: 1px solid #e3e9ed;
        gap: 8px;
    }

    .property-modal .form-label {
        color: #304963;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .required {
        color: #c0463f;
    }

    .property-modal .form-control,
    .property-modal .form-select {
        border: 1px solid #cbd9e1;
        border-radius: 9px;
        color: #314b65;
        font-size: 13px;
        min-height: 43px;
        box-shadow: none;
    }

    .property-modal textarea.form-control {
        min-height: 100px;
        resize: vertical;
    }

    .property-modal .form-control::placeholder {
        color: #9aabba;
    }

    .property-modal .form-control:focus,
    .property-modal .form-select:focus {
        border-color: #6a9fa4;
        box-shadow: 0 0 0 3px rgba(106, 159, 164, .15);
    }

    .property-modal .form-select:disabled {
        background-color: #f4f7f9;
        color: #9aabba;
    }


    /* =========================================
   CHECKBOXES
========================================= */

    .property-options {
        display: flex;
        align-items: center;
        gap: 24px;
        flex-wrap: wrap;
    }

    .property-check {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        color: #526981;
        font-size: 12px;
        cursor: pointer;
        position: relative;
    }

    .property-check input {
        position: absolute;
        opacity: 0;
    }

    .property-check .check-box {
        width: 20px;
        height: 20px;
        border: 1px solid #cbd8df;
        border-radius: 5px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: transparent;
        background: white;
        transition: .2s ease;
    }

    .property-check input:checked+.check-box {
        background: var(--c-navy, #243c56);
        border-color: var(--c-navy, #243c56);
        color: white;
    }

    .property-check input:focus-visible+.check-box {
        outline: 3px solid rgba(106, 159, 164, .25);
    }


    /* =========================================
   TOAST
========================================= */

    .property-toast {
        position: fixed;
        bottom: 25px;
        right: 25px;
        z-index: 1100;

        display: flex;
        align-items: center;
        gap: 10px;

        background: #243c56;
        color: #fff;

        padding: 14px 20px;
        border-radius: 10px;

        font-size: 13px;
        box-shadow: 0 8px 30px rgba(20, 40, 60, .18);

        opacity: 0;
        visibility: hidden;
        transform: translateY(15px);

        transition: .25s ease;
    }

    .property-toast.show {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .property-toast>i {
        color: #9bd4bd;
        font-size: 18px;
    }

    .property-toast.error>i {
        color: #ffaaa5;
    }


    /* =========================================
   RESPONSIVE
========================================= */

    @media (max-width: 767px) {

        .property-modal .modal-dialog {
            margin: 10px;
        }

        .property-modal .modal-header,
        .property-modal .modal-body,
        .property-modal .modal-footer {
            padding: 18px;
        }

        .property-modal .modal-title {
            font-size: 20px;
        }

        .property-table-wrap {
            padding: 0 10px 12px;
        }

        .property-options {
            gap: 15px;
        }

        .property-toast {
            left: 15px;
            right: 15px;
            bottom: 15px;
        }
    }
</style>
