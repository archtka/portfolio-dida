<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('portfolio.name'))</title>
    <meta name="description" content="{{ config('portfolio.meta_description') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Geist+Mono:wght@400;500;700&family=Geist:wght@300;400;500;600&family=Instrument+Serif:ital@0;1&family=Inter:wght@400;500;600&family=League+Gothic&family=Raleway:wght@800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}?v={{ filemtime(public_path('css/portfolio.css')) }}">
</head>
<body class="portfolio-body">
    {{-- Single Unified Fixed Atmospheric Backdrop Shared Seamlessly Across Every Section & Page --}}
    <div
        class="site-atmosphere"
        style="background-image: url('{{ asset('images/bg-atmosphere.webp') }}');"
        aria-hidden="true"
    ></div>

    {{-- Minimal Fixed Top-Right MENU Pill (Lanyard Style) --}}
    <button
        type="button"
        id="menuToggleBtn"
        class="lanyard-menu-pill"
        aria-haspopup="dialog"
        aria-expanded="false"
        aria-controls="violetNavDrawer"
    >
        MENU
    </button>

    {{-- Minimal Vivid Violet Slide-Out Drawer --}}
    <div id="drawerBackdrop" class="drawer-backdrop" hidden></div>
    <aside
        id="violetNavDrawer"
        class="violet-drawer"
        role="dialog"
        aria-modal="true"
        aria-label="Navigation"
        aria-hidden="true"
    >
        <div class="drawer-header">
            <span class="drawer-brand">{{ strtoupper(config('portfolio.name')) }}</span>
            <button type="button" id="menuCloseBtn" class="drawer-close-pill" aria-label="Close menu">
                CLOSE &times;
            </button>
        </div>

        <nav class="drawer-nav" aria-label="Pages">
            <a href="{{ route('home') }}" class="drawer-link" data-drawer-close>
                <span class="drawer-link-num">01</span>
                <span class="drawer-link-label">HOME</span>
            </a>
            <a href="{{ route('about') }}" class="drawer-link" data-drawer-close>
                <span class="drawer-link-num">02</span>
                <span class="drawer-link-label">ABOUT</span>
            </a>
            <a href="{{ route('projects.index') }}" class="drawer-link" data-drawer-close>
                <span class="drawer-link-num">03</span>
                <span class="drawer-link-label">PROJECTS</span>
            </a>
            <a href="{{ route('experience') }}" class="drawer-link" data-drawer-close>
                <span class="drawer-link-num">04</span>
                <span class="drawer-link-label">EXPERIENCE</span>
            </a>
            <a href="{{ route('contact.show') }}" class="drawer-link" data-drawer-close>
                <span class="drawer-link-num">05</span>
                <span class="drawer-link-label">CONTACT</span>
            </a>
        </nav>

        <div class="drawer-footer">
            <a href="mailto:{{ config('portfolio.email') }}" class="drawer-email">{{ config('portfolio.email') }}</a>
            <div class="drawer-socials">
                <a href="{{ config('portfolio.socials.github') }}" target="_blank" rel="noopener noreferrer">GitHub</a>
                <a href="{{ config('portfolio.socials.linkedin') }}" target="_blank" rel="noopener noreferrer">LinkedIn</a>
                <a href="{{ config('portfolio.socials.instagram') }}" target="_blank" rel="noopener noreferrer">Instagram</a>
            </div>
        </div>
    </aside>

    @yield('content')

    {{-- Icon-Only Horizontal Floating Glass Bottom Dock (Displayed on Sub-Pages) --}}
    @hasSection('show_page_dock')
        @include('partials.page-dock')
    @endif

    <script src="{{ asset('js/portfolio.js') }}?v={{ filemtime(public_path('js/portfolio.js')) }}" defer></script>
</body>
</html>
