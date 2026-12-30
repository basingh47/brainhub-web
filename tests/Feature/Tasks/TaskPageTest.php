<?php

namespace Tests\Feature\Tasks;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_add_a_task(): void
    {
        // 1. Prepare: a logged in user
        $user = User::factory()->create();
        $this->actingAs($user);

        // 2. Do: send the form
        $response = $this->post('/tasks', ['title' => 'Buy milk']);

        // 3. Check: back to the page, and the task is saved
        $response->assertRedirect('/tasks');
        $response->assertSessionHas('success', 'Task added.');
        $this->assertDatabaseHas('tasks', ['title' => 'Buy milk', 'user_id' => $user->id]);
    }

    public function test_title_is_required(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->post('/tasks', ['title' => '']);

        $response->assertSessionHasErrors('title');
        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_user_sees_only_their_own_tasks(): void
    {
        // My task, and a task of another user
        $user = User::factory()->create();
        Task::factory()->for($user)->create(['title' => 'My task']);
        Task::factory()->for(User::factory())->create(['title' => 'Secret task']);

        $response = $this->actingAs($user)->get('/tasks');

        $response->assertOk();
        $response->assertSee('My task');
        $response->assertDontSee('Secret task');
    }

    public function test_user_can_tick_a_task(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->for($user)->create(['is_done' => false]);

        $response = $this->actingAs($user)->patch("/tasks/{$task->id}", ['is_done' => true]);

        $response->assertRedirect('/tasks');
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'is_done' => true]);
    }

    public function test_user_can_edit_a_title(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->for($user)->create(['title' => 'Buy mlik', 'is_done' => true]);

        // The window opens with the title filled in
        $this->actingAs($user)->get("/tasks?edit={$task->id}")
            ->assertSee('Edit task')
            ->assertSee('value="Buy mlik"', false);

        $response = $this->patch("/tasks/{$task->id}", ['title' => 'Buy milk']);

        // The title changed, and the task is still done
        $response->assertRedirect('/tasks');
        $response->assertSessionHas('success', 'Task saved.');
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'title' => 'Buy milk', 'is_done' => true]);
    }

    public function test_edited_title_cannot_be_empty(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->for($user)->create(['title' => 'Buy milk']);

        $response = $this->actingAs($user)->from("/tasks?edit={$task->id}")
            ->patch("/tasks/{$task->id}", ['title' => '']);

        // Back to the open window, with an error
        $response->assertRedirect("/tasks?edit={$task->id}");
        $response->assertSessionHasErrors('title');
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'title' => 'Buy milk']);
    }

    public function test_user_cannot_edit_another_users_title(): void
    {
        $task = Task::factory()->for(User::factory())->create(['title' => 'Secret task']);
        $this->actingAs(User::factory()->create());

        // The window does not open, and saving is not allowed
        $this->get("/tasks?edit={$task->id}")->assertOk()->assertDontSee('Secret task');
        $this->patch("/tasks/{$task->id}", ['title' => 'Changed'])->assertForbidden();

        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'title' => 'Secret task']);
    }

    public function test_user_can_delete_a_task(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->for($user)->create();

        $response = $this->actingAs($user)->delete("/tasks/{$task->id}");

        // Soft deleted: the row stays, with a date in deleted_at
        $response->assertRedirect('/tasks');
        $response->assertSessionHas('success', 'Task deleted.');
        $this->assertSoftDeleted($task);
    }

    public function test_user_cannot_tick_another_users_task(): void
    {
        $task = Task::factory()->for(User::factory())->create(['is_done' => false]);

        $response = $this->actingAs(User::factory()->create())->patch("/tasks/{$task->id}", ['is_done' => true]);

        $response->assertForbidden();
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'is_done' => false]);
    }

    public function test_user_cannot_delete_another_users_task(): void
    {
        $task = Task::factory()->for(User::factory())->create();

        $response = $this->actingAs(User::factory()->create())->delete("/tasks/{$task->id}");

        $response->assertForbidden();
        $this->assertNotSoftDeleted($task);
    }

    public function test_page_counts_only_tasks_completed_today(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Yesterday: one task was completed
        $this->travelTo('2026-12-29 12:00:00');
        Task::factory()->for($user)->create(['title' => 'Old task', 'is_done' => true]);

        // Today: one is completed, one is open
        $this->travelTo('2026-12-30 12:00:00');
        Task::factory()->for($user)->create(['title' => 'Buy milk', 'is_done' => true]);
        Task::factory()->for($user)->create(['title' => 'Pay rent']);

        $response = $this->get('/tasks');

        // 1 of 2 = 50%, the old task does not count
        $response->assertViewHas('progress', 50);
        $response->assertSee('Completed today (1)');
        $response->assertSee('Buy milk');
        $response->assertDontSee('Old task');
    }

    public function test_open_task_from_yesterday_stays_on_the_page(): void
    {
        $user = User::factory()->create();

        $this->travelTo('2026-12-29 12:00:00');
        Task::factory()->for($user)->create(['title' => 'Pay rent']);

        $this->travelTo('2026-12-30 12:00:00');
        $this->actingAs($user)->get('/tasks')->assertSee('Pay rent');
    }

    public function test_the_day_starts_at_midnight_in_india(): void
    {
        $user = User::factory()->create();

        // 18:29 in UTC is 23:59 in India, 18:31 is 00:01 the next day
        $this->travelTo('2026-12-30 18:29:00');
        Task::factory()->for($user)->create(['title' => 'Before midnight', 'is_done' => true]);

        $this->travelTo('2026-12-30 18:31:00');
        Task::factory()->for($user)->create(['title' => 'After midnight', 'is_done' => true]);

        $this->actingAs($user)->get('/tasks')
            ->assertSee('After midnight')
            ->assertDontSee('Before midnight');
    }

    public function test_guest_is_sent_to_the_login_page(): void
    {
        // No actingAs: nobody is logged in
        $this->get('/tasks')->assertRedirect('/login');
    }
}
