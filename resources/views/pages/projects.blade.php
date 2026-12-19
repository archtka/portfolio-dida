@extends('master')

@section('title', 'Projects — Nabila Tajdida')
@section('show_page_dock', '1')

@section('content')
    <main class="selv-subpage">
        <div class="selv-column">
            <div class="subpage-top">
                <a href="{{ route('home') }}#selv-home" class="subpage-back">&larr; Home</a>
            </div>

            <section class="selv-glass sub-card">
                <div class="sub-header-split">
                    <h1 class="sub-h1">Projects</h1>
                    <span class="sub-count">{{ $projects->count() }}</span>
                </div>

                <div class="sub-filter-bar" role="tablist" aria-label="Filter projects">
                    <button type="button" class="sub-filter-pill active" data-filter="ALL">All</button>
                    @foreach ($categories as $category)
                        <button type="button" class="sub-filter-pill" data-filter="{{ $category }}">{{ $category }}</button>
                    @endforeach
                </div>

                <div class="sub-project-list">
                    @foreach ($projects as $project)
                        <a href="{{ route('projects.show', $project->slug) }}" class="sub-project-row" data-category="{{ $project->category }}">
                            <div class="sub-project-main">
                                <div class="sub-project-head">
                                    <h3>{{ $project->title }}</h3>
                                    @if ($project->period)
                                        <span class="sub-year">{{ $project->period }}</span>
                                    @endif
                                </div>
                                <p class="sub-muted">{{ $project->role }} &middot; {{ $project->category }}</p>
                            </div>
                            <span class="sub-row-arrow" aria-hidden="true">&rarr;</span>
                        </a>
                    @endforeach
                </div>
            </section>
        </div>
    </main>
@endsection
