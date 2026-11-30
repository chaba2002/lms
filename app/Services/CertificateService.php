<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class CertificateService
{
    public function __construct(private ProgressService $progress) {}

    /** @return array{eligible: bool, checks: array<string, bool>} */
    public function eligibility(User $user, Course $course): array
    {
        $enrollment = Enrollment::where('user_id', $user->id)->where('course_id', $course->id)->first();
        $summary = $this->progress->summaryFor($user, $course);

        $checks = [
            'Umejiunga na kozi' => $enrollment !== null && $enrollment->status !== 'cancelled',
            'Umekamilisha masomo yote' => $summary['total'] > 0 && $summary['percent'] === 100,
        ];

        $required = $course->quizzes()->where('is_published', true)->where('is_required', true)->get();

        foreach ($required as $quiz) {
            $checks['Umefaulu: '.$quiz->title] = $this->hasPassed($user, $quiz);
        }

        return ['eligible' => ! in_array(false, $checks, true), 'checks' => $checks];
    }

    public function hasPassed(User $user, Quiz $quiz): bool
    {
        return QuizAttempt::where('quiz_id', $quiz->id)->where('user_id', $user->id)->where('passed', true)->exists();
    }

    /** Inatoa cheti kama masharti yametimia na hakuna cheti (hata kilichobatilishwa) bado. */
    public function issueIfEligible(User $user, Course $course): ?Certificate
    {
        if (! $course->certificate_enabled) {
            return null;
        }

        if (Certificate::where('user_id', $user->id)->where('course_id', $course->id)->exists()) {
            return null;
        }

        return $this->eligibility($user, $course)['eligible'] ? $this->issue($user, $course) : null;
    }

    /** Idempotent: kuita mara nyingi hakutengenezi nakala. */
    public function issue(User $user, Course $course, ?User $by = null, ?string $note = null): Certificate
    {
        return Certificate::createOrFirst(
            ['user_id' => $user->id, 'course_id' => $course->id],
            [
                'certificate_number' => $this->newNumber(),
                'verification_token' => Str::random(32),
                'student_name' => $user->name,
                'course_title' => $course->title,
                'issued_at' => now(),
                'issued_by' => $by?->id,
                'issue_note' => $note,
            ],
        );
    }

    /** Ya nasibu (si mfuatano) ili isibahatishwe: CERT-8K2P9XQ4MZ */
    private function newNumber(): string
    {
        do {
            $number = config('lms.certificate.prefix', 'CERT').'-'.strtoupper(Str::random(10));
        } while (Certificate::where('certificate_number', $number)->exists());

        return $number;
    }

    public function pdf(Certificate $certificate): \Barryvdh\DomPDF\PDF
    {
        return Pdf::loadView('certificates.pdf', ['certificate' => $certificate])->setPaper('a4', 'landscape');
    }
}
