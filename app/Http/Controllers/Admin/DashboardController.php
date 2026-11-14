<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
{
    return view('admin.dashboard', [
        'stats' => [
            'students' => User::role('student')->count(),
            'instructors' => User::role('instructor')->count(),
            'courses' => Course::count(),
            'published' => Course::published()->count(),
        ],
        'latestCourses' => Course::with('instructor')->latest()->take(5)->get(),
    ]);
}
}
