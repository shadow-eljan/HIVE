<?php

namespace App\Http\Controllers;

use App\Models\Book;

class BookBrowseController extends Controller
{
    public function index()
    {
        $books = Book::active()->with('bookings')->orderBy('title')->get();



        foreach ($books as $book) {
            // Match Admin Inventory Logic:
            // 1. "Active Bookings" (Borrowed) are those with status 'out'
            $activeBookingsCount = $book->bookings->where('status', 'out')->count();

            // 2. "Remaining Stock" (Available) is Stock - Active Bookings
            $book->remaining_stock = max(0, $book->stock - $activeBookingsCount);

            // 3. "Bookings" (Requested) is the count of active requests (excluding 'out')
            $totalBookingsCount = $book->bookings->whereIn('status', ['pending', 'approved', 'handover_pending'])->count();

            if (strtolower($book->type) === 'physical') {
                $book->available_count = $book->remaining_stock;
                $book->requested_count = $totalBookingsCount;
                $book->borrowed_count = $activeBookingsCount;
            } else {
                $book->available_count = 0;
                $book->requested_count = 0;
                $book->borrowed_count = 0;
            }
        }



        $userBookings = \App\Models\Booking::where('user_id', \Illuminate\Support\Facades\Auth::id())
            ->where('bookable_type', Book::class)
            ->whereIn('status', ['pending', 'approved', 'out'])
            ->where(function ($query) {
                // Choice 1: Physical books
                $query->whereExists(function ($q) {
                    $q->select(\Illuminate\Support\Facades\DB::raw(1))
                        ->from('books')
                        ->whereColumn('books.id', 'bookings.bookable_id')
                        ->where('type', 'Physical');
                })
                    // Choice 2: Virtual books that haven't expired
                    ->orWhere(function ($sq) {
                    $sq->whereExists(function ($q) {
                        $q->select(\Illuminate\Support\Facades\DB::raw(1))
                            ->from('books')
                            ->whereColumn('books.id', 'bookings.bookable_id')
                            ->where('type', 'Virtual');
                    })->where(function ($q) {
                        $q->whereNull('end_time')->orWhere('end_time', '>', now());
                    });
                });
            })
            ->get();

        return view('user.library', compact('books', 'userBookings'));
    }

    public function show($id)
    {
        $book = Book::with('bookings')->findOrFail($id);
        $bookDeleted = (bool) $book->is_deleted;

        // Match Admin Inventory Logic
        $activeBookingsCount = $book->bookings->where('status', 'out')->count();
        $book->remaining_stock = max(0, $book->stock - $activeBookingsCount);
        $totalBookingsCount = $book->bookings->whereIn('status', ['pending', 'approved', 'handover_pending'])->count();

        if (strtolower($book->type) === 'physical') {
            $book->available_count = $book->remaining_stock;
            $book->requested_count = $totalBookingsCount;
            $book->borrowed_count = $activeBookingsCount;
        } else {
            $book->available_count = 0;
            $book->requested_count = 0;
            $book->borrowed_count = 0;
        }

        $userBookings = \App\Models\Booking::where('user_id', \Illuminate\Support\Facades\Auth::id())
            ->where('bookable_id', $book->id)
            ->where('bookable_type', Book::class)
            ->whereIn('status', ['pending', 'approved', 'handover_pending', 'out'])
            ->where(function ($query) {
                $query->whereExists(function ($q) {
                    $q->select(\Illuminate\Support\Facades\DB::raw(1))
                        ->from('books')
                        ->whereColumn('books.id', 'bookings.bookable_id')
                        ->where('type', 'Physical');
                })->orWhere(function ($sq) {
                    $sq->whereExists(function ($q) {
                        $q->select(\Illuminate\Support\Facades\DB::raw(1))
                            ->from('books')
                            ->whereColumn('books.id', 'bookings.bookable_id')
                            ->where('type', 'Virtual');
                    })->where(function ($q) {
                        $q->whereNull('end_time')->orWhere('end_time', '>', now());
                    });
                });
            })
            ->get();

        return view('user.book-details', compact('book', 'userBookings', 'bookDeleted'));
    }
}

