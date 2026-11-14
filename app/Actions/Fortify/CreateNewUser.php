<?php

namespace App\Actions\Fortify;

use App\Models\User;
use App\Support\PhoneNumber;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    public function create(array $input): User
    {
        $input['phone'] = PhoneNumber::normalize($input['phone'] ?? null);

        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'regex:/^255[67]\d{8}$/', Rule::unique(User::class, 'phone')],
            'email' => ['nullable', 'email', 'max:255', Rule::unique(User::class, 'email')],
            'password' => $this->passwordRules(),
        ], [
            'phone.regex' => 'Weka namba sahihi ya simu, mfano 0712 345 678.',
            'phone.unique' => 'Namba hii tayari imesajiliwa.',
        ])->validate();

        $user = User::create([
            'name' => $input['name'],
            'phone' => $input['phone'],
            'email' => isset($input['email']) ? strtolower($input['email']) : null,
            'password' => $input['password'],
        ]);

        $user->assignRole('student'); // kamwe usiruhusu kujisajili kama instructor/admin

        return $user;
    }
}