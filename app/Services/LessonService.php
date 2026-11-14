<?php

namespace App\Services;

use App\Enums\LessonType;
use App\Models\Lesson;
use DomainException;

class LessonService
{
    public function __construct(private VideoService $videos) {}

    public function publish(Lesson $lesson): void
    {
        // Video ya Bunny bado haijathibitishwa tayari? Iulize provider kwanza.
        if ($lesson->content_type === LessonType::Video
            && $lesson->video_provider === 'bunny'
            && $lesson->video_status !== 'ready') {
            try {
                $this->videos->refreshStatus($lesson);
            } catch (\Throwable $e) {
                report($e); // tutahukumu kwa hali iliyohifadhiwa
            }
        }

        $problems = $lesson->publishProblems();

        if ($problems) {
            throw new DomainException('Somo bado halijakamilika: ' . implode(', ', $problems) . '.');
        }

        $lesson->update(['is_published' => true]);
    }

    public function unpublish(Lesson $lesson): void
    {
        $lesson->update(['is_published' => false]);
    }
}