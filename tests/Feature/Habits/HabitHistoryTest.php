<?php

namespace Tests\Feature\Habits;

use App\Models\Habit;
use App\Models\User;
use App\Support\HabitSheet;
use App\Support\Week;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// The most important rule: an old sheet never changes, also after an edit or a delete
class HabitHistoryTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Habit $gym;

    // Thursday 31 December 2026. Gym is Mon, Wed, Fri, and was done every time last week
    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-12-31 12:00:00');
        $this->user = User::factory()->create();
        $this->gym = Habit::factory()->for($this->user)->create(['name' => 'Gym', 'days' => [1, 3, 5]]);

        foreach (['2026-12-21', '2026-12-23', '2026-12-25', '2026-12-28'] as $date) {
            $this->gym->ticks()->create(['date' => $date]);
        }
    }

    public function test_an_edit_does_not_change_old_weeks(): void
    {
        $before = $this->sheet('2026-12-21');

        $this->edit($this->gym, ['name' => 'Swimming', 'days' => [2, 4]]);

        $this->assertSame($before, $this->sheet('2026-12-21'));
        $this->assertSame(['Gym', 3, 3], array_slice($before[0], 0, 3));
    }

    public function test_an_edit_counts_from_this_monday_and_keeps_the_ticks_of_this_week(): void
    {
        $this->edit($this->gym, ['name' => 'Swimming', 'days' => [2, 4]]);

        $this->assertSame([[
            'Swimming', 1, 3, ['done', 'missed', 'off', 'open', 'off', 'off', 'off'],
        ]], $this->sheet());
    }

    public function test_a_delete_does_not_change_old_weeks(): void
    {
        $before = $this->sheet('2026-12-21');

        $this->actingAs($this->user)->delete("/habits/{$this->gym->id}");

        $this->assertSame($before, $this->sheet('2026-12-21'));
        $this->assertSame([], $this->sheet());
    }

    public function test_a_delete_keeps_the_habit_and_its_ticks_in_the_database(): void
    {
        $this->actingAs($this->user)->delete("/habits/{$this->gym->id}");

        $this->assertSame('2026-12-27', $this->gym->refresh()->ends_on->toDateString());
        $this->assertDatabaseCount('habit_ticks', 4);
    }

    public function test_a_second_edit_in_the_same_week_makes_no_extra_row(): void
    {
        $this->edit($this->gym, ['name' => 'Gym', 'days' => [2]]);
        $new = $this->user->habits()->active()->sole();

        $this->edit($new, ['name' => 'Gym', 'days' => [4]]);

        $this->assertSame([4], $new->refresh()->days);
        $this->assertDatabaseCount('habits', 2);
    }

    public function test_saving_without_a_change_makes_no_new_row(): void
    {
        $this->edit($this->gym, ['name' => 'Gym', 'days' => ['5', '1', '3']]);

        $this->assertDatabaseCount('habits', 1);
        $this->assertNull($this->gym->refresh()->ends_on);
    }

    public function test_a_habit_added_and_deleted_this_week_is_in_no_week(): void
    {
        $habit = Habit::factory()->for($this->user)->create(['name' => 'Mistake', 'starts_on' => '2026-12-29']);

        $this->actingAs($this->user)->delete("/habits/{$habit->id}");

        $this->assertSame(['Gym'], array_column($this->sheet(), 0));
        $this->assertSame(['Gym'], array_column($this->sheet('2026-12-21'), 0));
        $this->assertModelExists($habit);
    }

    public function test_there_is_no_way_back_before_the_first_habit(): void
    {
        $this->assertTrue((new HabitSheet($this->user, new Week('2026-12-07')))->hasOlderWeek());
        $this->assertFalse((new HabitSheet($this->user, new Week('2026-12-01')))->hasOlderWeek());
    }

    private function edit(Habit $habit, array $data): void
    {
        $this->actingAs($this->user)->patch("/habits/{$habit->id}", $data)->assertSessionHasNoErrors();
    }

    // A sheet as simple lists, so two sheets can be compared: name, done, planned, boxes
    private function sheet(?string $week = null): array
    {
        return (new HabitSheet($this->user, new Week($week)))->rows
            ->map(fn (array $row) => [$row['habit']->name, $row['done'], $row['planned'], array_values($row['boxes'])])
            ->all();
    }
}
