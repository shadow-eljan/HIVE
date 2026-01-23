<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingApprovalController extends Controller
{
    public function index()
    {
        $bookings = Booking::with('user', 'bookable')->orderByDesc('created_at')->get();

        return view('admin.bookings.index', compact('bookings'));
    }

    public function update(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'status' => ['required', 'in:approved,rejected'],
        ]);

        $booking->update(['status' => $data['status']]);

        return back()->with('success', 'Booking updated.');
    }
}

