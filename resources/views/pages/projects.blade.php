@extends('layouts.app')

@section('meta_title', __('general.seo.project_title'))
@section('meta_description', __('general.seo.project_desc'))

@section('content')

    {{-- HERO --}}
    <section class="hero-section hero-page">
        <img src="{{ asset('images/hero/excavator-action.webp') }}" class="hero-bg" alt="{{ __('projects.hero_title') }}">

        <div class="hero-overlay"></div>

        <div class="hero-text">
            <h1>{{ __('projects.hero_title') }}</h1>
            <p>{{ __('projects.hero_subtitle') }}</p>
        </div>
    </section>

    @php
        /*
         * Terjemahkan teks yang berasal dari config/projects.php.
         * Nama kategori, slug, dan path media tidak diubah.
         */
        $projectTitles = __('projects.project_titles');
        $projectLabels = __('projects.project_labels');
        $projectSections = __('projects.project_sections');
        $categoryLabels = __('projects.category_labels');

        $translateProject = function ($text, $dictionary) {
            return is_array($dictionary) ? $dictionary[$text] ?? $text : $text;
        };
    @endphp


    {{-- FILTER --}}
    <section class="filter-section" id="filterSection">
        <div class="container-fluid px-4 px-lg-5 py-lg-5">

            <nav class="nav-filter">

                @foreach ($categories as $key => $label)
                    @php
                        $filterUrl =
                            $key === 'all'
                                ? url()->current() . '#filterSection'
                                : url()->current() . '?category=' . urlencode($key) . '#filterSection';
                    @endphp

                    <a href="{{ $filterUrl }}" class="filter-link {{ $selected === $key ? 'active' : '' }}"
                        @if ($selected === $key) aria-current="page" @endif>

                        {{ $categoryLabels[$key] ?? $label }}

                        @if (isset($categoryCounts[$key]))
                            <span class="filter-badge">
                                {{ $categoryCounts[$key] }}
                            </span>
                        @endif

                    </a>
                @endforeach

            </nav>

        </div>
    </section>


    {{-- GALLERY: 1 card = 1 project --}}
    <section class="gallery-section" id="gallerySection">
        <div class="container-fluid px-4 px-lg-5 py-lg-5">
            <div id="galleryGrid">

                @if ($paginated->isEmpty())
                    <div class="empty-state">
                        <div class="empty-icon">📂</div>
                        <h3 class="empty-title">{{ __('projects.empty_title') }}</h3>
                        <p class="empty-desc">{{ __('projects.empty_desc') }}</p>
                    </div>
                @else
                    <div class="gallery-container">
                        @foreach ($paginated as $item)
                            @php
                                $translatedTitle = $translateProject($item['title'], $projectTitles);
                                $translatedLabel = $translateProject($item['label'], $projectLabels);

                                $translatedViewer = $item['viewer'];

                                if (isset($translatedViewer['title'])) {
                                    $translatedViewer['title'] = $translateProject(
                                        $translatedViewer['title'],
                                        $projectTitles,
                                    );
                                }

                                if (isset($translatedViewer['sections']) && is_array($translatedViewer['sections'])) {
                                    foreach ($translatedViewer['sections'] as &$viewerSection) {
                                        if (isset($viewerSection['name']) && $viewerSection['name'] !== null) {
                                            $viewerSection['name'] = $translateProject(
                                                $viewerSection['name'],
                                                $projectSections,
                                            );
                                        }
                                    }
                                    unset($viewerSection);
                                }
                            @endphp

                            <div class="gallery-item" role="button" tabindex="0" aria-label="{{ $translatedTitle }}"
                                data-slug="{{ $item['slug'] }}" data-project="{{ json_encode($translatedViewer) }}">

                                <img src="{{ $item['cover'] }}" alt="{{ $translatedTitle }}" loading="lazy"
                                    onload="this.classList.add('loaded'); this.parentNode.classList.add('is-ready')">

                                @if ($item['photo_count'] + $item['video_count'] > 1)
                                    <div class="media-badges">
                                        @if ($item['photo_count'])
                                            <span>📷 {{ $item['photo_count'] }}</span>
                                        @endif
                                        @if ($item['video_count'])
                                            <span>▶ {{ $item['video_count'] }}</span>
                                        @endif
                                    </div>
                                @endif

                                <div class="gallery-overlay">
                                    <span class="item-category">{{ $translatedLabel }}</span>
                                    <h3 class="item-title">{{ $translatedTitle }}</h3>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

            </div>
        </div>
    </section>



    {{-- PAGINATION --}}
    <section class="action-section text-center" id="projectPagination">

        <div class="container-fluid px-4 px-lg-5 py-lg-5">

            @include('pagination.projects', ['paginator' => $paginated])

        </div>

    </section>



    {{-- PROJECT VIEWER --}}
    <div id="projectViewer" class="image-modal" role="dialog" aria-modal="true" aria-labelledby="viewerTitle">
        <button type="button" class="close-modal" id="viewerClose"
            aria-label="{{ __('projects.close') }}">&times;</button>

        <div class="viewer-wrap">
            <div class="viewer-head">
                <h2 class="viewer-title" id="viewerTitle"></h2>
                <span class="viewer-counter" id="viewerCounter"></span>
            </div>

            <div class="viewer-sections" id="viewerSections"></div>

            <div class="viewer-stage-wrap">
                <button type="button" class="modal-nav modal-prev" id="viewerPrev"
                    aria-label="{{ __('projects.previous') }}">&#8249;</button>
                <div class="viewer-stage" id="viewerStage"></div>
                <button type="button" class="modal-nav modal-next" id="viewerNext"
                    aria-label="{{ __('projects.next') }}">&#8250;</button>
            </div>

            <div class="viewer-thumbs" id="viewerThumbs"></div>
        </div>
    </div>



    <script>
        (() => {
            const ids = ['filterSection', 'galleryGrid', 'projectPagination'];
            let pending;
            async function navigate(url, push = true) {
                pending?.abort();
                const request = new AbortController();
                pending = request;
                const grid = document.getElementById('galleryGrid');
                grid.setAttribute('aria-busy', 'true');
                try {
                    const response = await fetch(url, {
                        signal: request.signal,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });
                    if (!response.ok) throw new Error('HTTP ' + response.status);
                    const doc = new DOMParser().parseFromString(await response.text(), 'text/html');
                    const parts = ids.map(id => [document.getElementById(id), doc.getElementById(id)]);
                    if (parts.some(([a, b]) => !a || !b)) throw new Error('Missing fragment');
                    const images = [...doc.querySelectorAll('#galleryGrid .gallery-item img')];
                    await Promise.race([Promise.all(images.map(img => new Promise(resolve => {
                        const pre = new Image();
                        pre.onload = pre.onerror = resolve;
                        pre.src = img.src;
                        if (pre.complete) resolve();
                    }))), new Promise(resolve => setTimeout(resolve, 2000))]);
                    if (request.signal.aborted) return;
                    parts.forEach(([a, b]) => {
                        a.innerHTML = b.innerHTML;
                    });
                    grid.querySelectorAll('.gallery-item img').forEach(img => {
                        if (img.complete && img.naturalWidth) {
                            img.classList.add('loaded');
                            img.parentElement.classList.add('is-ready');
                        }
                    });
                    if (push) history.pushState({
                        projects: true
                    }, '', url);
                } catch (error) {
                    if (error.name !== 'AbortError') window.location.assign(url);
                } finally {
                    if (pending === request) {
                        pending = null;
                        grid.removeAttribute('aria-busy');
                    }
                }
            }
            document.addEventListener('click', event => {
                if (!(event.target instanceof Element) || event.button !== 0 || event.ctrlKey || event
                    .metaKey || event.shiftKey || event.altKey) return;
                const link = event.target.closest(
                    '#filterSection a.filter-link, #projectPagination a.page-link');
                if (!link || link.origin !== location.origin) return;
                event.preventDefault();
                event.stopImmediatePropagation();
                navigate(link.href);
            }, true);
            window.addEventListener('popstate', () => navigate(location.href, false));
        })();
    </script>
@endsection
