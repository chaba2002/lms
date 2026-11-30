@extends('layouts.panel')
@section('title', $quiz->title)

@section('actions')
    <a href="{{ route($prefix . '.courses.quizzes.index', $course) }}" class="btn"><i class="ti ti-arrow-left me-1"></i> Mitihani</a>
@endsection

@section('content')
@if($quiz->attempts_count > 0)
    <div class="alert alert-info">Mtihani huu una majaribio {{ $quiz->attempts_count }} ya wanafunzi, kwa hiyo <strong>maswali hayawezi kubadilishwa</strong>. Mipangilio bado inabadilika.</div>
@endif

<div class="row g-3">
    <div class="col-lg-5">
        <form method="POST" action="{{ route($prefix . '.courses.quizzes.update', [$course, $quiz]) }}" class="card" novalidate>
            @csrf
            @method('PUT')
            <div class="card-header"><h3 class="card-title">Mipangilio</h3></div>
            <div class="card-body">@include('panels.quizzes._form')</div>
            <div class="card-footer text-end"><button class="btn btn-primary">Hifadhi</button></div>
        </form>

        <div class="card mt-3"><div class="card-body d-flex flex-wrap gap-2">
            @if($quiz->is_published)
                <form method="POST" action="{{ route($prefix . '.courses.quizzes.unpublish', [$course, $quiz]) }}">
                    @csrf <button class="btn btn-outline-warning">Ondoa kwenye uchapishaji</button>
                </form>
            @else
                <form method="POST" action="{{ route($prefix . '.courses.quizzes.publish', [$course, $quiz]) }}">
                    @csrf <button class="btn btn-success">Chapisha mtihani</button>
                </form>
            @endif

            <form method="POST" action="{{ route($prefix . '.courses.quizzes.destroy', [$course, $quiz]) }}"
                  onsubmit="return confirm('Futa mtihani huu?')">
                @csrf @method('DELETE') <button class="btn btn-outline-danger">Futa</button>
            </form>
        </div></div>
    </div>

    <div class="col-lg-7">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h3 class="mb-0">Maswali ({{ $quiz->questions->count() }})</h3>
            @if($quiz->attempts_count == 0)
                <a href="{{ route($prefix . '.courses.quizzes.questions.create', [$course, $quiz]) }}" class="btn btn-primary btn-sm"><i class="ti ti-plus me-1"></i> Ongeza swali</a>
            @endif
        </div>

        @forelse($quiz->questions as $i => $question)
            <div class="card mb-2">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div class="fw-medium">{{ $i + 1 }}. {{ $question->text }}</div>
                        <span class="badge bg-secondary-lt">{{ $question->type === 'single' ? 'Chaguo moja' : 'Chaguo nyingi' }} · {{ $question->points }} pt</span>
                    </div>
                    <ul class="list-unstyled mb-0 mt-2 small">
                        @foreach($question->options as $option)
                            <li><i class="ti ti-{{ $option->is_correct ? 'circle-check text-success' : 'circle text-secondary' }} me-1"></i>{{ $option->text }}</li>
                        @endforeach
                    </ul>
                </div>
                @if($quiz->attempts_count == 0)
                    <div class="card-footer d-flex gap-2">
                        <a href="{{ route($prefix . '.courses.quizzes.questions.edit', [$course, $quiz, $question]) }}" class="btn btn-sm btn-outline-primary">Hariri</a>
                        <form method="POST" action="{{ route($prefix . '.courses.quizzes.questions.destroy', [$course, $quiz, $question]) }}"
                              onsubmit="return confirm('Futa swali hili?')">
                            @csrf @method('DELETE') <button class="btn btn-sm btn-outline-danger">Futa</button>
                        </form>
                    </div>
                @endif
            </div>
        @empty
            <div class="card"><div class="card-body text-secondary text-center py-4">Hakuna maswali bado.</div></div>
        @endforelse
    </div>
</div>
@endsection