<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\QuizRequest;
use App\Models\Course;
use App\Models\Quiz;

class QuizController extends Controller
{
    private function prefix(): string
    {
        return request()->routeIs('admin.*') ? 'admin' : 'instructor';
    }

    public function index(Course $course)
    {
        $this->authorize('update', $course);

        return view('panels.quizzes.index', [
            'course' => $course,
            'prefix' => $this->prefix(),
            'quizzes' => $course->quizzes()->withCount(['questions', 'attempts'])->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(Course $course)
    {
        $this->authorize('update', $course);

         return view('panels.quizzes.create', [
            'course' => $course,
            'prefix' => $this->prefix(),
            'quiz' => new Quiz(['pass_mark' => 70, 'is_required' => true, 'lesson_id' => request('lesson')]),
            'lessons' => $course->lessons()->orderBy('sort_order')->pluck('title', 'id'),
       
        ]);
    }

    public function store(QuizRequest $request, Course $course)
    {
        $this->authorize('update', $course);

        $quiz = $course->quizzes()->create($request->validated() + [
            'sort_order' => ($course->quizzes()->max('sort_order') ?? -1) + 1,
        ]);

        return redirect()->route($this->prefix().'.courses.quizzes.edit', [$course, $quiz])
            ->with('status', 'Mtihani umetengenezwa. Ongeza maswali.');
    }

    public function edit(Course $course, Quiz $quiz)
    {
        $this->authorize('update', $course);
        abort_unless($quiz->course_id === $course->id, 404);

        return view('panels.quizzes.edit', [
            'course' => $course,
            'prefix' => $this->prefix(),
            'quiz' => $quiz->load('questions.options')->loadCount('attempts'),
            'lessons' => $course->lessons()->orderBy('sort_order')->pluck('title', 'id'),
        ]);
    }

    public function update(QuizRequest $request, Course $course, Quiz $quiz)
    {
        $this->authorize('update', $course);

        $quiz->update($request->validated());

        return back()->with('status', 'Mipangilio ya mtihani imehifadhiwa.');
    }

    public function destroy(Course $course, Quiz $quiz)
    {
        $this->authorize('update', $course);

        if ($quiz->attempts()->exists()) {
            return back()->with('error', 'Mtihani una majaribio ya wanafunzi. Uondoe kwenye uchapishaji (unpublish) badala ya kuufuta.');
        }

        $quiz->delete();

        return redirect()->route($this->prefix().'.courses.quizzes.index', $course)->with('status', 'Mtihani umefutwa.');
    }

    public function publish(Course $course, Quiz $quiz)
    {
        $this->authorize('update', $course);

        if ($problems = $quiz->publishProblems()) {
            return back()->with('error', 'Mtihani bado haujakamilika: '.implode(', ', $problems).'.');
        }
        
        if ($quiz->lesson_id && Quiz::where('lesson_id', $quiz->lesson_id)->where('is_published', true)->whereKeyNot($quiz->id)->exists()) {
            return back()->with('error', 'Somo hili tayari lina mtihani uliochapishwa. Uondoe kwanza ule mwingine.');
        }

        $quiz->update(['is_published' => true]);

        return back()->with('status', 'Mtihani umechapishwa.');
    }

    public function unpublish(Course $course, Quiz $quiz)
    {
        $this->authorize('update', $course);

        $quiz->update(['is_published' => false]);

        return back()->with('status', 'Mtihani umeondolewa kwenye uchapishaji.');
    }
}
