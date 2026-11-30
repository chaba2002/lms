<?php

namespace App\Services;

use App\Enums\CourseStatus;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\EnrollmentExtension;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;

class EnrollmentService
{
    /** Idempotent: kuita mara nyingi hakutengenezi nakala. */
         public function enroll(User $user, Course $course, string $source = 'manual', ?int $orderId = null): Enrollment
    {
        $expiresAt = $course->access_days ? now()->addDays((int) $course->access_days) : null;

        $enrollment = Enrollment::firstOrNew(['user_id' => $user->id, 'course_id' => $course->id]);

        $stillValid = $enrollment->exists
            && $enrollment->status === 'active'
            && ($enrollment->expires_at === null || $enrollment->expires_at->isFuture());

        if ($stillValid) {
            // Usimpunguzie muda aliokuwa nao
            if ($enrollment->expires_at !== null && $expiresAt !== null && $expiresAt->gt($enrollment->expires_at)) {
                $enrollment->forceFill(['expires_at' => $expiresAt, 'order_id' => $orderId ?? $enrollment->order_id])->save();
            }

            return $enrollment;
        }

        // Mpya, imeisha, au ilifutwa: wezesha tena (maendeleo ya masomo yanabaki)
        $enrollment->forceFill([
            'status' => 'active',
            'expires_at' => $expiresAt,
            'order_id' => $orderId,
        ])->save();

        return $enrollment;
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

    public function extend(Enrollment $enrollment, int $days, User $by, string $note): Enrollment
    {
        return DB::transaction(function () use ($enrollment, $days, $by, $note) {
            $enrollment = Enrollment::lockForUpdate()->findOrFail($enrollment->id);

            if ($enrollment->status === 'cancelled') {
                throw new DomainException('Uandikishaji huu ulifutwa (mfano refund). Mwandikishe upya badala ya kuongeza muda.');
            }

            $old = $enrollment->expires_at;

            if ($old === null) {
                throw new DomainException('Mwanafunzi huyu ana ufikiaji wa maisha yote. Hakuna muda wa kuongeza.');
            }

            // Muda ukiwa bado upo: ongeza juu yake. Ukiwa umeisha: hesabu kuanzia leo.
            $new = ($old->isFuture() ? $old->copy() : now())->addDays($days);

            $enrollment->forceFill(['status' => 'active', 'expires_at' => $new])->save();

            EnrollmentExtension::create([
                'enrollment_id' => $enrollment->id, 'admin_id' => $by->id, 'days' => $days,
                'old_expires_at' => $old, 'new_expires_at' => $new, 'note' => $note,
            ]);

            return $enrollment;
        });
    }

    public function makeLifetime(Enrollment $enrollment, User $by, string $note): Enrollment
    {
        return DB::transaction(function () use ($enrollment, $by, $note) {
            $enrollment = Enrollment::lockForUpdate()->findOrFail($enrollment->id);

            if ($enrollment->status === 'cancelled') {
                throw new DomainException('Uandikishaji huu ulifutwa. Mwandikishe upya.');
            }

            $old = $enrollment->expires_at;
            $enrollment->forceFill(['status' => 'active', 'expires_at' => null])->save();

            EnrollmentExtension::create([
                'enrollment_id' => $enrollment->id, 'admin_id' => $by->id, 'days' => null,
                'old_expires_at' => $old, 'new_expires_at' => null, 'note' => $note,
            ]);

            return $enrollment;
        });
    }
}
