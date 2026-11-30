<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\LessonProgress;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Services\LessonGateService;
use App\Services\ProgressService;
use App\Services\QuizService;
use DomainException;
use Illuminate\Http\Request;

class QuizAttemptController extends Controller
{
    private function authorizeQuiz(Quiz $quiz): void
    {
        abort_unless($quiz->is_published, 404);
        $this->authorize('learn', $quiz->course); // lazima awe na enrollment hai
    }

    private function owned(Request $request, QuizAttempt $attempt): QuizAttempt
    {
        abort_unless($attempt->user_id === $request->user()->id, 404);
        $this->authorizeQuiz($attempt->quiz);

        return $attempt;
    }

    private function ensureLessonOpen(Request $request, Quiz $quiz): void
    {
        if ($quiz->lesson_id) {
            abort_unless(
                app(LessonGateService::class)->canOpen($request->user(), $quiz->course, $quiz->lesson),
                403,
                'Maliza masomo ya awali kwanza.'
            );
        }
    }

private function ensureQuizAllowed(Request $request, Quiz $quiz): ?string
{
    $this->authorizeQuiz($quiz);
    $user = $request->user();

    if ($quiz->lesson_id) {
        if (! app(LessonGateService::class)->canOpen($user, $quiz->course, $quiz->lesson)) {
            return 'Maliza masomo ya awali kwanza.';
        }

        $completed = LessonProgress::where('user_id', $user->id)
            ->where('lesson_id', $quiz->lesson_id)->where('is_completed', true)->exists();

        return $completed ? null : 'Kamilisha somo kwanza (bonyeza kitufe cha kukamilisha), kisha fanya mtihani.';
    }

    $percent = app(ProgressService::class)->summaryFor($user, $quiz->course)['percent'];

    return $percent === 100 ? null : 'Kamilisha masomo yote kwanza, kisha fanya mtihani wa mwisho.';
}

    public function intro(Request $request, Quiz $quiz, QuizService $service)
    {
        if ($msg = $this->ensureQuizAllowed($request, $quiz)) {
            return back()->with('error', $msg);
        }

        $user = $request->user();

        $attempts = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('user_id', $user->id)
            ->latest('id')
            ->limit(10)
            ->get();

        $used = $service->attemptsUsed($user, $quiz);

        return view('student.quizzes.show', [
            'quiz' => $quiz->loadCount('questions'),
            'attempts' => $attempts,
            'open' => $attempts->first(fn ($a) => $a->status === 'in_progress' && ! $service->isLate($a)),
            'used' => $used,
            'remaining' => $quiz->max_attempts === null ? null : max(0, $quiz->max_attempts - $used),
            'passed' => $attempts->contains(fn ($a) => $a->passed),
        ]);
    }

    public function start(Request $request, Quiz $quiz, QuizService $service)
    {
        if ($msg = $this->ensureQuizAllowed($request, $quiz)) {
            return back()->with('error', $msg);
        }

        try {
            $attempt = $service->start($request->user(), $quiz);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('student.attempts.show', $attempt);
    }

    public function take(Request $request, QuizAttempt $attempt, QuizService $service)
    {
        $attempt = $this->owned($request, $attempt);

        if ($attempt->status !== 'in_progress') {
            return redirect()->route('student.attempts.result', $attempt);
        }

        if ($service->isLate($attempt)) {
            $service->expire($attempt);

            return redirect()->route('student.attempts.result', $attempt)->with('error', 'Muda wa mtihani uliisha.');
        }

        // Maswali na chaguo tu; majibu sahihi hayatumwi kwenye ukurasa
        return view('student.attempts.take', [
            'attempt' => $attempt,
            'quiz' => $attempt->quiz->load('questions.options'),
        ]);
    }

public function submit(Request $request, QuizAttempt $attempt, QuizService $service)
{
    $attempt = $this->owned($request, $attempt);

    $request->validate([
        'answers' => ['nullable', 'array'],
        'answers.*' => ['nullable', 'array'],
        'answers.*.*' => ['integer'],
    ]);

    $service->submit($attempt, $request->input('answers', []));

    return redirect()->route('student.attempts.result', $attempt);
}

    public function result(Request $request, QuizAttempt $attempt, QuizService $service)
    {
        $attempt = $this->owned($request, $attempt);

        if ($attempt->status === 'in_progress') {
            return redirect()->route('student.attempts.show', $attempt);
        }

        $quiz = $attempt->quiz->load('questions.options');
        $remaining = $quiz->max_attempts === null ? null : max(0, $quiz->max_attempts - $service->attemptsUsed($request->user(), $quiz));
        $nextLesson = null;

        if ($attempt->passed && $quiz->lesson_id) {
            $ordered = app(LessonGateService::class)->ordered($quiz->course);
            $i = $ordered->search(fn ($l) => $l->id === $quiz->lesson_id);
            $nextLesson = $i === false ? null : $ordered->get($i + 1);
        }

        return view('student.attempts.result', [
            'attempt' => $attempt,
            'quiz' => $quiz,
            'answers' => $attempt->answers->keyBy('question_id'),
            'reveal' => (bool) $attempt->passed, // majibu sahihi baada ya kufaulu tu
            'canRetry' => ! $attempt->passed && ($remaining === null || $remaining > 0),
            'nextLesson' => $nextLesson,
        ]);
    }
}