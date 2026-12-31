<?php

namespace Tests\Feature\Dashboard;

use App\Models\DayCount;
use App\Models\Habit;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    // Runs before every test: "today" is always 30 December 2026
    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-12-30 12:00:00');
    }

    public function test_it_shows_the_3_newest_open_tasks(): void
    {
        $user = User::factory()->create();
        foreach (['Task one', 'Task two', 'Task three', 'Task four'] as $title) {
            Task::factory()->for($user)->create(['title' => $title]);
        }
        Task::factory()->for($user)->create(['title' => 'Finished task', 'is_done' => true]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSeeTextInOrder(['4 left', '1 done', 'Task four', 'Task three', 'Task two']);
        $response->assertDontSee('Task one');
        $response->assertDontSee('Finished task');
        $response->assertViewHas('progress', 20);
    }

    public function test_it_shows_the_next_3_dates(): void
    {
        $user = User::factory()->create();
        DayCount::factory()->for($user)->create(['name' => 'Far trip', 'date' => '2027-06-01']);
        DayCount::factory()->for($user)->create(['name' => 'Goa trip', 'date' => '2027-02-05']);
        DayCount::factory()->for($user)->create(['name' => 'New Year', 'date' => '2026-12-31']);
        DayCount::factory()->for($user)->create(['name' => 'Party', 'date' => '2026-12-30']);
        DayCount::factory()->for($user)->create(['name' => 'Old trip', 'date' => '2026-12-01']);
        DayCount::factory()->for($user)->create(['name' => 'Started gym', 'type' => 'since', 'date' => '2026-12-01']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertSeeTextInOrder(['Coming up', 'Party', 'Today', 'New Year', '1 day', 'Goa trip', '37 days']);
        $response->assertDontSee('Far trip');
        $response->assertDontSee('Old trip');
        $response->assertDontSee('Started gym');
    }

    public function test_it_shows_only_my_own_data(): void
    {
        Task::factory()->for(User::factory())->create(['title' => 'Secret task']);
        DayCount::factory()->for(User::factory())->create(['name' => 'Secret trip']);
        Habit::factory()->create(['name' => 'Secret habit']);

        $response = $this->actingAs(User::factory()->create())->get('/dashboard');

        $response->assertDontSee('Secret task');
        $response->assertDontSee('Secret trip');
        $response->assertDontSee('Secret habit');

        // Nothing of my own yet
        $response->assertSee('Nothing to do yet');
        $response->assertSee('No dates coming up');
        $response->assertSee('No habits yet');
    }

    public function test_it_says_all_done_when_no_task_is_open(): void
    {
        $user = User::factory()->create();
        Task::factory()->for($user)->create(['is_done' => true]);

        $this->actingAs($user)->get('/dashboard')
            ->assertSee('All done')
            ->assertDontSee('Nothing to do yet');
    }

    // Today is a Wednesday
    public function test_it_shows_only_the_habits_of_today(): void
    {
        $user = User::factory()->create();
        Habit::factory()->for($user)->create(['name' => 'Gym', 'days' => [1, 5]]);
        Habit::factory()->for($user)->create(['name' => 'Read']);
        $walk = Habit::factory()->for($user)->create(['name' => 'Walk']);
        $walk->ticks()->create(['date' => '2026-12-30']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertSeeTextInOrder(["Today's habits", '1 left', '1 done', 'Read', 'Walk']);
        $response->assertDontSee('Gym');
        $response->assertDontSee('/ticks/'); // only to read
    }

    public function test_it_says_when_no_habit_is_planned_today(): void
    {
        $user = User::factory()->create();
        Habit::factory()->for($user)->create(['days' => [1]]);

        $this->actingAs($user)->get('/dashboard')->assertSee('No habits planned today');
    }
}
