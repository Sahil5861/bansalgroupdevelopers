<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;

class DashBoardController extends Controller
{
    public function index()
    {
        $totalEnquiries = Enquiry::count();

        $pendingEnquiries = Enquiry::where('status', 'pending')->count();

        $approvedEnquiries = Enquiry::where('status', 'approved')->count();
        $cancelledEnquiries = Enquiry::where('status', 'cancelled')->count();

        $interestedEnquiries = Enquiry::where('status', 'interested')->count();

        $recentEnquiries = Enquiry::latest()
            ->take(10)
            ->get();

        $enquiryStats = [
            'Pending' => $pendingEnquiries,
            'Approved' => $approvedEnquiries,
            'Cancelled' => $cancelledEnquiries,
            'Interested' => $interestedEnquiries,
        ];

        $presets = \App\Models\ThemePreset::where('is_active', true)
        ->orderBy('sort_order')
        ->get();

        // dd($presets);exit;

        return view('admin.dashboard', compact(
            'totalEnquiries',
            'pendingEnquiries',
            'approvedEnquiries',
            'cancelledEnquiries',
            'interestedEnquiries',
            'recentEnquiries',
            'enquiryStats'
        ));
    }
}
