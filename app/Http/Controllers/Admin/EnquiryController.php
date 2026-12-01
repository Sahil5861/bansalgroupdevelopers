<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class EnquiryController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {

            $query = Enquiry::query()->latest();

            // Status Filter
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            // Approval Filter
            if ($request->filled('approval')) {
                $query->where('approval', $request->approval);
            }

            return DataTables::eloquent($query)

                ->addColumn('name', function ($row) {
                    return '
                    <div class="fw-semibold">'.e($row->name).'</div>
                ';
                })

                ->addColumn('email', function ($row) {
                    return e($row->email);
                })

                ->addColumn('phone', function ($row) {
                    return $row->phone ? e($row->phone) : '-';
                })

                ->addColumn('help', function ($row) {
                    return e($row->help);
                })

                ->addColumn('message', function ($row) {
                    return '
                    <span title="'.e($row->message).'">
                        '.e(Str::limit($row->message, 45)).'
                    </span>
                ';
                })

                ->editColumn('status', function ($row) {

                    $labels = [
                        'pending' => 'Pending',
                        'contacted' => 'Contacted',
                        'not_answered' => 'Not Answered',
                        'answered' => 'Answered',
                        'interested' => 'Interested',
                        'not_interested' => 'Not Interested',
                        'cancelled' => 'Cancelled',
                    ];

                    $label = $labels[$row->status] ?? ucfirst($row->status);

                    return '<span class="status-badge status-'.e($row->status).'">'
                        .e($label).
                    '</span>';
                })

                ->addColumn('approval', function ($row) {

                    if ($row->approval) {
                        return '<span class="status-badge status-active">Approved</span>';
                    }

                    return '<span class="status-badge status-inactive">Not Approved</span>';
                })

                ->addColumn('date', function ($row) {
                    return $row->created_at?->format('d M Y, h:i A');
                })

                ->addColumn('actions', function ($row) {

                    return '
                    <div class="property-actions">

                        <button type="button"
                            class="property-action"
                            onclick="openShowModal(\''.base64_encode($row->id).'\')"
                            title="View Enquiry">
                            <i class="bi bi-eye"></i>
                        </button>

                    </div>
                ';
                })

                ->rawColumns([
                    'name',
                    'message',
                    'status',
                    'approval',
                    'actions',
                ])

                ->toJson();
        }

        // Status Counts
        $statusCounts = Enquiry::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $counts = [
            'all' => Enquiry::count(),
            'pending' => $statusCounts['pending'] ?? 0,
            'contacted' => $statusCounts['contacted'] ?? 0,
            'not_answered' => $statusCounts['not_answered'] ?? 0,
            'answered' => $statusCounts['answered'] ?? 0,
            'interested' => $statusCounts['interested'] ?? 0,
            'not_interested' => $statusCounts['not_interested'] ?? 0,
            'cancelled' => $statusCounts['cancelled'] ?? 0,
        ];

        return view('admin.enquiries.index', compact('counts'));
    }

    public function show($id)
    {
        $id = base64_decode($id);

        $enquiry = Enquiry::where('id', $id)->first();

        if ($enquiry) {
            $enquiry->approval = true;
            $enquiry->save();

            return response()->json([
                'status' => true,
                'data' => $enquiry,
            ], 200);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Enquiry not found!',
            ], 400);
        }
    }

    public function updateStatus(Request $request)
    {

        $enquiry = Enquiry::where('id', $request->id)->first();

        if ($enquiry) {

            $current_status = $enquiry->status;
            $new_status = $request->status;

            if ($current_status == 'interested') {
                // update client
            }

            if ($new_status == 'interested') {
                // create client
            }


            $enquiry->status = $request->status;

            $enquiry->save();

            return response()->json([
                'status' => true,
                'message' => 'Enquiry updated successfully !',
            ], 200);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Enquiry not found!',
            ], 400);
        }
    }
}
