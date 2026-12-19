@extends('master')

@section('title', 'About — Nabila Tajdida')
@section('show_page_dock', '1')

@section('content')
    <main class="selv-subpage">
        <div class="selv-column">
            <div class="subpage-top">
                <a href="{{ route('home') }}#selv-home" class="subpage-back">&larr; Home</a>
            </div>

            {{-- Profile Card --}}
            <section class="selv-glass sub-card sub-profile-center">
                <div class="selv-avatar-box">
                    <img src="{{ asset('images/avatar-formal.jpg') }}" alt="{{ config('portfolio.name') }}">
                </div>
                <h1 class="sub-h1">{{ config('portfolio.name') }}</h1>
                <p class="sub-muted">{{ config('portfolio.location') }}</p>
                <p class="sub-body" style="margin-top: 1.15rem;">
                    {{ config('portfolio.about_summary') }}
                </p>
            </section>

            {{-- Education --}}
            <section class="selv-glass sub-card">
                <h2 class="sub-h2">Education</h2>
                <div class="sub-rows">
                    @foreach ($education as $item)
                        <div class="sub-row">
                            <div>
                                <h3>{{ $item['institution'] }}</h3>
                                <p class="sub-muted">{{ $item['program'] }}</p>
                            </div>
                            <span class="sub-year">{{ $item['period'] }}</span>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- Stack & Skills --}}
            <section class="selv-glass sub-card">
                <h2 class="sub-h2">Skills</h2>
                <div class="sub-skill-groups">
                    @foreach ($skillGroups as $group => $items)
                        <div class="sub-skill-block">
                            <span class="sub-skill-label">{{ $group }}</span>
                            <div class="sub-tags">
                                @foreach ($items as $item)
                                    <span class="sub-tag">{{ $item }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>
    </main>
@endsection
