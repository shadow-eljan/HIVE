<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Update existing null or empty ISBNs to a placeholder
        \Illuminate\Support\Facades\DB::table('books')
            ->whereNull('isbn')
            ->orWhere('isbn', '')
            ->update(['isbn' => 'PENDING']);

        // 2. Make the column NOT NULL
        Schema::table('books', function (Blueprint $table) {
            $table->string('isbn', 20)->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->string('isbn', 20)->nullable()->change();
        });
    }
};
