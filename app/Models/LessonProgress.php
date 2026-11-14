<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LessonProgress extends Model
{
    protected $table = 'lesson_progress'; // jina liwe wazi (si wingi wa kiotomatiki)

    protected $fillable = [
        'user_id', 'course_id', 'lesson_id',
        'last_position_seconds', 'max_position_seconds', 'is_completed', 'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'is_completed' => 'boolean',
            'completed_at' => 'datetime',
        ];
    }
}