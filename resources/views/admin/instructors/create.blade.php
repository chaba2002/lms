@extends('layouts.panel')
@section('title', 'Mwalimu mpya')

@section('content')
<div class="card" style="max-width: 40rem">
    <form method="POST" action="{{ route('admin.instructors.store') }}" novalidate>
        @csrf
        <div class="card-body">
            @include('admin.accounts._form')
            <div class="alert alert-info mb-0">
                Nenosiri la muda linatengenezwa kiotomatiki na kuonyeshwa <strong>mara moja</strong> baada ya kuhifadhi.
            </div>
        </div>
        <div class="card-footer text-end">
            <a href="{{ route('admin.instructors.index') }}" class="btn">Ghairi</a>
            <button class="btn btn-primary">Ongeza mwalimu</button>
        </div>
    </form>
</div>
@endsection