<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Support\Collection;

class LessonGateService
{
    /** Masomo yaliyochapishwa kwa mpangilio sahihi: moduli kwanza, kisha somo. */
    public function ordered(Course $course): Collection
    {
        return Lesson::query()
            ->select('lessons.*')
            ->join('course_modules', 'course_modules.id', '=', 'lessons.course_module_id')
            ->where('lessons.course_id', $course->id)
            ->where('lessons.is_published', true)
            ->orderBy('course_modules.sort_order')->orderBy('course_modules.id')
            ->orderBy('lessons.sort_order')->orderBy('lessons.id')
            ->with('quiz')
            ->get();
    }

    /** @return array{open: int[], current: ?int} */
    public function state(User $user, Course $course): array
    {
        $lessons = $this->ordered($course);

       $done = LessonProgress::where('user_id', $user->id)
    ->where('course_id', $course->id)
    ->where('is_completed', true)
    ->pluck('lesson_id')->all();
    
        $passed = QuizAttempt::where('user_id', $user->id)->where('passed', true)
            ->whereIn('quiz_id', $lessons->pluck('quiz.id')->filter())->pluck('quiz_id')->all();

        $open = [];
        $current = null; // somo la kwanza ambalo halijakamilika

        foreach ($lessons as $lesson) {
            $isDone = in_array($lesson->id, $done, true);
            $cleared = $lesson->quiz
                ? in_array($lesson->quiz->id, $passed, true)
                : $isDone;

            // Somo lililokamilika liko wazi daima (hata mwalimu akibadilisha mpangilio baadaye)
            if ($current === null || $isDone) {
                $open[] = $lesson->id;
            }

            if (! $cleared && $current === null) {
                $current = $lesson->id;
            }
        }

        return ['open' => $open, 'current' => $current];
    }

    public function canOpen(User $user, Course $course, Lesson $lesson): bool
    {
        return in_array($lesson->id, $this->state($user, $course)['open'], true);
    }
}