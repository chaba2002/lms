@extends('layouts.panel')
@section('title', 'Mipangilio ya tovuti')

@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}" novalidate style="max-width: 50rem">
    @csrf @method('PUT')

    @foreach($groups as $groupKey => $groupLabel)
        <div class="card mb-3">
            <div class="card-header"><h3 class="card-title">{{ $groupLabel }}</h3></div>
            <div class="card-body">
                @foreach($fields[$groupKey] ?? [] as $f)
                    <div class="mb-3">
                        <label class="form-label" for="f-{{ $f['key'] }}">{{ $f['label'] }}</label>

                        @if($f['type'] === 'textarea')
                            <textarea id="f-{{ $f['key'] }}" name="{{ $f['key'] }}" rows="3"
                                      class="form-control @error($f['key']) is-invalid @enderror">{{ old($f['key'], $f['value']) }}</textarea>
                        @elseif($f['type'] === 'color')
                            <input type="color" id="f-{{ $f['key'] }}" name="{{ $f['key'] }}" data-color-input
                                   class="form-control form-control-color @error($f['key']) is-invalid @enderror"
                                   value="{{ old($f['key'], $f['value']) }}">
                        @else
                            <input type="{{ $f['type'] === 'email' ? 'email' : 'text' }}" id="f-{{ $f['key'] }}" name="{{ $f['key'] }}"
                                   class="form-control @error($f['key']) is-invalid @enderror"
                                   value="{{ old($f['key'], $f['value']) }}">
                        @endif

                        @error($f['key'])<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                @endforeach

                @if($groupKey === 'colors')
                    <div class="mb-3">
                        <div class="form-label">Mitindo tayari (bonyeza kujaza rangi zote)</div>
                        <div class="btn-list">
                            @foreach([
                                'Bluu' => ['primary_color' => '#206bc4', 'sidebar_color' => '#212121', 'header_color' => '#ffffff', 'hero_color' => '#e7f0fa', 'hero_color_2' => '#cfe2f7', 'footer_color' => '#1d273b'],
                                'Kijani' => ['primary_color' => '#2fb344', 'sidebar_color' => '#12261a', 'header_color' => '#ffffff', 'hero_color' => '#e6f6e9', 'hero_color_2' => '#c8ecd0', 'footer_color' => '#14341c'],
                                'Chungwa' => ['primary_color' => '#f76707', 'sidebar_color' => '#2a1708', 'header_color' => '#ffffff', 'hero_color' => '#fff0e5', 'hero_color_2' => '#ffd9bd', 'footer_color' => '#3b1d07'],
                                'Zambarau' => ['primary_color' => '#7048e8', 'sidebar_color' => '#1b1436', 'header_color' => '#ffffff', 'hero_color' => '#efe9fd', 'hero_color_2' => '#d9cdfa', 'footer_color' => '#1f1642'],
                                'Giza' => ['primary_color' => '#4299e1', 'sidebar_color' => '#0f1522', 'header_color' => '#1a2234', 'hero_color' => '#1a2234', 'hero_color_2' => '#2d3a5a', 'footer_color' => '#0f1522'],
                            ] as $name => $preset)
                                <button type="button" class="btn btn-sm" data-preset='@json($preset)'>{{ $name }}</button>
                            @endforeach
                        </div>
                    </div>

                    <div class="border rounded p-3" id="theme-preview">
                        <div class="text-secondary small mb-2">Mfano wa rangi kuu</div>
                        <button type="button" class="btn btn-primary me-2">Kitufe</button>
                        <span class="badge bg-primary-lt me-2">Lebo</span>
                        <a href="#" onclick="return false">Kiungo</a>
                    </div>
                @endif
            </div>
        </div>
    @endforeach

    <div class="d-flex justify-content-between">
        <button type="submit" form="reset-form" class="btn btn-outline-danger"
                onclick="return confirm('Kurudisha mipangilio yote kuwa ya awali?')">Rudisha ya awali</button>
        <button class="btn btn-primary">Hifadhi mipangilio</button>
    </div>
</form>

<form id="reset-form" method="POST" action="{{ route('admin.settings.reset') }}">@csrf</form>

@push('scripts')
<script>
    const setField = (key, value) => {
        const input = document.getElementById('f-' + key);
        if (input) { input.value = value; input.dispatchEvent(new Event('input')); }
    };

    document.querySelectorAll('[data-preset]').forEach((btn) => {
        btn.addEventListener('click', () => {
            Object.entries(JSON.parse(btn.dataset.preset)).forEach(([k, v]) => setField(k, v));
        });
    });

    const primary = document.getElementById('f-primary_color');
    const preview = document.getElementById('theme-preview');
    if (primary && preview) {
        primary.addEventListener('input', () => preview.style.setProperty('--tblr-primary', primary.value));
    }
</script>
@endpush
@endsection