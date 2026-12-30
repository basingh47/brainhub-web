<?php

namespace Tests\Feature\Tasks;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_add_a_task(): void
    {
        // 1. Prepare: a user logged in to the API
        $user = User::factory()->create();
        $this->actingAs($user, 'sanctum');

        // 2. Do: send JSON, like the phone app
        $response = $this->postJson('/api/tasks', ['title' => 'Buy milk']);

        // 3. Check: 201, the task comes back, and it is saved
        $response->assertCreated();
        $response->assertJsonPath('data.title', 'Buy milk');
        $this->assertDatabaseHas('tasks', ['title' => 'Buy milk', 'user_id' => $user->id]);
    }

    public function test_title_is_required(): void
    {
        $this->actingAs(User::factory()->create(), 'sanctum');

        $response = $this->postJson('/api/tasks', ['title' => '']);

        // 422, with an error for title
        $response->assertJsonValidationErrors('title');
        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_user_gets_only_their_own_tasks(): void
    {
        $user = User::factory()->create();
        Task::factory()->for($user)->create(['title' => 'My task']);
        Task::factory()->for(User::factory())->create(['title' => 'Secret task']);

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/tasks');

        $response->assertOk();
        $response->assertJsonCount(1, 'data');
        $response->assertJsonPath('data.0.title', 'My task');
    }

    public function test_user_can_tick_a_task(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->for($user)->create(['is_done' => false]);

        $response = $this->actingAs($user, 'sanctum')->patchJson("/api/tasks/{$task->id}", ['is_done' => true]);

        $response->assertOk();
        $response->assertJsonPath('data.is_done', true);
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'is_done' => true]);
    }

    public function test_user_can_delete_a_task(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->for($user)->create();

        $response = $this->actingAs($user, 'sanctum')->deleteJson("/api/tasks/{$task->id}");

        // 204: it worked, and there is nothing to send back
        $response->assertNoContent();
        $this->assertSoftDeleted($task);
    }

    public function test_user_cannot_tick_another_users_task(): void
    {
        $task = Task::factory()->for(User::factory())->create(['is_done' => false]);

        $response = $this->actingAs(User::factory()->create(), 'sanctum')
            ->patchJson("/api/tasks/{$task->id}", ['is_done' => true]);

        $response->assertForbidden();
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'is_done' => false]);
    }

    public function test_user_cannot_delete_another_users_task(): void
    {
        $task = Task::factory()->for(User::factory())->create();

        $response = $this->actingAs(User::factory()->create(), 'sanctum')->deleteJson("/api/tasks/{$task->id}");

        $response->assertForbidden();
        $this->assertNotSoftDeleted($task);
    }

    public function test_guest_gets_401(): void
    {
        // No actingAs: no token is sent
        $this->getJson('/api/tasks')->assertUnauthorized();
    }
}
