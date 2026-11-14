<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Services\ProgressService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request, ProgressService $progress)
    {
        $user = $request->user();

        $enrollments = Enrollment::active()
            ->where('user_id', $user->id)
            ->whereHas('course', fn ($q) => $q->whereIn('status', ['published', 'archived']))
            ->with(['course.media', 'lastLesson'])
            ->latest('updated_at')
            ->get();

        $summaries = $progress->summaries($user, $enrollments->pluck('course_id')->all());

        $items = $enrollments->map(fn ($e) => [
            'enrollment' => $e,
            'course' => $e->course,
            'summary' => $summaries[$e->course_id],
        ]);

        return view('student.dashboard', [
            'items' => $items->take(6),
            'continue' => $items->first(fn ($i) => $i['summary']['total'] > 0 && $i['summary']['percent'] < 100),
            'stats' => [
                'total' => $items->count(),
                'completed' => $items->filter(fn ($i) => $i['summary']['total'] > 0 && $i['summary']['percent'] === 100)->count(),
                'inProgress' => $items->filter(fn ($i) => $i['summary']['percent'] < 100)->count(),
            ],
        ]);
    }
}