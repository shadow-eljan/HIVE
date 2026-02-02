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

        return view('admin.dashboard', [
            'dates'  => $dates,
            'bookData' => $bookData,
            'tableData' => $tableData,
            'pendingBookingsCount' => $pendingBookingsCount,
            'totalTables' => $totalTables,
            'totalBooks' => $totalBooks
        ]);
    }

    public function alertsAPI()
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();
        
        $query = \App\Models\ActivityLog::with('user')->latest();

        // If regular admin, filter based on visibility settings
        if (!$user->isSuperAdmin()) {
            $visibleTypes = \App\Models\PlatformSetting::get('admin_notification_visibility', ['booking_request', 'booking_approval', 'booking_rejection']);
            $query->whereIn('type', $visibleTypes);
        }

        $logs = $query->take(20)->get();
        
        $formattedLogs = $logs->map(function($log) {
            $data = $log->data;
            $type = $log->type;
            
            // Default styling
            $status = ucfirst(str_replace('_', ' ', $type));
            $colorClass = 'bg-jack-grey text-charcoal';
            $icon = 'activity';

            // Custom formatting based on type
            if (str_contains($type, 'booking')) {
                $icon = str_contains($type, 'book') ? 'book' : 'table';
                if ($type === 'booking_request') $colorClass = 'bg-amber/20 text-amber';
                if (in_array($type, ['booking_approval', 'booking_handover'])) $colorClass = 'bg-green-100 text-green-700';
                if ($type === 'booking_rejection') $colorClass = 'bg-crimson/10 text-crimson';
            } elseif (in_array($type, ['login', 'logout'])) {
                $icon = 'user';
                $colorClass = $type === 'login' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-500';
            } elseif (in_array($type, ['promotion', 'demotion', 'permission_change'])) {
                $icon = 'shield';
                $colorClass = 'bg-purple-100 text-purple-700';
            }

            return [
                'id' => $log->id,
                'message' => $log->message,
                'user_name' => $log->user->name ?? 'System',
                'type' => $type,
                'icon' => $icon,
                'status_label' => $status,
                'color_class' => $colorClass,
                'time' => $log->created_at->format('h:i A'),
                'date' => $log->created_at->isToday() ? 'Today' : $log->created_at->format('M d'),
                'ago' => $log->created_at->diffForHumans(),
                'details' => $data
            ];
        });

        return response()->json($formattedLogs);
    }
}

