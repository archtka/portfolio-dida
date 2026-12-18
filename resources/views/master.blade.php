<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Nabila Tajdida — Web & UI/UX Portfolio')</title>
    <meta name="description" content="Portofolio Nabila Tajdida — Mahasiswa D4 Teknik Informatika PENS, Fullstack Web Developer (Laravel, Next.js, React) & UI/UX Designer.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}">
</head>
<body class="dark-theme">
    <div class="ambient-glow ambient-glow-top" aria-hidden="true"></div>
    <div class="ambient-glow ambient-glow-mid" aria-hidden="true"></div>

    <header class="site-header">
        <div class="header-inner">
            <a href="{{ route('home') }}" class="brand-pill">
                <span class="brand-dot"></span>
                <span>Nabila Tajdida</span>
            </a>

            <nav class="header-links" aria-label="Tautan cepat">
                <a href="{{ route('home') }}#hero">Lanyard</a>
                <a href="{{ route('home') }}#selv-deck" data-jump-slide="1">Proyek</a>
                <a href="{{ route('home') }}#selv-deck" data-jump-slide="3">Kontak</a>
                <a href="https://github.com/archtka" target="_blank" rel="noopener noreferrer" class="header-cta">GitHub &nearr;</a>
            </nav>
        </div>
    </header>

    @yield('content')

    <script src="{{ asset('js/portfolio.js') }}" defer></script>
</body>
</html>
