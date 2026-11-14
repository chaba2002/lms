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

        $data = $request->validate(['position' => ['required', 'integer', 'min:0', 'max:86400']]);

        $progress->savePosition($request->user(), $lesson, $data['position']);

        return response()->json(['ok' => true]);
    }

    public function complete(Request $request, Course $course, Lesson $lesson, ProgressService $progress)
    {
        $this->authorize('view', $lesson);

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

        return response()->json($progress->markIncomplete($request->user(), $lesson));
    }
}