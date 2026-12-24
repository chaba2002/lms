@extends('layouts.panel')
@section('title', 'Mafunzo mapya')

@section('actions')
    <a href="{{ route($prefix . '.courses.index') }}" class="btn"><i class="ti ti-arrow-left me-1"></i> Rudi</a>
@endsection

@section('content')
<form method="POST" action="{{ route($prefix . '.courses.store') }}" enctype="multipart/form-data" novalidate>
    @csrf
    @include('panels.courses._form')
    <div class="mt-3 text-end">
        <button class="btn btn-primary">Tengeneza Mafunzo</button>
    </div>
</form>
@endsection