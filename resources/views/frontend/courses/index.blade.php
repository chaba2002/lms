@extends('layouts.public')
@section('title', 'Kozi zote')
@section('meta_description', 'Tazama kozi zote za mtandaoni zinazopatikana.')

@section('content')
<div class="container-xl py-4">
    <h1 class="mb-1">Kozi zote</h1>
    <p class="text-secondary mb-4">{{ $courses->total() }} kozi zimepatikana</p>

    @include('frontend.courses._filters', ['action' => route('courses.index'), 'categories' => $categories, 'sorts' => $sorts])
    @include('frontend.courses._grid')
</div>
@endsection