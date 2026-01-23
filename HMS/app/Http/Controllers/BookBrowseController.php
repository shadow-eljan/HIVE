<?php

namespace App\Http\Controllers;

use App\Models\Book;

class BookBrowseController extends Controller
{
    public function index()
    {
        $books = Book::all();

        return view('member.books.index', compact('books'));
    }
}

