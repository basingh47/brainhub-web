<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\DayCountRequest;
use App\Http\Resources\DayCountResource;
use App\Models\DayCount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class DayCountController extends Controller
{
    public function index(Request $request)
    {
        return DayCountResource::collection($request->user()->dayCounts()->get());
    }

    public function store(DayCountRequest $request)
    {
        $dayCount = $request->user()->dayCounts()->create($request->validated());

        return new DayCountResource($dayCount);
    }

    public function update(DayCountRequest $request, DayCount $dayCount)
    {
        Gate::authorize('update', $dayCount);

        $dayCount->update($request->validated());

        return new DayCountResource($dayCount);
    }

    public function destroy(DayCount $dayCount)
    {
        Gate::authorize('delete', $dayCount);

        $dayCount->delete();

        return response()->noContent();
    }
}
