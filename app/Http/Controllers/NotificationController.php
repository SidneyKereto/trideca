<?php

namespace App\Http\Controllers;

use App\Models\UserNotification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $r)
    {
        $notifications = UserNotification::where('user_id', $r->user()->id)
            ->latest()
            ->get();

        return view('notifications.index', compact('notifications'));
    }

    public function markRead(UserNotification $notification)
    {
        abort_unless($notification->user_id === auth()->id(), 403);
        $notification->update(['is_read' => true]);

        return back();
    }
}
