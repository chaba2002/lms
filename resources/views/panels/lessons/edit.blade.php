@extends('layouts.panel')
@section('title', 'Hariri somo')

@section('actions')
    <a href="{{ route($prefix . '.courses.builder', $course) }}" class="btn">
        <i class="ti ti-arrow-left me-1"></i> Rudi kwenye mtaala
    </a>
@endsection

@section('content')
@php
    $statusLabels = ['uploading' => 'Inapakiwa', 'processing' => 'Inachakatwa', 'ready' => 'Tayari', 'failed' => 'Imeshindwa'];
    $isBunny = $lesson->video_provider === 'bunny' && $lesson->video_id;
    $shouldPoll = $isBunny && ! in_array($lesson->video_status, ['ready', 'failed'], true);
@endphp

@if($errors->any())
    <div class="alert alert-danger">Kuna makosa kwenye fomu. Tafadhali yarekebishe.</div>
@endif

{{-- 1. Taarifa za somo --}}
<form method="POST" action="{{ route($prefix . '.courses.lessons.update', [$course, $lesson]) }}" novalidate>
    @csrf
    @method('PUT')

    <div class="card mb-3">
        <div class="card-body">
            <x-form-input name="title" label="Jina la somo" :required="true" :value="$lesson->title" />
            <x-form-textarea name="description" label="Maelezo mafupi" rows="2" :value="$lesson->description" />
            <x-form-select name="content_type" label="Aina ya somo" :options="$types" :selected="$lesson->content_type->value" />

            <div data-type-section="text" class="mb-3">
                <label class="form-label">Maudhui ya somo</label>
                <input id="text_content" type="hidden" name="text_content" value="{{ old('text_content', $lesson->text_content) }}">
                <trix-editor input="text_content" class="form-control" style="min-height: 16rem"></trix-editor>
                @error('text_content')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>

            <input type="hidden" name="is_preview" value="0">
            <label class="form-check form-switch mb-2">
                <input type="checkbox" class="form-check-input" name="is_preview" value="1" @checked(old('is_preview', $lesson->is_preview))>
                <span class="form-check-label">Preview ya bure (inaonekana bila kulipia)</span>
            </label>

            <input type="hidden" name="is_published" value="0">
            <label class="form-check form-switch">
                <input type="checkbox" class="form-check-input" name="is_published" value="1" @checked(old('is_published', $lesson->is_published))>
                <span class="form-check-label">Chapisha somo</span>
            </label>
        </div>
        <div class="card-footer text-end">
            <button class="btn btn-primary">Hifadhi somo</button>
        </div>
    </div>
</form>

{{-- 2. Video --}}
<div class="card mb-3" data-type-section="video">
    <div class="card-header"><h3 class="card-title">Video</h3></div>
    <div class="card-body">
        @if($lesson->video_id)
            <div class="alert alert-info d-flex justify-content-between align-items-center">
                <div>
                    Chanzo: <strong>{{ $isBunny ? 'Imepakiwa (Bunny)' : 'YouTube' }}</strong>
                    &middot; Hali: <strong id="video-status">{{ $statusLabels[$lesson->video_status] ?? '-' }}</strong>
                    @if($lesson->durationLabel()) &middot; Muda: {{ $lesson->durationLabel() }} @endif
                </div>
                <form method="POST" action="{{ route($prefix . '.courses.lessons.video.destroy', [$course, $lesson]) }}"
                      onsubmit="return confirm('Ondoa video hii?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Ondoa video</button>
                </form>
            </div>
        @endif

        @if($playback)
            <div class="ratio ratio-16x9 mb-3 bg-dark rounded">
                <iframe src="{{ $playback }}" allowfullscreen
                        allow="accelerometer; gyroscope; autoplay; encrypted-media; picture-in-picture"></iframe>
            </div>
        @endif

        <div id="video-uploader"
             data-prepare-url="{{ route($prefix . '.courses.lessons.video.prepare', [$course, $lesson]) }}"
             data-status-url="{{ route($prefix . '.courses.lessons.video.status', [$course, $lesson]) }}"
             data-poll="{{ $shouldPoll ? '1' : '0' }}">
            <label class="form-label">Pakia video kutoka kwenye kompyuta au simu yako</label>
            <div class="input-group">
                <input type="file" id="video-file" class="form-control" accept="video/*">
                <button type="button" id="video-start" class="btn btn-primary">Anza kupakia</button>
            </div>
            <div class="progress mt-3 d-none"><div class="progress-bar" style="width: 0%">0%</div></div>
            <div id="video-msg" class="small text-secondary mt-2"></div>
            <small class="form-hint">MP4 inapendekezwa. Usifunge ukurasa hadi upakiaji ukamilike. Video mpya inachukua nafasi ya ya zamani.</small>
        </div>

        <hr>

        <form method="POST" action="{{ route($prefix . '.courses.lessons.video.link', [$course, $lesson]) }}">
            @csrf
            <label class="form-label">Au weka link ya YouTube</label>
            <div class="input-group">
                <input type="url" name="url" class="form-control @error('url') is-invalid @enderror" placeholder="https://youtu.be/...">
                <button class="btn">Weka</button>
                @error('url')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <small class="form-hint">Tahadhari: link ya YouTube haina ulinzi, mwenye link anaweza kuishiriki. Kwa Mafunzo za kulipia, tumia upakiaji.</small>
        </form>
    </div>
</div>

{{-- 3. Mafaili --}}
<div class="card mb-3">
    <div class="card-header"><h3 class="card-title">Mafaili ya somo (PDF na nyaraka)</h3></div>
    <div class="card-body">
        @forelse($lesson->resources as $resource)
            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="ti ti-file text-secondary"></i>
                <div class="flex-fill">
                    <a href="{{ route($prefix . '.courses.lessons.resources.download', [$course, $lesson, $resource]) }}">{{ $resource->title }}</a>
                    <span class="text-secondary small">({{ $resource->sizeLabel() }})</span>
                </div>
                <form method="POST" action="{{ route($prefix . '.courses.lessons.resources.destroy', [$course, $lesson, $resource]) }}"
                      onsubmit="return confirm('Futa faili hili?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Futa</button>
                </form>
            </div>
        @empty
            <div class="text-secondary mb-3">Hakuna mafaili bado.</div>
        @endforelse

        <form method="POST" action="{{ route($prefix . '.courses.lessons.resources.store', [$course, $lesson]) }}"
              enctype="multipart/form-data" class="row g-2 mt-2">
            @csrf
            <div class="col-md-4">
                <input type="text" name="title" class="form-control" placeholder="Jina (hiari)">
            </div>
            <div class="col-md-5">
                <input type="file" name="file" class="form-control @error('file') is-invalid @enderror">
                @error('file')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3"><button class="btn btn-primary w-100">Pakia faili</button></div>
            <small class="form-hint">PDF, Word, PowerPoint, Excel, ZIP au picha. Hadi MB 20.</small>
        </form>
    </div>
</div>
@endsection

@push('scripts')
    @vite('resources/js/lesson-video.js')
    <script>
        const typeSelect = document.getElementById('content_type');
        const toggleSections = () => document.querySelectorAll('[data-type-section]').forEach(
            (el) => el.classList.toggle('d-none', el.dataset.typeSection !== typeSelect.value)
        );
        typeSelect.addEventListener('change', toggleSections);
        toggleSections();
    </script>
@endpush