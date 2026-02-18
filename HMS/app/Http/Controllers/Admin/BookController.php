<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::withCount(['bookings as active_bookings_count' => function ($query) {
            $query->whereIn('status', ['approved', 'out', 'handover_pending']);
        }])->paginate(10);

        foreach ($books as $book) {
            $book->remaining_stock = max(0, $book->stock - $book->active_bookings_count);
        }

        return view('admin.books', compact('books'));
    }

    public function create()
    {
        return view('admin.books.create');
    }

    public function store(Request $request)
    {
        try {
            $data = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'author'      => ['required', 'string', 'max:255'],
            'type'        => ['required', 'in:Physical,Virtual'],
            'isbn'        => ['nullable', 'string', 'max:20'],
            'cover_image' => ['nullable', 'string', 'max:500'],
            'cover_file'  => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'], // 2MB max
            'stock'       => ['required_if:type,Physical', 'integer', 'min:0'],
            'pdf_file'    => ['required_if:type,Virtual', 'file', 'mimes:pdf', 'max:20480'], // 20MB max
        ]);

        if ($request->hasFile('cover_file')) {
            $data['cover_image'] = $request->file('cover_file')->store('books/covers', 'public');
        }

        if ($request->hasFile('pdf_file')) {
            $data['pdf_path'] = $request->file('pdf_file')->store('books/pdfs', 'local');
        }

        // Default stock to 0 for virtual books if not provided
        if ($data['type'] === 'Virtual') {
            $data['stock'] = $data['stock'] ?? 0;
        }

        Book::create($data);

        return redirect()->route('admin.books')->with('success', 'Book created.');
    } catch (\Illuminate\Validation\ValidationException $e) {
        \Log::error('Book Store Validation Failed: ', $e->errors());
        throw $e;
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
            'title'       => ['required', 'string', 'max:255'],
            'author'      => ['required', 'string', 'max:255'],
            'type'        => ['required', 'in:Physical,Virtual'],
            'isbn'        => ['nullable', 'string', 'max:20'],
            'cover_image' => ['nullable', 'string', 'max:500'],
            'cover_file'  => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
            'stock'       => ['required_if:type,Physical', 'integer', 'min:0'],
            'pdf_file'    => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
        ]);

        if ($request->hasFile('cover_file')) {
            // Delete old local cover if it was a file
            if ($book->cover_image && !filter_var($book->cover_image, FILTER_VALIDATE_URL)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($book->cover_image);
            }
            $data['cover_image'] = $request->file('cover_file')->store('books/covers', 'public');
        }

        if ($request->hasFile('pdf_file')) {
            // Delete old PDF if exists
            if ($book->pdf_path) {
                \Illuminate\Support\Facades\Storage::disk('local')->delete($book->pdf_path);
            }
            $data['pdf_path'] = $request->file('pdf_file')->store('books/pdfs', 'local');
        }

        if ($data['type'] === 'Virtual') {
            $data['stock'] = $data['stock'] ?? $book->stock;
        }

        $book->update($data);

    } catch (\Illuminate\Validation\ValidationException $e) {
        \Log::error('Book Update Validation Failed for ID ' . $book->id . ': ', $e->errors());
        throw $e;
    }

        return redirect()->route('admin.books')->with('success', 'Book updated.');
    }

    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()->route('admin.books')->with('success', 'Book deleted.');
    }
}

