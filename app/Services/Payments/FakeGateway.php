<?php

namespace App\Services\Payments;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/** Gateway ya majaribio: haitumi pesa. Hali inawekwa kwa `php artisan payments:simulate`. */
class FakeGateway implements PaymentGatewayInterface
{
    public function name(): string
    {
        return 'fake';
    }

    public function initiate(Payment $payment, string $phone): array
    {
        return ['status' => 'PROCESSING', 'orderReference' => $payment->reference, 'fake' => true];
    }

    public function status(string $reference): GatewayStatus
    {
        $outcome = Cache::get("fake-payment:{$reference}", 'pending');

        return match ($outcome) {
            'success' => new GatewayStatus('successful', 'FAKE'.$reference, (float) Cache::get("fake-amount:{$reference}"), null, ['fake' => true]),
            'failed' => new GatewayStatus('failed', null, null, 'Imeshindwa (jaribio)', ['fake' => true]),
            default => new GatewayStatus('pending'),
        };
    }

    public function parseWebhook(Request $request): ?WebhookEvent
    {
        return null;
    }
}
