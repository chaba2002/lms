<?php

namespace App\Services;

use App\Enums\LessonType;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\User;
use DomainException;

class ProgressService
{
    /** Asilimia ya video ambayo mwanafunzi lazima aifikie kabla ya kuiweka "imekamilika". */
    private const MIN_WATCH_RATIO = 0.8;

    public function savePosition(User $user, Lesson $lesson, int $position): void
    {
        if ($lesson->video_duration) {
            $position = min($position, $lesson->video_duration);
        }

        $progress = LessonProgress::firstOrNew(
            ['user_id' => $user->id, 'lesson_id' => $lesson->id],
            ['course_id' => $lesson->course_id],
        );

        $progress->last_position_seconds = $position;
        $progress->max_position_seconds = max((int) $progress->max_position_seconds, $position);
        $progress->save();
    }

    public function markCompleted(User $user, Lesson $lesson): array
    {
        $progress = LessonProgress::firstOrNew(
            ['user_id' => $user->id, 'lesson_id' => $lesson->id],
            ['course_id' => $lesson->course_id],
        );

        if ($lesson->content_type === LessonType::Video
            && $lesson->video_provider === 'bunny'
            && $lesson->video_duration
            && (int) $progress->max_position_seconds < $lesson->video_duration * self::MIN_WATCH_RATIO) {
            throw new DomainException('Tazama angalau asilimia 80 ya video kabla ya kuiweka kama imekamilika.');
        }

        $progress->is_completed = true;
        $progress->completed_at ??= now();
        $progress->save();

        return $this->syncEnrollment($user, $lesson->course);
    }

    public function markIncomplete(User $user, Lesson $lesson): array
    {
        LessonProgress::where('user_id', $user->id)
            ->where('lesson_id', $lesson->id)
            ->update(['is_completed' => false, 'completed_at' => null]);

        return $this->syncEnrollment($user, $lesson->course);
    }

    public function summaryFor(User $user, Course $course): array
    {
        return $this->summaries($user, [$course->id])[$course->id];
    }

    /** Muhtasari wa kozi nyingi kwa maswali 2 tu ya database (hakuna N+1). */
    public function summaries(User $user, array $courseIds): array
    {
        if (! $courseIds) {
            return [];
        }

        $totals = Lesson::whereIn('course_id', $courseIds)
            ->where('is_published', true)
            ->groupBy('course_id')
            ->selectRaw('course_id, COUNT(*) as aggregate')
            ->pluck('aggregate', 'course_id');

        $done = LessonProgress::query()
            ->join('lessons', 'lessons.id', '=', 'lesson_progress.lesson_id')
            ->where('lesson_progress.user_id', $user->id)
            ->where('lesson_progress.is_completed', true)
            ->where('lessons.is_published', true)
            ->whereIn('lessons.course_id', $courseIds)
            ->groupBy('lessons.course_id')
            ->selectRaw('lessons.course_id as course_id, COUNT(*) as aggregate')
            ->pluck('aggregate', 'course_id');

        $result = [];

        foreach ($courseIds as $id) {
            $total = (int) ($totals[$id] ?? 0);
            $completed = min((int) ($done[$id] ?? 0), $total);

            $result[$id] = [
                'done' => $completed,
                'total' => $total,
                'percent' => $total ? (int) floor($completed / $total * 100) : 0,
            ];
        }

        return $result;
    }

    private function syncEnrollment(User $user, Course $course): array
    {
        $summary = $this->summaryFor($user, $course);
        $complete = $summary['total'] > 0 && $summary['percent'] === 100;

        $enrollments = Enrollment::where('user_id', $user->id)->where('course_id', $course->id);

        if ($complete) {
            $enrollments->whereNull('completed_at')->update(['completed_at' => now()]);
        } else {
            $enrollments->whereNotNull('completed_at')->update(['completed_at' => null]);
        }
        if ($complete) {
            app(CertificateService::class)->issueIfEligible($user, $course); // masomo 100%: angalia cheti
        }

        return $summary;
    }
}
