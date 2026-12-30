<?php

namespace App\Policies;

use App\Models\DayCount;
use App\Models\User;

class DayCountPolicy
{
    // Edit: only the owner
    public function update(User $user, DayCount $dayCount): bool
    {
        return $dayCount->user_id === $user->id;
    }

    // Delete: only the owner
    public function delete(User $user, DayCount $dayCount): bool
    {
        return $dayCount->user_id === $user->id;
    }
}
