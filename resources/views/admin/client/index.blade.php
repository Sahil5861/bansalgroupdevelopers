
@extends('admin.app')

@section('section_name', 'Client Management')

@push('css')
    @include('admin.client.css')
@endpush

@section('content')

    <div class="page-head">
        <div>
            <h2>Client <em>management</em></h2>
            <p>Manage customers who are interested in your properties.</p>
        </div>
    </div>



    {{-- Filters --}}
    <div class="cardx mb-3">

        <div class="filters">

            <div class="fld f-search">
                <label class="lbl">Search Clients</label>

                <div class="in-wrap">
                    <i class="bi bi-search"></i>

                    <input type="search"
                           class="in"
                           id="clientSearch"
                           placeholder="Search name, email, phone..."
                           autocomplete="off">
                </div>
            </div>

        </div>

        <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">

            <span class="small-x muted">
                <b id="clientResultCount" style="color:var(--c-navy)">
                    {{ $totalClients }} clients
                </b>
            </span>

            <button class="btnx btnx-ghost btnx-sm" id="clearClientFilters">
                <i class="bi bi-x-lg"></i>
                Clear filters
            </button>

        </div>

    </div>


    {{-- DataTable --}}
    {{-- <div class="cardx property-table-card">

        <div class="property-table-wrap">

            <table class="table property-table w-100" id="propertiesTable">

                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Interested In</th>
                        <th>Message</th>
                        <th>Approval</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody></tbody>

            </table>

        </div>

    </div> --}}

    <div class="cardx property-table-card">

        <div class="property-table-wrap">

            <table class="table property-table w-100" id="propertiesTable">

                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Interested In</th>
                        <th>Message</th>
                        <th>Approval</th>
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
        <span id="toastMessage">Client updated successfully.</span>
    </div>


    {{-- Client Details Modal --}}
    <div class="modal fade property-modal"
         id="clientModal"
         tabindex="-1"
         aria-labelledby="clientModalLabel"
         aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-header">

                    <div class="modal-title-wrap">

                        <div class="modal-icon">
                            <i class="bi bi-person-vcard"></i>
                        </div>

                        <div>
                            <h5 class="modal-title" id="clientModalLabel">
                                Client Details
                            </h5>

                            <p>View client information.</p>
                        </div>

                    </div>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal">
                    </button>

                </div>


                <div class="modal-body">

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="lbl">Client Name</label>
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
                            <label class="lbl">Interested In</label>
                            <input type="text" class="in" id="showHelp" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="lbl">Approval</label>
                            <input type="text" class="in" id="showApproval" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="lbl">Submitted On</label>
                            <input type="text" class="in" id="showDate" readonly>
                        </div>

                        <div class="col-md-12">
                            <label class="lbl">Message</label>
                            <textarea class="in"
                                      id="showMessage"
                                      rows="4"
                                      readonly></textarea>
                        </div>

                    </div>

                </div>


                <div class="modal-footer">

                    <button type="button"
                            class="btnx btnx-ghost"
                            data-bs-dismiss="modal">
                        Close
                    </button>

                </div>

            </div>

        </div>

    </div>

@endsection


@push('js')
    @include('admin.client.js')
@endpush
