<?php

namespace App\Http\Requests;

use Closure;
use Illuminate\Foundation\Http\FormRequest;

// The ids of all active habits in the new order. The API sends a list, a button on the website sends "3,1,2"
class HabitOrderRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('ids'))) {
            $this->merge(['ids' => explode(',', $this->input('ids'))]);
        }
    }

    public function rules(): array
    {
        return [
            'ids' => ['bail', 'required', 'array', $this->allMyHabits(...)],
            'ids.*' => 'integer',
        ];
    }

    /**
     * @return list<int>
     */
    public function ids(): array
    {
        return array_values(array_map(intval(...), $this->validated('ids')));
    }

    // Exactly my active habits, each one once. Not so when the page is old, for example after an edit in another tab
    private function allMyHabits(string $attribute, array $value, Closure $fail): void
    {
        $mine = $this->user()->habits()->active()->pluck('id')->map(fn (int $id) => (string) $id);
        $sent = collect($value)->map(fn ($id) => is_scalar($id) ? (string) $id : '');

        if ($mine->sort()->values()->all() !== $sent->sort()->values()->all()) {
            $fail('Your habits have changed. Please try again.');
        }
    }
}
