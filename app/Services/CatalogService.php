<?php

namespace App\Services;

use App\Enums\CourseLevel;
use App\Models\Category;
use App\Models\Course;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class CatalogService
{
    public const SORTS = [
        'new' => 'Mpya zaidi',
        'popular' => 'Maarufu zaidi',
        'price_asc' => 'Bei: ndogo kwenda kubwa',
        'price_desc' => 'Bei: kubwa kwenda ndogo',
    ];

    private const EFFECTIVE_PRICE = 'CASE WHEN is_free = 1 THEN 0 ELSE COALESCE(discount_price, price) END';

    private function base(): Builder
    {
        return Course::published()
            ->with(['category', 'instructor', 'media'])
            ->withCount([
                'lessons as lessons_count' => fn ($q) => $q->where('is_published', true),
                'enrollments',
                'reviews as reviews_count' => fn ($q) => $q->where('status', 'published'),
            ])
            ->withAvg(['reviews as reviews_avg_rating' => fn ($q) => $q->where('status', 'published')], 'rating');
    }

    /** Soma query string kwa usalama (ikiwa ni array au kitu kingine, rudisha tupu). */
    private function input(Request $request, string $key): string
    {
        $value = $request->query($key);

        return is_string($value) ? trim($value) : '';
    }

    public function search(Request $request, ?Category $category = null): LengthAwarePaginator
    {
        $q = mb_substr($this->input($request, 'q'), 0, 100);
        $level = CourseLevel::tryFrom($this->input($request, 'level'));
        $price = $this->input($request, 'price');
        $sort = $this->input($request, 'sort');
        $sort = isset(self::SORTS[$sort]) ? $sort : 'new';

        $query = $this->base()
            ->when($category, fn ($qb) => $qb->where('category_id', $category->id))
            ->when($q !== '', function ($qb) use ($q) {
                $like = '%'.addcslashes($q, '%_\\').'%'; // usiruhusu wildcards za mtumiaji
                $qb->where(fn ($w) => $w->where('title', 'like', $like)
                    ->orWhere('short_description', 'like', $like));
            })
            ->when($level, fn ($qb, $l) => $qb->where('level', $l))
            ->when($price === 'free', fn ($qb) => $qb->where('is_free', true))
            ->when($price === 'paid', fn ($qb) => $qb->where('is_free', false));

        match ($sort) {
            'popular' => $query->orderByDesc('enrollments_count')->orderByDesc('published_at'),
            'price_asc' => $query->orderByRaw(self::EFFECTIVE_PRICE.' ASC')->orderByDesc('published_at'),
            'price_desc' => $query->orderByRaw(self::EFFECTIVE_PRICE.' DESC')->orderByDesc('published_at'),
            default => $query->orderByDesc('published_at'),
        };

        return $query->paginate(12)->withQueryString();
    }

    public function featured(int $limit = 6)
    {
        return $this->base()->where('is_featured', true)
            ->orderByDesc('published_at')->limit($limit)->get();
    }

    public function latest(int $limit = 6, array $excludeIds = [])
    {
        return $this->base()->whereNotIn('id', $excludeIds)
            ->orderByDesc('published_at')->limit($limit)->get();
    }

    public function related(Course $course, int $limit = 3)
    {
        if (! $course->category_id) {
            return collect();
        }

        return $this->base()->where('category_id', $course->category_id)
            ->whereKeyNot($course->id)->orderByDesc('published_at')->limit($limit)->get();
    }
}
