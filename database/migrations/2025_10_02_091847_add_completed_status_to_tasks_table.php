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
        // If using SQLite or MySQL enum, we need to modify the column
        Schema::table('tasks', function (Blueprint $table) {
            // Drop old enum (if needed) and add new enum with 'completed'
            $table->enum('status', ['pending', 'in-progress', 'completed'])
                  ->default('pending')
                  ->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            // Revert enum back to old values if needed
            $table->enum('status', ['pending', 'in-progress'])
                  ->default('pending')
                  ->change();
        });
    }
};
