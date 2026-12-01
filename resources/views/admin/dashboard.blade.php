
@extends('admin.app')

@section('section_name', 'Admin Dashboard')

@section('content')

<div class="page-head">
    <div>
        <h2>Admin <em>Dashboard</em></h2>
        <p>Overview of all your enquiries and their current status.</p>
    </div>
</div>

{{-- Enquiry Statistics --}}
<div class="row g-3 mb-4">

    <div class="col-sm-6 col-xl-3">
        <div class="cardx stat-card">
            <span class="stat-ico navy">
                <i class="bi bi-chat-dots"></i>
            </span>

            <div>
                <div class="stat-val">{{ $totalEnquiries }}</div>
                <div class="stat-lbl">Total Enquiries</div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="cardx stat-card">
            <span class="stat-ico sand">
                <i class="bi bi-hourglass-split"></i>
            </span>

            <div>
                <div class="stat-val">{{ $pendingEnquiries }}</div>
                <div class="stat-lbl">Pending</div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="cardx stat-card">
            <span class="stat-ico tomato">
                <i class="bi bi-x-circle"></i>
            </span>

            <div>
                <div class="stat-val">{{ $cancelledEnquiries }}</div>
                <div class="stat-lbl">Cancelled</div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="cardx stat-card">
            <span class="stat-ico">
                <i class="bi bi-person-check"></i>
            </span>

            <div>
                <div class="stat-val">{{ $interestedEnquiries }}</div>
                <div class="stat-lbl">Interested</div>
            </div>
        </div>
    </div>

</div>

{{-- Enquiry Status Overview --}}
<div class="row g-3 mb-4">

    <div class="col-lg-5">
        <div class="cardx">
            <div class="cardx-head">
                <h3>Enquiry Status Overview</h3>
            </div>

            <div class="chart-box sm">
                <canvas id="enquiryChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Recent Enquiries --}}
    <div class="col-lg-7">
        <div class="cardx">
            <div class="cardx-head">
                <h3>Recent Enquiries</h3>

                <a href="{{ route('admin.enquiries.index') }}"
                   class="small-x fw-600">
                    View all <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="tbl-wrap">
                <table class="tbl">

                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($recentEnquiries as $enquiry)

                            <tr>
                                <td>
                                    <div class="fw-600">
                                        {{ $enquiry->name }}
                                    </div>
                                    <div class="small-x muted">
                                        {{ $enquiry->email }}
                                    </div>
                                </td>

                                <td>
                                    {{ $enquiry->phone }}
                                </td>

                                <td>
                                    @php
                                        $status = strtolower($enquiry->status ?? 'pending');

                                        $badgeClass = match($status) {
                                            'interested' => 'status-active',
                                            'pending' => 'status-reserved',
                                            default => 'status-inactive',
                                        };
                                    @endphp

                                    <span class="status-badge {{ $badgeClass }}">
                                        {{ ucfirst($status) }}
                                    </span>
                                </td>

                                <td>
                                    {{ $enquiry->created_at?->format('d M Y') }}
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="text-center py-4">
                                    No enquiries found.
                                </td>
                            </tr>

                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>
    </div>

</div>

@endsection

@push('js')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const canvas = document.getElementById('enquiryChart');

    if (!canvas || typeof Chart === 'undefined') return;

    new Chart(canvas, {
        type: 'doughnut',

        data: {
            labels: ['Pending', 'Cancelled', 'Interested'],

            datasets: [{
                data: [
                    {{ $pendingEnquiries }},
                    {{ $cancelledEnquiries }},
                    {{ $interestedEnquiries }}
                ],

                backgroundColor: [
                    '#e5b454',
                    '#a65a58',
                    '#5f8f96'
                ],

                borderWidth: 0
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

});
</script>

@endpush
