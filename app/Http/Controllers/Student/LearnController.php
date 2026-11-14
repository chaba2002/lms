<?php

namespace App\Http\Controllers\Student;

use App\Enums\LessonType;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Services\ProgressService;
use App\Services\VideoService;
use Illuminate\Http\Request;

class LearnController extends Controller
{
    /** Moduli zenye masomo yaliyochapishwa tu. */
    private function curriculum(Course $course)
    {
        return $course->modules()
            ->with(['lessons' => fn ($q) => $q->where('is_published', true)->orderBy('sort_order')])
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

        $lastId = Enrollment::where('user_id', $user->id)->where('course_id', $course->id)->value('last_lesson_id');

        $doneIds = LessonProgress::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->where('is_completed', true)
            ->pluck('lesson_id');

        $target = $lessons->firstWhere('id', $lastId)
            ?? $lessons->first(fn ($l) => ! $doneIds->contains($l->id))
            ?? $lessons->first();

        return redirect()->route('student.lessons.show', [$course, $target]);
    }

    public function show(Request $request, Course $course, Lesson $lesson, ProgressService $progress, VideoService $videos)
    {
        $this->authorize('view', $lesson);

        $user = $request->user();
        $modules = $this->curriculum($course);
        $flat = $modules->flatMap(fn ($m) => $m->lessons)->values();

        $index = $flat->search(fn ($l) => $l->id === $lesson->id);
        abort_if($index === false, 404);

        // Kumbuka somo la mwisho (kwa "endelea kujifunza")
        Enrollment::where('user_id', $user->id)->where('course_id', $course->id)
            ->update(['last_lesson_id' => $lesson->id]);

        $progressRows = LessonProgress::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->get()
            ->keyBy('lesson_id');

        return view('student.learn.show', [
            'course' => $course,
            'lesson' => $lesson->load('resources'),
            'modules' => $modules,
            'progressRows' => $progressRows,
            'current' => $progressRows->get($lesson->id),
            'prev' => $index > 0 ? $flat[$index - 1] : null,
            'next' => $flat[$index + 1] ?? null,
            'summary' => $progress->summaryFor($user, $course),
            'playback' => $lesson->content_type === LessonType::Video ? $videos->playbackUrl($lesson) : null,
        ]);
    }
}