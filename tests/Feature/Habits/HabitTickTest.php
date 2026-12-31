<?php

namespace Tests\Feature\Habits;

use App\Models\Habit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class HabitTickTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Habit $gym;

    // Thursday 31 December 2026. Gym is Mon, Tue, Thu and Fri
    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-12-31 12:00:00');
        $this->user = User::factory()->create();
        $this->gym = Habit::factory()->for($this->user)->create(['days' => [1, 2, 4, 5]]);
        $this->actingAs($this->user);
    }

    public function test_user_can_tick_today_and_a_forgotten_day(): void
    {
        $this->put($this->url('2026-12-31'))->assertRedirect('/habits');
        $this->put($this->url('2026-12-28'))->assertRedirect('/habits');

        $this->assertDatabaseCount('habit_ticks', 2);
    }

    public function test_ticking_twice_saves_one_tick(): void
    {
        $this->put($this->url('2026-12-31'));
        $this->put($this->url('2026-12-31'))->assertSessionHasNoErrors();

        $this->assertDatabaseCount('habit_ticks', 1);
    }

    public function test_user_can_untick(): void
    {
        $this->gym->ticks()->createMany([['date' => '2026-12-28'], ['date' => '2026-12-31']]);

        $this->delete($this->url('2026-12-31'))->assertRedirect('/habits');

        $this->assertSame('2026-12-28', $this->gym->ticks()->sole()->date->toDateString());
    }

    public function test_a_tick_on_a_day_that_is_not_planned_any_more_can_be_removed(): void
    {
        $this->gym->ticks()->create(['date' => '2026-12-30']); // Wednesday

        $this->delete($this->url('2026-12-30'))->assertSessionHasNoErrors();

        $this->assertDatabaseCount('habit_ticks', 0);
    }

    #[DataProvider('wrongDays')]
    public function test_these_days_cannot_be_ticked(string $date, string $message): void
    {
        $this->put($this->url($date))->assertSessionHasErrors(['date' => $message]);

        $this->assertDatabaseCount('habit_ticks', 0);
    }

    public static function wrongDays(): array
    {
        return [
            'old week' => ['2026-12-25', 'This week is over.'],
            'tomorrow' => ['2027-01-01', 'This day is still to come.'],
            'not planned' => ['2026-12-30', 'This day is not planned.'],
            'not a date' => ['abc', 'The date field must match the format Y-m-d.'],
        ];
    }

    public function test_a_day_before_the_habit_started_cannot_be_ticked(): void
    {
        $this->gym->update(['starts_on' => '2026-12-31']);

        $this->put($this->url('2026-12-28'))->assertSessionHasErrors(['date' => 'This day is not planned.']);
    }

    public function test_an_old_tick_cannot_be_removed(): void
    {
        $this->gym->ticks()->create(['date' => '2026-12-25']);

        $this->delete($this->url('2026-12-25'))->assertSessionHasErrors(['date' => 'This week is over.']);

        $this->assertDatabaseCount('habit_ticks', 1);
    }

    public function test_user_cannot_tick_or_untick_another_users_habit(): void
    {
        $other = Habit::factory()->create();
        $other->ticks()->create(['date' => '2026-12-28']);

        $this->put("/habits/{$other->id}/ticks/2026-12-31")->assertForbidden();
        $this->delete("/habits/{$other->id}/ticks/2026-12-28")->assertForbidden();

        $this->assertDatabaseCount('habit_ticks', 1);
    }

    public function test_a_deleted_habit_cannot_be_ticked(): void
    {
        $this->gym->stop();

        $this->put($this->url('2026-12-31'))->assertNotFound();
    }

    private function url(string $date): string
    {
        return "/habits/{$this->gym->id}/ticks/{$date}";
    }
}
