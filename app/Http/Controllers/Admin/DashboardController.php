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

        // New Metrics
        $totalMembers = \App\Models\User::where('role', 'member')->count();
        $activeBookings = Booking::whereIn('status', ['approved', 'out'])->count();
        $totalFines = Booking::sum('fine_amount');

        // Recent Activity
        $recentActivity = \App\Models\ActivityLog::with('user')
            ->orderBy('created_at', 'desc')
            ->take(8)
            ->get();

        // Top Members
        $topMembers = \App\Models\User::where('role', 'member')
            ->withCount('bookings')
            ->orderBy('bookings_count', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'dates'  => $dates,
            'bookData' => $bookData,
            'tableData' => $tableData,
            'pendingBookingsCount' => $pendingBookingsCount,
            'totalTables' => $totalTables,
            'totalBooks' => $totalBooks,
            'totalMembers' => $totalMembers,
            'activeBookings' => $activeBookings,
            'totalFines' => $totalFines,
            'recentActivity' => $recentActivity,
            'topMembers' => $topMembers,
        ]);
    }

    public function alertsAPI()
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();
        
        $notifications = $user->notifications()->take(20)->get();
        
        $formattedNotifications = $notifications->map(function($notification) {
            $data = $notification->data;
            $type = $data['type'] ?? 'info';
            
            // Icon mapping
            $icon = 'activity';
            if (in_array($type, ['Seat', 'CoworkingTable'])) $icon = 'table';
            if ($type === 'Book') $icon = 'book';

            return [
                'id' => $notification->id,
                'message' => $data['message'] ?? 'Notification',
                'user_name' => $data['user_name'] ?? 'System',
                'type' => $type,
                'icon' => $icon,
                'status_label' => 'REQUEST',
                'color_class' => 'bg-amber/20 text-amber',
                'time' => $notification->created_at->format('h:i A'),
                'date' => $notification->created_at->isToday() ? 'Today' : $notification->created_at->format('M d'),
                'ago' => $notification->created_at->diffForHumans(),
            ];
        });

        return response()->json($formattedNotifications);
    }
}

