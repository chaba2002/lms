<?php

namespace App\Services;

use App\Enums\CourseStatus;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;

class EnrollmentService
{
    /** Idempotent: kuita mara nyingi hakutengenezi nakala. */
    public function enroll(User $user, Course $course, string $source = 'manual'): Enrollment
    {
        return DB::transaction(function () use ($user, $course, $source) {
            $expiresAt = $course->access_days ? now()->addDays($course->access_days) : null;

            // createOrFirst + unique(user_id, course_id) = salama hata kukiwa na maombi mawili kwa pamoja
            $enrollment = Enrollment::createOrFirst(
                ['user_id' => $user->id, 'course_id' => $course->id],
                ['source' => $source, 'status' => 'active', 'enrolled_at' => now(), 'expires_at' => $expiresAt],
            );

            // Ilikuwepo lakini imeisha muda au ilighairiwa: ifungue tena
            if (! $enrollment->isActive()) {
                $enrollment->update(['status' => 'active', 'enrolled_at' => now(), 'expires_at' => $expiresAt]);
            }

            return $enrollment;
        });
    }

    public function enrollFree(User $user, Course $course): Enrollment
    {
        if ($course->status !== CourseStatus::Published || $course->effectivePrice() > 0) {
            throw new DomainException('Kozi hii si ya bure au haipatikani.');
        }

        return $this->enroll($user, $course, 'free');
    }

    public function hasAccess(User $user, Course $course): bool
    {
        return Enrollment::active()
            ->where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->exists();
    }
}