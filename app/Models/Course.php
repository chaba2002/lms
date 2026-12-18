<?php

namespace App\Models;

use App\Enums\CourseLevel;
use App\Enums\CourseStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Course extends Model implements HasMedia
{
    use HasSlug, InteractsWithMedia, SoftDeletes;

    protected $fillable = [
        'category_id', 'instructor_id','affiliate_percent', 'title', 'short_description', 'description',
        'price', 'discount_price', 'certificate_enabled', 'currency', 'is_free', 'level', 'language',
        'duration_minutes', 'access_days', 'status', 'is_featured', 'published_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => CourseStatus::class,
            'level' => CourseLevel::class,
            'is_free' => 'boolean',
            'certificate_enabled' => 'boolean',
            'affiliate_percent' => 'decimal:2',
            'is_featured' => 'boolean',
            'price' => 'integer',
            'discount_price' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate(); // URL isibadilike jina likibadilishwa
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function scopePublished($query)
    {
        return $query->where('status', CourseStatus::Published)
            ->where('published_at', '<=', now());
    }

    /** Bei ambayo mwanafunzi atalipa (TSh). */
    public function effectivePrice(): int
    {
        if ($this->is_free) {
            return 0;
        }

        return $this->discount_price ?? $this->price;
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('thumbnail')
            ->singleFile() // picha mpya inachukua nafasi ya ya zamani
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);
    }

    public function quizzes(): HasMany
    {
        return $this->hasMany(Quiz::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('card')
            ->fit(Fit::Crop, 640, 360)
            ->nonQueued(); // inatengenezwa mara moja, haihitaji queue worker
    }

    public function thumbnailUrl(string $conversion = 'card'): ?string
    {
        return $this->getFirstMediaUrl('thumbnail', $conversion) ?: null;
    }

    public function priceLabel(): string
    {
        return $this->is_free ? 'Bure' : 'TSh '.number_format($this->effectivePrice());
    }

    public function modules(): HasMany
    {
        return $this->hasMany(CourseModule::class)->orderBy('sort_order');
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    /** Kozi inaonekana kwa umma: imechapishwa na tarehe ya kuchapishwa imefika. */
    public function isPubliclyVisible(): bool
    {
        return $this->status === CourseStatus::Published && (bool) $this->published_at?->isPast();
    }

        public function hasDiscount(): bool
    {
        return ! $this->is_free
            && $this->discount_price !== null
            && $this->discount_price < $this->price;
    }

    public function discountPercent(): int
    {
        return $this->hasDiscount()
            ? (int) round(100 - ($this->discount_price / $this->price * 100))
            : 0;
    }

    public function wishlistedBy()
    {
        return $this->belongsToMany(User::class, 'wishlists')->withTimestamps();
    }
}
