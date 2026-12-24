@extends('layouts.panel')
@section('title', 'Mtaala: ' . $course->title)

@section('actions')
    <a href="{{ route($prefix . '.courses.edit', $course) }}" class="btn">
        <i class="ti ti-arrow-left me-1"></i> Rudi kwenye mafunzo
    </a>
    <a href="{{ route($prefix . '.courses.quizzes.index', $course) }}" class="btn">
    <i class="ti ti-clipboard-check me-1"></i> Mitihani
    </a>
@endsection

@section('content')
    <livewire:course-builder :course="$course" :prefix="$prefix" />
@endsection