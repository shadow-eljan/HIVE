<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class MyBooksController extends Controller
{
    public function index()
    {
        $bookings = Booking::with('bookable')
            ->where('user_id', Auth::id())
            ->where('bookable_type', Book::class)
            ->whereIn('status', ['approved', 'out', 'handover_pending'])
            ->where(function($query) {
                // Choice 1: Physical books
                $query->whereExists(function($q) {
                    $q->select(\Illuminate\Support\Facades\DB::raw(1))
                        ->from('books')
                        ->whereColumn('books.id', 'bookings.bookable_id')
                        ->where('type', 'Physical');
                })
                // Choice 2: Virtual books that haven't expired
                ->orWhere(function($sq) {
                    $sq->whereExists(function($q) {
                        $q->select(\Illuminate\Support\Facades\DB::raw(1))
                            ->from('books')
                            ->whereColumn('books.id', 'bookings.bookable_id')
                            ->where('type', 'Virtual');
                    })->where(function($q) {
                        $q->whereNull('end_time')->orWhere('end_time', '>', now());
                    });
                });
            })
            ->orderBy('end_time', 'asc')
            ->get();

        return view('user.my-books', compact('bookings'));
    }

    public function extend(Booking $booking)
    {
        // Security check
        if ($booking->user_id !== Auth::id()) {
            return back()->with('error', 'Unauthorized action.');
        }

        // Must be a physical book
        if ($booking->bookable->type !== 'Physical') {
            return back()->with('error', 'Digital assets cannot be extended.');
        }

        // Check if within 2 days of due date
        $now = now();
        $due = Carbon::parse($booking->end_time);
        $diffInDays = $now->diffInDays($due, false);

        if ($diffInDays > 2) {
            return back()->with('error', 'You can only extend the loan within 2 days of the due date.');
        }

        if ($diffInDays < 0) {
            return back()->with('error', 'The book is already overdue. Please contact admin.');
        }

        // Extend by 3 days
        $booking->update([
            'end_time' => $due->addDays(3)
        ]);

        \App\Models\ActivityLog::log('loan_extension', 'Member extended book loan', [
            'booking_id' => $booking->id,
            'book_title' => $booking->bookable->title,
            'new_due_date' => $booking->end_time->format('Y-m-d')
        ]);

        return back()->with('success', 'Loan extended by 3 days successfully!');
    }
}
