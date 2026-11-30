<?php

namespace App\Http\Requests;

use App\Enums\CourseLevel;
use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        $course = $this->route('course');

        return $course
            ? $this->user()->can('update', $course)
            : $this->user()->can('create', Course::class);
    }

    protected function prepareForValidation(): void
    {

        $free = $this->boolean('is_free');

        $this->merge([
            'is_free' => $free,
            'is_featured' => $this->boolean('is_featured'),
            'price' => $free ? 0 : $this->input('price'),
            'discount_price' => $free ? null : $this->input('discount_price'),
            'certificate_enabled' => $this->boolean('certificate_enabled'),
            'duration_minutes' => $this->input('duration_minutes') ?: 0,
        ]);
    }

    public function rules(): array
    {
        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'short_description' => ['nullable', 'string', 'max:300'],
            'description' => ['nullable', 'string', 'max:65000'],
            'is_free' => ['boolean'],
            'price' => ['required', 'integer', $this->boolean('is_free') ? 'min:0' : 'min:1', 'max:100000000'],
            'discount_price' => ['nullable', 'integer', 'min:0', 'lt:price'],
            'level' => ['required', Rule::enum(CourseLevel::class)],
            'certificate_enabled' => ['boolean'],
            'language' => ['required', Rule::in(['sw', 'en'])],
            'duration_minutes' => ['integer', 'min:0', 'max:100000'],
            'access_days' => ['nullable', 'integer', 'min:1', 'max:3650'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];

        // Admin tu ndiye anachagua mwalimu; mwalimu mwenyewe huwekwa kiotomatiki
        if ($this->user()->isAdmin()) {
            $rules['is_featured'] = ['boolean'];
            $rules['instructor_id'] = ['required', function ($attribute, $value, $fail) {
                if (! User::role(['instructor', 'admin', 'super-admin'])->whereKey($value)->exists()) {
                    $fail('Mwalimu aliyechaguliwa si sahihi.');
                }
            }];
        }

        return $rules;
    }
}
