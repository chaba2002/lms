<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Models\PaymentWebhookLog;
use App\Services\Payments\PaymentGatewayInterface;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Throwable;

class WebhookController extends Controller
{
    public function __invoke(Request $request, PaymentGatewayInterface $gateway, PaymentService $payments)
    {
        // Hifadhi kila ombi kabla ya kuchakata (ushahidi wa migogoro)
        $log = PaymentWebhookLog::create([
            'provider' => $gateway->name(),
            'ip_address' => $request->ip(),
            'payload' => $request->json()->all() ?: null,
        ]);

        $event = $gateway->parseWebhook($request);

        if (! $event) {
            $log->update(['outcome' => 'invalid_payload', 'processed_at' => now()]);

            return response()->json(['message' => 'Invalid payload'], 400);
        }

        $log->update([
            'event' => $event->type,
            'reference' => $event->reference,
            'signature_valid' => $event->verified,
        ]);

        if (config('lms.payments.require_signature') && ! $event->verified) {
            $log->update(['outcome' => 'rejected_signature', 'processed_at' => now()]);

            return response()->json(['message' => 'Invalid signature'], 401);
        }

        try {
            $outcome = $payments->handleWebhook($event);
            $log->update(['outcome' => $outcome, 'processed_at' => now()]);
        } catch (Throwable $e) {
            report($e);
            $log->update(['outcome' => 'error', 'error' => Str::limit($e->getMessage(), 1000, '')]);

            return response()->json(['message' => 'Error'], 500); // provider itajaribu tena; reconcile pia
        }

        return response()->json(['ok' => true]);
    }
}
