<?php

namespace App\Console\Commands;

use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class SimulatePayment extends Command
{
    protected $signature = 'payments:simulate {reference : Reference ya malipo, mfano LMSABC123P1} {outcome : success|failed|pending} {--amount= : Kiasi (chaguo-msingi: kiasi cha oda)}';

    protected $description = 'Iga matokeo ya malipo kwa FakeGateway (local tu)';

    public function handle(PaymentService $payments): int
    {
        if (app()->isProduction() || config('lms.payments.gateway') !== 'fake') {
            $this->error('Inafanya kazi tu na PAYMENTS_GATEWAY=fake nje ya production.');

            return self::FAILURE;
        }

        $payment = Payment::where('reference', $this->argument('reference'))->first();

        if (! $payment) {
            $this->error('Malipo hayajapatikana.');

            return self::FAILURE;
        }

        $outcome = $this->argument('outcome');
        Cache::put("fake-payment:{$payment->reference}", $outcome, now()->addHour());
        Cache::put("fake-amount:{$payment->reference}", $this->option('amount') ?? $payment->amount, now()->addHour());

        $this->info('Matokeo: '.$payments->sync($payment));

        return self::SUCCESS;
    }
}
