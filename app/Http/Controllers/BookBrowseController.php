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

            if (strtolower($book->type) === 'physical') {
                $book->available_count = $book->remaining_stock;
                $book->requested_count = $book->bookings->whereIn('status', ['pending', 'approved', 'handover_pending'])->count();
                $book->borrowed_count = $book->bookings->where('status', 'out')->count();
            } else {
                $book->available_count = 0;
                $book->requested_count = 0;
                $book->borrowed_count = 0;
            }
        }



        $userBookings = \App\Models\Booking::where('user_id', \Illuminate\Support\Facades\Auth::id())
            ->whereHasMorph('bookable', [Book::class])
            ->where('bookable_type', Book::class)
            ->whereIn('status', ['pending', 'approved', 'out'])
            ->get();

        return view('user.library', compact('books', 'userBookings'));
    }

    public function show($id)
    {
        $book = Book::with('bookings')->findOrFail($id);

        $activeBookings = $book->bookings->whereIn('status', ['approved', 'handover_pending'])->count();
        $book->remaining_stock = max(0, $book->stock - $activeBookings);

        if (strtolower($book->type) === 'physical') {
            $book->available_count = $book->remaining_stock;
            $book->requested_count = $book->bookings->whereIn('status', ['pending', 'approved', 'handover_pending'])->count();
            $book->borrowed_count = $book->bookings->where('status', 'out')->count();
        } else {
            $book->available_count = 0;
            $book->requested_count = 0;
            $book->borrowed_count = 0;
        }

        $userBookings = \App\Models\Booking::where('user_id', \Illuminate\Support\Facades\Auth::id())
            ->whereHasMorph('bookable', [Book::class])
            ->where('bookable_id', $book->id)
            ->where('bookable_type', Book::class)
            ->whereIn('status', ['pending', 'approved', 'out'])
            ->get();

        return view('user.book-details', compact('book', 'userBookings'));
    }
}

