@extends('layouts.auth')
@section('content')
<div class="card card-md"><div class="card-body text-center">
    <h2>Karibu, {{ auth()->user()->name }}</h2>
    <p class="text-secondary">Paneli ya {{ $title }} (itajengwa hatua ya 3).</p>
    <a href="{{ route('security') }}" class="btn btn-outline-primary mb-2 w-100">Usalama (2FA)</a>
    <form method="POST" action="{{ route('logout') }}">@csrf
        <button class="btn btn-link text-secondary">Toka</button>
    </form>
</div></div>
@endsection