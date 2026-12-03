@php($t = \App\Support\Site::theme())
<meta name="theme-color" content="{{ $t['header'] }}">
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

    /* Tovuti ya umma: upau wa juu */
    .site-header {
        background-color: {{ $t['header'] }} !important;
        color: {{ $t['header_fg'] }};
        border-bottom: 1px solid rgba(128, 128, 128, .2);
    }
    .site-header .navbar-brand,
    .site-header .navbar-brand a,
    .site-header .nav-link { color: {{ $t['header_fg'] }} !important; }
    .site-header .navbar-toggler { color: {{ $t['header_fg'] }} !important; border-color: transparent; }
    .site-header .nav-link.active { font-weight: 700; }

    /* Hero */
    .site-hero {
        background: linear-gradient(135deg, {{ $t['hero'] }}, {{ $t['hero_2'] }}) !important;
        color: {{ $t['hero_fg'] }};
    }
    .site-hero h1,
    .site-hero .lead,
    .site-hero .text-secondary { color: {{ $t['hero_fg'] }} !important; }
    .site-hero .lead,
    .site-hero .text-secondary { opacity: .85; }
    .site-hero .btn-outline-primary {
        color: {{ $t['hero_fg'] }};
        border-color: {{ $t['hero_fg'] }};
    }
    .site-hero .btn-outline-primary:hover {
        background: {{ $t['hero_fg'] }};
        color: {{ $t['hero'] }};
    }

    /* Footer */
    .site-footer {
        background-color: {{ $t['footer'] }} !important;
        color: {{ $t['footer_fg'] }};
    }
    .site-footer h1, .site-footer h2, .site-footer h3, .site-footer h4, .site-footer a,
    .site-footer .text-secondary { color: {{ $t['footer_fg'] }} !important; }
    .site-footer .text-secondary,
    .site-footer a { opacity: .85; }
    .site-footer .text-secondary a { opacity: 1; }

    /* Simu */
    @media (max-width: 767.98px) {
        .site-header { position: relative; z-index: 1030; }

        .site-header .navbar-collapse {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            max-height: calc(100vh - 4rem);
            overflow-y: auto;
            padding: 1rem 1.25rem 1.25rem;
            background-color: {{ $t['header'] }};
            border-bottom: 1px solid rgba(128, 128, 128, .25);
            box-shadow: 0 .75rem 1.5rem rgba(0, 0, 0, .25);
        }

        .site-header .navbar-nav .nav-link { padding: .65rem 0; font-size: 1.05rem; }

        /* Vitufe vishuke chini ya kila kimoja, vijae upana */
        .site-header .navbar-collapse .d-flex {
            flex-direction: column;
            align-items: stretch !important;
            margin-top: .5rem;
        }
        .site-header .navbar-collapse .btn { width: 100%; padding: .65rem 1rem; }

        .site-hero h1 { font-size: 2rem; line-height: 1.2; }
        .site-hero .lead { font-size: 1rem; }
        .site-hero .btn { width: 100%; }
        .site-hero form.input-group { max-width: 100% !important; }
    }
</style>