@extends('layouts.panel')
@section('title', 'Hariri Mafunzo')

@section('actions')
    <a href="{{ route($prefix . '.courses.builder', $course) }}" class="btn btn-primary">
        <i class="ti ti-list-details me-1"></i> Mtaala (moduli na masomo)
    </a>
    <a href="{{ route($prefix . '.courses.quizzes.index', $course) }}" class="btn">
        <i class="ti ti-clipboard-check me-1"></i> Mitihani
    </a>
    <a href="{{ route($prefix . '.courses.index') }}" class="btn">
        <i class="ti ti-arrow-left me-1"></i> Rudi
    </a>
@endsection

@section('content')
    @include('panels.courses._workflow')

    <form method="POST" action="{{ route($prefix . '.courses.update', $course) }}"
          enctype="multipart/form-data" novalidate>
        @csrf
        @method('PUT')
        @include('panels.courses._form')
        <div class="mt-3 text-end">
            <button class="btn btn-primary">Hifadhi mabadiliko</button>
        </div>
    </form>
@endsection