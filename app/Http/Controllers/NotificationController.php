<?php

namespace App\Http\Controllers;
use Illuminate\Notifications\DatabaseNotification;

class NotificationController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', DatabaseNotification::class);

        $notifications = auth()->user()
            ->notifications()
            ->latest()
            ->paginate(10);

        return view('pages.notification.index', compact('notifications'));
    }
}