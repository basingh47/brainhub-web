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
        // An edit counts from that day. Before days_from, this week still has the old plan: days_before
        Schema::table('habits', function (Blueprint $table) {
            $table->date('days_from')->nullable()->after('days');    // 2026-12-31, empty = never edited
            $table->json('days_before')->nullable()->after('days_from'); // [1, 3]
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('habits', function (Blueprint $table) {
            $table->dropColumn(['days_from', 'days_before']);
        });
    }
};
