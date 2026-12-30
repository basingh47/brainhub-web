<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $now = now(config('app.display_timezone'));

        // Open tasks, and tasks completed today. The database saves times in UTC
        $tasks = auth()->user()->tasks()
            ->where(fn ($query) => $query
                ->where('is_done', false)
                ->orWhere('completed_at', '>=', $now->copy()->startOfDay()->utc()))
            ->latest('id')
            ->get();

        $openTasks = $tasks->where('is_done', false);
        $doneTasks = $tasks->where('is_done', true);

        $today = $now->format('l, j F');
        $progress = $tasks->isEmpty() ? 0 : round($doneTasks->count() / $tasks->count() * 100);

        return view('tasks.index', compact('openTasks', 'doneTasks', 'today', 'progress'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        auth()->user()->tasks()->create([
            'title' => $request->title,
        ]);

        return redirect()->route('tasks.index')->with('success', 'Task added.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        Gate::authorize('update', $task);

        $data = $request->validate([
            'is_done' => 'required|boolean',
        ]);

        $task->update($data);

        return redirect()->route('tasks.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        Gate::authorize('delete', $task);

        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task deleted.');
    }
}
