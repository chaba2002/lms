<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Support\PhoneNumber;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('student.profile.edit', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $request->merge(['phone' => PhoneNumber::normalize($request->input('phone'))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'regex:/^255[67]\d{8}$/', Rule::unique('users', 'phone')->ignore($user->id)],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
        ], [
            'phone.regex' => 'Weka namba sahihi ya simu, mfano 0712 345 678.',
            'phone.unique' => 'Namba hii tayari inatumika.',
        ]);

        $phoneChanged = $data['phone'] !== $user->phone;

        $user->fill([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => filled($data['email'] ?? null) ? strtolower($data['email']) : null,
        ]);

        if ($phoneChanged) {
            $user->phone_verified_at = null; // namba mpya lazima ithibitishwe tena
        }

        $user->save();

        if ($phoneChanged) {
            return redirect()->route('phone.verify')->with('status', 'Thibitisha namba yako mpya ya simu.');
        }

        return back()->with('status', 'Wasifu umehifadhiwa.');
    }

    public function password(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ], [
            'current_password.current_password' => 'Nenosiri la sasa si sahihi.',
        ]);

        $request->user()->update(['password' => $request->password]); // cast ya 'hashed' inalihash

        return back()->with('status', 'Nenosiri limebadilishwa.');
    }
}