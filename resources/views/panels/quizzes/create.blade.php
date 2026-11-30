@extends('layouts.panel')
@section('title', 'Mtihani mpya')

@section('content')
<div class="card" style="max-width: 44rem">
    <form method="POST" action="{{ route($prefix . '.courses.quizzes.store', $course) }}" novalidate>
        @csrf
        <div class="card-body">@include('panels.quizzes._form')</div>
        <div class="card-footer text-end">
            <a href="{{ route($prefix . '.courses.quizzes.index', $course) }}" class="btn">Ghairi</a>
            <button class="btn btn-primary">Tengeneza</button>
        </div>
    </form>
</div>
@endsection