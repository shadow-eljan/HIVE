<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Redirect admins to the admin dashboard
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        
        $activeBookingsCount = \App\Models\Booking::where('user_id', $user->id)
            ->whereIn('bookable_type', [\App\Models\Seat::class, \App\Models\CoworkingTable::class])
            ->where('status', 'approved')
            ->where('end_time', '>', now())
            ->count();

        $borrowedBooksCount = \App\Models\Booking::where('user_id', $user->id)
            ->whereHasMorph('bookable', [\App\Models\Book::class])
            ->where('bookable_type', \App\Models\Book::class)
            ->whereIn('status', ['approved', 'handover_pending', 'out'])
            ->count();

        $pendingRequestsCount = \App\Models\Booking::where('user_id', $user->id)
            ->where('status', 'pending')
            ->count();

        $spaceBookings = \App\Models\Booking::with(['bookable' => function ($query) {
            $query->morphWith([
                \App\Models\Seat::class => ['table'],
            ]);
        }])
            ->where('user_id', $user->id)
            ->whereIn('status', ['approved', 'pending', 'rejected'])
            ->whereIn('bookable_type', [\App\Models\Seat::class, \App\Models\CoworkingTable::class])
            ->where('end_time', '>', now())
            ->latest()
            ->get();

        $libraryBookings = \App\Models\Booking::with('bookable')
            ->whereHasMorph('bookable', [\App\Models\Book::class])
            ->where('user_id', $user->id)
            ->whereIn('status', ['approved', 'pending', 'handover_pending', 'out', 'rejected'])
            ->where('bookable_type', \App\Models\Book::class)
            ->where('end_time', '>', now())
            ->latest()
            ->get();

        $borrowedBookIds = \App\Models\Booking::where('user_id', $user->id)
            ->whereIn('status', ['approved', 'pending', 'handover_pending', 'out'])
            ->where('bookable_type', \App\Models\Book::class)
            ->pluck('bookable_id');

        // Use current week number as seed for random order to keep it sticky for a week
        $recommendedBooks = \App\Models\Book::whereNotIn('id', $borrowedBookIds)
            ->inRandomOrder(date('W'))
            ->take(3)
            ->get();

        // New Dynamic Data for Cards
        $totalLibraryItems = \App\Models\Book::count();
        $totalUserSessions = \App\Models\Booking::where('user_id', $user->id)->count();
        
        // Count available seats (active tables, seats that aren't booked)
        $availableSeatsCount = \App\Models\Seat::whereHas('table', function($q) {
                $q->where('is_active', true);
            })
            ->where('is_booked', false)
            ->count();

        return view('user.dashboard', compact(
            'user', 
            'activeBookingsCount', 
            'borrowedBooksCount', 
            'pendingRequestsCount', 
            'spaceBookings',
            'libraryBookings',
            'recommendedBooks',
            'totalLibraryItems',
            'totalUserSessions',
            'availableSeatsCount'
        ));
    }
}
