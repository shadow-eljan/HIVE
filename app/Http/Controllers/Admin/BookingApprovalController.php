<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookingStatusMail;
use App\Notifications\BookingApproved;
use App\Notifications\BookingRejected;
use App\Notifications\BookingHandoverReady;
use App\Notifications\BookingExtensionApproved;
use App\Notifications\BookingExtensionRejected;

class BookingApprovalController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with('user', 'bookable')->orderByDesc('created_at');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('id', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('type')) {
            switch ($request->type) {
                case 'seat':
                    $query->where('bookable_type', 'App\Models\Seat');
                    break;
                case 'coworking_table':
                    $query->where('bookable_type', 'App\Models\CoworkingTable');
                    break;
                case 'book':
                    $query->where('bookable_type', 'App\Models\Book');
                    break;
            }
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $bookings = $query->paginate(15);

        return view('admin.bookings', compact('bookings'));
    }

    public function approve(Booking $booking)
    {
        // If it's a book
        if ($booking->bookable_type === \App\Models\Book::class) {
            $book = $booking->bookable;

            // Virtual books go straight to 'out' (instant access)
            if ($book && $book->type === 'Virtual') {
                $booking->update(['status' => 'out']);

                if ($booking->user->email_notifications) {
                    Mail::to($booking->user->email)->send(new BookingStatusMail($booking, 'approved'));
                }
                $booking->user->notify(new BookingApproved($booking));

                if (request()->ajax()) {
                    return response()->json(['status' => 'success', 'message' => 'Digital asset request approved. Member now has access.']);
                }

                return back()->with('success', 'Digital asset request approved. Member now has access.');
            }

            // Physical books: move to handover_pending and set 2-day pickup deadline
            $booking->update([
                'status' => 'handover_pending',
                'expires_at' => now()->addDays(2),
            ]);

            if ($booking->user->email_notifications) {
                Mail::to($booking->user->email)->send(new BookingStatusMail($booking, 'approved'));
            }
            $booking->user->notify(new BookingHandoverReady($booking));

            if (request()->ajax()) {
                return response()->json(['status' => 'success', 'message' => 'Book request approved. Member has 2 days to collect.']);
            }

            return back()->with('success', 'Book request approved. Member has 2 days to collect.');
        }

        $booking->update(['status' => 'approved']);

        // If it's a table, automatically book all available seats
        if ($booking->bookable_type === \App\Models\CoworkingTable::class) {
            $table = $booking->bookable;
            if ($table) {
                $start = $booking->start_time;
                $end = $booking->end_time;
                
                foreach ($table->seats as $seat) {
                    // Check if seat already has an approved booking at this time
                    $hasConflict = Booking::where('bookable_id', $seat->id)
                        ->where('bookable_type', \App\Models\Seat::class)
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

                    if (!$hasConflict) {
                        Booking::create([
                            'user_id'       => $booking->user_id,
                            'bookable_type' => \App\Models\Seat::class,
                            'bookable_id'   => $seat->id,
                            'status'        => 'approved',
                            'start_time'    => $start,
                            'end_time'      => $end,
                        ]);
                    }
                }
            }
        }

        if ($booking->user->email_notifications) {
            Mail::to($booking->user->email)->send(new BookingStatusMail($booking, 'approved'));
        }
        $booking->user->notify(new BookingApproved($booking));

        \App\Models\ActivityLog::log('booking_approval', 'Booking request approved', [
            'booking_id' => $booking->id,
            'member_name' => $booking->user->name,
        ]);

        if (request()->ajax()) {
            return response()->json(['status' => 'success', 'message' => 'Booking approved successfully.']);
        }

        return back()->with('success', 'Booking approved successfully.');
    }

    /**
     * HANDOVER — called via AJAX with scanned ISBN.
     * Validates barcode, expiry, and stock before handing over.
     */
    public function handover(Request $request, Booking $booking)
    {
        $request->validate([
            'scanned_isbn' => ['required', 'string'],
        ]);

        // 1. Must be in handover_pending state
        if ($booking->status !== 'handover_pending') {
            return response()->json([
                'status' => 'error',
                'message' => 'Booking is not awaiting handover. Current status: ' . $booking->status,
            ], 422);
        }

        // 2. Check pickup deadline (expires_at)
        if ($booking->expires_at && now()->gt($booking->expires_at)) {
            // Auto-cancel the expired booking
            $booking->update(['status' => 'expired']);

            \App\Models\ActivityLog::log('booking_expired', 'Booking auto-expired: user did not collect in time', [
                'booking_id' => $booking->id,
                'member_name' => $booking->user->name,
                'expired_at' => now()->toDateTimeString(),
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Reservation has expired — the user did not collect within 2 days. Booking has been auto-cancelled.',
            ], 422);
        }

        // 3. Must be a physical book booking
        if ($booking->bookable_type !== \App\Models\Book::class) {
            return response()->json([
                'status' => 'error',
                'message' => 'Barcode scan is only valid for physical book handovers.',
            ], 422);
        }

        $book = $booking->bookable;

        if (!$book) {
            return response()->json([
                'status' => 'error',
                'message' => 'The booked resource no longer exists.',
            ], 422);
        }

        // 4. ISBN must match
        $scannedIsbn = trim($request->scanned_isbn);
        $expectedIsbn = trim($book->isbn ?? '');

        if ($scannedIsbn !== $expectedIsbn) {
            return response()->json([
                'status' => 'error',
                'message' => "Barcode mismatch! Scanned: {$scannedIsbn} — Expected: {$expectedIsbn}. Please scan the correct book.",
            ], 422);
        }

        // 5. Atomically check stock and decrement (prevents race conditions / double scan)
        $decremented = DB::transaction(function () use ($book, $booking) {
            // Re-fetch with lock to prevent concurrent handovers draining stock
            $freshBook = \App\Models\Book::lockForUpdate()->find($book->id);

            $activeOut = $freshBook->bookings()->where('status', 'out')->count();
            if (!$freshBook || ($freshBook->stock - $activeOut) <= 0) {
                return false;
            }

            $booking->update([
                'status' => 'out',
                'handed_over_at' => now(),
            ]);

            return true;
        });

        if (!$decremented) {
            return response()->json([
                'status' => 'error',
                'message' => 'Cannot complete handover: this book is out of stock.',
            ], 422);
        }

        if ($booking->user->email_notifications) {
            Mail::to($booking->user->email)->send(new BookingStatusMail($booking, 'handover'));
        }

        \App\Models\ActivityLog::log('booking_handover', 'Physical book handed over after barcode scan', [
            'booking_id' => $booking->id,
            'member_name' => $booking->user->name,
            'scanned_isbn' => $scannedIsbn,
            'handed_over_at' => now()->toDateTimeString(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Handover confirmed! Book marked as OUT.',
        ]);
    }

    public function reject(Booking $booking)
    {
        $booking->update(['status' => 'rejected']);

        if ($booking->user->email_notifications) {
            Mail::to($booking->user->email)->send(new BookingStatusMail($booking, 'rejected'));
        }
        $booking->user->notify(new BookingRejected($booking));

        \App\Models\ActivityLog::log('booking_rejection', 'Booking request rejected', [
            'booking_id' => $booking->id,
            'member_name' => $booking->user->name,
        ]);

        if (request()->ajax()) {
            return response()->json(['status' => 'success', 'message' => 'Booking rejected successfully.']);
        }

        return back()->with('success', 'Booking rejected successfully.');
    }

    public function exportCsv()
    {
        $bookings = Booking::with('user', 'bookable')->get();
        $filename = "hms_booking_history_" . date('Ymd_His') . ".csv";

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $columns = ['ID', 'User', 'Assets', 'Status', 'Start Time', 'End Time', 'Handed Over At', 'Returned At', 'Requested At'];

        $callback = function () use ($bookings, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($bookings as $booking) {
                $assetName = $booking->bookable
                    ? (method_exists($booking->bookable, 'getNameAttribute')
                        ? $booking->bookable->name
                        : ($booking->bookable->title ?? class_basename($booking->bookable_type) . ' #' . $booking->bookable_id))
                    : 'Deleted Resource';

                fputcsv($file, [
                    $booking->id,
                    $booking->user->name ?? 'N/A',
                    $assetName,
                    $booking->status,
                    $booking->start_time,
                    $booking->end_time,
                    $booking->handed_over_at,
                    $booking->returned_at,
                    $booking->created_at,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function returns(Request $request)
    {
        $bookings = Booking::with('user', 'bookable')
            ->where('bookable_type', \App\Models\Book::class)
            ->whereExists(function($q) {
                $q->select(\Illuminate\Support\Facades\DB::raw(1))
                  ->from('books')
                  ->whereColumn('books.id', 'bookings.bookable_id')
                  ->where('type', 'Physical');
            })
            ->where('status', 'out')
            ->orderBy('end_time')
            ->paginate(15);

        return view('admin.returns', compact('bookings'));
    }

    /**
     * RETURN — called via AJAX with scanned ISBN.
     * Validates barcode before accepting the return and restoring stock.
     */
    public function confirmReturn(Request $request, Booking $booking)
    {
        $request->validate([
            'scanned_isbn' => ['required', 'string'],
        ]);

        // 1. Must be in 'out' state
        if ($booking->status !== 'out') {
            return response()->json([
                'status' => 'error',
                'message' => 'Only books currently checked OUT can be returned. Current status: ' . $booking->status,
            ], 422);
        }

        // 2. Guard against double-scan
        if ($booking->returned_at !== null) {
            return response()->json([
                'status' => 'error',
                'message' => 'This book has already been returned.',
            ], 422);
        }

        // 3. Must be a physical book
        if ($booking->bookable_type !== \App\Models\Book::class) {
            return response()->json([
                'status' => 'error',
                'message' => 'Barcode scan is only valid for physical book returns.',
            ], 422);
        }

        $book = $booking->bookable;

        if (!$book) {
            return response()->json([
                'status' => 'error',
                'message' => 'The booked resource no longer exists.',
            ], 422);
        }

        // 4. ISBN must match
        $scannedIsbn = trim($request->scanned_isbn);
        $expectedIsbn = trim($book->isbn ?? '');

        if ($scannedIsbn !== $expectedIsbn) {
            return response()->json([
                'status' => 'error',
                'message' => "Barcode mismatch! Scanned: {$scannedIsbn} — Expected: {$expectedIsbn}. Please scan the correct book.",
            ], 422);
        }

        // 5. Calculate fine, update status — all in a transaction
        $fine = $booking->calculateFine();

        DB::transaction(function () use ($booking, $fine) {
            $booking->update([
                'status' => 'returned',
                'returned_at' => now(),
                'fine_amount' => $fine,
            ]);
        });

        \App\Models\ActivityLog::log('booking_returned', 'Physical book returned after barcode scan', [
            'booking_id' => $booking->id,
            'member_name' => $booking->user->name,
            'scanned_isbn' => $scannedIsbn,
            'returned_at' => now()->toDateTimeString(),
            'fine_amount' => $fine,
        ]);

        $msg = 'Return confirmed! Book stock restored.';
        if ($fine > 0) {
            $msg .= " Late return fine recorded: NPR {$fine}.";
        }

        return response()->json(['status' => 'success', 'message' => $msg]);
    }

    public function approveExtension(Booking $booking)
    {
        if (!$booking->extension_requested || $booking->extension_status !== 'pending') {
            return back()->with('error', 'No pending extension request found.');
        }

        // Grant 3 additional days
        $newEndTime = $booking->end_time->addDays(3);

        $booking->update([
            'end_time' => $newEndTime,
            'extension_status' => 'approved',
        ]);
        $booking->user->notify(new BookingExtensionApproved($booking));

        \App\Models\ActivityLog::log('extension_approved', 'Book extension approved for ' . $booking->user->name, [
            'booking_id' => $booking->id,
            'new_due_date' => $newEndTime->toDateString(),
        ]);

        if (request()->ajax()) {
            return response()->json(['status' => 'success', 'message' => 'Extension approved! New due date: ' . $newEndTime->toDateString()]);
        }

        return back()->with('success', 'Extension approved! New due date: ' . $newEndTime->toDateString());
    }

    public function rejectExtension(Booking $booking)
    {
        if (!$booking->extension_requested || $booking->extension_status !== 'pending') {
            return back()->with('error', 'No pending extension request found.');
        }

        $booking->update([
            'extension_status' => 'rejected',
        ]);
        $booking->user->notify(new BookingExtensionRejected($booking));

        if (request()->ajax()) {
            return response()->json(['status' => 'success', 'message' => 'Extension request rejected.']);
        }

        return back()->with('success', 'Extension request rejected.');
    }
}
