<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\PhoneOtpService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PhoneVerificationController extends Controller
{
    public function show(Request $request, PhoneOtpService $otp)
    {
        $user = $request->user();

        if ($user->hasVerifiedPhone()) {
            return redirect($user->homePath());
        }

        $smsError = null;

        if (! $otp->hasActiveOtp($user)) {
            try {
                $otp->send($user);
            } catch (ValidationException $exception) {
                $smsError = $exception->errors()['code'][0] ?? 'Imeshindikana kutuma SMS. Jaribu tena baadaye.';
            }
        }

        return view('auth.verify-phone', compact('smsError'));
    }

    public function verify(Request $request, PhoneOtpService $otp)
    {
        $request->validate(['code' => ['required', 'digits:6']]);

        if (! $otp->verify($request->user(), $request->code)) {
            return back()->withErrors(['code' => 'Namba si sahihi au imeisha muda.']);
        }

        return redirect($request->user()->homePath())
            ->with('status', 'Namba ya simu imethibitishwa.');
    }

    public function resend(Request $request, PhoneOtpService $otp)
    {
        $otp->send($request->user());

        return back()->with('status', 'Namba mpya imetumwa kwa SMS.');
    }
}
