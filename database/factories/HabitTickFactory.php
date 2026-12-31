<?php

namespace Database\Factories;

use App\Models\Habit;
use App\Models\HabitTick;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HabitTick>
 */
class HabitTickFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'habit_id' => Habit::factory(),
            'date' => '2026-12-28',
        ];
    }
}
