@extends('master')

@section('title', $project->title . ' — Nabila Tajdida')

@section('content')
    <main class="detail-container">
        <a href="{{ route('home') }}#selv-deck" class="btn-glass detail-back" data-jump-slide="1">
            &larr; Kembali ke Daftar Proyek
        </a>

        <article class="selv-bubble detail-card">
            <div class="project-card-top">
                <span class="purple-pill">{{ $project->category }}</span>
                @if ($project->period)
                    <span class="project-period">{{ $project->period }}</span>
                @endif
            </div>

            <h1 class="detail-title">{{ $project->title }}</h1>
            <p class="detail-role">{{ $project->role }}</p>
            <p class="detail-desc">{{ $project->description }}</p>

            @if (!empty($project->highlights))
                <div class="detail-section">
                    <h2>Highlight &amp; Pencapaian Teknis</h2>
                    <ul class="exp-list">
                        @foreach ($project->highlights as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="detail-section">
                <h2>Tech Stack</h2>
                <div class="tech-tags">
                    @foreach ($project->tech_stack ?? [] as $tech)
                        <span class="tech-tag tech-tag-purple">{{ $tech }}</span>
                    @endforeach
                </div>
            </div>

            <div class="detail-actions">
                @if ($project->github_url)
                    <a href="{{ $project->github_url }}" target="_blank" rel="noopener noreferrer" class="btn-purple-primary">
                        Buka Repositori GitHub &nearr;
                    </a>
                @endif
                @if ($project->demo_url)
                    <a href="{{ $project->demo_url }}" target="_blank" rel="noopener noreferrer" class="btn-glass">
                        Live Demo &nearr;
                    </a>
                @endif
            </div>
        </article>

        @if ($relatedProjects->isNotEmpty())
            <section class="related-section">
                <h2 class="bubble-subheading">Proyek Lainnya</h2>
                <div class="projects-grid">
                    @foreach ($relatedProjects as $item)
                        <article class="selv-bubble project-card">
                            <span class="purple-pill">{{ $item->category }}</span>
                            <h3 class="project-title" style="margin-top: 0.75rem;">{{ $item->title }}</h3>
                            <p class="project-summary">{{ $item->summary }}</p>
                            <div class="project-card-actions">
                                <a href="{{ route('projects.show', $item->slug) }}" class="btn-card-detail">
                                    Lihat Detail &rarr;
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </main>
@endsection
