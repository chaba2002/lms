@extends('layouts.auth')
@section('title', 'Uthibitishaji wa hatua mbili')
@section('content')
<div class="card card-md">
    <div class="card-body">
        <h2 class="h2 text-center mb-4">Uthibitishaji wa hatua mbili</h2>

        <form method="POST" action="{{ route('two-factor.login') }}" novalidate>
            @csrf
            <x-form-input name="code" label="Namba kutoka kwenye authenticator app"
                inputmode="numeric" autocomplete="one-time-code" autofocus />
            <button class="btn btn-primary w-100">Endelea</button>
        </form>

        <details class="mt-4" @if($errors->has('recovery_code')) open @endif>
            <summary class="text-secondary">Nimepoteza simu yangu</summary>
            <form method="POST" action="{{ route('two-factor.login') }}" class="mt-3" novalidate>
                @csrf
                <x-form-input name="recovery_code" label="Recovery code" autocomplete="off" />
                <button class="btn btn-outline-primary w-100">Tumia recovery code</button>
            </form>
        </details>
    </div>
</div>
@endsection