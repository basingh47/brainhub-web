<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        return TaskResource::collection($request->user()->tasks()->latest('id')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate(['title' => 'required|string|max:255']);

        $task = $request->user()->tasks()->create([...$data, 'is_done' => false]);

        return new TaskResource($task);
    }

    public function update(Request $request, Task $task)
    {
        Gate::authorize('update', $task);

        $task->update($request->validate(['is_done' => 'required|boolean']));

        return new TaskResource($task);
    }

    public function destroy(Task $task)
    {
        Gate::authorize('delete', $task);

        $task->delete();

        return response()->noContent();
    }
}
