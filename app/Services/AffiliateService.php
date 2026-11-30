<?php

namespace App\Services;

use App\Models\AffiliateCommission;
use App\Models\InstructorEarning;
use App\Models\Order;
use App\Models\Payout;
use App\Models\User;
use App\Support\PhoneNumber;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AffiliateService
{
    /** Mwanafunzi anajiunga na kupata code yake. */
    public function join(User $user): User
    {
        abort_unless($user->hasRole('student'), 403);

        if (filled($user->affiliate_code)) {
            return $user;
        }

        do {
            $code = strtoupper(Str::random(8));
        } while (User::where('affiliate_code', $code)->exists());

        $user->forceFill(['affiliate_code' => $code])->save();

        return $user;
    }

    /** Inaitwa oda inapotengenezwa: inaweka affiliate kutoka kwenye cookie. */
    public function attach(Order $order, User $buyer): void
    {
        $code = strtoupper((string) request()->cookie('lms_ref'));

        if ($code === '' || $order->affiliate_id) {
            return;
        }

        $affiliate = User::where('affiliate_code', $code)->where('status', '!=', 'blocked')->first();

        // Hawezi kujilipa mwenyewe
        if (! $affiliate || $affiliate->id === $buyer->id) {
            return;
        }

        $order->forceFill(['affiliate_id' => $affiliate->id])->save();
    }

    /** Inaitwa malipo yakifanikiwa (idempotent: order_id ni unique). Iite BAADA ya EarningService::record. */
    public function record(Order $order): void
    {
        if (! $order->affiliate_id) {
            return;
        }

        $order->loadMissing('course');
        $affiliate = User::find($order->affiliate_id);

        if (! $affiliate || $affiliate->status === 'blocked' || $affiliate->id === $order->user_id) {
            return;
        }

        $percent = (float) ($order->course->affiliate_percent ?? config('lms.affiliate.default_percent', 10));
        $gross = (int) $order->amount;
        $amount = (int) round($gross * $percent / 100);

        // Commission inatoka sehemu ya mfumo, kwa hiyo haiwezi kuzidi makato ya mfumo
        $earning = InstructorEarning::where('order_id', $order->id)->first();

        if ($earning) {
            $amount = min($amount, (int) $earning->fee_amount);
        }

        if ($amount <= 0) {
            return;
        }

        AffiliateCommission::firstOrCreate(
            ['order_id' => $order->id],
            [
                'affiliate_id' => $affiliate->id,
                'course_id' => $order->course_id,
                'gross_amount' => $gross,
                'percent' => $percent,
                'amount' => $amount,
                'status' => 'available',
                'available_at' => now()->addDays((int) config('lms.affiliate.hold_days', 7)),
            ]
        );
    }

    /** @return string|null  'reversed' | 'paid' (admin ashughulikie) | null */
    public function reverse(Order $order): ?string
    {
        $row = AffiliateCommission::where('order_id', $order->id)->lockForUpdate()->first();

        if (! $row) {
            return null;
        }

        if ($row->status === 'available') {
            $row->update(['status' => 'reversed']);

            return 'reversed';
        }

        if ($row->status === 'requested' && $row->payout_id) {
            $row->update(['status' => 'reversed']);
            $payout = Payout::lockForUpdate()->find($row->payout_id);

            if ($payout && $payout->status === 'requested') {
                $left = (int) $payout->amount - (int) $row->amount;

                $left > 0
                    ? $payout->update(['amount' => $left])
                    : $payout->update([
                        'status' => 'rejected',
                        'actioned_at' => now(),
                        'note' => 'Mauzo yote ya ombi hili yalirudishiwa wateja (refund).',
                    ]);
            }

            return 'reversed';
        }

        return $row->status === 'paid' ? 'paid' : null;
    }

    public function available(User $user): int
    {
        return (int) AffiliateCommission::where('affiliate_id', $user->id)
            ->where('status', 'available')->where('available_at', '<=', now())->sum('amount');
    }

    public function onHold(User $user): int
    {
        return (int) AffiliateCommission::where('affiliate_id', $user->id)
            ->where('status', 'available')->where('available_at', '>', now())->sum('amount');
    }

    public function sum(User $user, string $status): int
    {
        return (int) AffiliateCommission::where('affiliate_id', $user->id)->where('status', $status)->sum('amount');
    }

    public function requestPayout(User $user, string $phone): Payout
    {
        $phone = PhoneNumber::normalize($phone);

        if (! preg_match('/^255[67]\d{8}$/', (string) $phone)) {
            throw new DomainException('Weka namba sahihi ya simu, mfano 0712 345 678.');
        }

        return DB::transaction(function () use ($user, $phone) {
            $rows = AffiliateCommission::where('affiliate_id', $user->id)
                ->where('status', 'available')->where('available_at', '<=', now())
                ->lockForUpdate()->get();

            $total = (int) $rows->sum('amount');
            $min = (int) config('lms.affiliate.min_payout', 10000);

            if ($total <= 0 || $total < $min) {
                throw new DomainException('Salio lako ni chini ya kiwango cha chini cha kutoa (TSh ' . number_format($min) . ').');
            }

            // Safu ya instructor_id inashikilia mtumiaji anayelipwa (mwalimu au affiliate)
            $payout = Payout::create([
                'instructor_id' => $user->id,
                'type' => 'affiliate',
                'amount' => $total,
                'phone' => $phone,
                'status' => 'requested',
            ]);

            AffiliateCommission::whereIn('id', $rows->pluck('id'))
                ->update(['status' => 'requested', 'payout_id' => $payout->id]);

            return $payout;
        });
    }
}