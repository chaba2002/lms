<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseBuilderController extends Controller
{
    public function show(Request $request, Course $course)
    {
        $this->authorize('update', $course);

        return view('panels.courses.builder', [
            'course' => $course,
            'prefix' => $request->routeIs('admin.*') ? 'admin' : 'instructor',
        ]);
    }
}