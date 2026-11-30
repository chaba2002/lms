<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Services\ProgressService;
use Illuminate\Http\Request;

class MyCoursesController extends Controller
{
    public function index(Request $request, ProgressService $progress)
    {
        $user = $request->user();

        $enrollments = Enrollment::where('user_id', $user->id)
            ->where('status', 'active')
            ->whereHas('course')
            ->with('course.media')
            ->latest('updated_at')
            ->get()
            ->sortBy(fn ($e) => $e->isActive() ? 0 : 1)   // zinazoendelea juu, zilizoisha chini
            ->values();

        return view('student.courses.index', [
            'enrollments' => $enrollments,
            'summaries' => $progress->summaries($user, $enrollments->pluck('course_id')->all()),
        ]);
    }
}