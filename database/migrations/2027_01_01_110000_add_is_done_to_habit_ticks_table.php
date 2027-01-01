<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // true = ✓, false = a ✗ set by the user. Every row until now was a ✓
        Schema::table('habit_ticks', function (Blueprint $table) {
            $table->boolean('is_done')->default(true)->after('date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Without the column every row means done, so a ✗ must go first
        DB::table('habit_ticks')->where('is_done', false)->delete();

        Schema::table('habit_ticks', function (Blueprint $table) {
            $table->dropColumn('is_done');
        });
    }
};
