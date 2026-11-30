<?php

namespace App\Http\Responses;

use Illuminate\Contracts\Support\Responsable;

class RoleRedirectResponse implements Responsable
{
    public function toResponse($request)
    {
        $user = auth()->user();

        // Angalia jukumu la mtumiaji na umpeleke sehemu husika
        if ($user->hasRole(['admin', 'super-admin'])) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->hasRole('instructor')) {
            return redirect()->route('instructor.dashboard');
        }

        return redirect()->route('student.dashboard');
    }
}
