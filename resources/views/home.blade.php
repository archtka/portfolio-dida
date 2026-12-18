@extends('master')

@section('title', 'Nabila Tajdida — Portfolio (Laravel, Next.js, UI/UX)')

@section('content')
    {{-- ============================================================
         BAGIAN 1: HERO LANYARD (Vertikal, tidak ikut geser kanan-kiri)
         ============================================================ --}}
    <section id="hero" class="hero-lanyard-section">
        <div class="hero-grid">
            <div class="hero-intro">
                <div class="status-bubble">
                    <span class="pulse-dot"></span>
                    <span>Terbuka untuk Magang Web &amp; UI/UX</span>
                </div>

                <h1 class="hero-title">
                    Halo, saya <span class="purple-gradient-text">Nabila Tajdida</span>
                </h1>

                <p class="hero-subtitle">
                    Mahasiswa Sarjana Terapan (D4) Teknik Informatika <strong>PENS</strong> dengan minat pada
                    <strong>Fullstack Web Development</strong> (PHP/Laravel, React, Next.js, MySQL) dan
                    <strong>UI/UX Design</strong>. Mengubah ide kompleks menjadi produk digital yang rapi,
                    responsif, dan siap produksi.
                </p>

                <div class="hero-actions">
                    <a href="#selv-deck" class="btn-purple-primary" data-jump-slide="1">
                        Lihat 9 Proyek &rarr;
                    </a>
                    <a href="#selv-deck" class="btn-glass" data-jump-slide="0">
                        Tentang &amp; Organisasi
                    </a>
                </div>

                <div class="hero-quick-stats">
                    <div class="stat-bubble">
                        <strong>9</strong>
                        <span>Proyek Nyata</span>
                    </div>
                    <div class="stat-bubble">
                        <strong>3.64</strong>
                        <span>IPK (PENS)</span>
                    </div>
                    <div class="stat-bubble">
                        <strong>5+</strong>
                        <span>Organisasi &amp; Panitia</span>
                    </div>
                </div>
            </div>

            {{-- Kartu ID Lanyard Interaktif --}}
            <div class="lanyard-stage" aria-label="Kartu ID Lanyard Interaktif">
                <div class="lanyard-anchor">
                    <div class="lanyard-strap">
                        <span>PENS &middot; INFORMATICS</span>
                    </div>
                    <div class="lanyard-clip"></div>

                    <div class="lanyard-card" id="lanyardCard" tabindex="0">
                        <div class="lanyard-card-glow"></div>
                        <div class="lanyard-slot"></div>

                        <div class="lanyard-card-header">
                            <span class="lanyard-badge">ID-2026</span>
                            <span class="lanyard-role-tag">DEV &amp; UI/UX</span>
                        </div>

                        <div class="lanyard-photo-wrap">
                            <img src="{{ asset('images/avatar-lanyard.jpg') }}" alt="Foto Nabila Tajdida" class="lanyard-photo">
                        </div>

                        <div class="lanyard-identity">
                            <h2>NABILA TAJDIDA</h2>
                            <p>Fullstack Web &amp; UI/UX Designer</p>
                        </div>

                        <div class="lanyard-meta">
                            <span>Surabaya, ID</span>
                            <span>@archtka</span>
                        </div>

                        <p class="lanyard-hint">Geser / tarik kartu &bull; Interactive Badge</p>
                    </div>
                </div>
            </div>
        </div>

        <a href="#selv-deck" class="scroll-cue" aria-label="Gulir ke bagian konten utama">
            <span>Geser ke konten</span>
            <span class="scroll-arrow">&darr;</span>
        </a>
    </section>

    {{-- ============================================================
         BAGIAN 2: AREA TENGAH GAYA SELV (Geser Kiri-Kanan + Tombol Bawah)
         ============================================================ --}}
    <section id="selv-deck" class="selv-section">
        <div class="selv-shell">
            <div class="selv-top-bar">
                <div class="selv-indicator-text">
                    <span class="selv-step-pill" id="activeSlideLabel">01 / Tentang &amp; Pendidikan</span>
                </div>
                <div class="selv-swipe-hint">
                    <span>Geser kanan–kiri atau klik tombol di bawah</span>
                </div>
            </div>

            {{-- Notifikasi Form Kontak jika baru dikirim --}}
            @if (session('contact_success'))
                <div class="toast-banner toast-success" role="status">
                    <span>{{ session('contact_success') }}</span>
                </div>
            @endif
            @if ($errors->any())
                <div class="toast-banner toast-error" role="alert">
                    <span>Mohon periksa kembali isian formulir kontak Anda.</span>
                </div>
            @endif

            {{-- Track Horizontal (Kiri-Kanan) --}}
            <div class="selv-track" id="selvTrack">
                {{-- SLIDE 1: TENTANG & PENDIDIKAN --}}
                <div class="selv-slide" data-slide-index="0" data-slide-name="01 / Tentang & Pendidikan">
                    <div class="about-grid">
                        <div class="selv-bubble about-photo-card">
                            <img src="{{ asset('images/avatar-formal.jpg') }}" alt="Foto Formal Nabila Tajdida" class="about-formal-photo">
                            <div class="about-contact-chips">
                                <a href="mailto:nblatajdida@gmail.com" class="chip-link">nblatajdida@gmail.com</a>
                                <span class="chip-link">0812-9095-4715</span>
                                <span class="chip-link">Rungkut, Surabaya</span>
                            </div>
                        </div>

                        <div class="about-content-col">
                            <div class="selv-bubble">
                                <span class="bubble-eyebrow">Tentang Saya</span>
                                <h2 class="bubble-heading">Membangun Web Modern &amp; Pengalaman Pengguna yang Terstruktur</h2>
                                <p class="bubble-text">
                                    Saya Nabila Tajdida, mahasiswa D4 Teknik Informatika Politeknik Elektronika Negeri Surabaya (PENS)
                                    dengan minat pada Web Engineering, Artificial Intelligence (AI), dan UI/UX Design.
                                    Terbiasa merancang wireframe, prototype interaktif, dan user flow di Figma lalu
                                    mengimplementasikannya menjadi produk digital nyata (Laravel, React, Next.js, Flutter)
                                    dalam tim berbasis Agile.
                                </p>
                            </div>

                            <div class="edu-grid">
                                <div class="selv-bubble">
                                    <span class="bubble-eyebrow">Pendidikan Tinggi</span>
                                    <h3 class="bubble-subheading">Politeknik Elektronika Negeri Surabaya (PENS)</h3>
                                    <p class="bubble-muted">Diploma IV (D4) Teknik Informatika &middot; Agu 2024 – Sekarang</p>
                                    <span class="purple-pill">IPK: 3.64 / 4.00</span>
                                </div>

                                <div class="selv-bubble">
                                    <span class="bubble-eyebrow">Pendidikan Menengah</span>
                                    <h3 class="bubble-subheading">SMAIT Al-Uswah Surabaya</h3>
                                    <p class="bubble-muted">Jurusan IPA (MIPA) &middot; 2021 – 2023</p>
                                    <span class="purple-pill">Matematika &amp; IPA</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SLIDE 2: PROYEK --}}
                <div class="selv-slide" data-slide-index="1" data-slide-name="02 / Proyek ({{ $projects->count() }})">
                    <div class="projects-header">
                        <div>
                            <span class="bubble-eyebrow">Karya Pilihan</span>
                            <h2 class="bubble-heading">Semua Proyek Saya</h2>
                        </div>

                        <div class="project-filters" role="tablist" aria-label="Filter kategori proyek">
                            <button type="button" class="filter-pill active" data-filter="ALL">Semua ({{ $projects->count() }})</button>
                            @foreach ($categories as $category)
                                <button type="button" class="filter-pill" data-filter="{{ $category }}">{{ $category }}</button>
                            @endforeach
                        </div>
                    </div>

                    <div class="projects-grid">
                        @foreach ($projects as $project)
                            <article class="selv-bubble project-card" data-category="{{ $project->category }}">
                                <div class="project-card-top">
                                    <span class="purple-pill">{{ $project->category }}</span>
                                    @if ($project->period)
                                        <span class="project-period">{{ $project->period }}</span>
                                    @endif
                                </div>

                                <h3 class="project-title">{{ $project->title }}</h3>
                                <p class="project-role">{{ $project->role }}</p>
                                <p class="project-summary">{{ $project->summary }}</p>

                                <div class="tech-tags">
                                    @foreach (array_slice($project->tech_stack ?? [], 0, 4) as $tech)
                                        <span class="tech-tag">{{ $tech }}</span>
                                    @endforeach
                                </div>

                                <div class="project-card-actions">
                                    <a href="{{ route('projects.show', $project->slug) }}" class="btn-card-detail">
                                        Lihat Detail &rarr;
                                    </a>
                                    @if ($project->github_url)
                                        <a href="{{ $project->github_url }}" target="_blank" rel="noopener noreferrer" class="btn-card-github">
                                            GitHub &nearr;
                                        </a>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>

                {{-- SLIDE 3: PENGALAMAN ORGANISASI & KEPANITIAAN --}}
                <div class="selv-slide" data-slide-index="2" data-slide-name="03 / Organisasi & Kepanitiaan">
                    <div class="exp-header">
                        <span class="bubble-eyebrow">Kepemimpinan &amp; Kolaborasi</span>
                        <h2 class="bubble-heading">Pengalaman Organisasi &amp; Kepanitiaan</h2>
                    </div>

                    <div class="exp-grid">
                        @foreach ($experiences as $exp)
                            <article class="selv-bubble exp-card">
                                <div class="exp-card-top">
                                    <span class="purple-pill">
                                        {{ $exp->type === 'organization' ? 'Organisasi' : 'Kepanitiaan' }}
                                    </span>
                                    <span class="project-period">{{ $exp->period }}</span>
                                </div>
                                <h3 class="project-title">{{ $exp->organization }}</h3>
                                <p class="project-role">{{ $exp->title }}</p>
                                <p class="project-summary">{{ $exp->description }}</p>

                                @if (!empty($exp->highlights))
                                    <ul class="exp-list">
                                        @foreach ($exp->highlights as $point)
                                            <li>{{ $point }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                            </article>
                        @endforeach
                    </div>
                </div>

                {{-- SLIDE 4: KEAHLIAN & KONTAK --}}
                <div class="selv-slide" data-slide-index="3" data-slide-name="04 / Keahlian & Kontak">
                    <div class="skills-contact-grid">
                        <div class="selv-bubble">
                            <span class="bubble-eyebrow">Keahlian Teknis</span>
                            <h2 class="bubble-heading">Stack &amp; Tools</h2>

                            <div class="skill-group">
                                <h3>Backend &amp; Database</h3>
                                <div class="tech-tags">
                                    @foreach (['PHP', 'Laravel 11', 'MySQL', 'PostgreSQL', 'RESTful API', 'Laravel Sanctum', 'Prisma ORM', 'ASP.NET Core', 'FastAPI', 'SQLite'] as $skill)
                                        <span class="tech-tag tech-tag-purple">{{ $skill }}</span>
                                    @endforeach
                                </div>
                            </div>

                            <div class="skill-group">
                                <h3>Frontend &amp; Mobile</h3>
                                <div class="tech-tags">
                                    @foreach (['HTML5', 'CSS3', 'Tailwind CSS', 'JavaScript', 'TypeScript', 'React.js', 'Next.js', 'Vite', 'Flutter', 'Dart'] as $skill)
                                        <span class="tech-tag tech-tag-purple">{{ $skill }}</span>
                                    @endforeach
                                </div>
                            </div>

                            <div class="skill-group">
                                <h3>UI/UX, Testing &amp; Workflow</h3>
                                <div class="tech-tags">
                                    @foreach (['Figma', 'Canva', 'CapCut', 'Git & GitHub', 'PHPUnit', 'Playwright E2E', 'GitHub Actions CI', 'Agile Scrum'] as $skill)
                                        <span class="tech-tag tech-tag-purple">{{ $skill }}</span>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="selv-bubble">
                            <span class="bubble-eyebrow">Hubungi Saya</span>
                            <h2 class="bubble-heading">Kirim Pesan Langsung</h2>
                            <p class="bubble-muted" style="margin-bottom: 1rem;">
                                Pesan tersimpan ke database aplikasi ini. Anda juga dapat menghubungi lewat Email atau LinkedIn.
                            </p>

                            <form action="{{ route('contact.store') }}" method="POST" class="contact-form">
                                @csrf
                                <div class="form-row">
                                    <label for="contact-name">Nama</label>
                                    <input id="contact-name" type="text" name="name" value="{{ old('name') }}" placeholder="Nama Anda / Perusahaan" required>
                                    @error('name')<small class="field-err">{{ $message }}</small>@enderror
                                </div>

                                <div class="form-row">
                                    <label for="contact-email">Email</label>
                                    <input id="contact-email" type="email" name="email" value="{{ old('email') }}" placeholder="hrd@perusahaan.com" required>
                                    @error('email')<small class="field-err">{{ $message }}</small>@enderror
                                </div>

                                <div class="form-row">
                                    <label for="contact-subject">Subjek</label>
                                    <input id="contact-subject" type="text" name="subject" value="{{ old('subject') }}" placeholder="Undangan Interview Magang" required>
                                    @error('subject')<small class="field-err">{{ $message }}</small>@enderror
                                </div>

                                <div class="form-row">
                                    <label for="contact-message">Pesan</label>
                                    <textarea id="contact-message" name="message" rows="3" placeholder="Tulis pesan Anda..." required>{{ old('message') }}</textarea>
                                    @error('message')<small class="field-err">{{ $message }}</small>@enderror
                                </div>

                                <button type="submit" class="btn-purple-primary" style="width: 100%;">
                                    Kirim Pesan &rarr;
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TOMBOL NAVIGASI BAWAH (Gaya Selv Dock untuk geser kiri-kanan) --}}
            <div class="selv-bottom-dock" role="navigation" aria-label="Navigasi slide portofolio">
                <button type="button" class="dock-arrow" id="prevSlideBtn" aria-label="Bagian sebelumnya">&larr;</button>

                <div class="dock-tabs">
                    <button type="button" class="dock-tab active" data-slide-target="0">Tentang</button>
                    <button type="button" class="dock-tab" data-slide-target="1">Proyek</button>
                    <button type="button" class="dock-tab" data-slide-target="2">Organisasi</button>
                    <button type="button" class="dock-tab" data-slide-target="3">Keahlian &amp; Kontak</button>
                </div>

                <button type="button" class="dock-arrow" id="nextSlideBtn" aria-label="Bagian berikutnya">&rarr;</button>
            </div>
        </div>
    </section>

    {{-- ============================================================
         BAGIAN 3: FOOTER GAYA NURIA (Logo Terbang + Sosmed, tidak geser)
         ============================================================ --}}
    <footer class="nuria-footer" id="nuriaFooter">
        <div class="nuria-glow" aria-hidden="true"></div>

        {{-- Logo-logo Tech & Sosmed Terbang (Cursor-Reactive Floating Badges) --}}
        <div class="floating-logos-field" aria-hidden="true">
            <span class="floating-badge fb-1" data-depth="18">Laravel</span>
            <span class="floating-badge fb-2" data-depth="-24">PHP 8.3</span>
            <span class="floating-badge fb-3" data-depth="26">React</span>
            <span class="floating-badge fb-4" data-depth="-16">Next.js</span>
            <span class="floating-badge fb-5" data-depth="20">TypeScript</span>
            <span class="floating-badge fb-6" data-depth="-22">MySQL</span>
            <span class="floating-badge fb-7" data-depth="15">Figma</span>
            <span class="floating-badge fb-8" data-depth="-20">Flutter</span>
            <span class="floating-badge fb-9" data-depth="24">Playwright</span>
            <span class="floating-badge fb-10" data-depth="-14">Git</span>
        </div>

        <div class="nuria-content">
            <span class="purple-pill">Mari Berkolaborasi</span>
            <h2 class="nuria-title">Siap Berkontribusi di Tim Engineering &amp; Desain Anda</h2>
            <p class="nuria-sub">
                Terhubung langsung melalui media sosial atau kunjungi repositori GitHub saya.
            </p>

            <div class="social-dock">
                <a href="https://github.com/archtka" target="_blank" rel="noopener noreferrer" class="social-pill">
                    <span>GitHub</span>
                    <small>@archtka</small>
                </a>
                <a href="https://www.linkedin.com/in/nabila-tajdida" target="_blank" rel="noopener noreferrer" class="social-pill">
                    <span>LinkedIn</span>
                    <small>nabila-tajdida</small>
                </a>
                <a href="https://www.instagram.com/nblatjdd" target="_blank" rel="noopener noreferrer" class="social-pill">
                    <span>Instagram</span>
                    <small>@nblatjdd</small>
                </a>
                <a href="mailto:nblatajdida@gmail.com" class="social-pill">
                    <span>Email</span>
                    <small>nblatajdida@gmail.com</small>
                </a>
            </div>

            <p class="footer-copy">
                &copy; {{ date('Y') }} Nabila Tajdida &middot; Dibangun dengan Laravel 13 &amp; MySQL/SQLite.
            </p>
        </div>
    </footer>
@endsection
