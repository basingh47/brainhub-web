<?php

namespace App\Models;

use Database\Factories\HabitTickFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// The answer for one day: done (✓), or not done (✗) when the user chose that. No row = no answer
#[Fillable(['date', 'is_done'])]
class HabitTick extends Model
{
    /** @use HasFactory<HabitTickFactory> */
    use HasFactory;

    protected $attributes = ['is_done' => true];

    /**
     * @return array{date: 'date', is_done: 'boolean'}
     */
    protected function casts(): array
    {
        return [
            'date' => 'date',
            'is_done' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Habit, $this>
     */
    public function habit(): BelongsTo
    {
        return $this->belongsTo(Habit::class);
    }
}
