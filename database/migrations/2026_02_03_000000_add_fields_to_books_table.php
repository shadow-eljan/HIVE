<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->enum('type', ['Physical', 'Virtual'])->default('Physical')->after('author');
            $table->string('isbn')->nullable()->after('type');
            $table->string('pdf_path')->nullable()->after('isbn');
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn(['type', 'isbn', 'pdf_path']);
        });
    }
};
