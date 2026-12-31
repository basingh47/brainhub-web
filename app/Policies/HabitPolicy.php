<?php

namespace App\Policies;

use App\Models\Habit;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class HabitPolicy
{
    // Edit, tick and untick
    public function update(User $user, Habit $habit): Response
    {
        return $this->activeAndMine($user, $habit);
    }

    public function delete(User $user, Habit $habit): Response
    {
        return $this->activeAndMine($user, $habit);
    }

    private function activeAndMine(User $user, Habit $habit): Response
    {
        return match (true) {
            $habit->user_id !== $user->id => Response::deny(),
            $habit->ends_on !== null => Response::denyAsNotFound(), // deleted, or replaced by an edit
            default => Response::allow(),
        };
    }
}
