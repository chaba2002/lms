@extends('layouts.auth')
@section('title', 'Ingia')
@section('content')
<div class="card card-md">
    <div class="card-body">
        <h2 class="h2 text-center mb-4">Ingia kwenye akaunti yako</h2>

        @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif

        <form method="POST" action="{{ route('login') }}" novalidate>
            @csrf
            <x-form-input name="login" label="Namba ya simu au barua pepe" :required="true" autofocus />
            <x-form-input name="password" type="password" label="Nenosiri" :required="true" />

            <label class="form-check mb-3">
                <input type="checkbox" name="remember" class="form-check-input">
                <span class="form-check-label">Nikumbuke</span>
            </label>

            <button class="btn btn-primary w-100">Ingia</button>
        </form>
    </div>
</div>
<div class="text-center text-secondary mt-3">
    Huna akaunti? <a href="{{ route('register') }}">Jisajili</a>
</div>
@endsection