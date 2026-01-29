<?php

namespace App\Http\Controllers;

use App\Models\CoworkingTable;

class SeatBrowseController extends Controller
{
    public function index()
    {
        $tables = CoworkingTable::with('seats.bookings')->get();

        foreach ($tables as $table) {
            foreach ($table->seats as $seat) {
                // Dynamically override the static column with real-time check
                $seat->is_booked = $seat->isCurrentlyBooked();
            }
        }

        return view('user.bookings', compact('tables'));
    }
}

