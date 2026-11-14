@props(['course', 'summary', 'active' => true, 'expiresAt' => null])

<div class="card h-100">
    @if($url = $course->thumbnailUrl())
        <img src="{{ $url }}" class="card-img-top" alt="">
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
            <div class="small text-secondary mt-2">Inaisha {{ $expiresAt->format('d/m/Y') }}</div>
        @endif
    </div>
    <div class="card-footer">
        @if($active)
            <a href="{{ route('student.learn.resume', $course) }}" class="btn btn-primary w-100">
                {{ $summary['percent'] >= 100 ? 'Pitia tena' : ($summary['done'] > 0 ? 'Endelea' : 'Anza kujifunza') }}
            </a>
        @else
            <button class="btn w-100" disabled>Muda wa kufikia umeisha</button>
        @endif
    </div>
</div>