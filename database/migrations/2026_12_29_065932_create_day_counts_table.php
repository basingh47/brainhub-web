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
        Schema::create('day_counts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');                             // Goa trip
            $table->string('emoji', 32)->nullable();            // ✈️, can be empty
            $table->date('date');                               // 2027-02-05
            $table->string('type');                             // left or since
            $table->boolean('repeats_yearly')->default(false);  // birthdays
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('day_counts');
    }
};
