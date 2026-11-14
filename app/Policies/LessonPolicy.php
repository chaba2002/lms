<?php

namespace App\Policies;

use App\Models\Lesson;
use App\Models\User;

class LessonPolicy
{
    /** Somo lazima lichapishwe NA mtumiaji awe na ruhusa ya kujifunza kozi yake. */
    public function view(User $user, Lesson $lesson): bool
    {
        return $lesson->is_published && $user->can('learn', $lesson->course);
    }
}