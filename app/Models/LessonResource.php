<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class LessonResource extends Model
{
    protected $fillable = ['lesson_id', 'title', 'path', 'original_name', 'mime_type', 'size', 'sort_order'];

    protected static function booted(): void
    {
        static::deleted(function (LessonResource $resource) {
            Storage::disk('local')->delete($resource->path);
        });
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    public function sizeLabel(): string
    {
        return $this->size >= 1048576
            ? number_format($this->size / 1048576, 1) . ' MB'
            : number_format($this->size / 1024) . ' KB';
    }
}