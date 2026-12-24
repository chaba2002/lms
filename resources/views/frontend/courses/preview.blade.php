@extends('layouts.public')
@section('title', $lesson->title . ' (Preview)')

@section('content')
<div class="container-xl py-4" style="max-width: 60rem">
    <nav class="small mb-3">
        <a href="{{ route('courses.show', $course) }}"><i class="ti ti-arrow-left me-1"></i>{{ $course->title }}</a>
    </nav>

    <div class="d-flex align-items-center gap-2 mb-1">
        <h1 class="mb-0">{{ $lesson->title }}</h1>
        <span class="badge bg-azure-lt">Preview ya bure</span>
    </div>
    @if($lesson->description)<p class="text-secondary">{{ $lesson->description }}</p>@endif

    @if($lesson->content_type === \App\Enums\LessonType::Video)
        @if($playback)
            <div class="ratio ratio-16x9 mb-4 bg-dark rounded">
                <iframe src="{{ $playback }}" allowfullscreen
                        allow="accelerometer; gyroscope; autoplay; encrypted-media; picture-in-picture"></iframe>
            </div>
        @else
            <div class="alert alert-warning">Video haipatikani kwa sasa.</div>
        @endif
    @elseif($lesson->content_type === \App\Enums\LessonType::Text)
        <div class="card mb-4"><div class="card-body markdown">{!! $lesson->text_content !!}</div></div>
    @else
        <div class="alert alert-info">Nyaraka za somo hili zinapatikana kwa wanafunzi waliojiunga na Mafunzo.</div>
    @endif

    <div class="card"><div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <div class="fw-bold">Umependa? Endelea na Mafunzo Yote.</div>
            <div class="text-secondary small">{{ $course->priceLabel() }}</div>
        </div>
        <a href="{{ route('courses.show', $course) }}" class="btn btn-primary">Tazama Mafunzo</a>
    </div></div>
</div>
@endsection