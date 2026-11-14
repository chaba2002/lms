<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->status !== 'active') {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson()) {
                abort(403, 'Akaunti yako imesimamishwa.');
            }

            return redirect()->route('login')
                ->withErrors(['login' => 'Akaunti yako imesimamishwa. Wasiliana nasi kwa msaada.']);
        }

        return $next($request);
    }
}