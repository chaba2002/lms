<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\LessonProgress;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Course $course)
    {
        $this->authorize('learn', $course);

        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ], ['rating.required' => 'Chagua nyota.']);

        $hasProgress = LessonProgress::where('user_id', $request->user()->id)
            ->where('course_id', $course->id)->where('is_completed', true)->exists();

        if (! $hasProgress) {
            return back()->with('error', 'Kamilisha angalau somo moja kabla ya kutoa maoni.');
        }

        // updateOrCreate haibadilishi 'status': maoni yaliyofichwa na admin yanabaki yamefichwa
        Review::updateOrCreate(
            ['course_id' => $course->id, 'user_id' => $request->user()->id],
            ['rating' => $data['rating'], 'comment' => filled($data['comment'] ?? null) ? trim($data['comment']) : null],
        );

        return back()->with('status', 'Asante kwa maoni yako!');
    }

    public function destroy(Request $request, Course $course)
    {
        Review::where('course_id', $course->id)->where('user_id', $request->user()->id)->delete();

        return back()->with('status', 'Maoni yako yamefutwa.');
    }
}
