@extends('admin.app')

@section('section_name', 'Manage Property Locations')

@push('css')
    @include('admin.location.css')
@endpush
@section('content')
    <div class="page-head">
        <div>
            <h2>Property <em>locations</em></h2>
            <p>Manage industrial, commercial and investment location.</p>
        </div>

        <div class="d-flex gap-2 flex-wrap">
            <button class="btnx" id="addProperty">
                <i class="bi bi-plus-lg"></i>
                Add Location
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

                    <input type="search" class="in" id="propertySearch" placeholder="Search location..."
                        autocomplete="off">
                </div>
            </div>

        </div>

        <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">

            <span class="small-x muted">
                <b id="propertyResultCount" style="color:var(--c-navy)">
                    0 location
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
                        <th>Category</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody></tbody>

            </table>

        </div>

    </div>


    @include('admin.location.add-modal')


    {{-- Toast --}}
    <div class="property-toast" id="commonToast">
        <i class="bi bi-check-circle-fill"></i>
        <span id="toastMessage">Property created successfully.</span>
    </div>
@endsection


@push('js')
    @include('admin.location.js')
@endpush
