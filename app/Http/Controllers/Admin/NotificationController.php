<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        // Available notification types with counts
        $types = AdminNotification::select('type')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('SUM(CASE WHEN read_at IS NULL THEN 1 ELSE 0 END) as unread')
            ->groupBy('type')
            ->orderBy('type')
            ->get();

        $query = AdminNotification::query();

        // Type filter
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $notifications = $query->latest()
            ->paginate(15)
            ->withQueryString();

        $totalCount = AdminNotification::count();

        $unreadCount = AdminNotification::whereNull('read_at')
            ->count();

        return view('admin.notifications.index', compact(
            'notifications',
            'types',
            'totalCount',
            'unreadCount'
        ));
    }

    public function open($notification)
    {
        $notification = AdminNotification::findOrFail($notification);

        if (!$notification->read_at) {
            $notification->update([
                'read_at' => now(),
            ]);
        }

        $url = $notification->data['url'] ?? null;

        if ($url && str_starts_with($url, '/')) {
            return redirect($url);
        }

        return redirect()->route('admin.notifications.index');
    }


    public function markSeenAll()
    {
        AdminNotification::whereNull('read_at')
            ->update([
                'read_at' => now(),
            ]);

        return response()->json([
            'status' => true,
            'message' => 'All notifications marked as read.',
        ]);
    }

    public function destroy($id)
    {

        $notification = AdminNotification::findOrFail($id);
        // dd($notification);exit;
        $notification->delete();

        return response()->json([
            'status' => true,
            'message' => 'notofication deleted succesfully !'
        ]);
        // return redirect()->back()->with('success', 'Notification deleted successfully.');
    }
}