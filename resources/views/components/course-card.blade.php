@props(['course'])

<a href="{{ route('courses.show', $course) }}" class="card card-link card-link-pop h-100 text-decoration-none">
    <div class="position-relative">
        @if($url = $course->thumbnailUrl())
            <img src="{{ $url }}" class="card-img-top" alt="{{ $course->title }}" loading="lazy">
        @else
            <div class="card-img-top bg-primary-lt d-flex align-items-center justify-content-center" style="aspect-ratio: 16/9">
                <i class="ti ti-school text-primary" style="font-size: 3rem"></i>
            </div>
        @endif

        @if($course->hasDiscount())
            <span class="badge bg-red text-white position-absolute top-0 end-0 m-2">-{{ $course->discountPercent() }}%</span>
        @endif
    </div>

    <div class="card-body">
        <div class="mb-2">
            @if($course->category)<span class="badge bg-blue-lt">{{ $course->category->name }}</span>@endif
            <span class="badge bg-secondary-lt">{{ $course->level->label() }}</span>
        </div>
        <h3 class="card-title mb-1">{{ $course->title }}</h3>
        <div class="text-secondary small mb-2">{{ $course->instructor->name }}</div>
        @if($course->short_description)
            <p class="text-secondary small mb-0">{{ \Illuminate\Support\Str::limit($course->short_description, 100) }}</p>
        @endif
    </div>

    <div class="card-footer d-flex justify-content-between align-items-center gap-2">
        <span class="small text-secondary">
            <i class="ti ti-book me-1"></i>{{ $course->lessons_count ?? 0 }} masomo
            @if(($course->reviews_count ?? 0) > 0)
                · <span class="text-warning">★</span> {{ number_format($course->reviews_avg_rating, 1) }} ({{ $course->reviews_count }})
            @endif
        </span>

        <div class="text-end lh-sm">
            @if($course->is_free)
                <span class="badge bg-green-lt fs-4">Bure</span>
            @else
                @if($course->hasDiscount())
                    <div class="small text-secondary text-decoration-line-through">
                        TSh {{ number_format($course->price) }}
                    </div>
                @endif
                <div class="fw-bold fs-3 text-primary">TSh {{ number_format($course->effectivePrice()) }}</div>
            @endif
        </div>
    </div>
</a>