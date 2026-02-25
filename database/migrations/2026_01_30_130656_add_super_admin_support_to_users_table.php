<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, modify the role column to allow super_admin
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')
                ->default('member')
                ->change();
        });

        // Add permissions JSON column for delegatable permissions
        Schema::table('users', function (Blueprint $table) {
            $table->json('permissions')->nullable()->after('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('permissions');
        });

        // Revert role column back to original
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')
                ->default('member')
                ->change();
        });
    }
};
