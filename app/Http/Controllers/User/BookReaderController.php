<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Booking;
use App\Models\ReadingProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BookReaderController extends Controller
{
    public function show(Book $book)
    {
        if ($book->type !== 'Virtual') {
            return redirect()->route('user.library')->with('error', 'This book is not available in digital format.');
        }

        // Check if user has an active, non-expired booking for this book
        $hasBooking = Booking::where('user_id', Auth::id())
            ->where('bookable_type', Book::class)
            ->where('bookable_id', $book->id)
            ->whereIn('status', ['approved', 'out'])
            ->where(function($q) {
                // For virtual books, we must respect the deadline (end_time)
                $q->whereNull('end_time')
                  ->orWhere('end_time', '>', now());
            })
            ->exists();

        if (!$hasBooking) {
            return redirect()->route('user.library')->with('error', 'You must borrow this book before reading.');
        }

        $progress = ReadingProgress::firstOrCreate(
            ['user_id' => Auth::id(), 'book_id' => $book->id],
            ['last_page' => 1]
        );

        return view('user.library.read', compact('book', 'progress'));
    }

    public function saveProgress(Request $request)
    {
        $request->validate([
            'book_id'   => 'required|exists:books,id',
            'last_page' => 'required|integer|min:1',
        ]);

        ReadingProgress::updateOrCreate(
            ['user_id' => Auth::id(), 'book_id' => $request->book_id],
            ['last_page' => $request->last_page]
        );

        return response()->json(['success' => true]);
    }

    public function servePdf(Book $book)
    {
        // Check access again for the file serving
        $hasBooking = Booking::where('user_id', Auth::id())
            ->where('bookable_type', Book::class)
            ->where('bookable_id', $book->id)
            ->whereIn('status', ['approved', 'out'])
            ->where(function($q) {
                // For virtual books, we must respect the deadline (end_time)
                $q->whereNull('end_time')
                  ->orWhere('end_time', '>', now());
            })
            ->exists();

        if (!$hasBooking || !$book->pdf_path) {
            abort(403);
        }

        try {
            return Storage::disk('local')->response($book->pdf_path, null, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . basename($book->title) . '.pdf"'
            ]);
        } catch (\Exception $e) {
            \Log::error("PDF Serve Error for Book {$book->id}: " . $e->getMessage());
            abort(500, "Could not serve PDF file. Please contact administrator.");
        }
    }
}
