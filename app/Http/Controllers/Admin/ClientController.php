<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {

            // Only Interested Enquiries are Clients
            $query = Enquiry::where('status', 'interested')
                ->latest();

            return DataTables::eloquent($query)

                ->addColumn('name', function ($row) {
                    return '
                        <div class="fw-semibold">' . e($row->name) . '</div>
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
                        <span title="' . e($row->message) . '">
                            ' . e(Str::limit($row->message, 45)) . '
                        </span>
                    ';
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
                                onclick="openShowModal(\'' . base64_encode($row->id) . '\')"
                                title="View Client">
                                <i class="bi bi-eye"></i>
                            </button>

                        </div>
                    ';
                })

                ->rawColumns([
                    'name',
                    'message',
                    'approval',
                    'actions',
                ])

                ->toJson();
        }

        // Total Interested Clients
        $totalClients = Enquiry::where('status', 'interested')->count();

        // Approved Clients
        $approvedClients = Enquiry::where('status', 'interested')
            ->where('approval', true)
            ->count();

        // Not Approved Clients
        $pendingApproval = Enquiry::where('status', 'interested')
            ->where('approval', false)
            ->count();

        return view('admin.client.index', compact(
            'totalClients',
            'approvedClients',
            'pendingApproval'
        ));
    }

    public function show($id)
    {
        $id = base64_decode($id);

        $client = Enquiry::where('id', $id)
            ->where('status', 'interested')
            ->first();

        if ($client) {
            return response()->json([
                'status' => true,
                'data' => $client,
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Client not found!',
        ], 404);
    }
}