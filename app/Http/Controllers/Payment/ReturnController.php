<?php

namespace App\Http\Controllers\Payment;

use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Throwable;

/** Mwanafunzi akirudi kutoka kwa provider (checkout ya kadi/link). USSD push haitumii redirect. */
class ReturnController extends Controller
{
    public function __invoke(Request $request, Order $order, PaymentService $payments)
    {
        abort_unless($order->user_id === $request->user()->id, 404);

        $payment = $order->payments()->latest('id')->first();

        if ($payment && $payment->status === PaymentStatus::Pending) {
            try {
                $payments->sync($payment); // jaribio moja la haraka; webhook/reconcile vitamalizia
            } catch (Throwable $e) {
                report($e);
            }
        }

        return redirect()->route('payment.status', $order);
    }
}
