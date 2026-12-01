@extends('admin.app')
@section('section_name', 'Site Pages Management')


@push('css')
    @include('admin.pages.css')
@endpush
@section('content')
<div class="page-head">
    <div>
        <h2>Site <em>Pages</em></h2>
        <p>Manage site pages and seo conetent.</p>
    </div>

    <div class="d-flex gap-2 flex-wrap">
        <button class="btnx" id="addProperty">
            <i class="bi bi-plus-lg"></i>
            Add Pages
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

                    <input type="search" class="in" id="propertySearch" placeholder="Search faqs..."
                        autocomplete="off">
                </div>
            </div>

        </div>

        <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">

            <span class="small-x muted">
                <b id="propertyResultCount" style="color:var(--c-navy)">
                    0 faqs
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
                    <th>Status</th>
                    <th>Short Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

@include('admin.pages.add-modal')
@endsection


@push('js')
    @include('admin.pages.js')
@endpush