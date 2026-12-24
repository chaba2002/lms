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

            @if($lessonQuiz)
                <div class="card mb-3"><div class="card-body d-flex flex-wrap gap-2 justify-content-between align-items-center">
                    <div>
                        <div class="fw-bold">{{ $lessonQuiz->title }}</div>
                        <div class="text-secondary">Faulu kwa angalau {{ $lessonQuiz->pass_mark }}% ili uendelee na somo linalofuata.</div>
                    </div>
                    @if($passedQuizIds->contains($lessonQuiz->id))
                        <span class="badge bg-green-lt">Umefaulu</span>
                    @elseif($current?->is_completed)
                        <a href="{{ route('student.quizzes.show', $lessonQuiz) }}" class="btn btn-primary">Fanya mtihani</a>
                    @else
                        <span class="text-secondary small">Kamilisha somo kwanza ili ufungue mtihani.</span>
                    @endif
                </div></div>
            @endif

            @php($mayContinue = (bool) $current?->is_completed && (! $lessonQuiz || $passedQuizIds->contains($lessonQuiz->id)))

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
                    @if($mayContinue)
                        <a href="{{ route('student.lessons.show', [$course, $next]) }}" class="btn btn-primary">
                            Linalofuata <i class="ti ti-chevron-right ms-1"></i>
                        </a>
                    @else
                        <button type="button" class="btn btn-primary" disabled>Linalofuata <i class="ti ti-lock ms-1"></i></button>
                    @endif
                @elseif($mayContinue)
                    <a href="{{ route('student.courses.index') }}" class="btn btn-primary">Maliza <i class="ti ti-flag ms-1"></i></a>
                @else
                    <button type="button" class="btn btn-primary" disabled>Maliza <i class="ti ti-lock ms-1"></i></button>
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
                        @if(! in_array($item->id, $openIds, true))
                            <div class="list-group-item d-flex align-items-center gap-2 text-secondary"
                                 title="Maliza somo la awali na ufaulu mtihani wake">
                                <i class="ti ti-lock"></i>
                                <span class="flex-fill">{{ $item->title }}</span>
                            </div>
                        @else
                            <a href="{{ route('student.lessons.show', [$course, $item]) }}"
                               data-lesson-item="{{ $item->id }}"
                               class="list-group-item list-group-item-action d-flex align-items-center gap-2 {{ $item->id === $lesson->id ? 'bg-primary-lt' : '' }}">
                                <i data-lesson-icon data-default-icon="ti ti-{{ $item->content_type->icon() }} text-secondary"
                                   class="ti ti-{{ $done ? 'circle-check text-success' : $item->content_type->icon() . ' text-secondary' }}"></i>
                                <span class="flex-fill">{{ $item->title }}</span>
                                @if($item->durationLabel())<span class="small text-secondary">{{ $item->durationLabel() }}</span>@endif
                            </a>
                        @endif
                    @endforeach
                @endforeach
            </div>
        </div>

        @if($finalQuizzes->isNotEmpty())
            <div class="card mt-3">
                <div class="card-header"><h3 class="card-title">Mitihani ya mwisho</h3></div>
                <div class="list-group list-group-flush">
                    @foreach($finalQuizzes as $quiz)
                        <a href="{{ route('student.quizzes.show', $quiz) }}" class="list-group-item list-group-item-action d-flex align-items-center gap-2">
                            <i class="ti ti-{{ $passedQuizIds->contains($quiz->id) ? 'circle-check text-success' : ($summary['percent'] === 100 ? 'clipboard-check text-secondary' : 'lock text-secondary') }}"></i>
                            <span class="flex-fill">{{ $quiz->title }}</span>
                            @if($quiz->is_required)<span class="badge bg-orange-lt">Lazima</span>@endif
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        @if($certificate)
            <div class="card mt-3 border-success">
                <div class="card-body text-center">
                    <i class="ti ti-certificate text-success" style="font-size: 2.5rem"></i>
                    <div class="fw-bold mb-2">Hongera! Umepata cheti.</div>
                    <a href="{{ route('student.certificates.download', $certificate) }}" class="btn btn-success w-100">Pakua cheti</a>
                </div>
            </div>
        @elseif($eligibility)
            <div class="card mt-3">
                <div class="card-header"><h3 class="card-title">Cheti</h3></div>
                <ul class="list-group list-group-flush">
                    @foreach($eligibility['checks'] as $label => $ok)
                        <li class="list-group-item d-flex gap-2 align-items-center">
                            <i class="ti ti-{{ $ok ? 'circle-check text-success' : 'circle-dashed text-secondary' }}"></i>{{ $label }}
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if($canReview)
            <div class="card mt-3">
                <div class="card-header"><h3 class="card-title">{{ $review ? 'Maoni yako' : 'Toa maoni kuhusu Mafunzo' }}</h3></div>
                <form method="POST" action="{{ route('student.reviews.store', $course) }}" class="card-body">
                    @csrf
                    @method('PUT')
                    <select name="rating" class="form-select mb-2">
                        <option value="">Chagua nyota</option>
                        @foreach([5 => '★★★★★ Bora sana', 4 => '★★★★ Nzuri', 3 => '★★★ Wastani', 2 => '★★ Hafifu', 1 => '★ Mbaya'] as $value => $label)
                            <option value="{{ $value }}" @selected((int) old('rating', $review?->rating) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <textarea name="comment" rows="3" class="form-control mb-2" maxlength="1000" placeholder="Maoni yako (hiari)">{{ old('comment', $review?->comment) }}</textarea>
                    <button class="btn btn-primary w-100">{{ $review ? 'Hifadhi mabadiliko' : 'Tuma maoni' }}</button>
                </form>
                @if($review)
                    <form method="POST" action="{{ route('student.reviews.destroy', $course) }}" class="card-footer text-center"
                          onsubmit="return confirm('Futa maoni yako?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-link text-danger p-0">Futa maoni yangu</button>
                    </form>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
    {{-- Player.js ya Bunny (kufuatilia nafasi ya video). Angalia URL ya hivi karibuni kwenye nyaraka za Bunny. --}}
    <script src="https://assets.mediadelivery.net/playerjs/player-0.1.0.min.js"></script>
    @vite('resources/js/learn.js')
@endpush