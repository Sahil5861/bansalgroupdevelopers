@extends('admin.app')


@push('css')
    @include('admin.testimonials.css')
@endpush
@section('content')
    <div class="page-head">
        <div>
            <h2>Property <em>Testimonials</em></h2>
            <p>Manage industrial, commercial and investment location.</p>
        </div>

        <div class="d-flex gap-2 flex-wrap">
            <button class="btnx" id="addProperty">
                <i class="bi bi-plus-lg"></i>
                Add Testimonials
            </button>
        </div>
    </div>


    {{-- Filters --}}
    <div class="cardx mb-3 property-filter-card">

        <div class="filters">

            <div class="fld f-search">
                <label class="lbl">Search</label>

                <div class="in-wrap">
                    <i class="bi bi-search"></i>

                    <input type="search" class="in" id="propertySearch" placeholder="Search testimonials..."
                        autocomplete="off">
                </div>
            </div>

        </div>

        <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">

            <span class="small-x muted">
                <b id="propertyResultCount" style="color:var(--c-navy)">
                    0 testimonials
                </b>
            </span>

            <button class="btnx btnx-ghost btnx-sm" id="clearPropertyFilters">
                <i class="bi bi-x-lg"></i>
                Clear filters
            </button>

        </div>

    </div>


    {{-- DataTable --}}
    <div class="cardx property-table-card">

        <div class="property-table-wrap">

            <table class="table property-table w-100" id="locationTable">

                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody></tbody>

            </table>

        </div>

    </div>


    @include('admin.testimonials.add-modal')


    {{-- Toast --}}
    <div class="property-toast" id="commonToast">
        <i class="bi bi-check-circle-fill"></i>
        <span id="toastMessage">Property created successfully.</span>
    </div>
@endsection


@push('js')
    @include('admin.testimonials.js')
@endpush
