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
        $habit->ticks()->firstOrCreate(['date' => $request->day()]);

        return response()->noContent();
    }

    public function destroy(HabitTickRequest $request, Habit $habit)
    {
        $habit->ticks()->whereDate('date', $request->day())->delete();

        return response()->noContent();
    }
}
