<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('coworking_tables', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('table_number');
        });

        Schema::table('seats', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('is_booked');
        });

        Schema::table('books', function (Blueprint $table) {
            $table->integer('stock')->default(1)->after('author');
        });

        // Update bookings status enum (SQLite doesn't support modifying enum easily but this is typically MySQL/Postgres logic)
        // For standard Laravel apps, we might need a fresh migration or separate logic.
        // Assuming MySQL/Postgres for enum change:
        // DB::statement("ALTER TABLE bookings MODIFY COLUMN status ENUM('pending', 'approved', 'rejected', 'handover_pending', 'out', 'returned') NOT NULL DEFAULT 'pending'");
    }

    public function down(): void
    {
        Schema::table('coworking_tables', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });

        Schema::table('seats', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });

        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn('stock');
        });
    }
};
