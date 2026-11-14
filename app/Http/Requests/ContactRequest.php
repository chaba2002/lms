<?php

namespace App\Http\Requests;

use App\Support\PhoneNumber;
use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['phone' => PhoneNumber::normalize($this->input('phone')) ?: null]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'required_without:email', 'regex:/^255[67]\d{8}$/'],
            'email' => ['nullable', 'required_without:phone', 'email', 'max:255'],
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Weka namba sahihi ya simu, mfano 0712 345 678.',
            'phone.required_without' => 'Weka namba ya simu au barua pepe ili tuweze kukujibu.',
            'email.required_without' => 'Weka barua pepe au namba ya simu ili tuweze kukujibu.',
            'message.min' => 'Ujumbe ni mfupi mno (angalau herufi 10).',
        ];
    }
}