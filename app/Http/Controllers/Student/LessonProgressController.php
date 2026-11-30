<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use App\Services\ProgressService;
use DomainException;
use Illuminate\Http\Request;

class LessonProgressController extends Controller
{
    public function position(Request $request, Course $course, Lesson $lesson, ProgressService $progress)
    {
        $this->authorize('view', $lesson);
        
        $this->ensureOpen($request, $course, $lesson);

        $data = $request->validate(['position' => ['required', 'integer', 'min:0', 'max:86400']]);

        $progress->savePosition($request->user(), $lesson, $data['position']);

        return response()->json(['ok' => true]);
    }

        private function ensureOpen(Request $request, Course $course, Lesson $lesson): void
    {
        abort_unless(app(\App\Services\LessonGateService::class)->canOpen($request->user(), $course, $lesson), 403);
    }

    public function complete(Request $request, Course $course, Lesson $lesson, ProgressService $progress)
    {
        $this->authorize('view', $lesson);
        $this->ensureOpen($request, $course, $lesson);

        try {
            $summary = $progress->markCompleted($request->user(), $lesson);
        } catch (DomainException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json($summary);
    }

    public function incomplete(Request $request, Course $course, Lesson $lesson, ProgressService $progress)
    {
        $this->authorize('view', $lesson);
        if ($lesson->quiz && \App\Models\QuizAttempt::where('user_id', $request->user()->id)
                ->where('quiz_id', $lesson->quiz->id)->where('passed', true)->exists()) {
            return response()->json(['message' => 'Umeshafaulu mtihani wa somo hili, huwezi kulibatilisha.'], 422);
        }

        return response()->json($progress->markIncomplete($request->user(), $lesson));
    }


}