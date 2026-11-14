<?php

namespace App\Enums;

enum CourseStatus: string
{
    case Draft = 'draft';
    case PendingReview = 'pending_review';
    case Published = 'published';
    case Archived = 'archived';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Rasimu',
            self::PendingReview => 'Inasubiri ukaguzi',
            self::Published => 'Imechapishwa',
            self::Archived => 'Imehifadhiwa',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Draft => 'secondary',
            self::PendingReview => 'yellow',
            self::Published => 'green',
            self::Archived => 'red',
        };
    }
}