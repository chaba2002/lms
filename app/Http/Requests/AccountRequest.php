<?php

namespace App\Http\Requests;

use App\Models\User;
use App\Support\PhoneNumber;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AccountRequest extends FormRequest
{
    public function authorize(): bool
    {
        $ability = $this->routeIs('admin.students.*') ? 'manage students' : 'manage instructors';

        return $this->user()->can($ability);
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['phone' => PhoneNumber::normalize($this->input('phone'))]);
    }

    public function rules(): array
    {
        $target = $this->route('student') ?? $this->route('instructor');
        $ignoreId = $target instanceof User ? $target->id : null;

        return [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'regex:/^255[67]\d{8}$/', Rule::unique('users', 'phone')->ignore($ignoreId)],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($ignoreId)],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Weka namba sahihi ya simu, mfano 0712 345 678.',
            'phone.unique' => 'Namba hii tayari inatumika.',
            'email.unique' => 'Barua pepe hii tayari inatumika.',
        ];
    }
}