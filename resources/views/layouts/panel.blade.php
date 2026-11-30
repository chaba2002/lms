<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('layouts.partials.theme')
    @stack('styles')
</head>
<body>
<div class="page">
    @include('layouts.partials.sidebar')

    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col"><h2 class="page-title">@yield('title')</h2></div>
                    <div class="col-auto ms-auto d-print-none">@yield('actions')</div>
                </div>
            </div>
        </div>

        <div class="page-body">
            <div class="container-xl">
                @include('layouts.partials.alerts')
                @yield('content')
            </div>
        </div>

        <footer class="footer footer-transparent d-print-none">
            <div class="container-xl text-center text-secondary">
                &copy; {{ date('Y') }} {{ config('app.name') }}
            </div>
        </footer>
    </div>
</div>
@include('layouts.partials.delete-modal')
@stack('scripts')
</body>
</html>