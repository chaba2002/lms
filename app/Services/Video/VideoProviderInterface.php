<?php

namespace App\Services\Video;

interface VideoProviderInterface
{
    public function name(): string;

    /**
     * Tengeneza video mpya kwenye provider na rudisha ruhusa ya upload ya moja kwa moja
     * (browser → provider): ['video_id', 'endpoint', 'headers'].
     */
    public function createUpload(string $title): array;

    /** ['status' => uploading|processing|ready|failed, 'duration' => sekunde|null] */
    public function details(string $videoId): array;

    /** URL ya kucheza yenye token ya muda mfupi (itatumika Hatua ya 6). */
    public function playbackUrl(string $videoId, int $ttl = 7200): string;

    public function delete(string $videoId): void;
}