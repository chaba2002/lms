@php($t = \App\Support\Site::theme())
<meta name="theme-color" content="{{ $t['primary'] }}">
<style>
    :root, [data-bs-theme] {
        --tblr-primary: {{ $t['primary'] }};
        --tblr-primary-rgb: {{ $t['primary_rgb'] }};
        --tblr-primary-fg: {{ $t['primary_fg'] }};
        --tblr-primary-darken: {{ $t['primary_darken'] }};
        --tblr-primary-lt: {{ $t['primary_lt'] }};
        --tblr-primary-lt-rgb: {{ $t['primary_lt_rgb'] }};
        --tblr-link-color: {{ $t['primary'] }};
        --tblr-link-color-rgb: {{ $t['primary_rgb'] }};
        --tblr-link-hover-color: {{ $t['primary_darken'] }};
    }

    /* Menyu ya pembeni (dashboard) */
    aside.navbar-vertical { background-color: {{ $t['sidebar'] }} !important; }
    aside.navbar-vertical .nav-link,
    aside.navbar-vertical .navbar-brand a,
    aside.navbar-vertical .navbar-toggler { color: {{ $t['sidebar_fg'] }} !important; }

    /* Tovuti ya umma */
    .site-header {
        background-color: {{ $t['header'] }} !important;
        color: {{ $t['header_fg'] }};
        border-bottom: 1px solid rgba(128, 128, 128, .2);
    }
    .site-header .navbar-brand,
    .site-header .navbar-brand a,
    .site-header .nav-link { color: {{ $t['header_fg'] }} !important; }

    .site-hero {
        background: linear-gradient(135deg, {{ $t['hero'] }}, {{ $t['hero_2'] }}) !important;
        color: {{ $t['hero_fg'] }};
    }
    .site-hero h1,
    .site-hero .lead,
    .site-hero .text-secondary { color: {{ $t['hero_fg'] }} !important; }
    .site-hero .text-secondary,
    .site-hero .lead { opacity: .85; }

    .site-footer {
        background-color: {{ $t['footer'] }} !important;
        color: {{ $t['footer_fg'] }};
    }
    .site-footer h1, .site-footer h2, .site-footer h3, .site-footer h4, .site-footer a,
    .site-footer .text-secondary { color: {{ $t['footer_fg'] }} !important; }
    .site-footer .text-secondary, .site-footer a { opacity: .85; }
</style>