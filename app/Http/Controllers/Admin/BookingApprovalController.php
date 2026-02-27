<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookingStatusMail;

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

                if (request()->ajax()) {
                    return response()->json(['status' => 'success', 'message' => 'Digital asset request approved. Member now has access.']);
                }

                return back()->with('success', 'Digital asset request approved. Member now has access.');
            }
            
            // Physical books move to handover_pending
            $booking->update(['status' => 'handover_pending']);
            
            if ($booking->user->email_notifications) {
                Mail::to($booking->user->email)->send(new BookingStatusMail($booking, 'approved'));
            }

            if (request()->ajax()) {
                return response()->json(['status' => 'success', 'message' => 'Book request approved. Awaiting physical handover.']);
            }

            return back()->with('success', 'Book request approved. Awaiting physical handover.');
        }

        $booking->update(['status' => 'approved']);

        if ($booking->user->email_notifications) {
            Mail::to($booking->user->email)->send(new BookingStatusMail($booking, 'approved'));
        }

        \App\Models\ActivityLog::log('booking_approval', 'Booking request approved', [
            'booking_id' => $booking->id,
            'member_name' => $booking->user->name
        ]);

        if (request()->ajax()) {
            return response()->json(['status' => 'success', 'message' => 'Booking approved successfully.']);
        }

        return back()->with('success', 'Booking approved successfully.');
    }

    public function handover(Booking $booking)
    {
        // Stage 2: Physical checkout
        
        // If it's a book, decrement stock (Physical only)
        if ($booking->bookable_type === \App\Models\Book::class) {
            $book = $booking->bookable;
            if ($book && $book->type === 'Physical') {
                if ($book->stock > 0) {
                    $book->decrement('stock');
                } else {
                    return back()->with('error', 'Cannot handover: Physical book is out of stock.');
                }
            }
        }

        $booking->update(['status' => 'out']);

        if ($booking->user->email_notifications) {
            Mail::to($booking->user->email)->send(new BookingStatusMail($booking, 'handover'));
        }

        \App\Models\ActivityLog::log('booking_handover', 'Resource handed over to member', [
            'booking_id' => $booking->id,
            'member_name' => $booking->user->name
        ]);
        
        if (request()->ajax()) {
            return response()->json(['status' => 'success', 'message' => 'Handover confirmed. Status updated to: OUT']);
        }

        return back()->with('success', 'Handover confirmed. Status updated to: OUT');
    }

    public function reject(Booking $booking)
    {
        $booking->update(['status' => 'rejected']);

        if ($booking->user->email_notifications) {
            Mail::to($booking->user->email)->send(new BookingStatusMail($booking, 'rejected'));
        }

        \App\Models\ActivityLog::log('booking_rejection', 'Booking request rejected', [
            'booking_id' => $booking->id,
            'member_name' => $booking->user->name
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
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['ID', 'User', 'Assets', 'Status', 'Start Time', 'End Time', 'Requested At'];

        $callback = function() use($bookings, $columns) {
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
            ->where('status', 'out')
            ->orderBy('end_time')
            ->paginate(15);

        return view('admin.returns', compact('bookings'));
    }

    public function confirmReturn(Booking $booking, Request $request)
    {
        if ($booking->status !== 'out') {
            return back()->with('error', 'Only assets marked as OUT can be returned.');
        }

        $isPardoned = $request->has('is_pardoned');
        $fineAmount = $isPardoned ? 0 : ($request->input('fine_amount') ?? $booking->calculateFine());
        $pardonReason = $request->input('pardon_reason');
        
        $booking->update([
            'status' => 'completed',
            'fine_amount' => $fineAmount,
            'is_pardoned' => $isPardoned,
            'pardon_reason' => $pardonReason
        ]);

        // Increment stock back (Physical only)
        if ($booking->bookable_type === \App\Models\Book::class) {
            $book = $booking->bookable;
            if ($book && $book->type === 'Physical') {
                $book->increment('stock');
            }
        }

        $msg = 'Return confirmed successfully.';
        if ($isPardoned) {
            $msg .= " Fine pardoned.";
        } elseif ($fineAmount > 0) {
            $msg .= " Fine recorded: NPR $fineAmount.";
        }

        if (request()->ajax()) {
            return response()->json(['status' => 'success', 'message' => $msg]);
        }

        return back()->with('success', $msg);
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
            'extension_status' => 'approved'
        ]);

        \App\Models\ActivityLog::log('extension_approved', 'Book extension approved for ' . $booking->user->name, [
            'booking_id' => $booking->id,
            'new_due_date' => $newEndTime->toDateString()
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
            'extension_status' => 'rejected'
        ]);

        if (request()->ajax()) {
            return response()->json(['status' => 'success', 'message' => 'Extension request rejected.']);
        }

        return back()->with('success', 'Extension request rejected.');
    }
}

