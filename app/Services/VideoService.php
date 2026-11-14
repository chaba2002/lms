<?php

namespace App\Services;

use App\Enums\LessonType;
use App\Jobs\DeleteRemoteVideo;
use App\Models\Lesson;
use Throwable;
use App\Services\Video\VideoProviderInterface;
use DomainException;

class VideoService
{
    public function __construct(private VideoProviderInterface $provider) {}

    /** Anzisha upload mpya: tengeneza video kwenye provider na rudisha ruhusa ya browser. */
    public function prepareUpload(Lesson $lesson, string $filename): array
    {
        $this->discard($lesson); // ondoa video ya zamani (kama ipo)

        $upload = $this->provider->createUpload($lesson->title ?: $filename);

        $lesson->update([
            'content_type' => LessonType::Video,
            'video_provider' => $this->provider->name(),
            'video_id' => $upload['video_id'],
            'video_status' => 'uploading',
            'video_duration' => null,
        ]);

        return $upload;
    }

    public function attachYoutube(Lesson $lesson, string $url): void
    {
        if (! preg_match('~(?:youtu\.be/|youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/))([A-Za-z0-9_-]{11})~', $url, $m)) {
            throw new DomainException('Link ya YouTube si sahihi.');
        }

        $this->discard($lesson);

        $lesson->update([
            'content_type' => LessonType::Video,
            'video_provider' => 'youtube',
            'video_id' => $m[1],
            'video_status' => 'ready',
            'video_duration' => null,
        ]);
    }

    /** Sasisha hali na muda wa video ya Bunny. */
    public function refreshStatus(Lesson $lesson): array
    {
        if ($lesson->video_provider !== $this->provider->name() || ! $lesson->video_id) {
            return ['status' => $lesson->video_status, 'duration' => $lesson->video_duration];
        }

        $details = $this->provider->details($lesson->video_id);

        $lesson->update([
            'video_status' => $details['status'],
            'video_duration' => $details['duration'] ?? $lesson->video_duration,
        ]);

        return $details;
    }

    public function discard(Lesson $lesson): void
    {
        if ($lesson->video_provider === $this->provider->name() && $lesson->video_id) {
            DeleteRemoteVideo::dispatch($lesson->video_id);
        }

        $lesson->update([
            'video_provider' => null,
            'video_id' => null,
            'video_status' => null,
            'video_duration' => null,
        ]);
    }

    /** URL ya kucheza video kwa mwanafunzi (Bunny: yenye token ya muda mfupi). */
    public function playbackUrl(Lesson $lesson): ?string
    {
        if (! $lesson->video_id || $lesson->video_status !== 'ready') {
            return null;
        }

        try {
            return match ($lesson->video_provider) {
                'bunny' => $this->provider->playbackUrl($lesson->video_id),
                'youtube' => "https://www.youtube-nocookie.com/embed/{$lesson->video_id}?rel=0",
                default => null,
            };
        } catch (Throwable $e) {
            report($e);

            return null;
        }
    }
}