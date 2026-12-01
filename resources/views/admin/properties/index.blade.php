@extends('admin.app')

@section('section_name', 'Properties')
@push('css')
    @include('admin.properties.css')
@endpush
@section('content')
    <div class="page-head">
        <div>
            <h2>Property <em>management</em></h2>
            <p>Manage industrial, commercial and investment properties.</p>
        </div>

        <div class="d-flex gap-2 flex-wrap">
            <button class="btnx" id="addProperty">
                <i class="bi bi-plus-lg"></i>
                Add property
            </button>
        </div>
    </div>


    <div class="tabs-x mb-3" id="propertyTabs">

        <button class="tab-x active" data-status="">
            All <b id="countAll">{{ $counts['all'] }}</b>
        </button>

        <button class="tab-x" data-status="available">
            Available <b id="countAvailable">{{ $counts['available'] }}</b>
        </button>

        <button class="tab-x" data-status="reserved">
            Reserved <b id="countReserved">{{ $counts['reserved'] }}</b>
        </button>

        <button class="tab-x" data-status="sold">
            Sold <b id="countSold">{{ $counts['sold'] }}</b>
        </button>

        <button class="tab-x" data-status="rented">
            Rented <b id="countRented">{{ $counts['rented'] }}</b>
        </button>

    </div>


    {{-- Filters --}}
    <div class="cardx mb-3 property-filter-card">

        <div class="filters">

            <div class="fld f-search">
                <label class="lbl">Search</label>

                <div class="in-wrap">
                    <i class="bi bi-search"></i>

                    <input type="search" class="in" id="propertySearch" placeholder="Search properties..."
                        autocomplete="off">
                </div>
            </div>

            <div class="fld">
                <label class="lbl">Category</label>

                <select class="in" id="filterCategory" data-cselect>
                    <option value="">All categories</option>

                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="fld">
                <label class="lbl">Listing type</label>

                <select class="in" id="filterListing" data-cselect>
                    <option value="">All types</option>
                    <option value="sale">For sale</option>
                    <option value="rent">For rent</option>
                    <option value="sale_and_rent">Sale & rent</option>
                </select>
            </div>

            <div class="fld">
                <label class="lbl">Availability</label>

                <select class="in" id="filterAvailability" data-cselect>
                    <option value="">All statuses</option>
                    <option value="available">Available</option>
                    <option value="reserved">Reserved</option>
                    <option value="sold">Sold</option>
                    <option value="rented">Rented</option>
                </select>
            </div>

        </div>

        <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">

            <span class="small-x muted">
                <b id="propertyResultCount" style="color:var(--c-navy)">
                    0 properties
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

            <table class="table property-table w-100" id="propertiesTable">

                <thead>
                    <tr>
                        <th>Property</th>
                        <th>Location</th>
                        <th>Category</th>
                        <th>Type</th>
                        <th>Listing</th>
                        <th>Area</th>
                        <th>Price</th>
                        <th>Availability</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody></tbody>

            </table>

        </div>

    </div>


    @include('admin.properties.add-modal')


    {{-- Toast --}}
    <div class="property-toast" id="commonToast">
        <i class="bi bi-check-circle-fill"></i>
        <span id="toastMessage">Property created successfully.</span>
    </div>
@endsection


@push('js')
    @include('admin.properties.js')
@endpush
