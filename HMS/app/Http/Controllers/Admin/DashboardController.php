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

        // Platform Notifications
        $urgentAlerts = $this->getRecentNotificationsData();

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
        $notifications = $this->getRecentNotificationsData();
        
        $formattedNotifications = $notifications->map(function($booking) {
            $resourceType = class_basename($booking->bookable_type);
            if (!$booking->bookable) {
                $resourceName = 'DELETED RESOURCE';
            } else {
                if ($resourceType === 'Book') {
                    $resourceName = $booking->bookable->title;
                } elseif ($resourceType === 'Seat') {
                    $resourceName = 'Seat ' . $booking->bookable->seat_number;
                } else {
                    $resourceName = 'Table ' . ($booking->bookable->table_number ?? '?');
                }
            }

            $statusLabel = match($booking->status) {
                'pending' => 'New Request',
                'approved' => 'Approved',
                'rejected' => 'Rejected',
                'out' => 'Issued',
                'handover_pending' => 'Returning',
                default => ucfirst($booking->status)
            };

            return [
                'id' => $booking->id,
                'resource_name' => $resourceName,
                'resource_type' => $resourceType,
                'user_name' => $booking->user->name,
                'status' => $statusLabel,
                'raw_status' => $booking->status,
                'time' => $booking->updated_at->format('h:i A'),
                'date' => $booking->updated_at->isToday() ? 'Today' : $booking->updated_at->format('M d'),
                'ago' => $booking->updated_at->diffForHumans()
            ];
        });

        return response()->json($formattedNotifications);
    }

    private function getRecentNotificationsData()
    {
        return \App\Models\Booking::with(['bookable', 'user'])
            ->whereIn('status', ['pending', 'approved', 'rejected', 'out', 'handover_pending'])
            ->latest('updated_at')
            ->take(10)
            ->get();
    }
}

