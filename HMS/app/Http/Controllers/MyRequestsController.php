<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;

class MyRequestsController extends Controller
{
    public function index(Request $request)
    {
        $oneWeekAgo = now()->subWeek();
        $bookings = Booking::with('bookable')
            ->where('user_id', $request->user()->id)
            ->where('created_at', '>=', $oneWeekAgo)
            ->latest()
            ->get();

        return view('user.requests', compact('bookings'));
    }
}
