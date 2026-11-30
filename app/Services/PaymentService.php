<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Jobs\SendPaymentReceiptSms;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Services\Payments\PaymentGatewayInterface;
use App\Services\Payments\WebhookEvent;
use App\Support\PhoneNumber;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class PaymentService
{
    public function __construct(
        private PaymentGatewayInterface $gateway,
        private EnrollmentService $enrollments,
    ) {}

    // ================= Oda na kuanzisha malipo =================

    public function createOrder(User $user, Course $course): Order
    {
        if (! $course->isPubliclyVisible()) {
            throw new DomainException('Kozi hii haipatikani kwa sasa.');
        }

        $amount = $course->effectivePrice();

        if ($amount <= 0) {
            throw new DomainException('Kozi hii ni ya bure.');
        }

        if ($amount < (int) config('lms.payments.min_amount')) {
            throw new DomainException('Bei ya kozi iko chini ya kiwango cha chini cha malipo ya mtandaoni.');
        }

        if ($this->enrollments->hasAccess($user, $course)) {
            throw new DomainException('Tayari umejiunga na kozi hii.');
        }

        $order = DB::transaction(function () use ($user, $course, $amount) {
            $existing = Order::where('user_id', $user->id)
                ->where('course_id', $course->id)
                ->where('status', OrderStatus::Pending)
                ->lockForUpdate()->latest('id')->first();

            // Tumia tena oda ya pending ikiwa bei haijabadilika (haitengenezi oda nyingi bure)
            if ($existing && $existing->amount === $amount) {
                $existing->update(['expires_at' => now()->addHours((int) config('lms.payments.order_ttl_hours'))]);

                return $existing;
            }

            $existing?->update(['status' => OrderStatus::Cancelled]); // bei imebadilika

            return Order::create([
                'reference' => Order::newReference(),
                'user_id' => $user->id,
                'course_id' => $course->id,
                'course_title' => $course->title,
                'amount' => $amount,
                'currency' => 'TZS',
                'status' => OrderStatus::Pending,
                'expires_at' => now()->addHours((int) config('lms.payments.order_ttl_hours')),
            ]);
        });

        app(AffiliateService::class)->attach($order, $user);

        return $order;
    }

    public function startPayment(Order $order, string $phone): Payment
    {
        $phone = PhoneNumber::normalize($phone);

        if (! preg_match('/^255[67]\d{8}$/', (string) $phone)) {
            throw new DomainException('Weka namba sahihi ya simu ya malipo, mfano 0712 345 678.');
        }

        [$payment, $isNew] = DB::transaction(function () use ($order, $phone) {
            $order = Order::lockForUpdate()->findOrFail($order->id);

            if ($order->status !== OrderStatus::Pending) {
                throw new DomainException('Oda hii haiwezi kulipwa tena.');
            }

            // Jaribio lililotumwa chini ya dakika 2 zilizopita: usitume ombi jingine
            $inFlight = $order->payments()
                ->where('status', PaymentStatus::Pending)
                ->where('created_at', '>=', now()->subMinutes(2))
                ->latest('id')->first();

            if ($inFlight) {
                return [$inFlight, false];
            }

            $attempts = $order->payments()->count();

            if ($attempts >= (int) config('lms.payments.max_attempts')) {
                throw new DomainException('Umefikia kikomo cha majaribio. Tafadhali wasiliana nasi kwa msaada.');
            }

            return [$order->payments()->create([
                'reference' => $order->reference.'P'.($attempts + 1),
                'provider' => $this->gateway->name(),
                'phone' => $phone,
                'amount' => $order->amount,
                'currency' => $order->currency,
                'status' => PaymentStatus::Pending,
            ]), true];
        });

        if (! $isNew) {
            return $payment;
        }

        // Safu ya malipo imeshahifadhiwa kabla ya kuita API, ili webhook ya haraka iipate
        try {
            $payment->update(['response_payload' => $this->gateway->initiate($payment, $phone)]);
        } catch (Throwable $e) {
            report($e);
            $payment->update([
                'status' => PaymentStatus::Failed,
                'failure_reason' => Str::limit($e->getMessage(), 240, ''),
            ]);

            throw new DomainException('Imeshindwa kutuma ombi la malipo kwa simu yako. Hakikisha namba ni sahihi kisha jaribu tena.');
        }

        return $payment;
    }

    // ================= Webhook na kusawazisha =================

    public function handleWebhook(WebhookEvent $event): string
    {
        if (! $event->reference) {
            return 'no_reference';
        }

        $payment = Payment::where('reference', $event->reference)->first();

        if (! $payment) {
            return 'unknown_reference';
        }

        return match ($event->type) {
            'payment.received' => $this->confirmReceived($payment, $event),
            'payment.failed' => $this->applyFailure($payment, $event->message),
            default => 'ignored',
        };
    }

    private function confirmReceived(Payment $payment, WebhookEvent $event): string
    {
        if ($payment->status === PaymentStatus::Successful) {
            return 'duplicate';
        }

        // Checksum haijathibitishwa, au tumewasha uthibitisho wa ziada: uliza provider moja kwa moja
        if (! $event->verified || config('lms.payments.verify_with_api')) {
            try {
                $remote = $this->gateway->status($payment->reference);
            } catch (Throwable $e) {
                report($e);

                return 'deferred'; // job ya reconcile itamalizia
            }

            if ($remote->status !== 'successful') {
                return 'not_confirmed';
            }

            return $this->markPaid(
                $payment,
                $remote->amount ?? $event->amount,
                $remote->providerReference ?? $event->providerReference,
                $event->raw,
            );
        }

        return $this->markPaid($payment, $event->amount, $event->providerReference, $event->raw);
    }

    /** Uliza provider hali ya sasa (inatumika na reconcile, polling na admin). */
    public function sync(Payment $payment): string
    {
        if (in_array($payment->status, [PaymentStatus::Successful, PaymentStatus::Refunded], true)) {
            return $payment->status->value;
        }

        $remote = $this->gateway->status($payment->reference);

        return match ($remote->status) {
            'successful' => $this->markPaid($payment, $remote->amount, $remote->providerReference, $remote->raw),
            'failed' => $this->applyFailure($payment, $remote->message),
            default => 'pending',
        };
    }

    // ================= Kufunga malipo (idempotent) =================

    public function markPaid(
        Payment $payment,
        ?float $amount,
        ?string $providerReference,
        array $raw = [],
        array $attributes = [],
        bool $force = false,
    ): string {
        return DB::transaction(function () use ($payment, $amount, $providerReference, $raw, $attributes, $force) {
            $payment = Payment::lockForUpdate()->findOrFail($payment->id);

            if ($payment->status === PaymentStatus::Successful) {
                return 'duplicate';
            }

            $order = Order::lockForUpdate()->findOrFail($payment->order_id);

            // Kiasi kidogo kuliko oda: usifungue kozi, peleka kwenye ukaguzi
            if (! $force && ($amount === null || $amount + 0.001 < $order->amount)) {
                $payment->update([
                    'status' => PaymentStatus::Review,
                    'provider_reference' => $providerReference ?? $payment->provider_reference,
                    'response_payload' => $raw ?: $payment->response_payload,
                    'failure_reason' => 'Kiasi kilichopokelewa hakilingani na oda',
                ] + $attributes);

                return 'review';
            }

            // Oda tayari imelipwa/imerudishiwa pesa: hili ni malipo ya ziada
            $extra = in_array($order->status, [OrderStatus::Paid, OrderStatus::Refunded], true);

            $payment->update([
                'status' => PaymentStatus::Successful,
                'provider_reference' => $providerReference ?? $payment->provider_reference,
                'response_payload' => $raw ?: $payment->response_payload,
                'failure_reason' => null,
                'paid_at' => now(),
            ] + $attributes + ($extra ? [
                'note' => trim(($payment->note ? $payment->note."\n" : '').'Malipo ya ziada: oda ilikuwa tayari imelipwa. Fikiria kurudisha pesa.'),
            ] : []));

            if ($extra) {
                return 'extra_payment';
            }

            // Pesa imefika: oda inafungwa na mwanafunzi anafunguliwa (hata oda ikiwa imeisha muda)
            $order->update(['status' => OrderStatus::Paid, 'paid_at' => now()]);
            $this->enrollments->enroll($order->user, $order->course, 'purchase', $order->id);
            app(EarningService::class)->record($order);
            app(AffiliateService::class)->record($order);

            SendPaymentReceiptSms::dispatch($order->id)->afterCommit();

            return 'completed';
        });
    }

    private function applyFailure(Payment $payment, ?string $reason): string
    {
        if ($payment->status !== PaymentStatus::Pending) {
            return 'ignored'; // usibadilishe malipo yaliyofanikiwa/yaliyo kwenye ukaguzi
        }

        $payment->update([
            'status' => PaymentStatus::Failed,
            'failure_reason' => Str::limit($reason ?: 'Malipo yameshindwa', 240, ''),
        ]);

        return 'failed';
    }

    // ================= Vitendo vya admin =================

    public function confirmManually(Payment $payment, User $admin, string $note): string
    {
        if (in_array($payment->status, [PaymentStatus::Successful, PaymentStatus::Refunded], true)) {
            throw new DomainException('Malipo haya tayari yamethibitishwa.');
        }

        return $this->markPaid($payment, (float) $payment->amount, $payment->provider_reference, [], [
            'actioned_by' => $admin->id,
            'note' => trim(($payment->note ? $payment->note."\n" : '').'Imethibitishwa kwa mkono: '.$note),
        ], force: true);
    }

    /**
     * Inarekodi refund kwenye mfumo. Pesa yenyewe inarudishwa NJE ya mfumo
     * (dashibodi ya ClickPesa au kutuma kwa simu ya mteja).
     */
    public function refund(Payment $payment, User $admin, string $reason): void
    {
        DB::transaction(function () use ($payment, $admin, $reason) {
            $payment = Payment::lockForUpdate()->findOrFail($payment->id);
            $order = Order::lockForUpdate()->findOrFail($payment->order_id);

            if ($payment->status !== PaymentStatus::Successful) {
                throw new DomainException('Malipo yaliyofanikiwa tu ndiyo yanaweza kurekodiwa kama yamerudishwa.');
            }

            $payment->update([
                'status' => PaymentStatus::Refunded,
                'refunded_at' => now(),
                'actioned_by' => $admin->id,
                'note' => trim(($payment->note ? $payment->note."\n" : '').'Refund: '.$reason),
            ]);

            // Oda inarudishwa tu kama hakuna malipo mengine yaliyofanikiwa (mfano malipo ya ziada)
            if (! $order->payments()->where('status', PaymentStatus::Successful)->exists()) {
                $order->update(['status' => OrderStatus::Refunded]);
                Enrollment::where('order_id', $order->id)->update(['status' => 'cancelled']);

                $instructorState = app(EarningService::class)->reverse($order);
                $affiliateState = app(AffiliateService::class)->reverse($order);

                if ($instructorState === 'paid' || $affiliateState === 'paid') {
                    $payment->update(['note' => trim(($payment->note ? $payment->note."\n" : '').'TAHADHARI: mapato au commission yalishalipwa. Mdai arudishe sehemu yake.')]);
                }
            }
        });
    }
}
