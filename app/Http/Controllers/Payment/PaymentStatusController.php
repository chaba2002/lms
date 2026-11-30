<?php

namespace App\Http\Controllers\Payment;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\PaymentService;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Throwable;

class PaymentStatusController extends Controller
{
    private function owned(Request $request, Order $order): Order
    {
        abort_unless($order->user_id === $request->user()->id, 404);

        return $order->load('payments', 'course');
    }

    private function state(Order $order): string
    {
        $latest = $order->payments->last();

        return match (true) {
            $order->status === OrderStatus::Paid => 'paid',
            $order->status === OrderStatus::Refunded => 'refunded',
            in_array($order->status, [OrderStatus::Expired, OrderStatus::Cancelled], true) => 'closed',
            $latest === null => 'failed',
            $latest->status === PaymentStatus::Pending => 'pending',
            $latest->status === PaymentStatus::Review => 'review',
            $latest->status === PaymentStatus::Successful => 'paid',
            default => 'failed',
        };
    }

    public function show(Request $request, Order $order)
    {
        $order = $this->owned($request, $order);

        return view('payments.status', [
            'order' => $order,
            'payment' => $order->payments->last(),
            'state' => $this->state($order),
        ]);
    }

    /** Inaitwa na JavaScript kila sekunde chache. */
    public function poll(Request $request, Order $order, PaymentService $payments)
    {
        $order = $this->owned($request, $order);
        $payment = $order->payments->last();

        // Usiulize provider zaidi ya mara moja kila sekunde 15 kwa kila malipo
        if ($payment && $payment->status === PaymentStatus::Pending && Cache::add("payment-sync:{$payment->id}", 1, 15)) {
            try {
                $payments->sync($payment);
                $order = $this->owned($request, $order->fresh());
            } catch (Throwable $e) {
                report($e);
            }
        }

        return response()->json(['state' => $this->state($order)]);
    }

    public function retry(Request $request, Order $order, PaymentService $payments)
    {
        $order = $this->owned($request, $order);

        $data = $request->validate(['phone' => ['required', 'string', 'max:20']]);

        try {
            $payments->startPayment($order, $data['phone']);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('payment.status', $order);
    }
}
