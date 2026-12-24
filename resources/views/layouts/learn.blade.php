<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('layouts.partials.theme')
</head>
<body>
<div class="page">
    <header class="navbar navbar-expand-md d-print-none border-bottom">
        <div class="container-fluid">
            <a href="{{ route('student.courses.index') }}" class="btn btn-sm">
                <i class="ti ti-arrow-left me-1"></i> Mafunzo Yangu
            </a>
            <div class="navbar-brand mx-3 text-truncate">@yield('course_title')</div>
            <div class="ms-auto d-flex align-items-center gap-2" style="min-width: 12rem">
                <div class="progress progress-sm flex-fill">
                    <div id="course-progress-bar" class="progress-bar bg-green" style="width: {{ $summary['percent'] }}%"></div>
                </div>
                <span id="course-progress-label" class="small">{{ $summary['percent'] }}%</span>
            </div>
        </div>
    </header>

    <div class="page-wrapper">
        <div class="page-body">
            <div class="container-fluid">
                @include('layouts.partials.alerts')
                @yield('content')
            </div>
        </div>
    </div>
</div>
@stack('scripts')
</body>
</html>