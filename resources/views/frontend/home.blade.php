@extends('layouts.public')

@section('content')
<section class="py-5 site-hero">
    <div class="container-xl py-3">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <h1 class="fw-bold mb-3 text-lg-nowrap" style="font-size: clamp(1.75rem, 3.2vw, 2.75rem); line-height: 1.2;">
                    {{ config('lms.site.tagline') }}
                </h1>
                <p class="lead text-secondary mb-4">{{ \App\Support\Site::get('hero_subtitle') }}</p>

                <form action="{{ route('courses.index') }}" method="GET" class="input-group input-group-lg mb-3" style="max-width: 32rem">
                    <input type="search" name="q" class="form-control" placeholder="Unataka kujifunza nini?">
                    <button class="btn btn-primary">Tafuta</button>
                </form>
                <a href="{{ route('courses.index') }}" class="btn btn-outline-primary">Tazama Mafunzo yote</a>
            </div>
            <div class="col-lg-5 d-none d-lg-block text-center">
                <i class="ti ti-school text-primary" style="font-size: 9rem"></i>
            </div>
        </div>
    </div>
</section>

@if($categories->isNotEmpty())
    <section class="py-5">
        <div class="container-xl">
            <h2 class="mb-4">Makundi ya Mafunzo</h2>
            <div class="row g-3">
                @foreach($categories as $category)
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="{{ route('categories.show', $category) }}" class="card card-link card-link-pop h-100 text-decoration-none">
                            <div class="card-body">
                                <div class="fw-bold">{{ $category->name }}</div>
                                <div class="text-secondary small">{{ $category->published_courses_count }} mafunzo</div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

@if($featured->isNotEmpty())
    <section class="py-4">
        <div class="container-xl">
            <h2 class="mb-4">Mafunzo yaliyochaguliwa</h2>
            <div class="row g-3">
                @foreach($featured as $course)
                    <div class="col-sm-6 col-lg-4"><x-course-card :course="$course" /></div>
                @endforeach
            </div>
        </div>
    </section>
@endif

<section class="py-4">
    <div class="container-xl">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">Mafunzo mapya</h2>
            <a href="{{ route('courses.index') }}">Zote <i class="ti ti-arrow-right"></i></a>
        </div>
        @if($latest->isEmpty() && $featured->isEmpty())
            <div class="card"><div class="card-body text-center text-secondary py-5">Mafunzo yanakuja hivi karibuni. Tembelea tena!</div></div>
        @else
            <div class="row g-3">
                @foreach($latest as $course)
                    <div class="col-sm-6 col-lg-4"><x-course-card :course="$course" /></div>
                @endforeach
            </div>
        @endif
    </div>
</section>

<section class="py-5">
    <div class="container-xl">
        <h2 class="text-center mb-4">Inafanyaje kazi?</h2>
        <div class="row g-4 text-center">
            @foreach([
                ['user-plus', '1. Jisajili', 'Fungua akaunti kwa namba yako ya simu, ni bure.', route('register')],
                ['search', '2. Chagua Mafunzo', 'Tafuta mafunzo yanayokufaa na uone mtaala wake kabla ya kujiunga.', route('courses.index')],
                ['player-play', '3. Jifunze', 'Tazama masomo wakati wowote, na uendelee pale ulipoishia.', auth()->check() ? route('courses.index') : route('login')],
            ] as [$icon, $title, $text, $url])
                <div class="col-md-4">
                    <a href="{{ $url }}" class="card card-link card-link-pop h-100 text-decoration-none">
                        <div class="card-body py-4">
                            <span class="avatar avatar-xl bg-primary-lt text-primary mb-3"><i class="ti ti-{{ $icon }} fs-1"></i></span>
                            <h3 class="text-body">{{ $title }}</h3>
                            <p class="text-secondary mb-0">{{ $text }}</p>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection