<?php

namespace App\Jobs;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Services\Sms\SmsGateway;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendPaymentReceiptSms implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public array $backoff = [30, 120];

    public function __construct(public int $orderId) {}

    public function handle(SmsGateway $sms): void
    {
        $order = Order::with('user')->find($this->orderId);

        if (! $order || $order->status !== OrderStatus::Paid) {
            return;
        }

        $sms->send(
            $order->user->phone,
            'Asante! Malipo ya TSh '.number_format($order->amount)." kwa \"{$order->course_title}\" yamepokelewa. Risiti: {$order->reference}. Karibu ".config('app.name').'.'
        );
    }
}
