<?php

namespace App\Http\Controllers;

use App\Http\Requests\HabitTickRequest;
use App\Models\Habit;

// Both go back to the page of the click: the sheet, an old week or the dashboard
class HabitTickController extends Controller
{
    // ✓, or ✗ with is_done=0. Sending the same again changes nothing
    public function store(HabitTickRequest $request, Habit $habit)
    {
        $habit->ticks()->updateOrCreate(['date' => $request->day()], ['is_done' => $request->isDone()]);

        return back(fallback: route('habits.index'));
    }

    // Empty again
    public function destroy(HabitTickRequest $request, Habit $habit)
    {
        $habit->ticks()->whereDate('date', $request->day())->delete();

        return back(fallback: route('habits.index'));
    }
}
