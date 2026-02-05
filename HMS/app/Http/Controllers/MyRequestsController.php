<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;

class MyRequestsController extends Controller
{
    public function index(Request $request)
    {
        $bookings = Booking::with('bookable')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->limit(100)
            ->get();

        return view('user.requests', compact('bookings'));
    }
}
