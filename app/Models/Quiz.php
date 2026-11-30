<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quiz extends Model
{
    protected $fillable = [
        'course_id', 'title', 'description', 'pass_mark', 'max_attempts',
        'time_limit_minutes', 'is_required', 'is_published', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['is_required' => 'boolean', 'is_published' => 'boolean'];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class)->withTrashed();
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class)->orderBy('sort_order')->orderBy('id');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }

    public function lesson() { return $this->belongsTo(Lesson::class); }

    /** Vitu vinavyokosekana kabla mtihani haujachapishwa. */
    public function publishProblems(): array
    {
        $questions = $this->questions()->with('options')->get();

        if ($questions->isEmpty()) {
            return ['mtihani hauna maswali'];
        }

        $problems = [];

        foreach ($questions as $i => $q) {
            $n = $i + 1;
            $correct = $q->options->where('is_correct', true)->count();

            if ($q->options->count() < 2) {
                $problems[] = "swali {$n} lina chaguo chini ya 2";
            } elseif ($correct === 0) {
                $problems[] = "swali {$n} halina jibu sahihi";
            } elseif ($q->type === 'single' && $correct !== 1) {
                $problems[] = "swali {$n} (chaguo moja) lina majibu sahihi zaidi ya moja";
            }
        }

        return $problems;
    }
}
