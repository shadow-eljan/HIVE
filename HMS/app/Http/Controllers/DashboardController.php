<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $activeBookingsCount = \App\Models\Booking::where('user_id', $user->id)
            ->where('status', 'approved')
            ->where('end_time', '>', now())
            ->count();

        $borrowedBooksCount = \App\Models\Booking::where('user_id', $user->id)
            ->where('bookable_type', \App\Models\Book::class)
            ->where('status', 'approved')
            ->count();

        $pendingRequestsCount = \App\Models\Booking::where('user_id', $user->id)
            ->where('status', 'pending')
            ->count();

        $upcomingBookings = \App\Models\Booking::with('bookable')
            ->where('user_id', $user->id)
            ->whereIn('status', ['approved', 'pending'])
            ->where('end_time', '>', now())
            ->latest()
            ->take(5)
            ->get();

        $recommendedBooks = \App\Models\Book::inRandomOrder()->take(3)->get();

        return view('user.dashboard', compact(
            'user', 
            'activeBookingsCount', 
            'borrowedBooksCount', 
            'pendingRequestsCount', 
            'upcomingBookings',
            'recommendedBooks'
        ));
    }
}
