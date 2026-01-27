<?php

namespace App\Http\Controllers;

use App\Models\Book;

class BookBrowseController extends Controller
{
    public function index()
    {
        $books = Book::orderBy('title')->get();
        $userBookings = \App\Models\Booking::where('user_id', auth()->id())
            ->where('bookable_type', Book::class)
            ->whereIn('status', ['pending', 'approved'])
            ->get();

        return view('user.library', compact('books', 'userBookings'));
    }
}

