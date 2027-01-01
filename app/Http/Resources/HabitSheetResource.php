<?php

namespace App\Http\Resources;

use App\Support\HabitSheet;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @property HabitSheet $resource */
class HabitSheetResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $sheet = $this->resource;
        $week = $sheet->week;

        return [
            'starts_on' => $week->monday->toDateString(),
            'ends_on' => $week->sunday->toDateString(),
            'today' => $week->today->toDateString(),
            'is_current' => $week->isCurrent(),
            'has_older_week' => $sheet->hasOlderWeek(),
            'done' => $sheet->done,
            'planned' => $sheet->planned,
            'all_done_today' => $sheet->allDoneToday(),
            'habits' => $sheet->rows->map(fn (array $row) => [
                'id' => $row['habit']->id,
                'name' => $row['habit']->name,
                'done' => $row['done'],
                'planned' => $row['planned'],
                'boxes' => collect($row['boxes'])
                    ->map(fn (string $state, string $date) => [
                        'date' => $date,
                        'state' => $state,
                        'can_change' => $sheet->canChange($row['habit'], CarbonImmutable::parse($date), $state),
                    ])
                    ->values(),
            ]),
        ];
    }
}
