<?php

namespace App\Models;

use Database\Factories\DayCountFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

#[Fillable(['name', 'emoji', 'date', 'type', 'repeats_yearly'])]
class DayCount extends Model
{
    /** @use HasFactory<DayCountFactory> */
    use HasFactory, SoftDeletes;

    /**
     * @return array{date: 'date', repeats_yearly: 'boolean'}
     */
    protected function casts(): array
    {
        return [
            'date' => 'date',
            'repeats_yearly' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The date we count to. A yearly date jumps to the next time it comes.
     *
     * @return Attribute<\Carbon\Carbon, never>
     */
    protected function nextDate(): Attribute
    {
        return Attribute::get(function () {
            if (! $this->repeats_yearly) {
                return $this->date;
            }

            $years = $this->today()->year - $this->date->year;
            $next = $this->date->copy()->addYearsNoOverflow($years);

            // Already over this year? Take next year.
            return $next->lt($this->today())
                ? $this->date->copy()->addYearsNoOverflow($years + 1)
                : $next;
        })->withoutObjectCaching();
    }

    /**
     * Days left, or days since. Less than 0 = passed.
     *
     * @return Attribute<int, never>
     */
    protected function days(): Attribute
    {
        return Attribute::get(fn () => $this->type === 'since'
            ? (int) $this->date->diffInDays($this->today())
            : (int) $this->today()->diffInDays($this->next_date));
    }

    // Today's date in India, not UTC
    private function today(): Carbon
    {
        return Carbon::parse(now(config('app.display_timezone'))->toDateString());
    }
}
