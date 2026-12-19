<nav class="selv-icon-dock page-fixed-dock" aria-label="Site navigation">
    <a href="{{ route('home') }}" class="icon-dock-btn {{ request()->routeIs('home') ? 'active' : '' }}" aria-label="Home">
        <svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.75">
            <path d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5.5v-6.5h-5V21H4a1 1 0 0 1-1-1v-9.5Z"/>
        </svg>
    </a>
    <a href="{{ route('about') }}" class="icon-dock-btn {{ request()->routeIs('about') ? 'active' : '' }}" aria-label="About">
        <svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.75">
            <circle cx="12" cy="8" r="3.8"/>
            <path d="M4.5 19.5c0-3.6 3.4-6 7.5-6s7.5 2.4 7.5 6"/>
        </svg>
    </a>
    <a href="{{ route('projects.index') }}" class="icon-dock-btn {{ request()->routeIs('projects.*') ? 'active' : '' }}" aria-label="Projects">
        <svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.75">
            <rect x="3.5" y="3.5" width="7" height="7" rx="1.8"/>
            <rect x="13.5" y="3.5" width="7" height="7" rx="1.8"/>
            <rect x="3.5" y="13.5" width="7" height="7" rx="1.8"/>
            <rect x="13.5" y="13.5" width="7" height="7" rx="1.8"/>
        </svg>
    </a>
    <a href="{{ route('experience') }}" class="icon-dock-btn {{ request()->routeIs('experience') ? 'active' : '' }}" aria-label="Experience">
        <svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.75">
            <path d="M12 3.5 20 8l-8 4.5L4 8l8-4.5Z"/>
            <path d="m4 12.5 8 4.5 8-4.5M4 16.5 12 21l8-4.5"/>
        </svg>
    </a>
    <a href="{{ route('contact.show') }}" class="icon-dock-btn {{ request()->routeIs('contact.*') ? 'active' : '' }}" aria-label="Contact">
        <svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.75">
            <rect x="3" y="5" width="18" height="14" rx="2.5"/>
            <path d="m3.5 7.5 8.5 5.5 8.5-5.5"/>
        </svg>
    </a>
</nav>
