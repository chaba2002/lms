@php
    $checklist = app(\App\Services\CourseService::class)->checklist($course);
    $ready = ! in_array(false, $checklist, true);

    // [route, ability, label, color]
    $actions = match ($course->status->value) {
        'draft' => [['publish', 'publish', 'Chapisha', 'success'], ['submit', 'submitForReview', 'Wasilisha kwa ukaguzi', 'primary']],
        'pending_review' => [['publish', 'publish', 'Chapisha', 'success'], ['draft', 'returnToDraft', 'Rudisha rasimu', 'secondary']],
        'published' => [['archive', 'archive', 'Hifadhi (archive)', 'warning'], ['draft', 'returnToDraft', 'Rudisha rasimu', 'secondary']],
        'archived' => [['publish', 'publish', 'Chapisha tena', 'success'], ['draft', 'returnToDraft', 'Rudisha rasimu', 'secondary']],
    };
@endphp

<div class="card mb-3">
    <div class="card-body">
        <div class="row align-items-center g-3">
            <div class="col-lg-8">
                <div class="mb-2">
                    <span class="fw-medium me-2">Hali:</span>
                    <x-status-badge :status="$course->status" />
                    @if($course->published_at)
                        <span class="text-secondary small ms-2">Ilichapishwa {{ $course->published_at->format('d/m/Y') }}</span>
                    @endif
                </div>
                <div class="d-flex flex-wrap gap-2">
                    @foreach($checklist as $label => $ok)
                        <span class="badge {{ $ok ? 'bg-green-lt' : 'bg-red-lt' }}">
                            <i class="ti ti-{{ $ok ? 'check' : 'x' }} me-1"></i>{{ $label }}
                        </span>
                    @endforeach
                </div>
            </div>

            <div class="col-lg-4 text-lg-end d-flex flex-wrap gap-2 justify-content-lg-end">
                @foreach($actions as [$route, $ability, $label, $color])
                    @continue($route === 'submit' && auth()->user()->can('publish', $course))
                    @can($ability, $course)
                        <form method="POST" action="{{ route($prefix . '.courses.' . $route, $course) }}">
                            @csrf
                            <button class="btn btn-{{ $color }}"
                                @disabled(in_array($route, ['publish', 'submit']) && ! $ready)>{{ $label }}</button>
                        </form>
                    @endcan
                @endforeach
            </div>
        </div>
    </div>
</div>