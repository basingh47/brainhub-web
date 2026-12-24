<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    // Tick or untick: only the owner
    public function update(User $user, Task $task): bool
    {
        return $task->user_id === $user->id;
    }

    // Delete: only the owner
    public function delete(User $user, Task $task): bool
    {
        return $task->user_id === $user->id;
    }
}
