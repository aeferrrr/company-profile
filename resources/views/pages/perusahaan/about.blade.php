@extends('layouts.app')
@section('meta_title', __('general.seo.about_title'))
@section('meta_description', __('general.seo.about_desc'))
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/about.css') }}">
@endpush
@section('content')
    {{-- ============ HERO ============ --}}
    <section class="hero-section hero-page">
        <img src="{{ asset('images/hero/worker-meeting.webp') }}" class="hero-bg" alt="{{ __('about.hero_title') }}">
        <div class="hero-overlay"></div>
        <div class="hero-text">
            <h1>{{ __('about.hero_title') }}</h1>
            <p>{{ __('about.hero_subtitle') }}</p>
        </div>
    </section>

    <div class="about-page">
        <section id="about-intro" class="section-padding">
            <div class="about-shell about-intro">
                <figure class="about-photo about-reveal">
                    <img src="{{ asset('images/hero/contact-hero.webp') }}" alt="{{ __('about.intro_image_alt') }}"
                        loading="lazy">
                    <figcaption><strong>2011</strong><span>{{ __('about.established') }}</span></figcaption>
                </figure>
                <div class="about-copy about-reveal">
                    <div class="section-label"><span class="section-label-line"></span><span
                            class="section-label-text">{{ __('about.intro_label') }}</span></div>
                    <h2>{{ __('about.intro_title') }}</h2>
                    <p><strong>PT. KPCM Industrial
                            Estate</strong>{{ app()->getLocale() === 'ko' ? '는 ' : ', ' }}{{ __('about.intro_content_1') }}
                    </p>
                    <p>{{ __('about.intro_content_2') }}</p>
                </div>
            </div>
        </section>
        <section class="about-direction section-padding">
            <div class="about-shell about-pair">
                @foreach (['vision', 'mission'] as $item)
                    <article class="about-direction-card about-reveal">
                        <span class="about-index">0{{ $loop->iteration }}</span>
                        <svg class="about-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            @if ($item === 'vision')
                                <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7-10-7-10-7Z" />
                                <circle cx="12" cy="12" r="3" />
                            @else
                                <path d="M5 22V3m0 1c5-4 9 4 15 0v11c-6 4-10-4-15 0" />
                            @endif
                        </svg>
                        <h2>{{ __('about.' . $item . '_title') }}</h2>
                        <p>{{ __('about.' . $item . '_desc') }}</p>
                    </article>
                @endforeach
            </div>
        </section>
        <section class="section-padding">
            <div class="about-shell">
                <header class="about-heading about-reveal">
                    <div class="section-label"><span class="section-label-line"></span><span
                            class="section-label-text">{{ __('about.values_label') }}</span></div>
                    <h2>{{ __('about.values_title') }}</h2>
                </header>
                <div class="about-values">
                    @foreach (['integrity', 'collaboration', 'innovation', 'harmony'] as $item)
                        <article class="about-value about-reveal">
                            <span class="about-index">0{{ $loop->iteration }}</span>
                            <svg class="about-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                @switch($item)
                                    @case('integrity')
                                        <path d="m12 2 9 4v6c0 5-9 10-9 10S3 17 3 12V6Z M8 12l3 3 5-6" />
                                    @break

                                    @case('collaboration')
                                        <circle cx="9" cy="7" r="3" />
                                        <path d="M2 21v-3a7 7 0 0 1 14 0v3M16 4a3 3 0 0 1 0 6m3 4a5 5 0 0 1 3 5v2" />
                                    @break

                                    @case('innovation')
                                        <path d="M9 18h6m-5 4h4M8 15a7 7 0 1 1 8 0l-1 2H9Z" />
                                    @break

                                    @case('harmony')
                                        <path d="M20 5a5 5 0 0 0-8 1 5 5 0 0 0-8-1c-6 6 8 15 8 15S26 11 20 5Z" />
                                    @break
                                @endswitch
                            </svg>
                            <h3>{{ __('about.' . $item . '_title') }}</h3>
                            <p>{{ __('about.' . $item . '_desc') }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
        <section class="about-work section-padding">
            <div class="about-shell about-pair">
                @foreach (['serve' => 'images/hero/working.png', 'work' => 'images/hero/construction-1.webp'] as $item => $photo)
                    <article class="about-story about-reveal">
                        <img src="{{ asset(file_exists(public_path($photo)) ? $photo : ($item === 'serve' ? 'images/hero/working.png' : 'images/hero/construction-1.webp')) }}"
                            alt="" loading="lazy">
                        <div class="about-story-copy">
                            <div class="section-label"><span class="section-label-line"></span><span
                                    class="section-label-text">{{ __('about.' . $item . '_label') }}</span></div>
                            <h2>{{ __('about.' . $item . '_title') }}</h2>
                            <p>{{ __('about.' . $item . '_desc') }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    </div>
@endsection
@push('scripts')
    <script src="{{ asset('js/about.js') }}" defer></script>
@endpush
