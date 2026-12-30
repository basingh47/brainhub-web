<?php

namespace App\Http\Controllers;

use App\Http\Requests\DayCountRequest;
use App\Models\DayCount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class DayCountController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $dates = $request->user()->dayCounts()->get();
        $left = $dates->where('type', 'left');

        $editing = $dates->firstWhere('id', $request->integer('edit'));

        return view('day-count.index', [
            'today' => now(config('app.display_timezone'))->format('l, j F'),
            'todayDates' => $left->where('days', 0),
            'comingUp' => $left->where('days', '>', 0)->sortBy('days'),
            'daysSince' => $dates->where('type', 'since')->sortBy('days'),
            'passed' => $left->where('days', '<', 0)->sortByDesc('days'),
            'editing' => $editing,
            'showForm' => $editing || $request->has('add'),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(DayCountRequest $request)
    {
        $request->user()->dayCounts()->create($request->validated());

        return redirect()->route('day-count.index')->with('success', 'Date added.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(DayCountRequest $request, DayCount $dayCount)
    {
        Gate::authorize('update', $dayCount);

        $dayCount->update($request->validated());

        return redirect()->route('day-count.index')->with('success', 'Date saved.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DayCount $dayCount)
    {
        Gate::authorize('delete', $dayCount);

        $dayCount->delete();

        return redirect()->route('day-count.index')->with('success', 'Date deleted.');
    }
}
