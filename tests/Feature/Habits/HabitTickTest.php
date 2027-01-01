<?php

namespace Tests\Feature\Habits;

use App\Models\Habit;
use App\Models\User;
use App\Support\HabitSheet;
use App\Support\Week;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class HabitTickTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Habit $gym;

    // Thursday 31 December 2026. Gym is Mon, Wed, Thu and Fri
    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-12-31 12:00:00');
        $this->user = User::factory()->create();
        $this->gym = Habit::factory()->for($this->user)->create(['days' => [1, 3, 4, 5]]);
        $this->actingAs($this->user);
    }

    public function test_user_can_tick_today_and_yesterday(): void
    {
        $this->put($this->url('2026-12-31'))->assertRedirect('/habits');
        $this->put($this->url('2026-12-30'))->assertRedirect('/habits');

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

    public function test_user_can_set_a_cross_and_change_it_back(): void
    {
        $this->put($this->url('2026-12-31'));
        $this->put($this->url('2026-12-31'), ['is_done' => '0'])->assertSessionHasNoErrors();
        $this->assertFalse($this->gym->ticks()->sole()->is_done);

        $this->put($this->url('2026-12-31'), ['is_done' => '1']);
        $this->assertTrue($this->gym->ticks()->sole()->is_done);
    }

    public function test_a_cross_must_be_yes_or_no(): void
    {
        $this->put($this->url('2026-12-31'), ['is_done' => 'maybe'])->assertSessionHasErrors('is_done');
    }

    // Today: empty → ✓ → ✗ → empty. Each step uses the form that the page shows
    public function test_clicking_today_goes_around(): void
    {
        foreach (['done', 'missed', 'open', 'done'] as $state) {
            $this->click('2026-12-31');
            $this->assertSame($state, $this->state('2026-12-31'));
        }
    }

    // Yesterday without an answer is already ✗, so there is no empty
    public function test_clicking_yesterday_changes_between_tick_and_cross(): void
    {
        $this->assertSame('missed', $this->state('2026-12-30'));

        foreach (['done', 'missed', 'done'] as $state) {
            $this->click('2026-12-30');
            $this->assertSame($state, $this->state('2026-12-30'));
        }
    }

    public function test_on_monday_only_sunday_of_the_old_week_is_open(): void
    {
        $this->gym->update(['days' => [1, 2, 3, 4, 5, 6, 7]]);
        $this->travelTo('2027-01-04 12:00:00');

        $response = $this->get('/habits?week=2026-12-28');
        $response->assertSee('Only Sunday can still be changed');
        $response->assertSee('/ticks/2027-01-03');
        $response->assertDontSee('/ticks/2027-01-02');

        $this->from('/habits?week=2026-12-28')->put($this->url('2027-01-03'))->assertRedirect('/habits?week=2026-12-28');
        $this->assertSame('done', $this->state('2027-01-03', '2026-12-28'));
    }

    public function test_sunday_is_locked_on_monday_when_the_habit_was_changed(): void
    {
        $this->gym->update(['days' => [1, 7]]);
        $this->travelTo('2027-01-04 12:00:00');
        $this->gym->change(['name' => 'Swim', 'days' => [1, 7]]);

        $this->get('/habits?week=2026-12-28')->assertDontSee('/ticks/');
        $this->put($this->url('2027-01-03'))->assertNotFound();
    }

    public function test_a_tick_on_a_day_that_is_not_planned_any_more_can_be_removed(): void
    {
        $this->gym->update(['days' => [1]]);
        $this->gym->ticks()->create(['date' => '2026-12-30']);

        $this->delete($this->url('2026-12-30'))->assertSessionHasNoErrors();

        $this->assertDatabaseCount('habit_ticks', 0);
    }

    #[DataProvider('wrongDays')]
    public function test_these_days_cannot_be_ticked(string $date, string $message): void
    {
        $this->gym->update(['days' => [1, 2, 3, 5]]); // not Thursday

        $this->put($this->url($date))->assertSessionHasErrors(['date' => $message]);

        $this->assertDatabaseCount('habit_ticks', 0);
    }

    public static function wrongDays(): array
    {
        return [
            'old week' => ['2026-12-25', 'This day is over.'],
            'two days ago' => ['2026-12-29', 'This day is over.'],
            'tomorrow' => ['2027-01-01', 'This day is still to come.'],
            'not planned' => ['2026-12-31', 'This day is not planned.'],
            'not a date' => ['abc', 'The date field must match the format Y-m-d.'],
        ];
    }

    public function test_a_day_before_the_habit_started_cannot_be_ticked(): void
    {
        $this->gym->update(['starts_on' => '2026-12-31']);

        $this->put($this->url('2026-12-30'))->assertSessionHasErrors(['date' => 'This day is not planned.']);
    }

    public function test_an_old_tick_cannot_be_removed(): void
    {
        $this->gym->ticks()->create(['date' => '2026-12-29']);

        $this->delete($this->url('2026-12-29'))->assertSessionHasErrors(['date' => 'This day is over.']);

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

    // Send the form of this box, like a click in the browser
    private function click(string $date): void
    {
        $url = preg_quote($this->url($date), '#');
        $this->assertSame(1, preg_match("#<form action=\"[^\"]*{$url}\".*?name=\"_method\" value=\"(\w+)\".*?name=\"is_done\" value=\"(\d)\"#s", (string) $this->get('/habits')->getContent(), $form));

        $this->call($form[1], $this->url($date), ['is_done' => $form[2]])->assertSessionHasNoErrors();
    }

    private function state(string $date, ?string $week = null): string
    {
        return (new HabitSheet($this->user, new Week($week)))->rows[0]['boxes'][$date];
    }

    private function url(string $date): string
    {
        return "/habits/{$this->gym->id}/ticks/{$date}";
    }
}
