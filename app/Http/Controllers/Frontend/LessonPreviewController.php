<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\LessonType;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use App\Services\VideoService;

class LessonPreviewController extends Controller
{
    public function show(Course $course, Lesson $lesson, VideoService $videos)
    {
        abort_unless($course->isPubliclyVisible(), 404);
        abort_unless($lesson->is_published && $lesson->is_preview, 404);

        return view('frontend.courses.preview', [
            'course' => $course,
            'lesson' => $lesson,
            'playback' => $lesson->content_type === LessonType::Video ? $videos->playbackUrl($lesson) : null,
        ]);
    }
}