<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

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
        // If it's a book, move to handover_pending (Stage 1)
        if ($booking->bookable_type === \App\Models\Book::class) {
            $booking->update(['status' => 'handover_pending']);
            return back()->with('success', 'Book request approved. Awaiting physical handover.');
        }

        $booking->update(['status' => 'approved']);
        return back()->with('success', 'Booking approved successfully.');
    }

    public function handover(Booking $booking)
    {
        // Stage 2: Physical checkout
        $booking->update(['status' => 'out']);
        return back()->with('success', 'Physical handover confirmed. Asset is now marked as OUT.');
    }

    public function reject(Booking $booking)
    {
        $booking->update(['status' => 'rejected']);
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
                fputcsv($file, [
                    $booking->id,
                    $booking->user->name,
                    $booking->bookable_type . ' #' . $booking->bookable_id,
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
}

