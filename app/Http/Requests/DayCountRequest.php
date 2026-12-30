<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DayCountRequest extends FormRequest
{
    // Runs before the rules: only "Days left" can repeat
    protected function prepareForValidation(): void
    {
        $this->merge([
            'repeats_yearly' => $this->input('type') === 'left' && $this->boolean('repeats_yearly'),
        ]);
    }

    public function rules(): array
    {
        $today = now(config('app.display_timezone'))->toDateString();

        return [
            'name' => 'required|string|max:255',
            'emoji' => 'nullable|string|max:32',
            'type' => 'required|in:left,since',
            'format' => 'required|in:days,weeks,months,years',
            'date' => ['required', 'date_format:Y-m-d', Rule::when($this->input('type') === 'since', "before_or_equal:$today")],
            'repeats_yearly' => 'boolean',
        ];
    }

    // Our own text for one error; the others keep Laravel's text
    public function messages(): array
    {
        return [
            'date.before_or_equal' => '"Days since" needs today or a past date.',
        ];
    }
}
