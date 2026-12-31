<?php

namespace Tests\Feature\Habits;

use App\Models\Habit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// The two pages: the sheet and Manage habits
class HabitPageTest extends TestCase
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

    public function test_the_sheet_shows_this_week(): void
    {
        $gym = $this->habit(['name' => 'Gym', 'days' => [1, 4]]);
        $gym->ticks()->create(['date' => '2026-12-28']);

        $response = $this->actingAs($this->user)->get('/habits');

        $response->assertOk();
        $response->assertSeeText(['28 Dec – 3 Jan', '1 of 2', 'Gym', '1/2']);
        // Monday can be unticked, today can be ticked, and Tuesday cannot be clicked
        $response->assertSee('Gym, Monday 28 December: done');
        $response->assertSee("/habits/{$gym->id}/ticks/2026-12-31");
        $response->assertDontSee("/habits/{$gym->id}/ticks/2026-12-29");
    }

    public function test_an_old_week_can_only_be_looked_at(): void
    {
        $this->habit(['name' => 'Gym']);

        $response = $this->actingAs($this->user)->get('/habits?week=2026-12-21');

        $response->assertSeeText(['21 – 27 Dec', 'This week is over', 'Gym']);
        $response->assertDontSee('/ticks/');
    }

    public function test_a_new_user_sees_how_to_start(): void
    {
        $this->actingAs($this->user)->get('/habits')->assertOk()->assertSee('No habits yet');
        $this->actingAs($this->user)->get('/habits/manage')->assertOk()->assertSee('No habits yet');
    }

    public function test_it_says_all_done_today(): void
    {
        $this->habit()->ticks()->create(['date' => '2026-12-31']);

        $this->actingAs($this->user)->get('/habits')->assertSee('All done today');
        $this->actingAs($this->user)->get('/habits?week=2026-12-21')->assertDontSee('All done today');
    }

    public function test_users_see_only_their_own_habits(): void
    {
        Habit::factory()->create(['name' => 'Secret habit']);

        $this->actingAs($this->user)->get('/habits')->assertDontSee('Secret habit');
        $this->actingAs($this->user)->get('/habits/manage')->assertDontSee('Secret habit');
    }

    public function test_manage_shows_only_active_habits_with_their_days(): void
    {
        $this->habit(['name' => 'Gym', 'days' => [1, 3, 5]]);
        $this->habit(['name' => 'Walk']);
        $this->habit(['name' => 'Old habit', 'ends_on' => '2026-12-27']);

        $response = $this->actingAs($this->user)->get('/habits/manage');

        $response->assertSeeTextInOrder(['Gym', 'Mon, Wed, Fri', 'Walk', 'Every day']);
        $response->assertDontSee('Old habit');
    }

    public function test_user_can_add_a_habit_that_starts_today(): void
    {
        $response = $this->actingAs($this->user)->post('/habits', ['name' => 'Gym', 'days' => ['5', '1']]);

        $response->assertRedirect('/habits/manage')->assertSessionHas('success', 'Habit added.');
        $habit = $this->user->habits()->sole();
        $this->assertSame([1, 5], $habit->days);
        $this->assertSame('2026-12-31', $habit->starts_on->toDateString());
    }

    public function test_the_edit_window_is_filled_in(): void
    {
        $habit = $this->habit(['name' => 'Gym', 'days' => [1]]);

        $this->actingAs($this->user)->get("/habits/manage?edit={$habit->id}")
            ->assertSee('Edit habit')
            ->assertSee('value="Gym"', false);
    }

    public function test_a_habit_needs_a_name_and_a_day(): void
    {
        $response = $this->actingAs($this->user)->from('/habits/manage?add=1')->post('/habits', ['name' => '']);

        $response->assertRedirect('/habits/manage?add=1');
        $response->assertSessionHasErrors(['name', 'days' => 'Choose at least one day.']);

        // The window is open again, with the error and still no day chosen
        $this->followingRedirects()->from('/habits/manage?add=1')->post('/habits', ['name' => 'Gym'])
            ->assertSee('Choose at least one day.')
            ->assertSee('value="Gym"', false)
            ->assertDontSee(' checked', false);
    }

    public function test_only_real_days_are_allowed(): void
    {
        foreach ([['8'], ['0'], ['x'], ['1', '1'], 'monday', [['1']]] as $days) {
            $this->actingAs($this->user)->postJson('/habits', ['name' => 'Gym', 'days' => $days])->assertUnprocessable();
        }

        $this->assertDatabaseCount('habits', 0);
    }

    public function test_two_active_habits_cannot_have_the_same_name(): void
    {
        $gym = $this->habit(['name' => 'Gym']);
        $walk = $this->habit(['name' => 'Walk']);
        Habit::factory()->create(['name' => 'Read']); // another user
        $this->actingAs($this->user);
        $error = ['name' => 'You already have a habit with this name.'];

        $this->post('/habits', ['name' => 'gym', 'days' => [1]])->assertSessionHasErrors($error);
        $this->patch("/habits/{$walk->id}", ['name' => 'GYM', 'days' => [1]])->assertSessionHasErrors($error);

        // Fine: its own name, a name of another user, and the name of a deleted habit
        $this->patch("/habits/{$gym->id}", ['name' => 'Gym', 'days' => [1]])->assertSessionHasNoErrors();
        $this->post('/habits', ['name' => 'Read', 'days' => [1]])->assertSessionHasNoErrors();
        $this->delete("/habits/{$walk->id}");
        $this->post('/habits', ['name' => 'Walk', 'days' => [1]])->assertSessionHasNoErrors();
    }

    public function test_user_cannot_change_another_users_habit(): void
    {
        $other = Habit::factory()->create(['name' => 'Read']);
        $this->actingAs($this->user);

        $this->patch("/habits/{$other->id}", ['name' => 'Hacked', 'days' => [1]])->assertForbidden();
        $this->delete("/habits/{$other->id}")->assertForbidden();

        $this->assertDatabaseHas('habits', ['name' => 'Read', 'ends_on' => null]);
    }

    public function test_a_deleted_habit_cannot_be_changed_or_deleted_again(): void
    {
        $habit = $this->habit(['ends_on' => '2026-12-20']);
        $this->actingAs($this->user);

        $this->patch("/habits/{$habit->id}", ['name' => 'Gym', 'days' => [1]])->assertNotFound();
        $this->delete("/habits/{$habit->id}")->assertNotFound();

        $this->assertSame('2026-12-20', $habit->refresh()->ends_on->toDateString());
    }

    public function test_the_pages_need_a_login(): void
    {
        $this->get('/habits')->assertRedirect('/login');
        $this->get('/habits/manage')->assertRedirect('/login');
        $this->post('/habits')->assertRedirect('/login');
    }

    private function habit(array $data = []): Habit
    {
        return Habit::factory()->for($this->user)->create($data);
    }
}
