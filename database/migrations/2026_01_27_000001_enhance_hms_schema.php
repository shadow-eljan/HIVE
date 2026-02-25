<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('coworking_tables', function (Blueprint $table) {
            if (!Schema::hasColumn('coworking_tables', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('table_number');
            }
        });

        Schema::table('seats', function (Blueprint $table) {
            if (!Schema::hasColumn('seats', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('seat_number');
            }
        });

        Schema::table('books', function (Blueprint $table) {
            if (!Schema::hasColumn('books', 'stock')) {
                $table->integer('stock')->default(1)->after('author');
            }
        });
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
