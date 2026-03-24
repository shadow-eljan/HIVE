<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class BookController extends Controller
{
    public function fetchFromOpenLibrary($isbn)
    {
        $isbn = trim($isbn);

        // 1️⃣ Check database first
        $existingBook = Book::where('isbn', $isbn)->first();

        if ($existingBook) {
            return response()->json([
                'source' => 'database',
                'id' => $existingBook->id,
                'title' => $existingBook->title,
                'author' => $existingBook->author,
                'type' => $existingBook->type,
                'stock' => $existingBook->stock,
                'isbn' => $existingBook->isbn,
                'cover_image' => $existingBook->cover_image_url,
            ]);
        }

        // 2️⃣ Not in DB → Fetch from Open Library
        $response = Http::timeout(10)->get('https://openlibrary.org/api/books', [
            'bibkeys' => "ISBN:$isbn",
            'format' => 'json',
            'jscmd' => 'data'
        ]);

        if ($response->failed()) {
            return response()->json(['error' => 'API failed — could not reach Open Library.'], 503);
        }

        $data = $response->json();

        if (empty($data) || !isset($data["ISBN:$isbn"])) {
            return response()->json(['error' => 'Book not found in database or Open Library.'], 404);
        }

        $book = $data["ISBN:$isbn"];

        // Extract subjects/genres (up to 5)
        $genres = [];
        if (!empty($book['subjects']) && is_array($book['subjects'])) {
            $genres = array_slice(
                array_map(fn($s) => is_array($s) ? ($s['name'] ?? '') : $s, $book['subjects']),
                0,
                5
            );
            $genres = array_filter($genres);
        }

        // Extract publisher
        $publisher = '';
        if (!empty($book['publishers']) && is_array($book['publishers']) && isset($book['publishers'][0])) {
            $publisher = is_array($book['publishers'][0])
                ? ($book['publishers'][0]['name'] ?? '')
                : $book['publishers'][0];
        }

        // Extract description
        $description = '';
        if (!empty($book['excerpts']) && is_array($book['excerpts']) && isset($book['excerpts'][0]['text'])) {
            $description = substr($book['excerpts'][0]['text'], 0, 300);
        }

        return response()->json([
            'source' => 'openlibrary',
            'title' => $book['title'] ?? '',
            'author' => $book['authors'][0]['name'] ?? 'Unknown Author',
            'cover_image' => $book['cover']['large'] ?? $book['cover']['medium'] ?? null,
            'isbn' => $isbn,
            'publisher' => $publisher,
            'publish_date' => $book['publish_date'] ?? '',
            'pages' => $book['number_of_pages'] ?? null,
            'genres' => array_values($genres),
            'description' => $description,
            'url' => $book['url'] ?? null,
        ]);
    }

    public function index()
    {
        $showDeleted = request()->boolean('show_deleted', false);

        $query = Book::withCount([
            'bookings as active_bookings_count' => function ($query) {
                $query->where('status', 'out');
            },
            'bookings as total_bookings_count' => function ($query) {
                $query->whereIn('status', ['pending', 'approved', 'handover_pending', 'out']);
            }
        ]);

        if (!$showDeleted) {
            $query->active();
        } else {
            $query->where('is_deleted', true);
        }

        $books = $query->paginate(10)->appends(request()->query());

        foreach ($books as $book) {
            $book->remaining_stock = max(0, $book->stock - $book->active_bookings_count);
            $book->number_of_bookings = $book->total_bookings_count;
        }

        return view('admin.books', compact('books', 'showDeleted'));
    }

    public function create()
    {
        return view('admin.books.create');
    }

    public function store(Request $request)
    {
        try {
            $data = $request->validate([
                'title' => ['required', 'string', 'max:255'],
                'author' => ['required', 'string', 'max:255'],
                'type' => ['required', 'in:Physical,Virtual'],
                'isbn' => ['required_if:type,Physical', 'nullable', 'string', 'max:20'],
                'cover_image' => ['nullable', 'string', 'max:2048'],
                'cover_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'], // 2MB max
                'stock' => ['required_if:type,Physical', 'integer', 'min:0'],
                'pdf_file' => ['required_if:type,Virtual', 'file', 'mimes:pdf', 'max:20480'],
            ]);

            // Default values
            $data['stock'] = $data['stock'] ?? 0;

            if ($request->hasFile('cover_file')) {
                $data['cover_image'] = $request->file('cover_file')->store('books/covers', 'public');
            }

            if ($request->hasFile('pdf_file')) {
                $data['pdf_path'] = $request->file('pdf_file')->store('books/pdfs', 'local');
            }

            Book::create($data);

            if (request()->ajax()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Book created successfully.'
                ]);
            }

            return redirect()->route('admin.books')->with('success', 'Book created.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Book Store Validation Failed: ', $e->errors());
            
            if ($request->ajax() || $request->expectsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Validation failed.',
                    'errors' => $e->errors()
                ], 422);
            }

            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            \Log::error('Book Creation Failed: ' . $e->getMessage());

            if ($request->ajax() || $request->expectsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Failed to create book: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()->with('error', 'Failed to create book: ' . $e->getMessage())->withInput();
        }
    }

    public function edit(Book $book)
    {
        return view('admin.books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        try {
            $data = $request->validate([
                'title' => ['required', 'string', 'max:255'],
                'author' => ['required', 'string', 'max:255'],
                'type' => ['required', 'in:Physical,Virtual'],
                'isbn' => ['required_if:type,Physical', 'nullable', 'string', 'max:20'],
                'cover_image' => ['nullable', 'string', 'max:2048'],
                'cover_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
                'stock' => ['required_if:type,Physical', 'integer', 'min:0'],
                'pdf_file' => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
            ]);

            if ($request->hasFile('cover_file')) {
                if ($book->cover_image && !filter_var($book->cover_image, FILTER_VALIDATE_URL)) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($book->cover_image);
                }
                $data['cover_image'] = $request->file('cover_file')->store('books/covers', 'public');
            }

            if ($request->hasFile('pdf_file')) {
                if ($book->pdf_path) {
                    \Illuminate\Support\Facades\Storage::disk('local')->delete($book->pdf_path);
                }
                $data['pdf_path'] = $request->file('pdf_file')->store('books/pdfs', 'local');
            }

            if ($data['type'] === 'Virtual') {
                $data['stock'] = $data['stock'] ?? $book->stock;
            }

            $book->update($data);

            if (request()->ajax()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Book updated successfully.'
                ]);
            }

            return redirect()->route('admin.books')->with('success', 'Book updated.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Book Update Validation Failed for ID ' . $book->id . ': ', $e->errors());
            
            if ($request->ajax() || $request->expectsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Validation failed.',
                    'errors' => $e->errors()
                ], 422);
            }

            throw $e;
        } catch (\Exception $e) {
            \Log::error('Book Update Failed for ID ' . $book->id . ': ' . $e->getMessage());

            if ($request->ajax() || $request->expectsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Failed to update book: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()->with('error', 'Failed to update book: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(Book $book)
    {
        // Soft delete: mark as deleted but keep data intact
        $book->is_deleted = true;
        $book->save();

        if (request()->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Book removed from catalog successfully.'
            ]);
        }

        return redirect()->route('admin.books')->with('success', 'Book removed from catalog.');
    }

    public function restore(Book $book)
    {
        $book->is_deleted = false;
        $book->save();

        if (request()->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Book restored to catalog.'
            ]);
        }

        return redirect()->route('admin.books')->with('success', 'Book restored to catalog.');
    }

    public function borrowers(Book $book)
    {
        $borrowers = $book->bookings()
            ->with('user')
            ->where('status', 'out')
            ->orderBy('handed_over_at', 'asc')
            ->get()
            ->map(function ($booking) {
                $booking->is_overdue = $booking->end_time && now()->gt($booking->end_time);
                $booking->days_remaining = $booking->end_time
                    ? (int) now()->diffInDays($booking->end_time, false)
                    : null;
                $booking->fine = $booking->calculateFine();
                return $booking;
            });

        return view('admin.book-borrowers', compact('book', 'borrowers'));
    }
}