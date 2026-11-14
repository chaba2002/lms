<?php

namespace App\Jobs;

use App\Services\Video\VideoProviderInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class DeleteRemoteVideo implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;
    public array $backoff = [30, 120];

    public function __construct(public string $videoId) {}

    public function handle(VideoProviderInterface $provider): void
    {
        $provider->delete($this->videoId);
    }
}