<?php

namespace App\Http\Controllers;

use App\Http\Requests\HabitOrderRequest;
use App\Http\Requests\HabitRequest;
use App\Models\Habit;
use App\Support\HabitSheet;
use App\Support\Week;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class HabitController extends Controller
{
    // The sheet: /habits is this week, /habits?week=2026-12-21 an old one
    public function index(Request $request)
    {
        $week = new Week($request->query('week'));

        return view('habits.index', [
            'today' => now(config('app.display_timezone'))->format('l, j F'),
            'week' => $week,
            'sheet' => new HabitSheet($request->user(), $week),
        ]);
    }

    // The list to add, edit and delete habits
    public function manage(Request $request)
    {
        $habits = $request->user()->habits()->active()->inOrder()->get();

        $editing = $habits->firstWhere('id', $request->integer('edit'));

        return view('habits.manage', [
            'today' => now(config('app.display_timezone'))->format('l, j F'),
            'habits' => $habits,
            'editing' => $editing,
            'showForm' => $editing || $request->has('add'),
        ]);
    }

    public function store(HabitRequest $request)
    {
        $request->user()->habits()->create([...$request->validated(), 'starts_on' => (new Week)->today]);

        return redirect()->route('habits.manage')->with('success', 'Habit added.');
    }

    public function update(HabitRequest $request, Habit $habit)
    {
        $habit->change($request->validated());

        return redirect()->route('habits.manage')->with('success', 'Habit saved.');
    }

    // The ↑ and ↓ buttons. Each one sends all ids in the new order
    public function order(HabitOrderRequest $request)
    {
        $request->user()->orderHabits($request->ids());

        return redirect()->route('habits.manage');
    }

    // Old weeks keep the habit, so it only stops
    public function destroy(Habit $habit)
    {
        Gate::authorize('delete', $habit);

        $habit->stop();

        return redirect()->route('habits.manage')->with('success', 'Habit deleted.');
    }
}
