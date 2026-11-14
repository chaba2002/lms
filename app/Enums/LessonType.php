<?php

namespace App\Enums;

enum LessonType: string
{
    case Video = 'video';
    case Text = 'text';
    case Pdf = 'pdf';

    public function label(): string
    {
        return match ($this) {
            self::Video => 'Video',
            self::Text => 'Maandishi',
            self::Pdf => 'PDF / Nyaraka',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Video => 'video',
            self::Text => 'file-text',
            self::Pdf => 'file-type-pdf',
        };
    }
}