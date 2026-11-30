<?php

namespace App\Services;

use App\Models\InstructorEarning;
use App\Models\Order;
use App\Models\Payout;
use App\Models\User;
use App\Models\AffiliateCommission;
use App\Support\PhoneNumber;
use DomainException;
use Illuminate\Support\Facades\DB;

class EarningService
{
    /** Inaitwa malipo yakifanikiwa. Ni idempotent (order_id ni unique). */
    public function record(Order $order): void
    {
        $order->loadMissing('course.instructor');
        $instructor = $order->course?->instructor;

        // Kozi za admin hazina mapato ya mwalimu
        if (! $instructor || ! $instructor->hasRole('instructor')) {
            return;
        }

        $percent = (float) ($instructor->platform_fee_percent ?? config('lms.instructor.default_fee_percent', 20));
        $gross = (int) $order->amount;
        $fee = (int) round($gross * $percent / 100);

        InstructorEarning::firstOrCreate(
            ['order_id' => $order->id],
            [
                'instructor_id' => $instructor->id,
                'course_id' => $order->course_id,
                'gross_amount' => $gross,
                'fee_percent' => $percent,
                'fee_amount' => $fee,
                'net_amount' => $gross - $fee,
                'status' => 'available',
            ]
        );
    }

   /** @return string|null 'reversed' | 'paid' (mapato yalishalipwa: admin ashughulikie) | null */
    public function reverse(Order $order): ?string
    {
        $earning = InstructorEarning::where('order_id', $order->id)->lockForUpdate()->first();

        if (! $earning) {
            return null;
        }

        if ($earning->status === 'available') {
            $earning->update(['status' => 'reversed']);

            return 'reversed';
        }

        if ($earning->status === 'requested' && $earning->payout_id) {
            $earning->update(['status' => 'reversed']);

            $payout = Payout::lockForUpdate()->find($earning->payout_id);

            if ($payout && $payout->status === 'requested') {
                $left = (int) $payout->amount - (int) $earning->net_amount;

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

        return $earning->status === 'paid' ? 'paid' : null;
    }

    public function sum(User $instructor, string $status): int
    {
        return (int) InstructorEarning::where('instructor_id', $instructor->id)
            ->where('status', $status)->sum('net_amount');
    }

    public function requestPayout(User $instructor, string $phone): Payout
    {
        $phone = PhoneNumber::normalize($phone);

        if (! preg_match('/^255[67]\d{8}$/', (string) $phone)) {
            throw new DomainException('Weka namba sahihi ya simu, mfano 0712 345 678.');
        }

        return DB::transaction(function () use ($instructor, $phone) {
            $rows = InstructorEarning::where('instructor_id', $instructor->id)
                ->where('status', 'available')->lockForUpdate()->get();

            $total = (int) $rows->sum('net_amount');
            $min = (int) config('lms.instructor.min_payout', 10000);

            if ($total <= 0 || $total < $min) {
                throw new DomainException('Salio lako ni chini ya kiwango cha chini cha kutoa (TSh ' . number_format($min) . ').');
            }

            $payout = Payout::create([
                'instructor_id' => $instructor->id,
                'amount' => $total,
                'phone' => $phone,
                'status' => 'requested',
            ]);

            InstructorEarning::whereIn('id', $rows->pluck('id'))
                ->update(['status' => 'requested', 'payout_id' => $payout->id]);

            return $payout;
        });
    }

    public function approve(Payout $payout, User $admin, ?string $reference): void
    {
        DB::transaction(function () use ($payout, $admin, $reference) {
            $payout = Payout::lockForUpdate()->findOrFail($payout->id);

            if ($payout->status !== 'requested') {
                throw new DomainException('Ombi hili tayari limeshughulikiwa.');
            }

            $payout->update([
                'status' => 'paid',
                'actioned_by' => $admin->id,
                'actioned_at' => now(),
                'reference' => $reference,
            ]);

            InstructorEarning::where('payout_id', $payout->id)->where('status', 'requested')
                ->update(['status' => 'paid']);

            AffiliateCommission::where('payout_id', $payout->id)->where('status', 'requested')
            ->update(['status' => 'paid']);
        });
    }

    public function reject(Payout $payout, User $admin, string $note): void
    {
        DB::transaction(function () use ($payout, $admin, $note) {
            $payout = Payout::lockForUpdate()->findOrFail($payout->id);

            if ($payout->status !== 'requested') {
                throw new DomainException('Ombi hili tayari limeshughulikiwa.');
            }

            $payout->update([
                'status' => 'rejected',
                'actioned_by' => $admin->id,
                'actioned_at' => now(),
                'note' => $note,
            ]);

            InstructorEarning::where('payout_id', $payout->id)->where('status', 'requested')
                ->update(['status' => 'available', 'payout_id' => null]);

            AffiliateCommission::where('payout_id', $payout->id)->where('status', 'requested')
            ->update(['status' => 'available', 'payout_id' => null]);
        });
    }
}