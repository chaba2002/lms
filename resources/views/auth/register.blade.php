@extends('layouts.auth')
@section('title', 'Jisajili')
@section('content')
<div class="card card-md">
    <div class="card-body">
        <h2 class="h2 text-center mb-4">Tengeneza akaunti</h2>

        <form method="POST" action="{{ route('register') }}" novalidate>
            @csrf
            <x-form-input name="name" label="Jina kamili" :required="true" autofocus />
            <x-form-input name="phone" type="tel" label="Namba ya simu" :required="true"
                placeholder="0712 345 678" hint="Tutakutumia namba ya uthibitisho kwa SMS." />
            <x-form-input name="email" type="email" label="Barua pepe (hiari)" />
            <x-form-input name="password" type="password" label="Nenosiri" :required="true" />
            <x-form-input name="password_confirmation" type="password" label="Rudia nenosiri" :required="true" />

            <button class="btn btn-primary w-100">Jisajili</button>
        </form>
    </div>
</div>
<div class="text-center text-secondary mt-3">
    Tayari una akaunti? <a href="{{ route('login') }}">Ingia</a>
</div>
@endsection