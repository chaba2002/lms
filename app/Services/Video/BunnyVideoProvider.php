<?php

namespace App\Services\Video;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class BunnyVideoProvider implements VideoProviderInterface
{
    private const API = 'https://video.bunnycdn.com';

    public function name(): string
    {
        return 'bunny';
    }

    private function setting(string $key): string
    {
        $value = (string) config("services.bunny.{$key}");

        if ($value === '') {
            throw new RuntimeException("Mpangilio wa Bunny '{$key}' haujawekwa kwenye .env");
        }

        return $value;
    }

    private function http(): PendingRequest
    {
        return Http::withHeaders(['AccessKey' => $this->setting('api_key')])
            ->acceptJson()
            ->timeout(20);
    }

    public function createUpload(string $title): array
    {
        $library = $this->setting('library_id');

        $video = $this->http()
            ->post(self::API . "/library/{$library}/videos", ['title' => $title])
            ->throw()
            ->json();

        $videoId = $video['guid'];
        $expires = now()->addHours(6)->timestamp;

        return [
            'video_id' => $videoId,
            'endpoint' => self::API . '/tusupload',
            'headers' => [
                'AuthorizationSignature' => hash('sha256', $library . $this->setting('api_key') . $expires . $videoId),
                'AuthorizationExpire' => (string) $expires,
                'VideoId' => $videoId,
                'LibraryId' => $library,
            ],
        ];
    }

    public function details(string $videoId): array
    {
        $library = $this->setting('library_id');

        $video = $this->http()
            ->get(self::API . "/library/{$library}/videos/{$videoId}")
            ->throw()
            ->json();

        $status = match ((int) ($video['status'] ?? -1)) {
            0 => 'uploading',
            4 => 'ready',
            5, 6 => 'failed',
            default => 'processing',
        };

        return [
            'status' => $status,
            'duration' => isset($video['length']) ? (int) $video['length'] : null,
        ];
    }

    public function playbackUrl(string $videoId, int $ttl = 7200): string
    {
        $library = $this->setting('library_id');
        $expires = now()->addSeconds($ttl)->timestamp;
        $token = hash('sha256', $this->setting('token_key') . $videoId . $expires);

        return "https://iframe.mediadelivery.net/embed/{$library}/{$videoId}?token={$token}&expires={$expires}";
    }

    public function delete(string $videoId): void
    {
        $library = $this->setting('library_id');

        $response = $this->http()->delete(self::API . "/library/{$library}/videos/{$videoId}");

        if ($response->status() !== 404) {
            $response->throw();
        }
    }
}