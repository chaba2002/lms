<?php

namespace App\Console\Commands;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Console\Command;
use Throwable;

class ReconcilePayments extends Command
{
    protected $signature = 'payments:reconcile';

    protected $description = 'Hakiki malipo yaliyokwama kwa provider na ufunge oda zilizoisha muda';

    public function handle(PaymentService $payments): int
    {
        // 1. Malipo pending ya saa 24 zilizopita (webhook iliyopotea au kuchelewa)
        Payment::where('status', PaymentStatus::Pending)
            ->where('created_at', '<=', now()->subMinute())
            ->where('created_at', '>=', now()->subDay())
            ->chunkById(50, function ($chunk) use ($payments) {
                foreach ($chunk as $payment) {
                    try {
                        $payments->sync($payment);
                    } catch (Throwable $e) {
                        report($e);
                    }
                }
            });

        // 2. Zaidi ya saa 24 bila uthibitisho: jaribu mara ya mwisho, kisha yaonyeshe kama yameshindwa
        Payment::where('status', PaymentStatus::Pending)
            ->where('created_at', '<', now()->subDay())
            ->chunkById(50, function ($chunk) use ($payments) {
                foreach ($chunk as $payment) {
                    try {
                        $payments->sync($payment);
                    } catch (Throwable $e) {
                        report($e);
                    }

                    if ($payment->fresh()->status === PaymentStatus::Pending) {
                        $payment->update(['status' => PaymentStatus::Failed, 'failure_reason' => 'Muda umeisha bila uthibitisho']);
                    }
                }
            });

        // 3. Oda pending zilizopita muda na zisizo na malipo yanayoendelea
        Order::where('status', OrderStatus::Pending)
            ->where('expires_at', '<', now())
            ->whereDoesntHave('payments', fn ($q) => $q->whereIn('status', [PaymentStatus::Pending, PaymentStatus::Review]))
            ->update(['status' => OrderStatus::Expired]);

        return self::SUCCESS;
    }
}
