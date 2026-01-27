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
        $urgentAlerts = \App\Models\Booking::with(['bookable', 'user'])
            ->whereIn('status', ['approved', 'handover_pending', 'out'])
            ->where(function($query) {
                // Bookings ending within the next hour
                $query->whereBetween('end_time', [now(), now()->addHour()])
                      // OR bookings that ended in the last 30 minutes
                      ->orWhereBetween('end_time', [now()->subMinutes(30), now()]);
            })
            ->orderBy('end_time', 'asc')
            ->get();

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
}

