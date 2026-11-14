<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStaffHasTwoFactor
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (config('lms.require_2fa_staff')
            && $user
            && $user->hasAnyRole(['super-admin', 'admin', 'instructor'])
            && ! $user->two_factor_confirmed_at) {
            return redirect()->route('security')
                ->with('warning', 'Kwa usalama, washa uthibitishaji wa hatua mbili (2FA) kabla ya kuendelea.');
        }

        return $next($request);
    }
}