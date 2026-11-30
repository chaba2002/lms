@extends('layouts.panel')
@section('title', 'Hariri mwanafunzi')

@section('content')
<div class="card" style="max-width: 40rem">
    <form method="POST" action="{{ route('admin.students.update', $account) }}" novalidate>
        @csrf
        @method('PUT')
        <div class="card-body">
            @include('admin.accounts._form')
            <small class="form-hint">Ukibadilisha namba ya simu, mwanafunzi atahitaji kuithibitisha tena kwa SMS.</small>
        </div>
        <div class="card-footer text-end">
            <a href="{{ route('admin.students.show', $account) }}" class="btn">Ghairi</a>
            <button class="btn btn-primary">Hifadhi</button>
        </div>
    </form>
</div>
@endsection