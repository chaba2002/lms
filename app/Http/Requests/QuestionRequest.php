<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class QuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('course'));
    }

    /** Ondoa safu za chaguo zisizo na maandishi na urekebishe muundo. */
    protected function prepareForValidation(): void
    {
        $options = collect($this->input('options', []))
            ->filter(fn ($o) => is_array($o) && filled(trim((string) ($o['text'] ?? ''))))
            ->map(fn ($o) => ['text' => trim((string) $o['text']), 'correct' => ! empty($o['correct'])])
            ->values()->all();

        $this->merge(['options' => $options]);
    }

    public function rules(): array
    {
        return [
            'type' => ['required', 'in:single,multiple'],
            'text' => ['required', 'string', 'max:1000'],
            'explanation' => ['nullable', 'string', 'max:1000'],
            'points' => ['required', 'integer', 'between:1,10'],
            'options' => ['required', 'array', 'min:2', 'max:8'],
            'options.*.text' => ['required', 'string', 'max:500'],
            'options.*.correct' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return ['options.min' => 'Weka angalau chaguo 2.'];
    }

    public function after(): array
    {
        return [function (Validator $validator) {
            $correct = collect((array) $this->input('options', []))->where('correct', true)->count();

            if ($correct === 0) {
                $validator->errors()->add('options', 'Chagua angalau jibu moja sahihi.');
            } elseif ($this->input('type') === 'single' && $correct > 1) {
                $validator->errors()->add('options', 'Swali la chaguo moja liwe na jibu moja tu sahihi.');
            }
        }];
    }
}
