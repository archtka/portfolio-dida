@extends('master')

@section('title', 'Contact — Nabila Tajdida')
@section('show_page_dock', '1')

@section('content')
    <main class="selv-subpage">
        <div class="selv-column">
            <div class="subpage-top">
                <a href="{{ route('home') }}#selv-home" class="subpage-back">&larr; Home</a>
            </div>

            <section class="selv-glass sub-card">
                <h1 class="sub-h1">Contact</h1>
                <p class="sub-muted" style="margin-top: 0.4rem;">{{ config('portfolio.email') }} &middot; {{ config('portfolio.location_short') }}</p>

                @if (session('contact_success'))
                    <div class="sub-toast sub-toast-ok" role="status">{{ session('contact_success') }}</div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST" class="sub-form">
                    @csrf
                    <div class="sub-field">
                        <label for="contact-name">Name</label>
                        <input id="contact-name" type="text" name="name" value="{{ old('name') }}" placeholder="Your name" autocomplete="name" required>
                        @error('name')<small class="field-err">{{ $message }}</small>@enderror
                    </div>

                    <div class="sub-field">
                        <label for="contact-email">Email</label>
                        <input id="contact-email" type="email" name="email" value="{{ old('email') }}" placeholder="name@email.com" autocomplete="email" required>
                        @error('email')<small class="field-err">{{ $message }}</small>@enderror
                    </div>

                    <div class="sub-field">
                        <label for="contact-subject">Subject</label>
                        <input id="contact-subject" type="text" name="subject" value="{{ old('subject') }}" placeholder="Project or internship" required>
                        @error('subject')<small class="field-err">{{ $message }}</small>@enderror
                    </div>

                    <div class="sub-field">
                        <label for="contact-message">Message</label>
                        <textarea id="contact-message" name="message" rows="4" placeholder="Write a message..." required>{{ old('message') }}</textarea>
                        @error('message')<small class="field-err">{{ $message }}</small>@enderror
                    </div>

                    <button type="submit" class="selv-btn-accent">Send Message</button>
                </form>

                <div class="sub-direct-links">
                    <a href="{{ config('portfolio.socials.github') }}" target="_blank" rel="noopener noreferrer">GitHub &nearr;</a>
                    <a href="{{ config('portfolio.socials.linkedin') }}" target="_blank" rel="noopener noreferrer">LinkedIn &nearr;</a>
                    <a href="{{ config('portfolio.socials.instagram') }}" target="_blank" rel="noopener noreferrer">Instagram &nearr;</a>
                </div>
            </section>
        </div>
    </main>
@endsection
