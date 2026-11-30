<?php

namespace App\Services\Sms;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class BeemSmsGateway implements SmsGateway
{
    public function send(string $to, string $message): void
    {
        $cfg = config('services.beem');
        $dest = $this->normalize($to);

        $response = Http::withBasicAuth($cfg['api_key'], $cfg['secret_key'])
            ->timeout(15)
            ->post($cfg['url'], [
                'source_addr' => $cfg['sender_id'],
                'schedule_time' => '',
                'encoding' => 0,
                'message' => $message,
                'recipients' => [
                    ['recipient_id' => 1, 'dest_addr' => $dest],
                ],
            ]);

        if ($response->failed() || $response->json('successful') === false) {
            Log::error('Beem SMS imeshindwa', [
                'to' => $dest,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            throw ValidationException::withMessages([
                'code' => 'Imeshindikana kutuma SMS. Jaribu tena baadaye.',
            ]);
        }
    }

    private function normalize(string $phone): string
    {
        $p = preg_replace('/\D+/', '', $phone);

        if (str_starts_with($p, '0')) {
            $p = '255'.substr($p, 1);
        }

        return $p; // mfano: 255743704106
    }
}
