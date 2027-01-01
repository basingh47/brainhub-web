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
        Schema::table('habits', function (Blueprint $table) {
            $table->unsignedInteger('position')->default(0)->after('days'); // 1 = first in the list
        });

        // Until now the order was by name: start with that order, so nothing jumps
        DB::table('habits')->get(['id', 'user_id', 'name'])->groupBy('user_id')->each(function ($habits) {
            $habits->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)->values()->each(
                fn ($habit, $index) => DB::table('habits')->where('id', $habit->id)->update(['position' => $index + 1])
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('habits', function (Blueprint $table) {
            $table->dropColumn('position');
        });
    }
};
