<?php

namespace App\Services\Payments;

use App\Models\Payment;
use Illuminate\Http\Request;

interface PaymentGatewayInterface
{
    public function name(): string;

    /** Tuma ombi la malipo kwa simu ya mteja. Rudisha jibu ghafi la provider. */
    public function initiate(Payment $payment, string $phone): array;

    /** Uliza provider hali halisi ya malipo (kwa reference yetu). */
    public function status(string $reference): GatewayStatus;

    /** Soma webhook. Rudisha null ikiwa ni batili kabisa. */
    public function parseWebhook(Request $request): ?WebhookEvent;
}
