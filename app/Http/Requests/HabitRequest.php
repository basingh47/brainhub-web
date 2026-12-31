<?php

namespace App\Http\Requests;

use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class HabitRequest extends FormRequest
{
    // Runs before the rules, so an old or another user's habit gives 404 or 403, not a message about the name
    public function authorize(): bool
    {
        if ($this->route('habit')) {
            Gate::authorize('update', $this->route('habit'));
        }

        return true;
    }

    // Runs before the rules: a form sends "3" and "1", we save [1, 3]
    protected function prepareForValidation(): void
    {
        $days = $this->input('days');

        if (is_array($days)) {
            $this->merge([
                'days' => collect($days)
                    ->map(fn ($day) => is_string($day) && ctype_digit($day) ? (int) $day : $day)
                    ->sort()->values()->all(),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'name' => ['bail', 'required', 'string', 'max:255', $this->newName(...)],
            'days' => 'required|array',
            'days.*' => 'integer|between:1,7|distinct', // 1 = Monday, 7 = Sunday
        ];
    }

    public function messages(): array
    {
        return [
            'days.required' => 'Choose at least one day.',
        ];
    }

    // Two active habits cannot have the same name. "gym" and "Gym" are the same
    private function newName(string $attribute, string $value, Closure $fail): void
    {
        $isUsed = $this->user()->habits()->active()
            ->when($this->route('habit'), fn ($query, $habit) => $query->whereKeyNot($habit))
            ->pluck('name')
            ->contains(fn (string $name) => Str::lower($name) === Str::lower($value));

        if ($isUsed) {
            $fail('You already have a habit with this name.');
        }
    }
}
