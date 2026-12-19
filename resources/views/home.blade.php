@extends('master')

@section('title', 'Nabila Tajdida — Portfolio')

@section('content')
    {{-- =====================================================================
         SECTION 1: LANYARD PORTFOLIO HERO (Ultra-Minimal)
         ===================================================================== --}}
    <header id="hero" class="lanyard-hero">
        {{-- Subtle Backlit Portrait Blending Seamlessly into Shared Atmosphere --}}
        <div class="lanyard-portrait-veil" aria-hidden="true">
            <img src="{{ asset('images/avatar-formal.jpg') }}" alt="" class="lanyard-hero-portrait">
        </div>

        {{-- Interactive 3D Physics Hanging Lanyard Canvas --}}
        <canvas
            id="lanyardCanvas"
            class="lanyard-canvas"
            data-avatar="{{ asset('images/avatar-lanyard.jpg') }}"
            role="img"
            aria-label="Interactive 3D lanyard badge for Nabila Tajdida"
        ></canvas>

        <div class="lanyard-hero-inner">
            {{-- Top-Left: Clean Avatar Only --}}
            <div class="lanyard-top-bar">
                <a href="{{ route('home') }}" class="lanyard-avatar-only" aria-label="Home">
                    <img src="{{ asset('images/avatar-lanyard.jpg') }}" alt="Nabila Tajdida">
                </a>
            </div>

            {{-- Middle Split: Left Location Only / Center Clear for Lanyard / Right Minimal Bio Only --}}
            <div class="lanyard-mid-row">
                <div class="lanyard-location-badge">
                    <span class="location-globe-box" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" width="18" height="18">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M3 12h18M12 3c2.6 2.6 4 5.7 4 9s-1.4 6.4-4 9c-2.6-2.6-4-5.7-4-9s1.4-6.4 4-9Z"/>
                        </svg>
                    </span>
                    <div class="location-text-box">
                        <span>BASED IN SURABAYA,</span>
                        <span class="location-sub">WORKING GLOBALLY</span>
                    </div>
                </div>

                <p class="lanyard-bio-copy">
                    {{ config('portfolio.bio_short') }}
                </p>
            </div>
        </div>

        {{-- Full-Bleed Edge-to-Edge League Gothic Wordmark --}}
        <h1 class="lanyard-wordmark" aria-label="Nabila Tajdida">
            <span class="wordmark-white">NABILA</span>
            <span class="wordmark-violet">TAJDIDA</span>
        </h1>
    </header>

    {{-- =====================================================================
         SECTION 2: SELV HOME STRIP (Full-Bleed Horizontal Equal-Height Glass Cards)
         ===================================================================== --}}
    <section id="selv-home" class="selv-home-section" aria-label="Portfolio overview">
        <div class="selv-horizontal-strip" id="selvStrip">

            {{-- CARD 0: PROFILE -> Opens /about --}}
            <article class="selv-glass selv-home-card card-profile" data-card-index="0">
                <span class="selv-card-role">{{ config('portfolio.role') }}</span>
                <div class="selv-avatar-box">
                    <img src="{{ asset('images/avatar-formal.jpg') }}" alt="{{ config('portfolio.name') }}">
                </div>
                <h2 class="selv-home-name">{{ config('portfolio.name') }}</h2>
                <p class="selv-home-sub">{{ config('portfolio.location') }}</p>
                <a href="{{ route('about') }}" class="selv-btn-glass">About Me</a>
            </article>

            {{-- CARD 1: PROJECTS (Minimal Editorial 3-Card Fanned Deck) -> Opens /projects --}}
            <article class="selv-glass selv-home-card card-projects" data-card-index="1">
                <h2 class="selv-card-heading">Projects</h2>

                <div class="fanned-deck-stage" id="fannedDeck" role="region" aria-label="Featured projects deck">
                    @foreach ($featuredProjects as $idx => $featured)
                        @php
                            $posClass = $idx === 0 ? 'is-center' : ($idx === 1 ? 'is-right' : 'is-left');
                        @endphp
                        <div
                            class="fanned-card {{ $posClass }} tone-{{ $idx }}"
                            data-deck-index="{{ $idx }}"
                            data-detail-url="{{ route('projects.show', $featured->slug) }}"
                            role="button"
                            tabindex="0"
                            aria-label="{{ $featured->title }}"
                        >
                            <div class="fanned-card-top">
                                <span class="fanned-cat">{{ $featured->category }}</span>
                                <span class="fanned-year">{{ $featured->period }}</span>
                            </div>
                            <div class="fanned-card-bottom">
                                <h3>{{ $featured->title }}</h3>
                                <span class="fanned-role">{{ $featured->role }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>

                <a href="{{ route('projects.index') }}" class="selv-btn-glass">View Portfolio</a>
            </article>

            {{-- CARD 2: EXPERIENCE (Minimal Selv Pill Accordions) -> Opens /experience --}}
            <article class="selv-glass selv-home-card card-experience" data-card-index="2">
                <h2 class="selv-card-heading">Experience</h2>

                <div class="selv-mini-accordions">
                    @foreach ($previewExperiences as $idx => $exp)
                        <div class="selv-pill-accordion {{ $idx === 0 ? 'is-open' : '' }}">
                            <button
                                type="button"
                                class="selv-accordion-trigger"
                                aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}"
                            >
                                <span class="acc-title">{{ $exp->organization }}</span>
                                <span class="acc-plus" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M12 5v14M5 12h14"/>
                                    </svg>
                                </span>
                            </button>
                            <div class="selv-accordion-panel">
                                <div class="selv-accordion-inner">
                                    <p class="acc-meta">{{ $exp->title }} &middot; {{ $exp->period }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <a href="{{ route('experience') }}" class="selv-btn-glass">View Experience</a>
            </article>

            {{-- CARD 3: CONTACT & SKILLS -> Opens /contact --}}
            <article class="selv-glass selv-home-card card-contact" data-card-index="3">
                <h2 class="selv-card-heading">Contact</h2>

                <p class="selv-connect-copy">
                    Have a question, internship role, or idea? Let’s connect.
                </p>

                <div class="selv-icon-row">
                    <a href="mailto:{{ config('portfolio.email') }}" class="selv-circle-icon" aria-label="Email">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7">
                            <rect x="3" y="5" width="18" height="14" rx="2.5"/>
                            <path d="M3 7.5 12 13l9-5.5"/>
                        </svg>
                    </a>
                    <a href="{{ config('portfolio.socials.github') }}" target="_blank" rel="noopener noreferrer" class="selv-circle-icon" aria-label="GitHub">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path d="M9 19c-4.5 1.4-4.5-2.3-6-2.8m12 5.3v-3.5a3 3 0 0 0-.9-2.3c3-.3 6.2-1.5 6.2-6.6a5.1 5.1 0 0 0-1.4-3.6 4.8 4.8 0 0 0-.1-3.5s-1.1-.4-3.7 1.4a12.8 12.8 0 0 0-6.8 0C5.7 1.6 4.6 2 4.6 2a4.8 4.8 0 0 0-.1 3.5 5.1 5.1 0 0 0-1.4 3.6c0 5.1 3.2 6.3 6.2 6.6a3 3 0 0 0-.9 2.3v3.5"/>
                        </svg>
                    </a>
                    <a href="{{ config('portfolio.socials.linkedin') }}" target="_blank" rel="noopener noreferrer" class="selv-circle-icon" aria-label="LinkedIn">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7">
                            <rect x="3" y="3" width="18" height="18" rx="4"/>
                            <path d="M8 11v5M8 8v.01M12 16v-5m0 2c0-1.5 1-2.2 2.2-2.2S16 11.5 16 13v3"/>
                        </svg>
                    </a>
                    <a href="{{ config('portfolio.socials.instagram') }}" target="_blank" rel="noopener noreferrer" class="selv-circle-icon" aria-label="Instagram">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7">
                            <rect x="3" y="3" width="18" height="18" rx="5"/>
                            <circle cx="12" cy="12" r="4"/>
                            <circle cx="17.5" cy="6.5" r=".7" fill="currentColor"/>
                        </svg>
                    </a>
                </div>

                <a href="{{ route('contact.show') }}" class="selv-btn-glass">Send Message</a>
            </article>

        </div>

        {{-- Icon-Only Horizontal Floating Glass Bottom Dock (Exact Selv Style, Horizontal) --}}
        <nav class="selv-icon-dock" aria-label="Navigate cards">
            <button type="button" class="icon-dock-btn active" data-card-target="0" aria-label="About">
                <svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.75">
                    <circle cx="12" cy="8" r="3.8"/>
                    <path d="M4.5 19.5c0-3.6 3.4-6 7.5-6s7.5 2.4 7.5 6"/>
                </svg>
            </button>
            <button type="button" class="icon-dock-btn" data-card-target="1" aria-label="Projects">
                <svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.75">
                    <rect x="3.5" y="3.5" width="7" height="7" rx="1.8"/>
                    <rect x="13.5" y="3.5" width="7" height="7" rx="1.8"/>
                    <rect x="3.5" y="13.5" width="7" height="7" rx="1.8"/>
                    <rect x="13.5" y="13.5" width="7" height="7" rx="1.8"/>
                </svg>
            </button>
            <button type="button" class="icon-dock-btn" data-card-target="2" aria-label="Experience">
                <svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.75">
                    <path d="M12 3.5 20 8l-8 4.5L4 8l8-4.5Z"/>
                    <path d="m4 12.5 8 4.5 8-4.5M4 16.5 12 21l8-4.5"/>
                </svg>
            </button>
            <button type="button" class="icon-dock-btn" data-card-target="3" aria-label="Contact">
                <svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.75">
                    <rect x="3" y="5" width="18" height="14" rx="2.5"/>
                    <path d="m3.5 7.5 8.5 5.5 8.5-5.5"/>
                </svg>
            </button>
        </nav>
    </section>

    {{-- =====================================================================
         SECTION 3: NURIA HERO-STYLE CLOSING (Ultra-Minimal + Captionless Floating Logos)
         ===================================================================== --}}
    <footer id="nuria-closing" class="nuria-closing">
        <div class="nuria-stage">
            {{-- 6 Clean Captionless Floating SVG Tech Stickers (Nuria HoverBump Physics) --}}
            <div class="nuria-stickers-field" aria-hidden="true">
                <button type="button" class="nuria-sticker st-1" data-bump-phase="0.2" data-bump-rot="-8" tabindex="-1" title="Laravel">
                    <svg viewBox="0 0 48 48" width="32" height="32" fill="none">
                        <path d="M8 15.5 16.5 11l8.5 4.5v10l8.5 4.5 6.5-3.5v8.5l-15 8-17-9.2V15.5Z" stroke="#ff5e57" stroke-width="2.4" stroke-linejoin="round"/>
                        <path d="M8 15.5 16.5 20l8.5-4.5M16.5 20v14.8M25 25.5l-8.5 4.5M33.5 30v8.5M25 25.5 33.5 21l6.5 3.5-6.5 3.5" stroke="#ff5e57" stroke-width="2.2" stroke-linejoin="round"/>
                    </svg>
                </button>

                <button type="button" class="nuria-sticker st-2" data-bump-phase="1.4" data-bump-rot="7" tabindex="-1" title="React">
                    <svg viewBox="0 0 48 48" width="32" height="32" fill="none">
                        <circle cx="24" cy="24" r="3.2" fill="#61dafb"/>
                        <ellipse cx="24" cy="24" rx="15.5" ry="6" stroke="#61dafb" stroke-width="2"/>
                        <ellipse cx="24" cy="24" rx="15.5" ry="6" stroke="#61dafb" stroke-width="2" transform="rotate(60 24 24)"/>
                        <ellipse cx="24" cy="24" rx="15.5" ry="6" stroke="#61dafb" stroke-width="2" transform="rotate(120 24 24)"/>
                    </svg>
                </button>

                <button type="button" class="nuria-sticker st-3" data-bump-phase="2.4" data-bump-rot="9" tabindex="-1" title="Figma">
                    <svg viewBox="0 0 48 48" width="30" height="30" fill="none">
                        <path d="M18 10h6v9h-6a4.5 4.5 0 1 1 0-9Z" fill="#f24e1e"/>
                        <path d="M24 10h6a4.5 4.5 0 1 1 0 9h-6v-9Z" fill="#ff7262"/>
                        <path d="M18 19h6v9h-6a4.5 4.5 0 1 1 0-9Z" fill="#a259ff"/>
                        <circle cx="28.5" cy="23.5" r="4.5" fill="#1abcfe"/>
                        <path d="M18 28h6v4.5a4.5 4.5 0 1 1-4.5-4.5H18Z" fill="#0acf83"/>
                    </svg>
                </button>

                <button type="button" class="nuria-sticker st-4" data-bump-phase="3.5" data-bump-rot="-9" tabindex="-1" title="Next.js">
                    <svg viewBox="0 0 48 48" width="32" height="32" fill="none">
                        <circle cx="24" cy="24" r="15.5" stroke="#f5f3ff" stroke-width="2.1"/>
                        <path d="M17.5 31V17l15.5 18.5" stroke="#ffffff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M30.5 17v9.5" stroke="#c084fc" stroke-width="2.4" stroke-linecap="round"/>
                    </svg>
                </button>

                <button type="button" class="nuria-sticker st-5" data-bump-phase="4.2" data-bump-rot="-6" tabindex="-1" title="TypeScript">
                    <svg viewBox="0 0 48 48" width="30" height="30" fill="none">
                        <rect x="8" y="8" width="32" height="32" rx="7" fill="#3178c6"/>
                        <path d="M14 22h11M19.5 22v12" stroke="#ffffff" stroke-width="2.8" stroke-linecap="round"/>
                        <path d="M33.5 24.5c-.7-1.6-2.1-2.3-3.7-2.3-2 0-3.3 1-3.3 2.5 0 1.6 1.2 2.2 3.3 2.7 2.4.6 4.1 1.4 4.1 3.5 0 2.1-1.7 3.4-4.3 3.4-2.1 0-3.8-.9-4.5-2.5" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round"/>
                    </svg>
                </button>

                <button type="button" class="nuria-sticker st-6" data-bump-phase="5.1" data-bump-rot="8" tabindex="-1" title="Flutter">
                    <svg viewBox="0 0 48 48" width="30" height="30" fill="none">
                        <path d="M26 8 11 23l4.8 4.8L35.6 8H26Z" fill="#54c5f8"/>
                        <path d="M26 22.5 18.2 30.3 23 35.1 35.6 22.5H26Z" fill="#54c5f8"/>
                        <path d="M23 35.1 26 38h9.6l-7.8-7.7L23 35.1Z" fill="#01579b"/>
                    </svg>
                </button>
            </div>

            {{-- Centered Minimal Nuria Typography --}}
            <div class="nuria-center-copy">
                <h2 class="nuria-display-heading reveal-blur">
                    <span class="nuria-raleway">LET'S WORK</span>
                    <span class="nuria-serif">together</span>
                </h2>

                <div class="nuria-minimal-links reveal-blur">
                    <a href="{{ config('portfolio.socials.github') }}" target="_blank" rel="noopener noreferrer">GitHub</a>
                    <span aria-hidden="true">/</span>
                    <a href="{{ config('portfolio.socials.linkedin') }}" target="_blank" rel="noopener noreferrer">LinkedIn</a>
                    <span aria-hidden="true">/</span>
                    <a href="{{ config('portfolio.socials.instagram') }}" target="_blank" rel="noopener noreferrer">Instagram</a>
                    <span aria-hidden="true">/</span>
                    <a href="{{ route('contact.show') }}">Contact</a>
                </div>
            </div>

            <div class="nuria-bottom-bar">
                <span>&copy; {{ date('Y') }} {{ config('portfolio.name') }}</span>
                <a href="#hero" class="nuria-back-top">Top &uarr;</a>
            </div>
        </div>
    </footer>
@endsection
