<?php

namespace App\Services;

use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;

class QuizService
{
    private const GRACE_SECONDS = 60;

    public function __construct(private CertificateService $certificates) {}

    public function attemptsUsed(User $user, Quiz $quiz): int
    {
        return QuizAttempt::where('quiz_id', $quiz->id)
            ->where('user_id', $user->id)
            ->where('status', '!=', 'in_progress')
            ->count();
    }

    public function isLate(QuizAttempt $attempt): bool
    {
        return $attempt->expires_at !== null
            && now()->greaterThan($attempt->expires_at->copy()->addSeconds(self::GRACE_SECONDS));
    }

    /** Anza jaribio jipya, au rudisha lile linaloendelea. */
    public function start(User $user, Quiz $quiz): QuizAttempt
    {
        return DB::transaction(function () use ($user, $quiz) {
            User::whereKey($user->id)->lockForUpdate()->first(); // kuzuia kubonyeza mara mbili kutengeneza majaribio mawili

            $open = QuizAttempt::where('quiz_id', $quiz->id)->where('user_id', $user->id)
                ->where('status', 'in_progress')->latest('id')->first();

            if ($open) {
                if (! $this->isLate($open)) {
                    return $open;
                }

                $this->expire($open);
            }

            if ($quiz->max_attempts !== null && $this->attemptsUsed($user, $quiz) >= $quiz->max_attempts) {
                throw new DomainException('Umetumia majaribio yote ya mtihani huu.');
            }

            if (! $quiz->questions()->exists()) {
                throw new DomainException('Mtihani huu bado hauna maswali.');
            }

            return QuizAttempt::create([
                'quiz_id' => $quiz->id,
                'user_id' => $user->id,
                'status' => 'in_progress',
                'started_at' => now(),
                'expires_at' => $quiz->time_limit_minutes ? now()->addMinutes($quiz->time_limit_minutes) : null,
            ]);
        });
    }

    public function expire(QuizAttempt $attempt): QuizAttempt
    {
        $attempt->update([
            'status' => 'expired',
            'submitted_at' => now(),
            'score' => 0,
            'max_score' => $attempt->quiz->questions()->sum('points'),
            'percent' => 0,
            'passed' => false,
        ]);

        return $attempt;
    }

    /** @param array<int|string, array<int|string>> $answers  [question_id => [option_id, ...]] */
    public function submit(QuizAttempt $attempt, array $answers): QuizAttempt
    {
        $result = DB::transaction(function () use ($attempt, $answers) {
            $attempt = QuizAttempt::lockForUpdate()->with('quiz')->findOrFail($attempt->id);

            if ($attempt->status !== 'in_progress') {
                return $attempt; // idempotent
            }

            if ($this->isLate($attempt)) {
                return $this->expire($attempt);
            }

            $quiz = $attempt->quiz->load('questions.options');
            $max = (int) $quiz->questions->sum('points');
            $score = 0;

            foreach ($quiz->questions as $question) {
                $valid = $question->options->pluck('id')->map(fn ($i) => (int) $i)->all();

                $selected = collect($answers[$question->id] ?? [])
                    ->map(fn ($v) => (int) $v)->unique()->intersect($valid)->values()->all();

                if ($question->type === 'single') {
                    $selected = array_slice($selected, 0, 1);
                }

                $correct = $question->options->where('is_correct', true)->pluck('id')->map(fn ($i) => (int) $i)->all();

                sort($selected);
                sort($correct);

                $isCorrect = $correct !== [] && $selected === $correct; // yote sahihi, hakuna ya ziada

                QuizAnswer::create([
                    'quiz_attempt_id' => $attempt->id,
                    'question_id' => $question->id,
                    'selected_option_ids' => $selected,
                    'is_correct' => $isCorrect,
                    'points_awarded' => $isCorrect ? $question->points : 0,
                ]);

                if ($isCorrect) {
                    $score += $question->points;
                }
            }

            $percent = $max > 0 ? (int) round($score / $max * 100) : 0;

            $attempt->update([
                'status' => 'submitted',
                'submitted_at' => now(),
                'score' => $score,
                'max_score' => $max,
                'percent' => $percent,
                'passed' => $percent >= $quiz->pass_mark,
            ]);

            return $attempt;
        });

        // Baada ya kufaulu, angalia kama cheti kinastahili kutolewa
        if ($result->passed) {
            $this->certificates->issueIfEligible($result->user, $result->quiz->course);
        }

        return $result;
    }
}
