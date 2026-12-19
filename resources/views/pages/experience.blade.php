@extends('master')

@section('title', 'Experience — Nabila Tajdida')
@section('show_page_dock', '1')

@section('content')
    <main class="selv-subpage">
        <div class="selv-column">
            <div class="subpage-top">
                <a href="{{ route('home') }}#selv-home" class="subpage-back">&larr; Home</a>
            </div>

            <section class="selv-glass sub-card">
                <div class="sub-header-split">
                    <h1 class="sub-h1">Experience</h1>
                    <span class="sub-count">{{ $experiences->count() }}</span>
                </div>

                <div class="selv-mini-accordions sub-exp-list">
                    @foreach ($experiences as $idx => $exp)
                        <article class="selv-pill-accordion {{ $idx === 0 ? 'is-open' : '' }}">
                            <button
                                type="button"
                                class="selv-accordion-trigger"
                                aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}"
                            >
                                <div class="acc-head-stack">
                                    <span class="acc-title">{{ $exp->organization }}</span>
                                    <span class="acc-sub">{{ $exp->title }}</span>
                                </div>
                                <div class="acc-right">
                                    <span class="sub-year">{{ $exp->period }}</span>
                                    <span class="acc-plus" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M12 5v14M5 12h14"/>
                                        </svg>
                                    </span>
                                </div>
                            </button>

                            <div class="selv-accordion-panel">
                                <div class="selv-accordion-inner">
                                    <p class="sub-body">{{ $exp->description }}</p>
                                    @if (!empty($exp->highlights))
                                        <ul class="sub-bullets">
                                            @foreach ($exp->highlights as $point)
                                                <li>{{ $point }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        </div>
    </main>
@endsection
