<?php

namespace Tests\Feature\Habits;

use App\Models\Habit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HabitApiTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    // Thursday 31 December 2026
    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-12-31 12:00:00');
        $this->user = User::factory()->create();
    }

    public function test_user_gets_only_their_own_active_habits(): void
    {
        $gym = Habit::factory()->for($this->user)->create(['name' => 'Gym', 'days' => [1, 3]]);
        Habit::factory()->for($this->user)->create(['ends_on' => '2026-12-27']);
        Habit::factory()->create();

        $this->actingAs($this->user, 'sanctum')->getJson('/api/habits')
            ->assertOk()
            ->assertExactJson(['data' => [['id' => $gym->id, 'name' => 'Gym', 'days' => [1, 3]]]]);
    }

    public function test_the_sheet_has_a_state_for_every_box(): void
    {
        $gym = Habit::factory()->for($this->user)->create(['days' => [1, 2, 4]]);
        $gym->ticks()->create(['date' => '2026-12-28']);

        $response = $this->actingAs($this->user, 'sanctum')->getJson('/api/habits/sheet');

        $response->assertOk();
        $response->assertJson(['data' => [
            'starts_on' => '2026-12-28', 'ends_on' => '2027-01-03', 'today' => '2026-12-31',
            'is_current' => true, 'has_older_week' => true, 'done' => 1, 'planned' => 3, 'all_done_today' => false,
        ]]);
        $response->assertJsonPath('data.habits.0.boxes.0', ['date' => '2026-12-28', 'state' => 'done', 'can_change' => false]);
        $response->assertJsonPath('data.habits.0.boxes.*.can_change', [false, false, false, true, false, false, false]);
        $response->assertJsonPath('data.habits.0.boxes.*.state', ['done', 'missed', 'off', 'open', 'off', 'off', 'off']);
    }

    public function test_the_sheet_of_an_old_week(): void
    {
        Habit::factory()->for($this->user)->create();

        $this->actingAs($this->user, 'sanctum')->getJson('/api/habits/sheet?week=2026-12-23')
            ->assertJsonPath('data.starts_on', '2026-12-21')
            ->assertJsonPath('data.is_current', false);
    }

    public function test_user_can_add_edit_and_delete(): void
    {
        $this->actingAs($this->user, 'sanctum');

        $id = $this->postJson('/api/habits', ['name' => 'Gym', 'days' => [1, 3]])->assertCreated()->json('data.id');

        $this->patchJson("/api/habits/{$id}", ['name' => 'Swim', 'days' => [2]])
            ->assertOk()
            ->assertJsonPath('data', ['id' => $id, 'name' => 'Swim', 'days' => [2]]);

        $this->deleteJson("/api/habits/{$id}")->assertNoContent();
        $this->getJson('/api/habits')->assertJsonCount(0, 'data');
    }

    public function test_an_edit_of_an_older_habit_gives_a_new_id(): void
    {
        $old = Habit::factory()->for($this->user)->create();
        $this->actingAs($this->user, 'sanctum');

        $id = $this->patchJson("/api/habits/{$old->id}", ['name' => 'Swim', 'days' => [2]])->assertOk()->json('data.id');

        $this->assertNotSame($old->id, $id);
        $this->patchJson("/api/habits/{$old->id}", ['name' => 'Run', 'days' => [2]])->assertNotFound();
        $this->patchJson("/api/habits/{$old->id}", ['name' => 'Swim', 'days' => [2]])->assertNotFound(); // the name in use now
    }

    public function test_user_can_tick_and_untick(): void
    {
        $gym = Habit::factory()->for($this->user)->create();
        $url = "/api/habits/{$gym->id}/ticks/2026-12-31";
        $this->actingAs($this->user, 'sanctum');

        // Each one twice: sending again is safe
        $this->putJson($url)->assertNoContent();
        $this->putJson($url)->assertNoContent();
        $this->assertDatabaseCount('habit_ticks', 1);

        $this->deleteJson($url)->assertNoContent();
        $this->deleteJson($url)->assertNoContent();
        $this->assertDatabaseCount('habit_ticks', 0);
    }

    public function test_user_can_set_a_cross(): void
    {
        $gym = Habit::factory()->for($this->user)->create();
        $url = "/api/habits/{$gym->id}/ticks/2026-12-31";
        $this->actingAs($this->user, 'sanctum');

        $this->putJson($url, ['is_done' => false])->assertNoContent();
        $this->getJson('/api/habits/sheet')->assertJsonPath('data.habits.0.boxes.3.state', 'missed');

        // Without is_done it is a tick, like the first app version sends it
        $this->putJson($url)->assertNoContent();
        $this->getJson('/api/habits/sheet')->assertJsonPath('data.habits.0.boxes.3.state', 'done');
    }

    public function test_errors(): void
    {
        $gym = Habit::factory()->for($this->user)->create();
        $other = Habit::factory()->create();
        $this->actingAs($this->user, 'sanctum');

        $this->postJson('/api/habits', [])->assertJsonValidationErrors(['name', 'days']);
        $this->putJson("/api/habits/{$gym->id}/ticks/2026-12-25")->assertJsonValidationErrors(['date' => 'This day is over.']);
        $this->putJson("/api/habits/{$other->id}/ticks/2026-12-31")->assertForbidden();
        $this->patchJson("/api/habits/{$other->id}", ['name' => 'Hacked', 'days' => [1]])->assertForbidden();
        $this->deleteJson("/api/habits/{$other->id}")->assertForbidden();
    }

    public function test_the_api_needs_a_token(): void
    {
        $this->getJson('/api/habits')->assertUnauthorized();
        $this->getJson('/api/habits/sheet')->assertUnauthorized();
    }
}
