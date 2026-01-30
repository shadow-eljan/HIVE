<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;

class DashboardController extends Controller
{
    public function index()
    {
        $oneWeekAgo = now()->subWeek();
        
        // Group by day and type
        $bookStats = Booking::where('bookable_type', \App\Models\Book::class)
            ->where('created_at', '>=', $oneWeekAgo)
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->pluck('count', 'date');

        $tableStats = Booking::where('bookable_type', '!=', \App\Models\Book::class)
            ->where('created_at', '>=', $oneWeekAgo)
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->pluck('count', 'date');

        $dates = [];
        $bookData = [];
        $tableData = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $dates[] = $date;
            $bookData[] = $bookStats[$date] ?? 0;
            $tableData[] = $tableStats[$date] ?? 0;
        }

        $pendingBookingsCount = Booking::where('status', 'pending')->count();
        $totalTables = \App\Models\CoworkingTable::count();
        $totalBooks = \App\Models\Book::count();

        // Urgent Alerts - Bookings ending soon or just finished
        $urgentAlerts = $this->getUrgentAlertsData();

        return view('admin.dashboard', [
            'dates'  => $dates,
            'bookData' => $bookData,
            'tableData' => $tableData,
            'pendingBookingsCount' => $pendingBookingsCount,
            'totalTables' => $totalTables,
            'totalBooks' => $totalBooks,
            'urgentAlerts' => $urgentAlerts
        ]);
    }

    public function alertsAPI()
    {
        $alerts = $this->getUrgentAlertsData();
        
        $formattedAlerts = $alerts->map(function($alert) {
            $isFinished = $alert->end_time < now();
            $resourceType = class_basename($alert->bookable_type);
            if (!$alert->bookable) {
                $resourceName = 'DELETED RESOURCE';
            } else {
                if ($resourceType === 'Book') {
                    $resourceName = $alert->bookable->title;
                } elseif ($resourceType === 'Seat') {
                    $resourceName = 'Seat ' . $alert->bookable->seat_number . ' (Table ' . ($alert->bookable->table->table_number ?? '?') . ')';
                } else {
                    $resourceName = 'Full Table ' . ($alert->bookable->table_number ?? '?');
                }
            }

            return [
                'id' => $alert->id,
                'resource_name' => $resourceName,
                'resource_type' => $resourceType,
                'user_name' => $alert->user->name,
                'is_finished' => $isFinished,
                'time_remaining' => $isFinished 
                    ? now()->diffForHumans($alert->end_time, true) . ' ago'
                    : $alert->end_time->diffForHumans(now(), true) . ' remaining'
            ];
        });

        return response()->json($formattedAlerts);
    }

    private function getUrgentAlertsData()
    {
        return \App\Models\Booking::with(['bookable', 'user'])
            ->whereIn('status', ['approved', 'handover_pending', 'out'])
            ->where(function($query) {
                // Bookings ending within the next 5 minutes
                $query->whereBetween('end_time', [now(), now()->addMinutes(5)])
                      // OR bookings that ended in the last 2 minutes
                      ->orWhereBetween('end_time', [now()->subMinutes(2), now()]);
            })
            ->orderBy('end_time', 'asc')
            ->get();
    }
}

