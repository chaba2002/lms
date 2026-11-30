<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\PaymentWebhookLog;
use App\Services\PaymentService;
use DomainException;
use Illuminate\Http\Request;
use Throwable;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.payments.index', [
            'payments' => Payment::with('order.user')
                ->when(PaymentStatus::tryFrom((string) $request->query('status')), fn ($q, $s) => $q->where('status', $s))
                ->latest()->paginate(25)->withQueryString(),
            'reviewCount' => Payment::where('status', PaymentStatus::Review)->count(),
        ]);
    }

    /** Uliza provider hali halisi ya malipo haya. */
    public function sync(Payment $payment, PaymentService $payments)
    {
        try {
            $outcome = $payments->sync($payment);
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Imeshindwa kuwasiliana na provider: '.$e->getMessage());
        }

        return back()->with('status', 'Matokeo ya usawazishaji: '.$outcome);
    }

    public function confirm(Request $request, Payment $payment, PaymentService $payments)
    {
        $data = $request->validate(
            ['note' => ['required', 'string', 'min:10', 'max:500']],
            ['note.min' => 'Eleza kwa kina (angalau herufi 10): umethibitishaje kwamba pesa imepokelewa?'],
        );

        try {
            $outcome = $payments->confirmManually($payment, $request->user(), $data['note']);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('status', 'Malipo yamethibitishwa kwa mkono ('.$outcome.').');
    }

    public function refund(Request $request, Payment $payment, PaymentService $payments)
    {
        $data = $request->validate(
            ['reason' => ['required', 'string', 'min:10', 'max:500']],
            ['reason.min' => 'Eleza sababu ya refund (angalau herufi 10).'],
        );

        try {
            $payments->refund($payment, $request->user(), $data['reason']);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('status', 'Refund imerekodiwa. Kumbuka kurudisha pesa kwa mteja nje ya mfumo.');
    }

    public function webhooks(Request $request)
    {
        $outcome = $request->query('outcome');

        return view('admin.payments.webhooks', [
            'logs' => PaymentWebhookLog::query()
                ->when(is_string($outcome) && $outcome !== '', fn ($q) => $q->where('outcome', $outcome))
                ->latest()->paginate(30)->withQueryString(),
        ]);
    }

    public function webhookShow(PaymentWebhookLog $log)
    {
        return view('admin.payments.webhook-show', compact('log'));
    }
}
