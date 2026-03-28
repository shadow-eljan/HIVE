<?php

namespace App\Http\Controllers;

use App\Models\CoworkingTable;
use App\Models\PlatformSetting;
use App\Models\Seat;
use App\Models\Booking;

class SeatBrowseController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $isWorkspaceLocked = PlatformSetting::get('workspace_lockdown', false);
        
        // Parse time filters or default to current time
        $date = $request->input('date', date('Y-m-d'));
        $startTime = $request->input('start_time', date('H:i'));
        $duration = $request->input('duration', 60); // Default 1 hour
        
        $requestedStart = \Carbon\Carbon::parse("$date $startTime");
        $requestedEnd = (clone $requestedStart)->addMinutes((int)$duration);

        $tables = CoworkingTable::with(['seats' => function ($query) use ($requestedStart, $requestedEnd) {
            $query->withExists(['bookings as is_booked' => function ($q) use ($requestedStart, $requestedEnd) {
                $q->whereIn('status', ['approved', 'pending', 'out'])
                  ->where('start_time', '<', $requestedEnd)
                  ->where('end_time', '>', $requestedStart);
            }]);
        }])
        ->withExists(['bookings as is_booked' => function ($q) use ($requestedStart, $requestedEnd) {
             $q->whereIn('status', ['approved', 'pending', 'out'])
               ->where('start_time', '<', $requestedEnd)
               ->where('end_time', '>', $requestedStart);
        }])
        ->get();

        foreach ($tables as $table) {
            $table->is_active = $isWorkspaceLocked ? false : ($table->is_active ?? true);
            foreach ($table->seats as $seat) {
                // If table is inactive or booked, all seats are unavailable
                if (!$table->is_active || $table->is_booked) {
                    $seat->is_booked = true;
                }
            }
        }

        $userBusySlots = [];
        if (auth()->check()) {
            $userBookings = \App\Models\Booking::where('user_id', auth()->id())
                ->whereIn('status', ['approved', 'pending', 'out', 'handover_pending'])
                ->whereDate('start_time', $date)
                ->get();
                
            foreach ($userBookings as $b) {
                $curr = $b->start_time->copy()->startOfMinute();
                $endLimit = $b->end_time->copy()->startOfMinute();
                while ($curr->lt($endLimit)) {
                    $userBusySlots[] = $curr->format('G:i');
                    $curr->addMinutes(30);
                }
            }
            $userBusySlots = array_values(array_unique($userBusySlots));
        }

        // Calculate 7-day availability map
        $availabilityMap = [];
        $totalSeatsCount = Seat::count();
        $totalDailyMinutes = $totalSeatsCount * 10 * 60; // 10h library day
        
        for ($i = 0; $i < 7; $i++) {
            $day = now()->addDays($i)->format('Y-m-d');
            $dailyBookings = Booking::whereDate('start_time', $day)
                ->whereIn('status', ['approved', 'pending', 'out', 'handover_pending'])
                ->whereIn('bookable_type', [Seat::class, CoworkingTable::class])
                ->get();
            
            $totalBookedMinutes = 0;
            foreach ($dailyBookings as $b) {
                $duration = $b->start_time->diffInMinutes($b->end_time);
                if ($b->bookable_type === CoworkingTable::class) {
                    $seatCount = $b->bookable ? $b->bookable->seats()->count() : 6; // Default to 6 if table relationship is missing
                    $totalBookedMinutes += ($duration * $seatCount);
                } else {
                    $totalBookedMinutes += $duration;
                }
            }

            $rate = ($totalDailyMinutes > 0) ? ($totalBookedMinutes / $totalDailyMinutes) : 0;
            $availabilityMap[$day] = ($rate < 0.3) ? 'high' : (($rate < 0.7) ? 'mid' : 'low');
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
                'busySlots' => $userBusySlots,
                'availabilityMap' => $availabilityMap,
                'warning' => $warning,
            ]);
        }

        return view('user.bookings', compact('tables', 'date', 'startTime', 'duration', 'warning', 'userBusySlots', 'availabilityMap'));
    }
}

