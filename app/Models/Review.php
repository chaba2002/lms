<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Review extends Model
{
    protected $fillable = ['course_id', 'user_id', 'rating', 'comment', 'status'];

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class)->withTrashed();
    }

    /** "Juma Hamisi Ali" → "Juma A." (faragha ya mwanafunzi kwa umma) */
    public function displayName(): string
    {
        $parts = preg_split('/\s+/', trim($this->user->name));
        $first = $parts[0];

        return count($parts) > 1 ? $first.' '.Str::upper(Str::substr(end($parts), 0, 1)).'.' : $first;
    }
}
