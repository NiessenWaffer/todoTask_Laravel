<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTodoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'              => ['required', 'string', 'max:255'],
            'description'        => ['nullable', 'string'],
            'tags'               => ['nullable', 'string', 'max:500'],
            'category_id'        => ['nullable', 'exists:categories,id'],
            'due_date'           => ['nullable', 'date', 'after_or_equal:today'],
            'priority'           => ['nullable', 'in:low,medium,high'],
            'is_recurring'       => ['nullable', 'boolean'],
            'recurrence_pattern' => ['nullable', 'in:daily,weekly,monthly'],
            'remind_me'          => ['nullable', 'boolean'],
        ];
    }
}
