<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with('bookings')->paginate(10);

        foreach ($books as $book) {
            $activeBookings = $book->bookings->whereIn('status', ['approved', 'out', 'handover_pending'])->count();
            $book->remaining_stock = max(0, $book->stock - $activeBookings);
        }

        return view('admin.books', compact('books'));
    }

    public function create()
    {
        return view('admin.books.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'author'      => ['required', 'string', 'max:255'],
            'cover_image' => ['nullable', 'url', 'max:500'],
            'stock'       => ['required', 'integer', 'min:0'],
        ]);

        Book::create($data);

        return redirect()->route('admin.books')->with('success', 'Book created.');
    }

    public function edit(Book $book)
    {
        return view('admin.books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'author'      => ['required', 'string', 'max:255'],
            'cover_image' => ['nullable', 'url', 'max:500'],
            'stock'       => ['required', 'integer', 'min:0'],
        ]);

        $book->update($data);

        return redirect()->route('admin.books')->with('success', 'Book updated.');
    }

    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()->route('admin.books')->with('success', 'Book deleted.');
    }
}

