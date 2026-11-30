<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class QuizRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('course'));
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
        'is_required' => $this->boolean('is_required'),
        ...($this->filled('lesson_id') ? ['max_attempts' => null] : []),
    ]);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'pass_mark' => ['required', 'integer', 'between:1,100'],
            'max_attempts' => ['nullable', 'integer', 'between:1,20'],
            'time_limit_minutes' => ['nullable', 'integer', 'between:1,600'],
            'is_required' => ['boolean'],
            'lesson_id' => ['nullable', Rule::exists('lessons', 'id')->where('course_id', $this->route('course')->id)],
        ];
    }


}
