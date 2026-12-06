<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserNotificationController extends Controller
{
    public function index(Request $request)
    {
        $request->user()->userNotifications()->where('is_read', false)->update(['is_read' => true]);
        $items = $request->user()->userNotifications()->with('actor')->latest('id')->paginate(30);

        return view('pages.notifications', ['items' => $items]);
    }
}
