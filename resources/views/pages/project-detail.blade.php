@extends('master')

@section('title', $project->title . ' — Nabila Tajdida')
@section('show_page_dock', '1')

@section('content')
    <main class="selv-subpage">
        <div class="selv-column">
            <div class="subpage-top">
                <a href="{{ route('projects.index') }}" class="subpage-back">&larr; Projects</a>
            </div>

            <article class="selv-glass sub-card">
                <div class="detail-meta">
                    <span>{{ $project->category }}</span>
                    @if ($project->period)
                        <span>{{ $project->period }}</span>
                    @endif
                </div>

                <h1 class="sub-h1">{{ $project->title }}</h1>
                <p class="sub-role">{{ $project->role }}</p>
                <p class="sub-body" style="margin-top: 1.15rem;">{{ $project->description }}</p>

                @if (!empty($project->highlights))
                    <div class="detail-block">
                        <h2 class="sub-h2">Highlights</h2>
                        <ul class="sub-bullets">
                            @foreach ($project->highlights as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="detail-block">
                    <h2 class="sub-h2">Stack</h2>
                    <div class="sub-tags">
                        @foreach ($project->tech_stack ?? [] as $tech)
                            <span class="sub-tag">{{ $tech }}</span>
                        @endforeach
                    </div>
                </div>

                <div class="detail-actions">
                    @if ($project->demo_url)
                        <a href="{{ $project->demo_url }}" target="_blank" rel="noopener noreferrer" class="selv-btn-accent">
                            {{ $project->app_url ? 'Landing Page' : 'Live Demo' }} &nearr;
                        </a>
                    @endif
                    @if ($project->app_url)
                        <a href="{{ $project->app_url }}" target="_blank" rel="noopener noreferrer" class="selv-btn-glass">
                            Google Play App &nearr;
                        </a>
                    @endif
                    @if ($project->github_url)
                        <a href="{{ $project->github_url }}" target="_blank" rel="noopener noreferrer" class="{{ $project->demo_url ? 'selv-btn-glass' : 'selv-btn-accent' }}">
                            GitHub &nearr;
                        </a>
                    @endif
                </div>
            </article>

            @if ($relatedProjects->isNotEmpty())
                <section class="selv-glass sub-card">
                    <h2 class="sub-h2">More Projects</h2>
                    <div class="sub-project-list">
                        @foreach ($relatedProjects as $item)
                            <a href="{{ route('projects.show', $item->slug) }}" class="sub-project-row">
                                <div class="sub-project-main">
                                    <h3>{{ $item->title }}</h3>
                                    <p class="sub-muted">{{ $item->category }}</p>
                                </div>
                                <span class="sub-row-arrow" aria-hidden="true">&rarr;</span>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </main>
@endsection
