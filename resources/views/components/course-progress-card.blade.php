@props(['course', 'summary', 'active' => true, 'expiresAt' => null])

@php($soon = $active && $expiresAt && $expiresAt->isBefore(now()->addDays(7)))

<div class="card h-100 {{ $active ? '' : 'border-danger' }}">
    @if($url = $course->thumbnailUrl())
        <img src="{{ $url }}" class="card-img-top {{ $active ? '' : 'opacity-50' }}" alt="">
    @endif
    <div class="card-body">
        <h3 class="card-title">{{ $course->title }}</h3>
        <div class="d-flex justify-content-between small text-secondary mb-1">
            <span>{{ $summary['done'] }}/{{ $summary['total'] }} masomo</span>
            <span>{{ $summary['percent'] }}%</span>
        </div>
        <div class="progress progress-sm">
            <div class="progress-bar bg-green" style="width: {{ $summary['percent'] }}%"></div>
        </div>

        @if($expiresAt)
            @if(! $active)
                <div class="small text-danger fw-medium mt-2">
                    <i class="ti ti-clock-off me-1"></i>Muda umeisha {{ $expiresAt->format('d/m/Y') }}
                </div>
            @else
                <div class="small mt-2 {{ $soon ? 'text-warning fw-medium' : 'text-secondary' }}">
                    <i class="ti ti-clock me-1"></i>Inaisha {{ $expiresAt->format('d/m/Y') }}
                    @if($soon)({{ $expiresAt->diffForHumans() }})@endif
                </div>
            @endif
        @endif
    </div>

    <div class="card-footer">
        @if($active)
            <a href="{{ route('student.learn.resume', $course) }}" class="btn btn-primary w-100">
                {{ $summary['percent'] >= 100 ? 'Pitia tena' : ($summary['done'] > 0 ? 'Endelea' : 'Anza kujifunza') }}
            </a>
        @elseif($course->isPubliclyVisible())
            @if($course->effectivePrice() > 0)
                <a href="{{ route('checkout.show', $course) }}" class="btn btn-primary w-100">
                    <i class="ti ti-refresh me-1"></i>Huisha ufikiaji (TSh {{ number_format($course->effectivePrice()) }})
                </a>
            @else
                <form method="POST" action="{{ route('courses.enroll', $course) }}">
                    @csrf
                    <button class="btn btn-primary w-100"><i class="ti ti-refresh me-1"></i>Huisha ufikiaji (bure)</button>
                </form>
            @endif
            <div class="form-hint text-center mt-1">Maendeleo yako yatahifadhiwa.</div>
        @else
            <button class="btn w-100" disabled>Muda wa kufikia umeisha</button>
        @endif
    </div>
</div>