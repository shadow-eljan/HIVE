<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Book;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Book::create([
            'title' => 'Sample Digital Asset',
            'author' => 'System Architect',
            'type' => 'Virtual',
            'pdf_path' => 'books/pdfs/sample_ebook.pdf',
            'cover_image' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&q=80&w=400',
            'stock' => 0
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Book::where('title', 'Sample Digital Asset')->delete();
    }
};
