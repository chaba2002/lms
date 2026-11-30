@extends('layouts.panel')
@section('title', $quiz->title)

@section('actions')
    <a href="{{ route('student.learn.resume', $quiz->course) }}" class="btn"><i class="ti ti-arrow-left me-1"></i> Rudi kwenye kozi</a>
@endsection

@section('content')
<div class="row g-3">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body">
                @if($quiz->description)<p>{{ $quiz->description }}</p>@endif
                <ul class="list-unstyled mb-3">
                    <li><i class="ti ti-help-circle me-2 text-secondary"></i>Maswali: <strong>{{ $quiz->questions_count }}</strong></li>
                    <li><i class="ti ti-target me-2 text-secondary"></i>Alama ya kufaulu: <strong>{{ $quiz->pass_mark }}%</strong></li>
                    <li><i class="ti ti-clock me-2 text-secondary"></i>Muda: <strong>{{ $quiz->time_limit_minutes ? $quiz->time_limit_minutes . ' dakika' : 'Hakuna kikomo' }}</strong></li>
                    <li><i class="ti ti-repeat me-2 text-secondary"></i>Majaribio: <strong>{{ $quiz->max_attempts ? "{$used} kati ya {$quiz->max_attempts}" : "{$used} (bila kikomo)" }}</strong></li>
                </ul>

                @if($passed)
                    <div class="alert alert-success">Umeshafaulu mtihani huu. Hongera!</div>
                @endif

                @if($open)
                    <a href="{{ route('student.attempts.show', $open) }}" class="btn btn-warning">Endelea na jaribio lililoanza</a>
                @elseif($remaining === 0)
                    <div class="alert alert-danger mb-0">Umetumia majaribio yote.</div>
                @else
                    <form method="POST" action="{{ route('student.quizzes.start', $quiz) }}">
                        @csrf
                        <button class="btn btn-primary btn-lg">{{ $used > 0 ? 'Jaribu tena' : 'Anza mtihani' }}</button>
                    </form>
                    @if($quiz->time_limit_minutes)<div class="form-hint mt-2">Muda unaanza kuhesabiwa ukibonyeza "Anza".</div>@endif
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Majaribio yangu</h3></div>
            <div class="list-group list-group-flush">
                @forelse($attempts as $a)
                    <a href="{{ $a->status === 'in_progress' ? route('student.attempts.show', $a) : route('student.attempts.result', $a) }}"
                       class="list-group-item list-group-item-action d-flex justify-content-between">
                        <span>{{ $a->started_at->format('d/m/Y H:i') }}</span>
                        @if($a->status === 'in_progress')<span class="badge bg-yellow-lt">Linaendelea</span>
                        @elseif($a->status === 'expired')<span class="badge bg-secondary-lt">Muda uliisha</span>
                        @else<span class="badge bg-{{ $a->passed ? 'green' : 'red' }}-lt">{{ $a->percent }}% · {{ $a->passed ? 'Umefaulu' : 'Hujafaulu' }}</span>@endif
                    </a>
                @empty
                    <div class="list-group-item text-secondary">Bado hujafanya jaribio.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection