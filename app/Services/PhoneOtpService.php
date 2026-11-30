<?php

namespace App\Services;

use App\Models\PhoneOtp;
use App\Models\User;
use App\Services\Sms\SmsGateway;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Throwable;

class PhoneOtpService
{
    public function __construct(private SmsGateway $sms) {}

    public function send(User $user): void
    {
        $key = 'otp-send:'.$user->id;

        if (RateLimiter::tooManyAttempts($key, 3)) {
            throw ValidationException::withMessages([
                'code' => 'Umeomba namba mara nyingi. Subiri dakika chache ujaribu tena.',
            ]);
        }

        RateLimiter::hit($key, 600);

        $code = (string) random_int(100000, 999999);

        PhoneOtp::where('user_id', $user->id)->delete();
        $otp = PhoneOtp::create([
            'user_id' => $user->id,
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes(10),
        ]);

        try {
            $this->sms->send(
                $user->phone,
                'Namba yako ya uthibitisho ya '.config('app.name')." ni {$code}. Inaisha baada ya dakika 10."
            );
        } catch (Throwable $exception) {
            $otp->delete();

            throw $exception;
        }
    }

    public function verify(User $user, string $code): bool
    {
        $otp = PhoneOtp::where('user_id', $user->id)->latest()->first();

        if (! $otp || $otp->expires_at->isPast() || $otp->attempts >= 5) {
            return false;
        }

        $otp->increment('attempts');

        if (! Hash::check($code, $otp->code_hash)) {
            return false;
        }

        $user->forceFill(['phone_verified_at' => now()])->save();
        $otp->delete();

        return true;
    }

    public function hasActiveOtp(User $user): bool
    {
        return PhoneOtp::where('user_id', $user->id)
            ->where('expires_at', '>', now())
            ->where('attempts', '<', 5)
            ->exists();
    }
}
