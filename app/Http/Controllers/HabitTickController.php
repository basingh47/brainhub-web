<?php

namespace App\Http\Controllers;

use App\Http\Requests\HabitTickRequest;
use App\Models\Habit;

class HabitTickController extends Controller
{
    // Tick. A second click on the same day changes nothing
    public function store(HabitTickRequest $request, Habit $habit)
    {
        $habit->ticks()->firstOrCreate(['date' => $request->day()]);

        return redirect()->route('habits.index');
    }

    // Untick
    public function destroy(HabitTickRequest $request, Habit $habit)
    {
        $habit->ticks()->whereDate('date', $request->day())->delete();

        return redirect()->route('habits.index');
    }
}
