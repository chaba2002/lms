<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use App\Services\EnrollmentService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentEnrollmentController extends Controller
{
    public function store(Request $request, User $student, EnrollmentService $enrollments)
    {
        abort_unless($student->hasRole('student'), 404);

        $data = $request->validate([
            'course_id' => ['required', Rule::exists('courses', 'id')->where('status', 'published')->whereNull('deleted_at')],
        ], ['course_id.required' => 'Chagua kozi.', 'course_id.exists' => 'Kozi iliyochaguliwa si sahihi.']);

        $course = Course::findOrFail($data['course_id']);
        $enrollments->enroll($student, $course, 'manual');

        return back()->with('status', "{$student->name} ameandikishwa kwenye \"{$course->title}\".");
    }

    /** Inaghairi uandikishaji; maendeleo ya masomo yanabaki (akiandikishwa tena atayakuta). */
    public function destroy(User $student, Enrollment $enrollment)
    {
        $enrollment->update(['status' => 'cancelled']);

        return back()->with('status', 'Uandikishaji umeghairiwa.');
    }
}