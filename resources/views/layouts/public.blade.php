<!doctype html>
<html lang="sw">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@hasSection('title')@yield('title') | @endif{{ config('app.name') }}</title>
    <meta name="description" content="@yield('meta_description', config('lms.site.tagline'))">
    <meta property="og:site_name" content="{{ config('app.name') }}">
    <meta property="og:title" content="@yield('title', config('app.name'))">
    <meta property="og:description" content="@yield('meta_description', config('lms.site.tagline'))">
    <meta property="og:url" content="{{ url()->current() }}">
    @stack('meta')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('layouts.partials.theme')
</head>
<body class="d-flex flex-column min-vh-100">

<header class="navbar navbar-expand-md site-header border-bottom d-print-none">
    <div class="container-xl">
        <a href="{{ route('home') }}" class="navbar-brand fw-bold">{{ config('app.name') }}</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#public-menu" aria-controls="public-menu"
                aria-expanded="false" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="public-menu">
            <ul class="navbar-nav me-auto py-2 py-md-0">
                @foreach([
                    ['home', 'Nyumbani', 'home'],
                    ['courses.index', 'Mafunzo', 'courses.*'],
                    ['pages.about', 'Kuhusu sisi', 'pages.about'],
                    ['contact.show', 'Wasiliana', 'contact.*'],
                ] as [$route, $label, $match])
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs($match) ? 'active' : '' }}"
                           href="{{ route($route) }}">{{ $label }}</a>
                    </li>
                @endforeach
            </ul>

            <div class="d-flex flex-row flex-wrap gap-2 align-items-center justify-content-start pb-3 pb-md-0">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm py-1 px-3 w-auto">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}" class="w-auto m-0">
                        @csrf
                        <button class="btn btn-sm py-1 px-3 w-auto">Toka</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm py-1 px-3 w-auto">Ingia</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm py-1 px-3 w-auto">Jisajili</a>
                @endauth
            </div>
        </div>
    </div>
</header>


<main class="flex-fill">
    @if(session()->hasAny(['status', 'warning', 'error']))
        <div class="container-xl pt-3">@include('layouts.partials.alerts')</div>
    @endif

    @yield('content')
</main>

<footer class="footer site-footer border-top py-4 mt-5 d-print-none">
    <div class="container-xl">
        <div class="row g-4">
            <div class="col-12 col-md-5">
                <div class="fw-bold fs-3 mb-2">{{ config('app.name') }}</div>
                <p class="text-secondary mb-0">{{ config('lms.site.tagline') }}</p>
            </div>
            <div class="col-12 col-md-3">
                <div class="fw-medium mb-2">Viungo</div>
                <ul class="list-unstyled mb-0">
                    <li><a href="{{ route('courses.index') }}" class="text-secondary">Mafunzo yote</a></li>
                    <li><a href="{{ route('pages.about') }}" class="text-secondary">Kuhusu sisi</a></li>
                    <li><a href="{{ route('certificates.verify') }}" class="text-secondary">Hakiki cheti</a></li>
                    <li><a href="{{ route('pages.terms') }}" class="text-secondary">Masharti ya matumizi</a></li>
                    <li><a href="{{ route('pages.privacy') }}" class="text-secondary">Sera ya faragha</a></li>
                </ul>
            </div>
            <div class="col-12 col-md-4">
                <div class="fw-medium mb-2">Wasiliana nasi</div>
                <ul class="list-unstyled mb-0 text-secondary">
                    @if(config('lms.site.contact_phone'))
                        <li><i class="ti ti-phone me-1"></i>{{ config('lms.site.contact_phone') }}</li>
                    @endif
                    @if(config('lms.site.contact_email'))
                        <li><i class="ti ti-mail me-1"></i>{{ config('lms.site.contact_email') }}</li>
                    @endif
                    @if(config('lms.site.address'))
                        <li><i class="ti ti-map-pin me-1"></i>{{ config('lms.site.address') }}</li>
                    @endif
                    <li>
                        <a href="{{ route('contact.show') }}" class="d-inline-flex align-items-center">
                            <i class="ti ti-brand-telegram me-1"></i>Tuandikie ujumbe
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="text-secondary small mt-4 border-top pt-3 text-center">
            &copy; {{ date('Y') }} {{ config('app.name') }}. Haki zote zimehifadhiwa.
        </div>
    </div>
</footer>

@stack('scripts')
</body>
</html>
