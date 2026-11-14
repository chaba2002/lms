@extends('layouts.learn')
@section('title', $lesson->title)
@section('course_title', $course->title)

@section('content')
<div class="row g-3">
    <div class="col-lg-8">
        <div id="lesson-root"
             data-lesson-id="{{ $lesson->id }}"
             data-position-url="{{ route('student.lessons.position', [$course, $lesson]) }}"
             data-complete-url="{{ route('student.lessons.complete', [$course, $lesson]) }}"
             data-start="{{ $current && ! $current->is_completed ? $current->last_position_seconds : 0 }}"
             data-completed="{{ $current?->is_completed ? 1 : 0 }}">

            <h2 class="mb-1">{{ $lesson->title }}</h2>
            @if($lesson->description)<p class="text-secondary">{{ $lesson->description }}</p>@endif

            {{-- Video --}}
            @if($lesson->content_type === \App\Enums\LessonType::Video)
                @if($playback)
                    <div class="ratio ratio-16x9 mb-3 bg-dark rounded">
                        <iframe id="{{ $lesson->video_provider === 'bunny' ? 'bunny-player' : 'yt-player' }}"
                                src="{{ $playback }}" allowfullscreen
                                allow="accelerometer; gyroscope; autoplay; encrypted-media; picture-in-picture"></iframe>
                    </div>
                @else
                    <div class="alert alert-warning">Video haipatikani kwa sasa. Jaribu tena baadaye.</div>
                @endif
            @endif

            {{-- Maandishi (yamesafishwa na Purifier wakati wa kuhifadhi) --}}
            @if($lesson->content_type === \App\Enums\LessonType::Text)
                <div class="card mb-3"><div class="card-body markdown">{!! $lesson->text_content !!}</div></div>
            @endif

            {{-- Mafaili --}}
            @if($lesson->resources->isNotEmpty())
                <div class="card mb-3">
                    <div class="card-header"><h3 class="card-title">
                        {{ $lesson->content_type === \App\Enums\LessonType::Pdf ? 'Nyaraka za somo' : 'Mafaili ya kupakua' }}
                    </h3></div>
                    <div class="list-group list-group-flush">
                        @foreach($lesson->resources as $resource)
                            <a href="{{ route('student.resources.download', $resource) }}"
                               class="list-group-item list-group-item-action d-flex align-items-center gap-2">
                                <i class="ti ti-download text-secondary"></i>
                                <span class="flex-fill">{{ $resource->title }}</span>
                                <span class="small text-secondary">{{ $resource->sizeLabel() }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <div id="lesson-msg" class="text-danger small mb-2"></div>

            <div class="d-flex flex-wrap gap-2 justify-content-between">
                @if($prev)
                    <a href="{{ route('student.lessons.show', [$course, $prev]) }}" class="btn">
                        <i class="ti ti-chevron-left me-1"></i> Lililopita
                    </a>
                @else
                    <span></span>
                @endif

                <button type="button" id="btn-complete" class="btn btn-success"></button>

                @if($next)
                    <a href="{{ route('student.lessons.show', [$course, $next]) }}" class="btn btn-primary">
                        Linalofuata <i class="ti ti-chevron-right ms-1"></i>
                    </a>
                @else
                    <a href="{{ route('student.courses.index') }}" class="btn btn-primary">Maliza <i class="ti ti-flag ms-1"></i></a>
                @endif
            </div>
        </div>
    </div>

    {{-- Mtaala --}}
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Mtaala</h3></div>
            <div class="list-group list-group-flush">
                @foreach($modules as $module)
                    <div class="list-group-item bg-body-tertiary fw-medium">{{ $module->title }}</div>
                    @foreach($module->lessons as $item)
                        @php($done = (bool) $progressRows->get($item->id)?->is_completed)
                        <a href="{{ route('student.lessons.show', [$course, $item]) }}"
                           data-lesson-item="{{ $item->id }}"
                           class="list-group-item list-group-item-action d-flex align-items-center gap-2 {{ $item->id === $lesson->id ? 'bg-primary-lt' : '' }}">
                            <i data-lesson-icon data-default-icon="ti ti-{{ $item->content_type->icon() }} text-secondary"
                               class="ti ti-{{ $done ? 'circle-check text-success' : $item->content_type->icon() . ' text-secondary' }}"></i>
                            <span class="flex-fill">{{ $item->title }}</span>
                            @if($item->durationLabel())<span class="small text-secondary">{{ $item->durationLabel() }}</span>@endif
                        </a>
                    @endforeach
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    {{-- Player.js ya Bunny (kufuatilia nafasi ya video). Angalia URL ya hivi karibuni kwenye nyaraka za Bunny. --}}
    <script src="https://assets.mediadelivery.net/playerjs/player-0.1.0.min.js"></script>
    @vite('resources/js/learn.js')
@endpush