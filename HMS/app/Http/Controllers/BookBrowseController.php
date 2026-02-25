<?php

namespace App\Http\Controllers;

use App\Models\Book;

class BookBrowseController extends Controller
{
    public function index()
    {
        $books = Book::with('bookings')->orderBy('title')->get();



        foreach ($books as $book) {
            // Only count approved/pending handover as "active" reservations that hold stock
            // "out" items have already decremented the stock column in the DB
            $activeBookings = $book->bookings->whereIn('status', ['approved', 'handover_pending'])->count();
            $book->remaining_stock = max(0, $book->stock - $activeBookings);
        }



        $userBookings = \App\Models\Booking::where('user_id', \Illuminate\Support\Facades\Auth::id())
            ->where('bookable_type', Book::class)
            ->whereIn('status', ['pending', 'approved'])
            ->get();

        return view('user.library', compact('books', 'userBookings'));
    }
}

