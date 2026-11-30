@extends('layouts.panel')
@section('title', $question->exists ? 'Hariri swali' : 'Swali jipya')

@section('actions')
    <a href="{{ route($prefix . '.courses.quizzes.edit', [$course, $quiz]) }}" class="btn"><i class="ti ti-arrow-left me-1"></i> Rudi</a>
@endsection

@section('content')
@php($rows = old('options', $options))
<form method="POST" novalidate class="card" style="max-width: 48rem"
      action="{{ $question->exists
        ? route($prefix . '.courses.quizzes.questions.update', [$course, $quiz, $question])
        : route($prefix . '.courses.quizzes.questions.store', [$course, $quiz]) }}">
    @csrf
    @if($question->exists) @method('PUT') @endif

    <div class="card-body">
        <x-form-textarea name="text" label="Swali" rows="2" :required="true" :value="$question->text" />

        <div class="row">
            <div class="col-md-8">
                <x-form-select name="type" label="Aina ya swali"
                    :options="['single' => 'Chaguo moja (jibu moja sahihi)', 'multiple' => 'Chaguo nyingi (majibu kadhaa sahihi)']"
                    :selected="$question->type" />
            </div>
            <div class="col-md-4"><x-form-input name="points" type="number" min="1" max="10" label="Alama" :value="$question->points ?? 1" /></div>
        </div>

        <label class="form-label required">Chaguo (weka tiki kwenye jibu sahihi)</label>
        @error('options')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
        <div id="options">
            @foreach($rows as $i => $row)
                <div class="input-group mb-2 option-row">
                    <span class="input-group-text">
                        <input type="checkbox" class="form-check-input mt-0" name="options[{{ $i }}][correct]" value="1" @checked(! empty($row['correct']))>
                    </span>
                    <input type="text" class="form-control" name="options[{{ $i }}][text]" value="{{ $row['text'] ?? '' }}" placeholder="Chaguo {{ $i + 1 }}" maxlength="500">
                </div>
            @endforeach
        </div>
        <button type="button" id="add-option" class="btn btn-sm btn-outline-secondary mb-3"><i class="ti ti-plus me-1"></i> Ongeza chaguo</button>

        <x-form-textarea name="explanation" label="Maelezo ya jibu (hiari, yanaonyeshwa baada ya mtihani)" rows="2" :value="$question->explanation" />
    </div>

    <div class="card-footer text-end">
        <button class="btn btn-primary">Hifadhi swali</button>
    </div>
</form>

@push('scripts')
<script>
    document.getElementById('add-option').addEventListener('click', () => {
        const box = document.getElementById('options');
        const i = box.querySelectorAll('.option-row').length;
        if (i >= 8) return;
        box.insertAdjacentHTML('beforeend',
            `<div class="input-group mb-2 option-row">
                <span class="input-group-text"><input type="checkbox" class="form-check-input mt-0" name="options[${i}][correct]" value="1"></span>
                <input type="text" class="form-control" name="options[${i}][text]" placeholder="Chaguo ${i + 1}" maxlength="500">
            </div>`);
    });
</script>
@endpush
@endsection