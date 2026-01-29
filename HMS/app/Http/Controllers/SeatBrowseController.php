<?php

namespace App\Http\Controllers;

use App\Models\CoworkingTable;

class SeatBrowseController extends Controller
{
    public function index()
    {
        $tables = CoworkingTable::with(['seats.bookings', 'bookings'])->get();

        foreach ($tables as $table) {
            // Check table status
            $table->is_booked = $table->isCurrentlyBooked();

            foreach ($table->seats as $seat) {
                // Dynamically override the static column with real-time check
                // If the whole table is booked, the seat is effectively booked too
                $seat->is_booked = $seat->isCurrentlyBooked() || $table->is_booked;
            }
        }

        return view('user.bookings', compact('tables'));
    }
}

