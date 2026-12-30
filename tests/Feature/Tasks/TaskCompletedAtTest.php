<?php

namespace Tests\Feature\Tasks;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskCompletedAtTest extends TestCase
{
    use RefreshDatabase;

    public function test_tick_saves_the_time_and_untick_clears_it(): void
    {
        $this->travelTo('2026-12-30 12:00:00');
        $task = Task::factory()->create();
        $this->assertNull($task->completed_at);

        $task->update(['is_done' => true]);
        $this->assertSame('2026-12-30 12:00:00', $task->completed_at?->toDateTimeString());

        $task->update(['is_done' => false]);
        $this->assertNull($task->completed_at);
    }

    public function test_other_changes_keep_the_time(): void
    {
        $this->travelTo('2026-12-29 12:00:00');
        $task = Task::factory()->create(['is_done' => true]);

        // The next day: fix a typo, and tick it again
        $this->travelTo('2026-12-30 12:00:00');
        $task->update(['title' => 'New title', 'is_done' => true]);

        $this->assertSame('2026-12-29 12:00:00', $task->completed_at?->toDateTimeString());
    }
}
