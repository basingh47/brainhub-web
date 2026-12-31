<?php

namespace App\Models;

use Database\Factories\HabitTickFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// One day on which a habit was done
#[Fillable(['date'])]
class HabitTick extends Model
{
    /** @use HasFactory<HabitTickFactory> */
    use HasFactory;

    /**
     * @return array{date: 'date'}
     */
    protected function casts(): array
    {
        return [
            'date' => 'date',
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
