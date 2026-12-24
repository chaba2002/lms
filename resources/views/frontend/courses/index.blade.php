@extends('layouts.public')
@section('title', 'Mafunzo yote')
@section('meta_description', 'Tazama Mafunzo zote ya mtandaoni yanayopatikana.')

@section('content')
<div class="container-xl py-4">
    <h1 class="mb-1">Mafunzo yote</h1>
    <p class="text-secondary mb-4">{{ $courses->total() }} mafunzo yamepatikana</p>

    @include('frontend.courses._filters', ['action' => route('courses.index'), 'categories' => $categories, 'sorts' => $sorts])
    @include('frontend.courses._grid')
</div>
@endsection