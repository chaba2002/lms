<?php

namespace App\Policies;

use App\Enums\CourseStatus;
use App\Models\Course;
use App\Services\EnrollmentService;
use App\Models\User;

class CoursePolicy
{
    private function manages(User $user, Course $course): bool
    {
        return $user->isAdmin() || $course->instructor_id === $user->id;
    }

    private function owns(User $user, Course $course): bool
    {
        return $course->instructor_id === $user->id;
    }

    public function viewAny(User $user): bool
    {
        return $user->can('view courses');
    }

    public function view(User $user, Course $course): bool
    {
        return $user->can('view courses') && $this->manages($user, $course);
    }

    public function create(User $user): bool
    {
        return $user->can('create courses');
    }

    public function update(User $user, Course $course): bool
    {
        return $user->can('edit courses')
            && $this->manages($user, $course)
            && ($user->isAdmin() || $course->status !== CourseStatus::PendingReview);
    }

    public function delete(User $user, Course $course): bool
    {
        return $this->manages($user, $course)
            && ($user->can('delete courses')
                || ($this->owns($user, $course) && $course->status === CourseStatus::Draft));
    }

    public function submitForReview(User $user, Course $course): bool
    {
        return $this->manages($user, $course) && $course->status === CourseStatus::Draft;
    }

    public function publish(User $user, Course $course): bool
    {
        return $user->can('publish courses');
    }

    public function archive(User $user, Course $course): bool
    {
        return $user->can('publish courses');
    }

    public function returnToDraft(User $user, Course $course): bool
    {
        return $user->can('publish courses')
            || ($this->owns($user, $course) && $course->status === CourseStatus::PendingReview);
    }


/** Mwanafunzi mwenye enrollment hai anaweza kujifunza kozi iliyochapishwa au iliyohifadhiwa (archived). */
    public function learn(User $user, Course $course): bool
    {
        return in_array($course->status, [CourseStatus::Published, CourseStatus::Archived], true)
            && app(EnrollmentService::class)->hasAccess($user, $course);
    }
}