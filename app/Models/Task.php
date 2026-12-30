<?php

namespace App\Models;

use Database\Factories\TaskFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['title', 'is_done'])]
class Task extends Model
{
    /** @use HasFactory<TaskFactory> */
    use HasFactory,SoftDeletes;

    /**
     * @return array{is_done: 'boolean', completed_at: 'datetime'}
     */
    protected function casts(): array
    {
        return [
            'is_done' => 'boolean',
            'completed_at' => 'datetime',
        ];
    }

    /**
     * The list for today: open tasks, and tasks completed today. The database saves times in UTC.
     *
     * @param  Builder<Task>  $query
     */
    public function scopeForToday(Builder $query): void
    {
        $midnight = now(config('app.display_timezone'))->startOfDay()->utc();

        $query->where(fn (Builder $query) => $query
            ->where('is_done', false)
            ->orWhere('completed_at', '>=', $midnight));
    }

    // Runs before every save: tick saves the time, untick clears it
    protected static function booted(): void
    {
        static::saving(function (Task $task) {
            if ($task->isDirty('is_done')) {
                $task->completed_at = $task->is_done ? now() : null;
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
}
