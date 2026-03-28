<?php

namespace App\Http\Controllers;

use App\Models\CoworkingTable;
use App\Models\PlatformSetting;

class SeatBrowseController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $tables = CoworkingTable::with(['seats.bookings', 'bookings'])->get();
        $isWorkspaceLocked = PlatformSetting::get('workspace_lockdown', false);
        
        // Parse time filters or default to current time
        $date = $request->input('date', date('Y-m-d'));
        $startTime = $request->input('start_time', date('H:i'));
        $duration = $request->input('duration', 60); // Default 1 hour
        
        $requestedStart = \Carbon\Carbon::parse("$date $startTime");
        $requestedEnd = (clone $requestedStart)->addMinutes((int)$duration);

        foreach ($tables as $table) {
            // Function to check overlap
            $isOverlap = function ($query) use ($requestedStart, $requestedEnd) {
                return $query->where('status', 'approved')
                    ->where(function ($q) use ($requestedStart, $requestedEnd) {
                        $q->whereBetween('start_time', [$requestedStart, $requestedEnd])
                          ->orWhereBetween('end_time', [$requestedStart, $requestedEnd])
                          ->orWhere(function ($q2) use ($requestedStart, $requestedEnd) {
                              $q2->where('start_time', '<', $requestedStart)
                                 ->where('end_time', '>', $requestedEnd);
                          });
                    })->exists();
            };

            // Check table status
            $table->is_active = $isWorkspaceLocked ? false : ($table->is_active ?? true);
            $table->is_booked = $isOverlap($table->bookings()->getQuery());

            foreach ($table->seats as $seat) {
                // If the whole table is booked, the seat is booked
                if ($table->is_booked || !$table->is_active) {
                    $seat->is_booked = true;
                } else {
                     $seat->is_booked = $isOverlap($seat->bookings()->getQuery());
                }
            }
        }

        // Check operating hours for UI warning
        $warning = null;
        $openTime = $requestedStart->copy()->setTime(8, 0, 0);
        $closeTime = $requestedStart->copy()->setTime(18, 0, 0);

        if ($requestedStart->lt($openTime) || $requestedEnd->gt($closeTime)) {
            $warning = "Note: The selected time is outside operating hours (8:00 AM - 6:00 PM). Bookings may be rejected.";
        }

        if ($request->expectsJson()) {
            return response()->json([
                'tables' => $tables->map(function ($table) {
                    return [
                        'id'           => $table->id,
                        'table_number' => $table->table_number,
                        'is_active'    => $table->is_active,
                        'is_booked'    => $table->is_booked,
                        'seats'        => $table->seats->map(function ($seat) {
                            return [
                                'id'          => $seat->id,
                                'seat_number' => $seat->seat_number,
                                'is_booked'   => $seat->is_booked,
                            ];
                        })->values(),
                    ];
                })->values(),
                'warning' => $warning,
            ]);
        }

        return view('user.bookings', compact('tables', 'date', 'startTime', 'duration', 'warning'));
    }
}

