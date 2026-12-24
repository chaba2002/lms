@extends('layouts.public')
@section('title', $category->name)
@section('meta_description', $category->description ?: 'Mafunzo ya ' . $category->name)

@section('content')
<div class="container-xl py-4">
    <nav class="small mb-2"><a href="{{ route('courses.index') }}">Mafunzo</a> / {{ $category->name }}</nav>
    <h1 class="mb-1">{{ $category->name }}</h1>
    @if($category->description)<p class="text-secondary">{{ $category->description }}</p>@endif
    <p class="text-secondary mb-4">{{ $courses->total() }} Mafunzo</p>

    @include('frontend.courses._filters', ['action' => route('categories.show', $category), 'categories' => null, 'sorts' => $sorts])
    @include('frontend.courses._grid')
</div>
@endsection