<?php

namespace App\Http\Requests;

use App\Support\Week;
use Carbon\CarbonImmutable;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

// Tick (PUT) and untick (DELETE). The date comes from the address: /habits/2/ticks/2026-12-28
class HabitTickRequest extends FormRequest
{
    public function authorize(): bool
    {
        Gate::authorize('update', $this->route('habit'));

        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['date' => $this->route('date')]);
    }

    public function rules(): array
    {
        $week = new Week;

        return [
            'date' => [
                'bail',
                'required',
                'date_format:Y-m-d',
                'after_or_equal:'.$week->monday->toDateString(),
                'before_or_equal:'.$week->today->toDateString(),
                $this->plannedDay(...),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'date.after_or_equal' => 'This week is over.',
            'date.before_or_equal' => 'This day is still to come.',
        ];
    }

    public function day(): CarbonImmutable
    {
        return CarbonImmutable::parse($this->validated('date'));
    }

    // Untick is always fine: after an edit, a tick can be on a day that is not planned any more
    private function plannedDay(string $attribute, string $value, Closure $fail): void
    {
        if ($this->isMethod('put') && ! $this->route('habit')->isPlannedOn(CarbonImmutable::parse($value))) {
            $fail('This day is not planned.');
        }
    }
}
