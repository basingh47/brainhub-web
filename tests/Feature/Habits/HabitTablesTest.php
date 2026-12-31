<?php

namespace Tests\Feature\Habits;

use App\Models\Habit;
use App\Models\HabitTick;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// The two tables and their rules in the database
class HabitTablesTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_habit_saves_its_days_as_a_list(): void
    {
        $user = User::factory()->create();

        $user->habits()->create(['name' => 'Gym', 'days' => [1, 3, 5], 'starts_on' => '2026-12-01']);

        $habit = $user->habits()->sole();
        $this->assertSame([1, 3, 5], $habit->days);
        $this->assertSame('2026-12-01', $habit->starts_on->toDateString());
        $this->assertNull($habit->ends_on);
    }

    public function test_a_day_can_be_ticked_only_once(): void
    {
        $habit = Habit::factory()->create();
        $habit->ticks()->create(['date' => '2026-12-28']);

        $this->expectException(UniqueConstraintViolationException::class);

        $habit->ticks()->create(['date' => '2026-12-28']);
    }

    public function test_two_habits_can_be_ticked_on_the_same_day(): void
    {
        HabitTick::factory()->count(2)->create(['date' => '2026-12-28']);

        $this->assertDatabaseCount('habit_ticks', 2);
    }

    public function test_removing_a_user_removes_their_habits_and_ticks(): void
    {
        $tick = HabitTick::factory()->create();
        $other = HabitTick::factory()->create();
        $habit = $tick->habit()->sole();

        $habit->user()->sole()->delete();

        $this->assertModelMissing($habit);
        $this->assertModelMissing($tick);
        $this->assertModelExists($other);
    }
}
