@extends('layouts.panel')
@section('title', 'Wasifu wangu')

@section('content')
<div class="row g-3">
    <div class="col-lg-6">
        <form method="POST" action="{{ route('student.profile.update') }}" class="card" novalidate>
            @csrf
            @method('PUT')
            <div class="card-header"><h3 class="card-title">Taarifa binafsi</h3></div>
            <div class="card-body">
                <x-form-input name="name" label="Jina kamili" :required="true" :value="$user->name" />
                <x-form-input name="phone" type="tel" label="Namba ya simu" :required="true"
                    :value="'0' . substr($user->phone, 3)"
                    hint="Ukibadilisha namba, utahitaji kuithibitisha tena kwa SMS." />
                <x-form-input name="email" type="email" label="Barua pepe (hiari)" :value="$user->email" />
            </div>
            <div class="card-footer text-end"><button class="btn btn-primary">Hifadhi</button></div>
        </form>
    </div>

    <div class="col-lg-6">
        <form method="POST" action="{{ route('student.profile.password') }}" class="card" novalidate>
            @csrf
            @method('PUT')
            <div class="card-header"><h3 class="card-title">Badilisha nenosiri</h3></div>
            <div class="card-body">
                <x-form-input name="current_password" type="password" label="Nenosiri la sasa" :required="true" />
                <x-form-input name="password" type="password" label="Nenosiri jipya" :required="true" />
                <x-form-input name="password_confirmation" type="password" label="Rudia nenosiri jipya" :required="true" />
            </div>
            <div class="card-footer text-end"><button class="btn btn-primary">Badilisha nenosiri</button></div>
        </form>
    </div>
</div>
@endsection