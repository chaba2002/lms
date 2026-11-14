@extends('layouts.panel')
@section('title', 'Kundi jipya')

@section('content')
<div class="card" style="max-width: 40rem">
    <form method="POST" action="{{ route('admin.categories.store') }}" novalidate>
        @csrf
        <div class="card-body">@include('admin.categories._form')</div>
        <div class="card-footer text-end">
            <a href="{{ route('admin.categories.index') }}" class="btn">Ghairi</a>
            <button class="btn btn-primary">Hifadhi</button>
        </div>
    </form>
</div>
@endsection