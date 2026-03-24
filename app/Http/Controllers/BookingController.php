<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Book;
use App\Models\CoworkingTable;
use App\Models\Seat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use App\Models\User;
use App\Notifications\NewBookingRequest;
use App\Notifications\BookingCancelled;
use App\Notifications\ExtensionRequested;
use App\Mail\AdminBookingRequestMail;
use Illuminate\Support\Facades\Mail;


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
        
        // Hard Cap: Operating Hours 8 AM - 6 PM
        $openTime = $start->copy()->setTime(8, 0, 0);
        $closeTime = $start->copy()->setTime(18, 0, 0);
        $end = $start->copy()->addMinutes((int)$request->duration);

        if ($start->lt($openTime) || $end->gt($closeTime)) {
            $msg = 'Bookings are only allowed between 8:00 AM and 6:00 PM.';
            return $request->ajax() ? response()->json(['status' => 'error', 'message' => $msg], 422) : back()->with('error', $msg);
        }
        
        // Hard Cap: Within 7 days of current time
        if ($start->diffInDays(now()) > 7) {
            $msg = 'You can only book within 7 days of the current time.';
            return $request->ajax() ? response()->json(['status' => 'error', 'message' => $msg], 422) : back()->with('error', $msg);
        }

        // Allow 10-minute grace period for same-day bookings
        if ($start->lt(now()->subMinutes(10))) {
            $msg = 'Start time cannot be in the past.';
            return $request->ajax() ? response()->json(['status' => 'error', 'message' => $msg], 422) : back()->with('error', $msg);
        }

        // If it's today and in the very recent past (within 10 mins), just use now() to be safe
        if ($start->isPast()) {
            $start = now()->startOfMinute();
        }

        // Hard Cap: Prevent duplicate booking of same seat
        $hasActive = Booking::where('user_id', $request->user()->id)
            ->where('bookable_type', Seat::class)
            ->where('bookable_id', $seat->id)
            ->whereIn('status', ['pending', 'approved', 'out'])
            ->exists();

        if ($hasActive) {
            $msg = 'You already have an active request or booking for this seat.';
            return $request->ajax() ? response()->json(['status' => 'error', 'message' => $msg], 422) : back()->with('error', $msg);
        }

        $end = $start->copy()->addMinutes((int)$request->duration);

        // Check for intersection with conflicting approved bookings (Seat OR its Parent Table)
        $seatConflict = Booking::where('bookable_id', $seat->id)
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

        $tableConflict = Booking::where('bookable_id', $seat->coworking_table_id)
            ->where('bookable_type', CoworkingTable::class)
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

        if ($seatConflict || $tableConflict) {
            $msg = 'Time intersects with another user (seat or table reservation).';
            return $request->ajax() ? response()->json(['status' => 'error', 'message' => $msg], 422) : back()->with('error', $msg);
        }

        try {
            $booking = Booking::create([
                'user_id'       => $request->user()->id,
                'bookable_type' => Seat::class,
                'bookable_id'   => $seat->id,
                'status'        => 'pending',
                'start_time'    => $start,
                'end_time'      => $end,
            ]);

            $admins = User::whereIn('role', ['admin', 'super_admin'])->get();
            Notification::send($admins, new NewBookingRequest($booking));

            $emailAdmins = $admins->where('notify_on_booking_request', true);
            if ($emailAdmins->isNotEmpty()) {
                Mail::to($emailAdmins)->send(new AdminBookingRequestMail($booking));
            }

            $msg = 'Seat booking request sent to admin!';
            return $request->ajax() ? response()->json(['status' => 'success', 'message' => $msg]) : back()->with('success', $msg);
        } catch (\Exception $e) {
            Log::error('Booking Error: ' . $e->getMessage());
            $msg = 'Something went wrong. Please try again.';
            return $request->ajax() ? response()->json(['status' => 'error', 'message' => $msg], 500) : back()->with('error', $msg);
        }
    }

    public function bookTable(Request $request, CoworkingTable $coworkingTable)
    {
        $request->validate([
            'date'       => ['required', 'date'],
            'start_time' => ['required'],
            'duration'   => ['required', 'integer', 'min:5', 'max:180'],
        ]);

        $start = \Carbon\Carbon::parse($request->date . ' ' . $request->start_time);

        // Hard Cap: Operating Hours 8 AM - 6 PM
        $openTime = $start->copy()->setTime(8, 0, 0);
        $closeTime = $start->copy()->setTime(18, 0, 0);
        $end = $start->copy()->addMinutes((int)$request->duration);

        if ($start->lt($openTime) || $end->gt($closeTime)) {
            $msg = 'Bookings are only allowed between 8:00 AM and 6:00 PM.';
            return $request->ajax() ? response()->json(['status' => 'error', 'message' => $msg], 422) : back()->with('error', $msg);
        }

        // Hard Cap: Within 7 days of current time
        if ($start->diffInDays(now()) > 7) {
            $msg = 'You can only book within 7 days of the current time.';
            return $request->ajax() ? response()->json(['status' => 'error', 'message' => $msg], 422) : back()->with('error', $msg);
        }

        // Allow 10-minute grace period for same-day bookings
        if ($start->lt(now()->subMinutes(10))) {
            $msg = 'Start time cannot be in the past.';
            return $request->ajax() ? response()->json(['status' => 'error', 'message' => $msg], 422) : back()->with('error', $msg);
        }

        if ($start->isPast()) {
            $start = now()->startOfMinute();
        }

        // Hard Cap: Prevent duplicate booking of same table
        $hasActive = Booking::where('user_id', $request->user()->id)
            ->where('bookable_type', CoworkingTable::class)
            ->where('bookable_id', $coworkingTable->id)
            ->whereIn('status', ['pending', 'approved', 'out'])
            ->exists();

        if ($hasActive) {
            $msg = 'You already have an active request or reservation for this table.';
            return $request->ajax() ? response()->json(['status' => 'error', 'message' => $msg], 422) : back()->with('error', $msg);
        }

        $end = $start->copy()->addMinutes((int)$request->duration);

        // Check for intersection on the table itself OR any of its seats
        $tableConflict = Booking::where('bookable_id', $coworkingTable->id)
            ->where('bookable_type', CoworkingTable::class)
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
        $seatConflict = Booking::whereIn('bookable_id', $coworkingTable->seats()->pluck('id'))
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
            $msg = 'Time intersects with another user.';
            return $request->ajax() ? response()->json(['status' => 'error', 'message' => $msg], 422) : back()->with('error', $msg);
        }

        try {
            // Create a booking for the table itself
            $booking = Booking::create([
                'user_id'       => $request->user()->id,
                'bookable_type' => CoworkingTable::class,
                'bookable_id'   => $coworkingTable->id,
                'status'        => 'pending',
                'start_time'    => $start,
                'end_time'      => $end,
            ]);

            $admins = User::whereIn('role', ['admin', 'super_admin'])->get();
            Notification::send($admins, new NewBookingRequest($booking));

            $emailAdmins = $admins->where('notify_on_booking_request', true);
            if ($emailAdmins->isNotEmpty()) {
                Mail::to($emailAdmins)->send(new AdminBookingRequestMail($booking));
            }

            $msg = 'Full table reservation request sent!';
            return $request->ajax() ? response()->json(['status' => 'success', 'message' => $msg]) : back()->with('success', $msg);
        } catch (\Exception $e) {
            $msg = 'Table booking failed.';
            return $request->ajax() ? response()->json(['status' => 'error', 'message' => $msg], 500) : back()->with('error', $msg);
        }
    }

    public function bookBook(Request $request, Book $book)
    {
        // Hard Cap: Phone number required
        if (!$request->user()->phone) {
            $msg = 'Please update your profile with a phone number to borrow books.';
            return $request->ajax() 
                ? response()->json(['status' => 'error', 'message' => $msg, 'redirect_to_profile' => true], 422) 
                : redirect()->route('profile.show')->with('error', $msg);
        }

        // Handle both legacy (date/time) and new (duration_days) logic
        if ($request->has('duration_days')) {
            $request->validate([
                'duration_days' => ['required', 'integer', 'min:1', 'max:7'],
                'start_date' => ['nullable', 'date', 'after_or_equal:today'],
            ]);

            // Use provided start_date or default to today
            $startDate = $request->start_date ? \Carbon\Carbon::parse($request->start_date) : now();
            
            // If starting today, don't force 9 AM if it's already past 9 AM
            if ($startDate->isToday() && now()->hour >= 9) {
                $start = now()->startOfMinute();
            } else {
                $start = $startDate->setHour(9)->setMinute(0)->setSecond(0);
            }
            $end = $start->copy()->addDays((int)$request->duration_days)->setHour(17)->setMinute(0);
        } else {
            $request->validate([
                'date'       => ['required', 'date', 'after_or_equal:today'],
                'end_date'   => ['required', 'date', 'after:date'],
                'start_time' => ['required'],
                'end_time'   => ['required'],
            ]);

            $start = \Carbon\Carbon::parse($request->date . ' ' . $request->start_time);
            $end = \Carbon\Carbon::parse($request->end_date . ' ' . $request->end_time);
        }

        // Allow 10-minute grace period for same-day bookings
        if ($start->lt(now()->subMinutes(10))) {
            $msg = 'Start time cannot be in the past.';
            return $request->ajax() ? response()->json(['status' => 'error', 'message' => $msg], 422) : back()->with('error', $msg);
        }

        if ($start->isPast()) {
            $start = now()->startOfMinute();
        }

        // Hard Cap: Max borrowing time 1 week
        if ($end->diffInDays($start) > 7) {
            $msg = 'Maximum borrowing duration is 1 week.';
            return $request->ajax() ? response()->json(['status' => 'error', 'message' => $msg], 422) : back()->with('error', $msg);
        }

        // Hard Cap: Prevent duplicate borrowing of same book
        $hasActive = Booking::where('user_id', $request->user()->id)
            ->where('bookable_type', Book::class)
            ->where('bookable_id', $book->id)
            ->whereIn('status', ['pending', 'approved', 'out', 'handover_pending'])
            ->exists();

        if ($hasActive) {
            $msg = 'You already have an active request or borrowing for this book.';
            return $request->ajax() ? response()->json(['status' => 'error', 'message' => $msg], 422) : back()->with('error', $msg);
        }

        // Check for 3 Virtual Books limit
        if ($book->type === 'Virtual') {
            $activeVirtualCount = Booking::where('user_id', $request->user()->id)
                ->where('bookable_type', Book::class)
                ->whereHasMorph('bookable', [Book::class], function($query) {
                    $query->where('type', 'Virtual');
                })
                ->whereIn('status', ['pending', 'approved', 'out', 'handover_pending'])
                ->where(function($q) {
                    $q->whereNull('end_time')
                      ->orWhere('end_time', '>', now());
                })
                ->count();

            if ($activeVirtualCount >= 3) {
                $msg = 'You can only have up to 3 virtual books at a time. Please return one before borrowing another.';
                return $request->ajax() ? response()->json(['status' => 'error', 'message' => $msg], 422) : back()->with('error', $msg);
            }
        }

        try {
            $booking = Booking::create([
                'user_id'       => $request->user()->id,
                'bookable_type' => Book::class,
                'bookable_id'   => $book->id,
                'status'        => 'pending',
                'start_time'    => $start,
                'end_time'      => $end,
            ]);

            $admins = User::whereIn('role', ['admin', 'super_admin'])->get();
            Notification::send($admins, new NewBookingRequest($booking));

            $emailAdmins = $admins->where('notify_on_booking_request', true);
            if ($emailAdmins->isNotEmpty()) {
                Mail::to($emailAdmins)->send(new AdminBookingRequestMail($booking));
            }

            $msg = 'Book borrowing request sent to admin.';
            return $request->ajax() ? response()->json(['status' => 'success', 'message' => $msg]) : back()->with('success', $msg);
        } catch (\Exception $e) {
            $msg = 'Book borrowing failed.';
            return $request->ajax() ? response()->json(['status' => 'error', 'message' => $msg], 500) : back()->with('error', $msg);
        }
    }
    public function cancel(Request $request)
    {
        $request->validate(['booking_id' => 'required|exists:bookings,id']);
        
        $booking = Booking::where('id', $request->booking_id)
            ->where('user_id', $request->user()->id)
            ->where('status', 'pending')
            ->firstOrFail();

        // If it's a table, also cancel automated seat bookings
        if ($booking->bookable_type === CoworkingTable::class) {
            $table = $booking->bookable;
            if ($table) {
                $seatIds = $table->seats()->pluck('id');
                Booking::where('user_id', $booking->user_id)
                    ->where('bookable_type', Seat::class)
                    ->whereIn('bookable_id', $seatIds)
                    ->where('start_time', $booking->start_time)
                    ->where('status', 'approved')
                    ->update(['status' => 'cancelled']);
            }
        }

        $booking->update(['status' => 'cancelled']);

        try {
            $admins = User::whereIn('role', ['admin', 'super_admin'])->get();
            Notification::send($admins, new BookingCancelled($booking));
        } catch (\Exception $e) {
            Log::error('Cancellation Notification Error: ' . $e->getMessage());
        }

        if ($request->ajax()) {
            return response()->json(['status' => 'success', 'message' => 'Request cancelled successfully.']);
        }

        return back()->with('success', 'Request cancelled successfully.');
    }

    public function requestExtension(Request $request, Booking $booking)
    {
        // Must be the owner
        if ($booking->user_id !== $request->user()->id) {
            abort(403);
        }

        // Must be out
        if ($booking->status !== 'out' || $booking->bookable_type !== Book::class) {
            return back()->with('error', 'Only borrowed physical books can be extended.');
        }

        // Extension only allowed when 2 or fewer days remain
        $remainingDays = now()->diffInDays($booking->end_time, false);
        if ($remainingDays > 2) {
            return back()->with('error', 'Extensions can only be requested when you have 2 or fewer days remaining.');
        }

        // Cannot request if already requested at all (1 time limit)
        if ($booking->extension_requested) {
            if ($booking->extension_status === 'pending') {
                return back()->with('error', 'An extension request is already pending for this book.');
            }
            return back()->with('error', 'You can only request an extension 1 time per borrowing.');
        }

        $booking->update([
            'extension_requested' => true,
            'extension_status' => 'pending'
        ]);

        try {
            $admins = User::whereIn('role', ['admin', 'super_admin'])->get();
            Notification::send($admins, new ExtensionRequested($booking));
        } catch (\Exception $e) {
            Log::error('Extension Notification Error: ' . $e->getMessage());
        }

        if ($request->ajax()) {
            return response()->json(['status' => 'success', 'message' => 'Extension request sent to admin!']);
        }

        return back()->with('success', 'Extension request sent to admin!');
    }
}

