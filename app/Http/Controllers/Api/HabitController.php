<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\HabitOrderRequest;
use App\Http\Requests\HabitRequest;
use App\Http\Resources\HabitResource;
use App\Http\Resources\HabitSheetResource;
use App\Models\Habit;
use App\Support\HabitSheet;
use App\Support\Week;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class HabitController extends Controller
{
    public function index(Request $request)
    {
        $habits = $request->user()->habits()->active()->inOrder()->get();

        return HabitResource::collection($habits);
    }

    // ?week=2026-12-21, or the current week
    public function sheet(Request $request)
    {
        return new HabitSheetResource(new HabitSheet($request->user(), new Week($request->query('week'))));
    }

    public function store(HabitRequest $request)
    {
        $habit = $request->user()->habits()->create([...$request->validated(), 'starts_on' => (new Week)->today]);

        return new HabitResource($habit);
    }

    // The answer can have a new id, see Habit::change()
    public function update(HabitRequest $request, Habit $habit)
    {
        return (new HabitResource($habit->change($request->validated())))->response()->setStatusCode(200);
    }

    // All ids in the new order. Safe to send twice
    public function order(HabitOrderRequest $request)
    {
        $request->user()->orderHabits($request->ids());

        return response()->noContent();
    }

    public function destroy(Habit $habit)
    {
        Gate::authorize('delete', $habit);

        $habit->stop();

        return response()->noContent();
    }
}
