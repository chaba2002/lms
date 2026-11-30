<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class CaptureReferral
{
    public function handle(Request $request, Closure $next)
    {
        $code = strtoupper((string) $request->query('ref'));

        if (preg_match('/^[A-Z0-9]{6,12}$/', $code) && User::where('affiliate_code', $code)->exists()) {
            Cookie::queue('lms_ref', $code, 60 * 24 * (int) config('lms.affiliate.cookie_days', 30));
        }

        return $next($request);
    }
}