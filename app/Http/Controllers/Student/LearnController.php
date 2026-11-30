<?php

namespace App\Http\Controllers\Student;

use App\Enums\LessonType;
use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\QuizAttempt;
use App\Models\Review;
use App\Services\CertificateService;
use App\Services\LessonGateService;
use App\Services\ProgressService;
use App\Services\VideoService;
use Illuminate\Http\Request;

class LearnController extends Controller
{
    /** Moduli zenye masomo yaliyochapishwa tu. */
    private function curriculum(Course $course)
    {
        return $course->modules()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->with([
                'lessons' => fn ($q) => $q
                    ->where('is_published', true)
                    ->orderBy('sort_order')
                    ->orderBy('id'),
            ])
            ->get()
            ->filter(fn ($m) => $m->lessons->isNotEmpty())
            ->values();
    }

    /** /student/learn/{course}: mpeleke mwanafunzi pale alipoishia. */
    public function resume(Request $request, Course $course)
    {
        $this->authorize('learn', $course);

        $user = $request->user();
        $lessons = $this->curriculum($course)->flatMap(fn ($m) => $m->lessons)->values();

        if ($lessons->isEmpty()) {
            return redirect()->route('student.courses.index')
                ->with('warning', 'Kozi hii bado haina masomo yaliyochapishwa.');
        }

        $state = app(LessonGateService::class)->state($user, $course);
        $lastId = Enrollment::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->value('last_lesson_id');

        $target = $lessons->first(fn ($l) => $l->id === $lastId && in_array($l->id, $state['open'], true))
            ?? $lessons->firstWhere('id', $state['current'])
            ?? $lessons->first();

        return redirect()->route('student.lessons.show', [$course, $target]);
    }

    public function show(
        Request $request,
        Course $course,
        Lesson $lesson,
        ProgressService $progress,
        VideoService $videos
    ) 
    {
        $this->authorize('view', $lesson);

        $user = $request->user();
        $state = app(LessonGateService::class)->state($user, $course);

        if (! in_array($lesson->id, $state['open'], true)) {
            abort_if($state['current'] === null || $state['current'] === $lesson->id, 403);

            return redirect()
                ->route('student.lessons.show', [$course, $state['current']])
                ->with('error', 'Maliza somo la awali na ufaulu mtihani wake ili uendelee.');
        }

        $modules = $this->curriculum($course);
        $flat = $modules->flatMap(fn ($m) => $m->lessons)->values();

        $index = $flat->search(fn ($l) => $l->id === $lesson->id);
        abort_if($index === false, 404);

        // Kumbuka somo la mwisho (kwa "endelea kujifunza")
        Enrollment::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->update(['last_lesson_id' => $lesson->id]);

        $progressRows = LessonProgress::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->get()
            ->keyBy('lesson_id');

        $quizzes = $course->quizzes()
            ->where('is_published', true)
            ->withCount('questions')
            ->orderBy('id')
            ->get();

        $passedQuizIds = QuizAttempt::where('user_id', $user->id)
            ->where('passed', true)
            ->whereIn('quiz_id', $quizzes->pluck('id'))
            ->pluck('quiz_id')
            ->unique();

        $certificate = Certificate::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->whereNull('revoked_at')
            ->first();

        $eligibility = (! $certificate && $course->certificate_enabled)
            ? app(CertificateService::class)->eligibility($user, $course)
            : null;

        $review = Review::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->first();

        $canReview = $progressRows->contains(fn ($p) => $p->is_completed);

        return view('student.learn.show', [
            'course' => $course,
            'lesson' => $lesson->load('resources'),
            'modules' => $modules,
            'quizzes' => $quizzes,
            'passedQuizIds' => $passedQuizIds,
            'certificate' => $certificate,
            'eligibility' => $eligibility,
            'review' => $review,
            'openIds' => $state['open'],
            'lessonQuiz' => $lesson->quiz,
            'finalQuizzes' => $quizzes->whereNull('lesson_id')->values(),
            'canReview' => $canReview,
            'progressRows' => $progressRows,
            'current' => $progressRows->get($lesson->id),
            'prev' => $index > 0 ? $flat[$index - 1] : null,
            'next' => $flat[$index + 1] ?? null,
            'summary' => $progress->summaryFor($user, $course),
            'playback' => $lesson->content_type === LessonType::Video ? $videos->playbackUrl($lesson) : null,
        ]);
    }
}