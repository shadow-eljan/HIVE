<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Book;
use App\Models\Seat;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function bookSeat(Request $request, Seat $seat)
    {
        $data = $request->validate([
            'start_time' => ['required', 'date'],
            'end_time'   => ['required', 'date', 'after:start_time'],
        ]);

        Booking::create([
            'user_id'       => $request->user()->id,
            'bookable_type' => Seat::class,
            'bookable_id'   => $seat->id,
            'status'        => 'pending',
            'start_time'    => $data['start_time'],
            'end_time'      => $data['end_time'],
        ]);

        return back()->with('success', 'Seat booking request sent to admin.');
    }

    public function bookBook(Request $request, Book $book)
    {
        Booking::create([
            'user_id'       => $request->user()->id,
            'bookable_type' => Book::class,
            'bookable_id'   => $book->id,
            'status'        => 'pending',
        ]);

        return back()->with('success', 'Book booking request sent to admin.');
    }
}

