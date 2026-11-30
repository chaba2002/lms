<?php

namespace App\Models;

use App\Enums\LessonType;
use App\Jobs\DeleteRemoteVideo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lesson extends Model
{
    protected $fillable = [
        'course_id', 'course_module_id', 'title', 'description', 'content_type',
        'video_provider', 'video_id', 'video_status', 'video_duration',
        'text_content', 'sort_order', 'is_preview', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'content_type' => LessonType::class,
            'is_preview' => 'boolean',
            'is_published' => 'boolean',
            'video_duration' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::deleting(function (Lesson $lesson) {
            // Tumia model events ili mafaili ya private yafutwe pia
            $lesson->resources->each->delete();
        });

        static::deleted(function (Lesson $lesson) {
            if ($lesson->video_provider === 'bunny' && $lesson->video_id) {
                DeleteRemoteVideo::dispatch($lesson->video_id);
            }
        });
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(CourseModule::class, 'course_module_id');
    }

    public function resources(): HasMany
    {
        return $this->hasMany(LessonResource::class)->orderBy('sort_order');
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function durationLabel(): ?string
    {
        if (! $this->video_duration) return null;

        return gmdate($this->video_duration >= 3600 ? 'H:i:s' : 'i:s', $this->video_duration);
    }
    
    public function quiz()
    {
        return $this->hasOne(Quiz::class)->where('is_published', true)->where('is_required', true)->latestOfMany();
    }

    public function quizzes() { return $this->hasMany(Quiz::class); }

    /** Vitu vinavyokosekana kabla somo halijachapishwa. */
    public function publishProblems(): array
    {
        $problems = [];

        if (blank($this->title)) {
            $problems[] = 'jina la somo';
        }

        if ($this->content_type === LessonType::Video) {
            if (! $this->video_id) {
                $problems[] = 'video haijawekwa';
            } elseif ($this->video_status === 'failed') {
                $problems[] = 'video ina hitilafu (ipakie tena)';
            } elseif ($this->video_status !== 'ready') {
                $problems[] = 'video bado inapakiwa au inachakatwa';
            }
        }

        if ($this->content_type === LessonType::Text
            && mb_strlen(trim(strip_tags((string) $this->text_content))) < 20) {
            $problems[] = 'maudhui ya maandishi (angalau herufi 20)';
        }

        if ($this->content_type === LessonType::Pdf && ! $this->resources()->exists()) {
            $problems[] = 'pakia angalau faili moja';
        }

        return $problems;
    }
}