<?php

namespace Tests\Feature\Habits;

use App\Models\Habit;
use App\Models\User;
use App\Support\HabitSheet;
use App\Support\Week;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// What the boxes of one week show, and the counts
class HabitSheetTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    // "Today" is always Thursday 31 December 2026. The week is 28 December to 3 January
    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-12-31 12:00:00');
        $this->user = User::factory()->create();
    }

    public function test_every_kind_of_box(): void
    {
        $habit = $this->habit(['days' => [1, 2, 4, 5]]); // Mon, Tue, Thu, Fri
        $habit->ticks()->create(['date' => '2026-12-28']);

        $this->assertSame(
            ['done', 'missed', 'off', 'open', 'future', 'off', 'off'],
            $this->boxes(),
        );
    }

    public function test_it_counts_done_and_planned_until_today(): void
    {
        $this->tick($this->habit(['name' => 'Gym', 'days' => [1, 3, 5]]), ['2026-12-28', '2026-12-30']);
        $this->tick($this->habit(['name' => 'Walk']), ['2026-12-28', '2026-12-29', '2026-12-31']);

        $sheet = $this->sheet();

        $this->assertSame([2, 2], [$sheet->rows[0]['done'], $sheet->rows[0]['planned']]);
        $this->assertSame([3, 4], [$sheet->rows[1]['done'], $sheet->rows[1]['planned']]);
        $this->assertSame([5, 6], [$sheet->done, $sheet->planned]);
    }

    public function test_a_new_habit_has_no_missed_days_before_it_started(): void
    {
        $this->habit(['starts_on' => '2026-12-31']);

        $this->assertSame(['off', 'off', 'off', 'open', 'future', 'future', 'future'], $this->boxes());
    }

    public function test_a_new_week_starts_empty_with_the_same_habits(): void
    {
        $this->tick($this->habit(['name' => 'Gym']), ['2026-12-28', '2026-12-31']);

        $this->travelTo('2027-01-04 12:00:00'); // next Monday

        $this->assertSame('Gym', $this->sheet()->rows[0]['habit']->name);
        $this->assertSame(['open', 'future', 'future', 'future', 'future', 'future', 'future'], $this->boxes());
    }

    public function test_a_week_without_opening_the_app_is_all_missed(): void
    {
        $this->habit();

        $this->travelTo('2027-01-14 12:00:00');

        $this->assertSame(array_fill(0, 7, 'missed'), $this->boxes('2027-01-06'));
    }

    // 19:00 on Sunday in UTC is already Monday 00:30 in India
    public function test_the_week_changes_at_midnight_in_india(): void
    {
        $this->travelTo('2027-01-03 18:00:00');
        $this->assertSame('2026-12-28', (new Week)->monday->toDateString());

        $this->travelTo('2027-01-03 19:00:00');
        $this->assertSame('2027-01-04', (new Week)->monday->toDateString());
    }

    public function test_a_wrong_or_future_week_is_the_current_week(): void
    {
        foreach ([null, '', 'abc', '2026-13-45', '2027-06-01', ['2026-12-21']] as $date) {
            $this->assertSame('2026-12-28', (new Week($date))->monday->toDateString());
        }

        // Any day of a week works
        $this->assertSame('2026-12-21', (new Week('2026-12-24'))->monday->toDateString());
    }

    public function test_a_cross_today_counts_as_not_done(): void
    {
        $this->habit()->ticks()->create(['date' => '2026-12-31', 'is_done' => false]);

        $sheet = $this->sheet();

        $this->assertSame('missed', $sheet->rows[0]['boxes']['2026-12-31']);
        $this->assertSame([0, 4], [$sheet->done, $sheet->planned]);
        $this->assertCount(1, $sheet->todayRows());
        $this->assertFalse($sheet->allDoneToday());
    }

    public function test_a_cross_on_a_day_that_is_not_planned_any_more_is_not_shown(): void
    {
        $this->habit(['days' => [1]])->ticks()->create(['date' => '2026-12-30', 'is_done' => false]);

        $this->assertSame('off', $this->sheet()->rows[0]['boxes']['2026-12-30']);
    }

    public function test_all_done_today(): void
    {
        $this->assertFalse($this->sheet()->allDoneToday()); // no habits

        $gym = $this->habit(['days' => [1]]); // not planned today
        $this->assertFalse($this->sheet()->allDoneToday());

        $walk = $this->habit();
        $this->assertFalse($this->sheet()->allDoneToday());

        $this->tick($walk, ['2026-12-31']);
        $this->assertTrue($this->sheet()->allDoneToday());

        // An old week has no "today"
        $this->assertFalse($this->sheet('2026-12-21')->allDoneToday());
    }

    public function test_habits_are_in_the_order_they_were_added(): void
    {
        foreach (['walk', 'Gym', 'Read'] as $name) {
            $this->habit(['name' => $name]);
        }

        $this->assertSame(['walk', 'Gym', 'Read'], $this->sheet()->rows->pluck('habit.name')->all());
    }

    private function habit(array $data = []): Habit
    {
        return Habit::factory()->for($this->user)->create($data);
    }

    private function tick(Habit $habit, array $dates): void
    {
        $habit->ticks()->createMany(array_map(fn ($date) => ['date' => $date], $dates));
    }

    private function sheet(?string $week = null): HabitSheet
    {
        return new HabitSheet($this->user, new Week($week));
    }

    private function boxes(?string $week = null): array
    {
        return array_values($this->sheet($week)->rows[0]['boxes']);
    }
}
