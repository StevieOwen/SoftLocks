<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification as AppNotification;


class NotificationController extends Controller
{
    public function notifications(Request $request)
    {
        $userId = auth()->user()->user_id;

        $query = AppNotification::where(function ($query) use ($userId) {
            $query->whereNull('user_id')
                ->orWhere('user_id', $userId);
        });

        // Filter by read status
        if ($request->filter === 'unread') {
            $query->where('is_read', false);
        } elseif ($request->filter === 'read') {
            $query->where('is_read', true);
        }

        // Search notifications
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'ILIKE', "%{$search}%")
                    ->orWhere('message', 'ILIKE', "%{$search}%")
                    ->orWhere('type', 'ILIKE', "%{$search}%");
            });
        }

        $notifications = $query->latest()->paginate(15)->withQueryString();

        // Counts for notifications visible to this user
        $visibleNotifications = AppNotification::where(function ($query) use ($userId) {
            $query->whereNull('user_id')
                ->orWhere('user_id', $userId);
        });

        $totalNotifications = (clone $visibleNotifications)->count();

        $unreadNotifications = (clone $visibleNotifications)
            ->where('is_read', false)
            ->count();

        $readNotifications = (clone $visibleNotifications)
            ->where('is_read', true)
            ->count();

        return view('manager.notifications', compact(
            'notifications',
            'totalNotifications',
            'unreadNotifications',
            'readNotifications'
        ));
    }


    public function markNotificationAsRead(AppNotification $notification)
    {
        $userId = auth()->user()->user_id;

        // Only allow access to this user's notifications or global notifications.
        abort_unless(
            $notification->user_id === null || $notification->user_id === $userId,
            403
        );

        if (!$notification->is_read) {
            $notification->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
        }

        return back()->with('success', 'Notification marked as read.');
    }


    public function markAllNotificationsAsRead()
    {
        $userId = auth()->user()->user_id;

        AppNotification::where(function ($query) use ($userId) {
            $query->whereNull('user_id')
                ->orWhere('user_id', $userId);
        })
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        return back()->with('success', 'All notifications marked as read.');
    }
}
