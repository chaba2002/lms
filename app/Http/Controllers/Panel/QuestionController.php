<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\QuestionRequest;
use App\Models\Course;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class QuestionController extends Controller
{
    private function prefix(): string
    {
        return request()->routeIs('admin.*') ? 'admin' : 'instructor';
    }

    /** Mtihani wenye majaribio ya wanafunzi hauwezi kubadilishwa maswali. */
    private function locked(Quiz $quiz): ?RedirectResponse
    {
        return $quiz->attempts()->exists()
            ? back()->with('error', 'Mtihani huu una majaribio ya wanafunzi, kwa hiyo maswali hayawezi kubadilishwa. Tengeneza mtihani mpya.')
            : null;
    }

    private function syncOptions(Question $question, array $options): void
    {
        $question->options()->delete();

        foreach ($options as $i => $option) {
            $question->options()->create([
                'text' => $option['text'],
                'is_correct' => $option['correct'],
                'sort_order' => $i,
            ]);
        }
    }

    private function form(Course $course, Quiz $quiz, Question $question)
    {
        $options = $question->exists
            ? $question->options->map(fn ($o) => ['text' => $o->text, 'correct' => $o->is_correct])->all()
            : [];

        return view('panels.questions.form', [
            'course' => $course,
            'quiz' => $quiz,
            'question' => $question,
            'options' => array_pad($options, 4, ['text' => '', 'correct' => false]),
            'prefix' => $this->prefix(),
        ]);
    }

    public function create(Course $course, Quiz $quiz)
    {
        $this->authorize('update', $course);

        return $this->locked($quiz) ?? $this->form($course, $quiz, new Question(['type' => 'single', 'points' => 1]));
    }

    public function store(QuestionRequest $request, Course $course, Quiz $quiz)
    {
        $this->authorize('update', $course);

        if ($locked = $this->locked($quiz)) {
            return $locked;
        }

        $data = $request->validated();

        DB::transaction(function () use ($quiz, $data) {
            $question = $quiz->questions()->create([
                'type' => $data['type'],
                'text' => $data['text'],
                'explanation' => $data['explanation'] ?? null,
                'points' => $data['points'],
                'sort_order' => ($quiz->questions()->max('sort_order') ?? -1) + 1,
            ]);

            $this->syncOptions($question, $data['options']);
        });

        return redirect()->route($this->prefix().'.courses.quizzes.edit', [$course, $quiz])->with('status', 'Swali limeongezwa.');
    }

    public function edit(Course $course, Quiz $quiz, Question $question)
    {
        $this->authorize('update', $course);

        abort_unless($quiz->course_id === $course->id, 404);
        abort_unless($question->quiz_id === $quiz->id, 404); // kwenye edit, update, destroy za QuestionController
        return $this->locked($quiz) ?? $this->form($course, $quiz, $question->load('options'));
    }

    public function update(QuestionRequest $request, Course $course, Quiz $quiz, Question $question)
    {
        $this->authorize('update', $course);
        if ($locked = $this->locked($quiz)) {
            return $locked;
        }

        $data = $request->validated();

        DB::transaction(function () use ($question, $data) {
            $question->update([
                'type' => $data['type'],
                'text' => $data['text'],
                'explanation' => $data['explanation'] ?? null,
                'points' => $data['points'],
            ]);

            $this->syncOptions($question, $data['options']);
        });
        abort_unless($quiz->course_id === $course->id, 404);
        abort_unless($question->quiz_id === $quiz->id, 404); 
        return redirect()->route($this->prefix().'.courses.quizzes.edit', [$course, $quiz])->with('status', 'Swali limehifadhiwa.');
    }

    public function destroy(Course $course, Quiz $quiz, Question $question)
    {
        $this->authorize('update', $course);

        if ($locked = $this->locked($quiz)) {
            return $locked;
        }

        $question->delete();
        abort_unless($quiz->course_id === $course->id, 404);
        abort_unless($question->quiz_id === $quiz->id, 404); 
        return back()->with('status', 'Swali limefutwa.');
    }
}
