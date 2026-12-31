<?php

namespace App\Http\Controllers;

use App\Support\HabitSheet;
use App\Support\Week;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    // The "Today" page: collects a little data from each feature, only to read
    public function __invoke(Request $request): View
    {
        $now = now(config('app.display_timezone'));

        $greeting = match (true) {
            $now->hour < 12 => 'Good morning',
            $now->hour < 17 => 'Good afternoon',
            default => 'Good evening',
        };

        $user = $request->user();

        $tasks = $user->tasks()->forToday()->latest('id')->get();
        $doneCount = $tasks->where('is_done', true)->count();

        // "days" is calculated in PHP, so load the dates first, then filter and sort
        $comingUp = $user->dayCounts()->where('type', 'left')->get()
            ->where('days', '>=', 0)
            ->sortBy('days')
            ->take(3);

        return view('dashboard.index', [
            'greeting' => $greeting,
            'today' => $now->format('l, j F'),
            'openTasks' => $tasks->where('is_done', false),
            'doneCount' => $doneCount,
            'progress' => $tasks->isEmpty() ? 0 : round($doneCount / $tasks->count() * 100),
            'comingUp' => $comingUp,
            'habitSheet' => new HabitSheet($user, new Week),
        ]);
    }
}
