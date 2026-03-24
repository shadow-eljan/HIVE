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
        // 1. Change to string temporarily to allow updating values
        \Illuminate\Support\Facades\Schema::table('books', function (\Illuminate\Database\Schema\Blueprint $table) {
            $table->string('type')->change();
        });

        // 2. Update existing lowercase values to capitalized/renamed versions
        \Illuminate\Support\Facades\DB::table('books')->where('type', 'physical')->update(['type' => 'Physical']);
        \Illuminate\Support\Facades\DB::table('books')->where('type', 'digital')->update(['type' => 'Virtual']);

        // 3. Change back to the correct Enum
        \Illuminate\Support\Facades\Schema::table('books', function (\Illuminate\Database\Schema\Blueprint $table) {
            $table->enum('type', ['Physical', 'Virtual'])->default('Physical')->change();
        });
    }

    public function down(): void
    {
        \Illuminate\Support\Facades\Schema::table('books', function (\Illuminate\Database\Schema\Blueprint $table) {
            $table->string('type')->change();
        });

        \Illuminate\Support\Facades\DB::table('books')->where('type', 'Physical')->update(['type' => 'physical']);
        \Illuminate\Support\Facades\DB::table('books')->where('type', 'Virtual')->update(['type' => 'digital']);

        \Illuminate\Support\Facades\Schema::table('books', function (\Illuminate\Database\Schema\Blueprint $table) {
            $table->enum('type', ['physical', 'digital'])->default('physical')->change();
        });
    }
};
