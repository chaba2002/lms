<?php

namespace App\Services;

use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AccountService
{
    public function setStatus(User $actor, User $target, string $status): void
    {
        if ($actor->is($target)) {
            throw new DomainException('Huwezi kubadilisha hali ya akaunti yako mwenyewe.');
        }

        $target->forceFill(['status' => $status, 'remember_token' => Str::random(60)])->save();
        $this->revokeSessions($target);
    }

    /** Weka nenosiri la muda na urudishe (la kuonyeshwa mara moja tu kwa admin). */
    public function resetPassword(User $target): string
    {
        $password = $this->temporaryPassword();

        $target->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
        $this->revokeSessions($target);

        return $password;
    }

    /** @return array{0: User, 1: string} [mwalimu, nenosiri la muda] */
    public function createInstructor(array $data): array
    {
        $password = $this->temporaryPassword();

        $user = DB::transaction(function () use ($data, $password) {
            $user = User::create([
                'name' => $data['name'],
                'phone' => $data['phone'],
                'email' => filled($data['email'] ?? null) ? strtolower($data['email']) : null,
                'password' => $password,
            ]);

            $user->forceFill(['phone_verified_at' => now()])->save();
            $user->assignRole('instructor');

            return $user;
        });

        return [$user, $password];
    }

    /** Herufi zisizochanganya (bila l, 1, I, O, 0) ili iwe rahisi kusoma kwa simu. */
    public function temporaryPassword(int $length = 10): string
    {
        $chars = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $out = '';

        for ($i = 0; $i < $length; $i++) {
            $out .= $chars[random_int(0, strlen($chars) - 1)];
        }

        return $out;
    }

    private function revokeSessions(User $user): void
    {
        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))->where('user_id', $user->id)->delete();
        }
    }
}