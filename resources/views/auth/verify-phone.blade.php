@extends('layouts.auth')
@section('title', 'Thibitisha namba')
@section('content')
<div class="card card-md">
    <div class="card-body">
        <h2 class="h2 text-center mb-2">Thibitisha namba ya simu</h2>
        <p class="text-center text-secondary">
            @if($smsError)
                Hatukuweza kutuma namba ya uthibitisho kwenda <strong>+{{ auth()->user()->phone }}</strong>.
            @else
                Tumetuma namba ya tarakimu 6 kwenda <strong>+{{ auth()->user()->phone }}</strong>.
            @endif
        </p>

        @if($smsError)
            <div class="alert alert-danger">{{ $smsError }} Tumia kitufe cha kutuma namba upya baada ya muda mfupi.</div>
        @endif
        @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif

        <form method="POST" action="{{ route('phone.verify.submit') }}" novalidate>
            @csrf
            <x-form-input name="code" label="Namba ya uthibitisho" inputmode="numeric"
                maxlength="6" autocomplete="one-time-code" autofocus />
            <button class="btn btn-primary w-100">Thibitisha</button>
        </form>

        <form method="POST" action="{{ route('phone.resend') }}" class="mt-3 text-center">
            @csrf
            <button class="btn btn-link">Tuma namba upya</button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="text-center">
            @csrf
            <button class="btn btn-link text-secondary">Toka</button>
        </form>
    </div>
</div>
@endsection