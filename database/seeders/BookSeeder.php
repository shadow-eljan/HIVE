<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            ['title' => 'Clean Code', 'author' => 'Robert C. Martin', 'isbn' => '978-0132350884'],
            ['title' => 'The Pragmatic Programmer', 'author' => 'Andrew Hunt', 'isbn' => '978-0135957059'],
            ['title' => 'Design Patterns', 'author' => 'Erich Gamma et al.', 'isbn' => '978-0201633610'],
            ['title' => 'Automate the Boring Stuff with Python', 'author' => 'Al Sweigart', 'isbn' => '9781718503403'],
            ['title' => 'Eloquent JavaScript', 'author' => 'Marijn Haverbeke', 'isbn' => '9781718504103'],
            ['title' => 'The Alchemist', 'author' => 'Paulo Coelho', 'isbn' => '9780062315007'],
            ['title' => 'Atomic Habits', 'author' => 'James Clear', 'isbn' => '9780735211292'],
            ['title' => 'Zero to One', 'author' => 'Peter Thiel', 'isbn' => '9780804139298'],
            ['title' => 'Deep Work', 'author' => 'Cal Newport', 'isbn' => '9781455586691'],
            ['title' => 'The Lean Startup', 'author' => 'Eric Ries', 'isbn' => '9780307887894'],
            ['title' => 'Refactoring', 'author' => 'Martin Fowler', 'isbn' => '9780134757599'],
            ['title' => 'Code Complete', 'author' => 'Steve McConnell', 'isbn' => '978-0735619678'],
        ];

        foreach ($books as $book) {
            \App\Models\Book::updateOrCreate(
                ['title' => $book['title']],
                ['author' => $book['author'], 'isbn' => $book['isbn']]
            );
        }
    }
}

