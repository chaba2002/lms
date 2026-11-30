@php($menu = \App\Support\PanelMenu::for(auth()->user()))

<aside class="navbar navbar-vertical navbar-expand-lg" data-bs-theme="dark">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#sidebar-menu" aria-controls="sidebar-menu"
                aria-expanded="false" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <h1 class="navbar-brand navbar-brand-autodark">
            <a href="{{ url('/dashboard') }}" class="text-decoration-none">{{ config('app.name') }}</a>
        </h1>

        <div class="collapse navbar-collapse" id="sidebar-menu">
            <ul class="navbar-nav pt-lg-3">
                @foreach($menu as $item)
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs($item['active']) ? 'active' : '' }}"
                           href="{{ route($item['route']) }}">
                            <span class="nav-link-icon d-md-none d-lg-inline-block">
                                <i class="ti ti-{{ $item['icon'] }}"></i>
                            </span>
                            <span class="nav-link-title">{{ $item['label'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>

            <hr class="my-3 w-100">

            <ul class="navbar-nav">
                <li class="nav-item">
                    <span class="nav-link disabled">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-user"></i></span>
                        <span class="nav-link-title">{{ auth()->user()->name }}</span>
                    </span>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-world"></i></span>
                        <span class="nav-link-title">Tazama tovuti</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('account.*') ? 'active' : '' }}" href="{{ route('account.edit') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-user-circle"></i></span>
                        <span class="nav-link-title">Akaunti yangu</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('security') ? 'active' : '' }}" href="{{ route('security') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-shield-lock"></i></span>
                        <span class="nav-link-title">Usalama (2FA)</span>
                    </a>
                </li>
                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="nav-link w-100 border-0 bg-transparent text-start">
                            <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-logout"></i></span>
                            <span class="nav-link-title">Toka</span>
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</aside>