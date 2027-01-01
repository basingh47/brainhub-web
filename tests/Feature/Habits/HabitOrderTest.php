<?php

namespace Tests\Feature\Habits;

use App\Models\Habit;
use App\Models\User;
use App\Support\HabitSheet;
use App\Support\Week;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// The user chooses the order of the habits
class HabitOrderTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Habit $walk;

    private Habit $gym;

    private Habit $read;

    // Thursday 31 December 2026
    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-12-31 12:00:00');
        $this->user = User::factory()->create();
        $this->walk = Habit::factory()->for($this->user)->create(['name' => 'Walk']);
        $this->gym = Habit::factory()->for($this->user)->create(['name' => 'Gym']);
        $this->read = Habit::factory()->for($this->user)->create(['name' => 'Read']);
    }

    public function test_the_buttons_send_the_new_order(): void
    {
        $response = $this->actingAs($this->user)->get('/habits/manage');

        $response->assertSeeInOrder(['Walk', 'Gym', 'Read']);
        // Gym up, and Gym down
        $response->assertSee("value=\"{$this->gym->id},{$this->walk->id},{$this->read->id}\" aria-label=\"Move up: Gym\"", false);
        $response->assertSee("value=\"{$this->walk->id},{$this->read->id},{$this->gym->id}\" aria-label=\"Move down: Gym\"", false);
        // The first cannot go up, the last cannot go down
        $response->assertSeeInOrder(['Move up: Walk', 'disabled', 'Move down: Walk', 'Move down: Read', 'disabled'], false);
    }

    public function test_every_page_shows_the_new_order(): void
    {
        $this->order([$this->read, $this->walk, $this->gym])->assertRedirect('/habits/manage')->assertSessionHasNoErrors();

        foreach (['/habits/manage', '/habits', '/dashboard'] as $page) {
            $this->get($page)->assertSeeInOrder(['Read', 'Walk', 'Gym']);
        }
    }

    public function test_a_new_habit_goes_to_the_bottom(): void
    {
        $this->order([$this->read, $this->walk, $this->gym]);

        $this->post('/habits', ['name' => 'Art', 'days' => [1]]);

        $this->assertSame(['Read', 'Walk', 'Gym', 'Art'], $this->names());
    }

    public function test_an_edit_keeps_the_place(): void
    {
        $this->order([$this->read, $this->walk, $this->gym]);

        $this->patch("/habits/{$this->walk->id}", ['name' => 'Zumba', 'days' => [1]]);

        $this->assertSame(['Read', 'Zumba', 'Gym'], $this->names());
    }

    public function test_it_needs_all_my_active_habits(): void
    {
        $other = Habit::factory()->create();
        $ended = Habit::factory()->for($this->user)->create(['ends_on' => '2026-12-27']);

        $wrong = [
            'nothing' => [],
            'one missing' => [$this->gym, $this->walk],
            'one twice' => [$this->gym, $this->walk, $this->walk],
            'another user' => [$this->gym, $this->walk, $this->read, $other],
            'an ended habit' => [$this->gym, $this->walk, $this->read, $ended],
        ];

        foreach ($wrong as $case => $habits) {
            $this->order($habits)->assertSessionHasErrors('ids');
            $this->assertSame(['Walk', 'Gym', 'Read'], $this->names(), $case);
        }
    }

    public function test_an_old_page_shows_a_message(): void
    {
        $this->actingAs($this->user)->from('/habits/manage')->followingRedirects()
            ->put('/habits/order', ['ids' => '1'])
            ->assertSee('Your habits have changed.');
    }

    public function test_the_api_can_change_the_order(): void
    {
        $this->actingAs($this->user, 'sanctum');
        $ids = [$this->read->id, $this->walk->id, $this->gym->id];

        // Twice: sending again is safe
        $this->putJson('/api/habits/order', ['ids' => $ids])->assertNoContent();
        $this->putJson('/api/habits/order', ['ids' => $ids])->assertNoContent();

        $this->getJson('/api/habits')->assertJsonPath('data.*.id', $ids);
        $this->getJson('/api/habits/sheet')->assertJsonPath('data.habits.*.id', $ids);
    }

    public function test_the_api_refuses_a_wrong_order(): void
    {
        $this->putJson('/api/habits/order', ['ids' => [1]])->assertUnauthorized();

        $this->actingAs($this->user, 'sanctum');
        $this->putJson('/api/habits/order')->assertJsonValidationErrors('ids');
        $this->putJson('/api/habits/order', ['ids' => [[1], 'x', null]])->assertJsonValidationErrors('ids');
    }

    /**
     * @param  list<Habit>  $habits
     */
    private function order(array $habits)
    {
        return $this->actingAs($this->user)
            ->put('/habits/order', ['ids' => implode(',', array_map(fn (Habit $habit) => $habit->id, $habits))]);
    }

    private function names(): array
    {
        return (new HabitSheet($this->user, new Week))->rows->pluck('habit.name')->all();
    }
}
