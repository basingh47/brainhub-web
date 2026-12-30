<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $tasks = $request->user()->tasks()->forToday()->latest('id')->get();

        $openTasks = $tasks->where('is_done', false);
        $doneTasks = $tasks->where('is_done', true);

        $today = now(config('app.display_timezone'))->format('l, j F');
        $progress = $tasks->isEmpty() ? 0 : round($doneTasks->count() / $tasks->count() * 100);

        // /tasks?edit=5 opens the edit window for task 5
        $editing = $tasks->firstWhere('id', $request->integer('edit'));

        return view('tasks.index', compact('openTasks', 'doneTasks', 'today', 'progress', 'editing'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TaskRequest $request)
    {
        $request->user()->tasks()->create($request->validated());

        return redirect()->route('tasks.index')->with('success', 'Task added.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TaskRequest $request, Task $task)
    {
        Gate::authorize('update', $task);

        $task->update($request->validated());

        $redirect = redirect()->route('tasks.index');

        // No message after a tick
        return $request->has('title') ? $redirect->with('success', 'Task saved.') : $redirect;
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
