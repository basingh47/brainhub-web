<?php

namespace App\Models;

use App\Support\Week;
use Carbon\CarbonInterface;
use Database\Factories\HabitFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

// Never call delete() on a habit: old weeks still need it. use stop()
#[Fillable(['name', 'days', 'days_from', 'days_before', 'starts_on', 'ends_on'])]
class Habit extends Model
{
    /** @use HasFactory<HabitFactory> */
    use HasFactory;

    /**
     * @return array{days: 'array', days_from: 'date', days_before: 'array', starts_on: 'date', ends_on: 'date'}
     */
    protected function casts(): array
    {
        return [
            'days' => 'array', // JSON in the database, a list in PHP: [1, 3, 5]
            'days_from' => 'date',
            'days_before' => 'array',
            'starts_on' => 'date',
            'ends_on' => 'date',
        ];
    }

    // A new habit goes to the bottom. An edit copies the position, so the habit keeps its place
    protected static function booted(): void
    {
        static::creating(function (Habit $habit) {
            if ($habit->getAttribute('position') === null) {
                $habit->position = 1 + (int) self::query()->where('user_id', $habit->user_id)->max('position');
            }
        });
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<HabitTick, $this>
     */
    public function ticks(): HasMany
    {
        return $this->hasMany(HabitTick::class);
    }

    /**
     * Not deleted, and not replaced by an edit.
     *
     * @param  Builder<Habit>  $query
     */
    public function scopeActive(Builder $query): void
    {
        $query->whereNull('ends_on');
    }

    /**
     * The order the user chose.
     *
     * @param  Builder<Habit>  $query
     */
    public function scopeInOrder(Builder $query): void
    {
        $query->orderBy('position')->orderBy('id');
    }

    /**
     * The habits of one week: started before it is over, and not ended before it began.
     *
     * @param  Builder<Habit>  $query
     */
    public function scopeActiveIn(Builder $query, Week $week): void
    {
        $query->whereDate('starts_on', '<=', $week->sunday)
            ->where(fn (Builder $query) => $query
                ->whereNull('ends_on')
                ->orWhereDate('ends_on', '>=', $week->monday));
    }

    public function isPlannedOn(CarbonInterface $day): bool
    {
        // Days that were over at the last edit keep the plan they had
        $days = $this->days_from && $day->lt($this->days_from) ? $this->days_before : $this->days;

        return $day->gte($this->starts_on) && in_array($day->dayOfWeekIso, $days ?? []);
    }

    // "Every day" or "Mon, Wed, Fri"
    public function daysText(): string
    {
        $names = [1 => 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];

        return count($this->days) === 7
            ? 'Every day'
            : implode(', ', array_map(fn (int $day) => $names[$day], $this->days));
    }

    /**
     * Edit. Old weeks must not change, so the old row ends last Sunday and a new row starts this Monday.
     * New days count from today: the days of this week that are over keep their old plan.
     * Returns the habit to use from now on: it can have a new id.
     *
     * @param  array{name: string, days: list<int>}  $data
     */
    public function change(array $data): Habit
    {
        $week = new Week;
        $monday = $week->monday;

        $daysBefore = collect($week->days())
            ->filter(fn (CarbonInterface $day) => $day->lt($week->today) && $this->isPlannedOn($day))
            ->map(fn (CarbonInterface $day) => $day->dayOfWeekIso)
            ->values()->all();

        $this->fill($data);

        if (! $this->isDirty()) {
            return $this;
        }

        $this->fill(['days_from' => $week->today, 'days_before' => $daysBefore]);

        // No old week uses this row yet: no new row needed
        if ($this->starts_on->gte($monday)) {
            $this->save();

            return $this;
        }

        $new = $this->replicate()->fill(['starts_on' => $monday]);
        $this->discardChanges();

        // All steps are saved, or none
        return DB::transaction(function () use ($new, $monday) {
            $this->stop();
            $new->save();
            $this->ticks()->whereDate('date', '>=', $monday)->update(['habit_id' => $new->id]);

            return $new;
        });
    }

    // Delete: the habit ends last Sunday. The row and its ticks stay, for the old weeks
    public function stop(): void
    {
        $stopped = self::query()->active()->whereKey($this->id)
            ->update(['ends_on' => (new Week)->monday->subDay()]);

        // Someone was faster, for example a double click
        abort_if($stopped === 0, 404);
    }
}
