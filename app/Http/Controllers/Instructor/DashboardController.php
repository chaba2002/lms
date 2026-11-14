<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
         public function index(Request $request)
    {
        $user = $request->user();

        return view('instructor.dashboard', [
            'stats' => [
                'courses' => $user->courses()->count(),
                'published' => $user->courses()->published()->count(),
            ],
            'latestCourses' => $user->courses()->latest()->take(5)->get(),
        ]);
    }
}
