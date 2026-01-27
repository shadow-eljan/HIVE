<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            ['title' => 'Clean Code', 'author' => 'Robert C. Martin'],
            ['title' => 'The Pragmatic Programmer', 'author' => 'Andrew Hunt'],
            ['title' => 'Design Patterns', 'author' => 'Erich Gamma et al.'],
            ['title' => 'Automate the Boring Stuff with Python', 'author' => 'Al Sweigart'],
            ['title' => 'Eloquent JavaScript', 'author' => 'Marijn Haverbeke'],
            ['title' => 'The Alchemist', 'author' => 'Paulo Coelho'],
            ['title' => 'Atomic Habits', 'author' => 'James Clear'],
            ['title' => 'Zero to One', 'author' => 'Peter Thiel'],
            ['title' => 'Deep Work', 'author' => 'Cal Newport'],
            ['title' => 'The Lean Startup', 'author' => 'Eric Ries'],
            ['title' => 'Refactoring', 'author' => 'Martin Fowler'],
            ['title' => 'Code Complete', 'author' => 'Steve McConnell'],
        ];

        foreach ($books as $book) {
            \App\Models\Book::updateOrCreate(
                ['title' => $book['title']],
                ['author' => $book['author']]
            );
        }
    }
}

