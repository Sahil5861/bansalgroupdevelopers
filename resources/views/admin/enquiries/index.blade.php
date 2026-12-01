@extends('admin.app')

@section('section_name', 'Enquiry Management')

@push('css')
    {{-- Enquiry CSS --}}
    @include('admin.enquiries.css')
@endpush

@section('content')

    <div class="page-head">
        <div>
            <h2>Enquiry <em>management</em></h2>
            <p>Manage and track all customer property enquiries.</p>
        </div>
    </div>

    {{-- Status Tabs --}}
    <div class="tabs-x mb-3" id="enquiryTabs">

        <button class="tab-x active" data-status="">
            All <b>{{ $counts['all'] }}</b>
        </button>

        <button class="tab-x" data-status="pending">
            Pending <b>{{ $counts['pending'] }}</b>
        </button>

        <button class="tab-x" data-status="contacted">
            Contacted <b>{{ $counts['contacted'] }}</b>
        </button>

        <button class="tab-x" data-status="not_answered">
            Not Answered <b>{{ $counts['not_answered'] }}</b>
        </button>

        <button class="tab-x" data-status="answered">
            Answered <b>{{ $counts['answered'] }}</b>
        </button>

        <button class="tab-x" data-status="interested">
            Interested <b>{{ $counts['interested'] }}</b>
        </button>

        <button class="tab-x" data-status="not_interested">
            Not Interested <b>{{ $counts['not_interested'] }}</b>
        </button>

        <button class="tab-x" data-status="cancelled">
            Cancelled <b>{{ $counts['cancelled'] }}</b>
        </button>

    </div>

    {{-- Filters --}}
    <div class="cardx mb-3">

        <div class="filters">

            <div class="fld f-search">
                <label class="lbl">Search</label>

                <div class="in-wrap">
                    <i class="bi bi-search"></i>
                    <input type="search" class="in" id="enquirySearch" placeholder="Search name, email, phone..."
                        autocomplete="off">
                </div>
            </div>


        </div>

        <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">

            <span class="small-x muted">
                <b id="enquiryResultCount" style="color:var(--c-navy)">
                    {{ $counts['all'] }} enquiries
                </b>
            </span>

            <button class="btnx btnx-ghost btnx-sm" id="clearEnquiryFilters">
                <i class="bi bi-x-lg"></i>
                Clear filters
            </button>

        </div>

    </div>

    {{-- DataTable --}}
    <div class="cardx property-table-card">

        <div class="property-table-wrap">

            <table class="table property-table w-100" id="enquiriesTable">

                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Help With</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody></tbody>

            </table>

        </div>

    </div>

    {{-- Toast --}}
    <div class="property-toast" id="commonToast">
        <i class="bi bi-check-circle-fill"></i>
        <span id="toastMessage">Enquiry updated successfully.</span>
    </div>


    {{-- show modal --}}
    {{-- Add Property Modal --}}
    <div class="modal fade property-modal" id="enquiryModal" tabindex="-1" aria-labelledby="enquiryModalLabel"
        aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <form id="propertyForm" enctype="multipart/form-data">

                    @csrf

                    <div class="modal-header">
                        <div class="modal-title-wrap">
                            <div class="modal-icon">
                                <i class="bi bi-envelope-open"></i>
                            </div>

                            <div>
                                <h5 class="modal-title" id="enquiryModalLabel">Enquiry Details</h5>
                                <p>View customer enquiry information.</p>
                            </div>
                        </div>

                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">

                        <div class="row g-3">

                            <div class="col-md-8">
                                <label class="lbl">Enquiry Status</label>
                                <input type="hidden" name="update_id" value="" id="update_id">
                                {{-- <input type="text" class="in" id="showStatus" readonly> --}}
                                <select name="update_status" id="update_status" data-cselect class="form-control"
                                    onchange="updateStatus(this)">

                                    <option data-icon="bi-hourglass-split text-warning" value="pending">
                                        Pending
                                    </option>

                                    <option data-icon="bi-telephone-outbound text-primary" value="contacted">
                                        Contacted
                                    </option>

                                    <option data-icon="bi-chat-square-text text-success" value="answered">
                                        Answered
                                    </option>

                                    <option data-icon="bi-telephone-x text-danger" value="not_answered">
                                        Not Answered
                                    </option>

                                    <option data-icon="bi-hand-thumbs-up text-success" value="interested">
                                        Interested
                                    </option>

                                    <option data-icon="bi-hand-thumbs-down text-secondary" value="not_interested">
                                        Not Interested
                                    </option>

                                    <option data-icon="bi-x-circle text-danger" value="cancelled">
                                        Cancelled
                                    </option>

                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="lbl">Updated On</label>
                                <input type="text" class="in" id="showUpdate" readonly>
                            </div>

                            <div class="col-md-6">
                                <label class="lbl">Customer Name</label>
                                <input type="text" class="in" id="showName" readonly>
                            </div>

                            <div class="col-md-6">
                                <label class="lbl">Email Address</label>
                                <input type="email" class="in" id="showEmail" readonly>
                            </div>

                            <div class="col-md-6">
                                <label class="lbl">Phone Number</label>
                                <input type="text" class="in" id="showPhone" readonly>
                            </div>

                            <div class="col-md-6">
                                <label class="lbl">Help With</label>
                                <input type="text" class="in" id="showHelp" readonly>
                            </div>

                            <div class="col-md-12">
                                <label class="lbl">Message</label>
                                <textarea class="in" id="showMessage" rows="4" readonly></textarea>
                            </div>



                            <div class="col-md-6">
                                <label class="lbl">Approval</label>
                                <input type="text" class="in" id="showApproval" readonly>
                            </div>

                            <div class="col-md-6">
                                <label class="lbl">Submitted On</label>
                                <input type="text" class="in" id="showDate" readonly>
                            </div>

                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btnx btnx-ghost" data-bs-dismiss="modal">
                            Close
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>

@endsection

@push('js')
    @include('admin.enquiries.js')
@endpush
