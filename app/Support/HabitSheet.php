<?php

namespace App\Support;

use App\Models\Habit;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

// The habits of one week with a box for every day. It is never saved: it is made from habits and ticks.
// Used by the Habits page, the dashboard and the API.
class HabitSheet
{
    /** @var Collection<int, array{habit: Habit, boxes: array<string, string>, done: int, planned: int}> */
    public readonly Collection $rows;

    public readonly int $done;

    public readonly int $planned;

    public function __construct(private User $user, public readonly Week $week)
    {
        $habits = $user->habits()
            ->activeIn($week)
            ->with(['ticks' => fn (HasMany $query) => $query
                ->whereDate('date', '>=', $week->monday)
                ->whereDate('date', '<=', $week->sunday)])
            ->inOrder()
            ->get();

        $this->rows = $habits->map(fn (Habit $habit) => $this->row($habit))->values()->toBase();
        $this->done = (int) $this->rows->sum('done');
        $this->planned = (int) $this->rows->sum('planned');
    }

    /**
     * Only the habits planned today, or done today. "missed" is a ✗ set by the user.
     *
     * @return Collection<int, array{habit: Habit, boxes: array<string, string>, done: int, planned: int}>
     */
    public function todayRows(): Collection
    {
        $today = $this->week->today->toDateString();

        return $this->rows
            ->filter(fn (array $row) => in_array($row['boxes'][$today] ?? null, ['done', 'open', 'missed']))
            ->values();
    }

    public function doneTodayCount(): int
    {
        return $this->todayRows()->where('boxes.'.$this->week->today->toDateString(), 'done')->count();
    }

    public function allDoneToday(): bool
    {
        $count = $this->todayRows()->count();

        return $count > 0 && $this->doneTodayCount() === $count;
    }

    // Can this box be clicked? Not when the habit ended: deleted, or replaced by an edit
    public function canChange(Habit $habit, CarbonImmutable $day, string $state): bool
    {
        return $habit->ends_on === null
            && $this->week->isOpen($day)
            && in_array($state, ['done', 'open', 'missed']);
    }

    // Is there an older week with a habit? If not, there is no way back
    public function hasOlderWeek(): bool
    {
        return $this->user->habits()
            ->whereDate('starts_on', '<', $this->week->monday)
            ->where(fn ($query) => $query
                ->whereNull('ends_on')
                ->orWhereColumn('ends_on', '>=', 'starts_on')) // not: deleted in the week it was added
            ->exists();
    }

    /**
     * @return array{habit: Habit, boxes: array<string, string>, done: int, planned: int}
     */
    private function row(Habit $habit): array
    {
        $boxes = [];

        foreach ($this->week->days() as $day) {
            $boxes[$day->toDateString()] = $this->box($habit, $day);
        }

        $count = array_count_values($boxes);
        $done = $count['done'] ?? 0;

        return [
            'habit' => $habit,
            'boxes' => $boxes,
            'done' => $done,
            'planned' => $done + ($count['open'] ?? 0) + ($count['missed'] ?? 0), // until today
        ];
    }

    // What one box shows. The first match wins
    private function box(Habit $habit, CarbonImmutable $day): string
    {
        $isDone = $habit->ticks->first(fn ($tick) => $tick->date->isSameDay($day))?->is_done;

        return match (true) {
            $isDone === true => 'done',
            ! $habit->isPlannedOn($day) => 'off',
            $isDone === false => 'missed', // a ✗ set by the user
            $day->gt($this->week->today) => 'future',
            $day->eq($this->week->today) => 'open',
            default => 'missed',
        };
    }
}
