<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaskRequest extends FormRequest
{
    // The same rules for the website and the API
    public function rules(): array
    {
        // Add: only a title
        if ($this->isMethod('post')) {
            return ['title' => 'required|string|max:255'];
        }

        // Change: a tick sends only is_done, an edit sends only the title. Both is fine too
        return [
            'title' => 'sometimes|required|string|max:255',
            'is_done' => 'required_without:title|boolean',
        ];
    }
}
