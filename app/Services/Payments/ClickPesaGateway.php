<?php

namespace App\Services\Payments;

use App\Models\Payment;
use Illuminate\Http\Client\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class ClickPesaGateway implements PaymentGatewayInterface
{
    private const TOKEN_KEY = 'clickpesa.token';

    public function name(): string
    {
        return 'clickpesa';
    }

    private function setting(string $key): string
    {
        $value = (string) config("services.clickpesa.{$key}");

        if ($value === '') {
            throw new RuntimeException("Mpangilio wa ClickPesa '{$key}' haujawekwa kwenye .env");
        }

        return $value;
    }

    private function baseUrl(): string
    {
        return rtrim((string) config('services.clickpesa.base_url'), '/');
    }

    public function checksumEnabled(): bool
    {
        return (bool) config('services.clickpesa.checksum_enabled') && filled(config('services.clickpesa.checksum_key'));
    }

    // ---------- Token (JWT, huisha baada ya saa 1) ----------

    private function token(bool $fresh = false): string
    {
        if ($fresh) {
            Cache::forget(self::TOKEN_KEY);
        }

        return Cache::remember(self::TOKEN_KEY, now()->addMinutes(50), function () {
            $json = Http::withHeaders([
                'client-id' => $this->setting('client_id'),
                'api-key' => $this->setting('api_key'),
            ])
                ->acceptJson()->timeout(20)
                ->post($this->baseUrl().'/generate-token')
                ->throw()->json();

            $token = (string) ($json['token'] ?? '');

            if ($token === '') {
                throw new RuntimeException('ClickPesa haikurudisha token.');
            }

            return str_starts_with($token, 'Bearer ') ? $token : 'Bearer '.$token;
        });
    }

    private function request(string $method, string $path, array $body = []): Response
    {
        $send = fn (string $token) => Http::withHeaders(['Authorization' => $token])
            ->acceptJson()->timeout(25)
            ->send($method, $this->baseUrl().$path, $body ? ['json' => $body] : []);

        $response = $send($this->token());

        if ($response->status() === 401) { // token imeisha: tengeneza mpya mara moja
            $response = $send($this->token(fresh: true));
        }

        return $response;
    }

    // ---------- Checksum: HMAC-SHA256 ya JSON iliyopangwa kialfabeti ----------

    public function checksum(array $payload): string
    {
        return hash_hmac(
            'sha256',
            json_encode($this->sortKeys($payload), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            $this->setting('checksum_key')
        );
    }

    private function sortKeys(array $data): array
    {
        ksort($data, SORT_STRING);

        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $data[$key] = $this->sortKeys($value);
            }
        }

        return $data;
    }

    // ---------- Collection ----------

    public function initiate(Payment $payment, string $phone): array
    {
        $payload = [
            'amount' => (string) $payment->amount, // ClickPesa: amount ni STRING kwa collection
            'currency' => $payment->currency,
            'orderReference' => $payment->reference,
            'phoneNumber' => $phone,
        ];

        if ($this->checksumEnabled()) {
            $payload['checksum'] = $this->checksum($payload);
        }

        $response = $this->request('POST', '/payments/initiate-ussd-push-request', $payload);

        if ($response->failed()) {
            throw new GatewayException($this->errorMessage($response), $response->status());
        }

        return $response->json() ?? [];
    }

    public function status(string $reference): GatewayStatus
    {
        $response = $this->request('GET', '/payments/'.rawurlencode($reference));

        if ($response->status() === 404) {
            return new GatewayStatus('unknown');
        }

        if ($response->failed()) {
            throw new GatewayException($this->errorMessage($response), $response->status());
        }

        $json = $response->json() ?? [];

        // Jibu ni orodha ya majaribio, au kitu kimoja, au ndani ya 'data'
        $attempts = array_is_list($json) ? $json : (isset($json['data']) && is_array($json['data'])
            ? (array_is_list($json['data']) ? $json['data'] : [$json['data']])
            : [$json]);

        $statusOf = fn (array $a) => strtoupper((string) ($a['status'] ?? ''));

        foreach ($attempts as $attempt) {
            if (is_array($attempt) && in_array($statusOf($attempt), ['SUCCESS', 'SETTLED'], true)) {
                return new GatewayStatus(
                    'successful',
                    isset($attempt['paymentReference']) ? (string) $attempt['paymentReference'] : (isset($attempt['id']) ? (string) $attempt['id'] : null),
                    isset($attempt['collectedAmount']) ? (float) $attempt['collectedAmount'] : null,
                    null,
                    $json,
                );
            }
        }

        $statuses = collect($attempts)->filter('is_array')->map($statusOf);

        if ($statuses->isNotEmpty() && $statuses->every(fn ($s) => $s === 'FAILED')) {
            $last = collect($attempts)->filter('is_array')->last();

            return new GatewayStatus('failed', null, null, $last['message'] ?? 'Malipo yameshindwa', $json);
        }

        return new GatewayStatus('pending', null, null, null, $json);
    }

    // ---------- Webhook ----------

    public function parseWebhook(Request $request): ?WebhookEvent
    {
        $payload = $request->json()->all();

        if (! $payload) {
            return null;
        }

        // ClickPesa: data za callback zinakuja ndani ya 'data'
        $data = is_array($payload['data'] ?? null) ? $payload['data'] : $payload;
        $name = strtoupper(trim((string) ($payload['event'] ?? $payload['eventType'] ?? $data['event'] ?? '')));

        $type = match ($name) {
            'PAYMENT RECEIVED' => 'payment.received',
            'PAYMENT FAILED' => 'payment.failed',
            default => 'ignored',
        };

        return new WebhookEvent(
            type: $type,
            reference: isset($data['orderReference']) ? (string) $data['orderReference'] : null,
            providerReference: isset($data['paymentReference']) ? (string) $data['paymentReference'] : (isset($data['id']) ? (string) $data['id'] : null),
            amount: isset($data['collectedAmount']) ? (float) $data['collectedAmount'] : null,
            message: isset($data['message']) ? (string) $data['message'] : null,
            verified: $this->verifySignature($payload, $data),
            raw: $payload,
        );
    }

    private function verifySignature(array $payload, array $data): bool
    {
        if (! $this->checksumEnabled()) {
            return false; // hakuna ufunguo: haijathibitishwa; PaymentService itauliza API
        }

        $received = (string) ($payload['checksum'] ?? $data['checksum'] ?? '');

        if ($received === '') {
            return false;
        }

        foreach ([$data, $payload] as $candidate) {
            unset($candidate['checksum'], $candidate['checksumMethod']);

            if (hash_equals($this->checksum($candidate), $received)) {
                return true;
            }
        }

        return false;
    }

    private function errorMessage(Response $response): string
    {
        return (string) ($response->json('message') ?? $response->json('error') ?? 'Hitilafu ya ClickPesa ('.$response->status().')');
    }
}
