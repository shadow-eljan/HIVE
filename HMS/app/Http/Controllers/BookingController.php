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
        $request->validate([
            'date'       => ['required', 'date'],
            'start_time' => ['required'],
            'duration'   => ['required', 'integer', 'min:5', 'max:180'],
        ]);

        $start = \Carbon\Carbon::parse($request->date . ' ' . $request->start_time);
        
        if ($start->isPast()) {
            return back()->with('error', 'Start time cannot be in the past.');
        }

        $end = $start->copy()->addMinutes((int)$request->duration);

        // Check for intersection with conflicting approved bookings
        $hasConflict = Booking::where('bookable_id', $seat->id)
            ->where('bookable_type', Seat::class)
            ->where('status', 'approved')
            ->where(function ($query) use ($start, $end) {
                $query->where(function ($q) use ($start, $end) {
                    $q->where('start_time', '>=', $start)
                      ->where('start_time', '<', $end);
                })->orWhere(function ($q) use ($start, $end) {
                    $q->where('end_time', '>', $start)
                      ->where('end_time', '<=', $end);
                })->orWhere(function ($q) use ($start, $end) {
                    $q->where('start_time', '<', $start)
                      ->where('end_time', '>', $end);
                });
            })
            ->exists();

        if ($hasConflict) {
            return back()->with('error', 'Time intersects with another user.');
        }

        try {
            Booking::create([
                'user_id'       => $request->user()->id,
                'bookable_type' => Seat::class,
                'bookable_id'   => $seat->id,
                'status'        => 'pending',
                'start_time'    => $start,
                'end_time'      => $end,
            ]);

            return back()->with('success', 'Seat booking request sent to admin!');
        } catch (\Exception $e) {
            \Log::error('Booking Error: ' . $e->getMessage());
            return back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function bookTable(Request $request, \App\Models\CoworkingTable $coworkingTable)
    {
        $request->validate([
            'date'       => ['required', 'date'],
            'start_time' => ['required'],
            'duration'   => ['required', 'integer', 'min:5', 'max:180'],
        ]);

        $start = \Carbon\Carbon::parse($request->date . ' ' . $request->start_time);

        if ($start->isPast()) {
            return back()->with('error', 'Start time cannot be in the past.');
        }

        $end = $start->copy()->addMinutes((int)$request->duration);

        // Check for intersection on the table itself OR any of its seats
        $tableConflict = Booking::where('bookable_id', $coworkingTable->id)
            ->where('bookable_type', \App\Models\CoworkingTable::class)
            ->where('status', 'approved')
            ->where(function ($query) use ($start, $end) {
                $query->whereBetween('start_time', [$start, $end])
                      ->orWhereBetween('end_time', [$start, $end])
                      ->orWhere(function($q) use ($start, $end) {
                          $q->where('start_time', '<', $start)
                            ->where('end_time', '>', $end);
                      });
            })
            ->exists();
            
        // Also check if any individual seats are booked during this time
        $seatConflict = Booking::whereIn('bookable_id', $coworkingTable->seats->pluck('id'))
            ->where('bookable_type', Seat::class)
            ->where('status', 'approved')
            ->where(function ($query) use ($start, $end) {
                $query->whereBetween('start_time', [$start, $end])
                      ->orWhereBetween('end_time', [$start, $end])
                      ->orWhere(function($q) use ($start, $end) {
                          $q->where('start_time', '<', $start)
                            ->where('end_time', '>', $end);
                      });
            })
            ->exists();

        if ($tableConflict || $seatConflict) {
            return back()->with('error', 'Time intersects with another user.');
        }

        try {
            // Create a booking for the table itself
            Booking::create([
                'user_id'       => $request->user()->id,
                'bookable_type' => \App\Models\CoworkingTable::class,
                'bookable_id'   => $coworkingTable->id,
                'status'        => 'pending',
                'start_time'    => $start,
                'end_time'      => $end,
            ]);

            return back()->with('success', 'Full table reservation request sent!');
        } catch (\Exception $e) {
            return back()->with('error', 'Table booking failed.');
        }
    }

    public function bookBook(Request $request, Book $book)
    {
        $request->validate([
            'date'       => ['required', 'date', 'after_or_equal:today'],
            'end_date'   => ['required', 'date', 'after:date'],
            'start_time' => ['required'],
            'end_time'   => ['required'],
        ]);

        Booking::create([
            'user_id'       => $request->user()->id,
            'bookable_type' => Book::class,
            'bookable_id'   => $book->id,
            'status'        => 'pending',
            'start_time'    => \Carbon\Carbon::parse($request->date . ' ' . $request->start_time),
            'end_time'      => \Carbon\Carbon::parse($request->end_date . ' ' . $request->end_time),
        ]);

        return back()->with('success', 'Book borrowing request sent to admin.');
    }
    public function cancel(Request $request)
    {
        $request->validate(['booking_id' => 'required|exists:bookings,id']);
        
        $booking = Booking::where('id', $request->booking_id)
            ->where('user_id', $request->user()->id)
            ->where('status', 'pending')
            ->firstOrFail();

        $booking->delete();

        return back()->with('success', 'Request cancelled successfully.');
    }
}

