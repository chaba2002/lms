@extends('layouts.panel')
@section('title', 'Hariri kundi')

@section('content')
<div class="card" style="max-width: 40rem">
    <form method="POST" action="{{ route('admin.categories.update', $category) }}" novalidate>
        @csrf
        @method('PUT')
        <div class="card-body">@include('admin.categories._form')</div>
        <div class="card-footer text-end">
            <a href="{{ route('admin.categories.index') }}" class="btn">Ghairi</a>
            <button class="btn btn-primary">Hifadhi mabadiliko</button>
        </div>
    </form>
</div>
@endsection