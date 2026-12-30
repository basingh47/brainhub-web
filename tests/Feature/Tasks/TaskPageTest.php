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

    public function test_guest_is_sent_to_the_login_page(): void
    {
        // No actingAs: nobody is logged in
        $this->get('/tasks')->assertRedirect('/login');
    }
}
