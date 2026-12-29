<?php

namespace Database\Factories;

use App\Models\DayCount;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DayCount>
 */
class DayCountFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->words(2, true),
            'emoji' => '🎂',
            'date' => '2027-02-05',
            'type' => 'left',
            'repeats_yearly' => false,
        ];
    }
}
