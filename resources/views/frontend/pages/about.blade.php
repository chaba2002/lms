@extends('layouts.public')
@section('title', 'Kuhusu sisi')

@section('content')
<div class="container-xl py-4" style="max-width: 52rem">
    <h1 class="mb-3">Kuhusu {{ config('app.name') }}</h1>
    <p class="lead">{{ config('lms.site.tagline') }}</p>

    <h2 class="mt-4">Sisi ni nani?</h2>
    <p>
        {{ config('app.name') }} ni jukwaa la kujifunza mtandaoni linalolenga kutoa maarifa ya vitendo kwa lugha
        rahisi. {{-- BADILISHA: eleza historia ya mmiliki, uzoefu wake na kwa nini alianzisha jukwaa. --}}
    </p>

    <h2 class="mt-4">Tunachotoa</h2>
    <div class="row g-3 mb-4">
        @foreach([
            ['video', 'Masomo ya video', 'Tazama wakati wowote, rudia mara nyingi unavyotaka.'],
            ['device-mobile', 'Yanafaa kwa simu', 'Jifunze popote ulipo, hata kwa simu yako.'],
            ['progress-check', 'Fuatilia maendeleo', 'Endelea pale ulipoishia na uone umefika wapi.'],
        ] as [$icon, $title, $text])
            <div class="col-md-4">
                <div class="card h-100"><div class="card-body">
                    <i class="ti ti-{{ $icon }} fs-1 text-primary mb-2 d-block"></i>
                    <h3 class="card-title">{{ $title }}</h3>
                    <p class="text-secondary mb-0">{{ $text }}</p>
                </div></div>
            </div>
        @endforeach
    </div>

    <a href="{{ route('courses.index') }}" class="btn btn-primary">Tazama Mafunzo</a>
    <a href="{{ route('contact.show') }}" class="btn">Wasiliana nasi</a>
</div>
@endsection