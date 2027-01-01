<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\HabitTickRequest;
use App\Models\Habit;

// Both are safe to send twice
class HabitTickController extends Controller
{
    public function store(HabitTickRequest $request, Habit $habit)
    {
        $habit->ticks()->updateOrCreate(['date' => $request->day()], ['is_done' => $request->isDone()]);

        return response()->noContent();
    }

    public function destroy(HabitTickRequest $request, Habit $habit)
    {
        $habit->ticks()->whereDate('date', $request->day())->delete();

        return response()->noContent();
    }
}
