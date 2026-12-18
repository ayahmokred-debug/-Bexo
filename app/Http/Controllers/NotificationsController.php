<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationsController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $unread = $user->unreadNotifications;
        $user->unreadNotifications->markAsRead();
        $notifications = $user->notifications;


        return view('notifications', compact('notifications', 'unread'), [
            'notifications' => $user->notifications
        ]);
    }
}
