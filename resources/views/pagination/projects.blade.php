<div class="project-pagination-summary" aria-live="polite">
    {{ $paginator->firstItem() ?? 0 }}–{{ $paginator->lastItem() ?? 0 }} / {{ $paginator->total() }} Projects
</div>
@if ($paginator->hasPages())
    <nav aria-label="Project pagination" class="project-pagination">
        @php
            $current = $paginator->currentPage();
            $last = $paginator->lastPage();
            $pages = collect([1, $last])
                ->merge(range(max(1, $current - 2), min($last, $current + 2)))
                ->unique()
                ->sort()
                ->values();
            $previous = 0;
        @endphp
        @if ($paginator->onFirstPage())
            <span class="page-link disabled" aria-disabled="true">‹</span>
        @else
            <a class="page-link" href="{{ $paginator->previousPageUrl() }}" aria-label="Previous">‹</a>
        @endif
        @foreach ($pages as $page)
            @if ($previous && $page - $previous > 1)
                <span class="page-gap">…</span>
            @endif
            @if ($page === $current)
                <span class="page-link active" aria-current="page">{{ $page }}</span>
            @else
                <a class="page-link" href="{{ $paginator->url($page) }}">{{ $page }}</a>
            @endif
            @php $previous = $page; @endphp
        @endforeach
        @if ($paginator->hasMorePages())
            <a class="page-link" href="{{ $paginator->nextPageUrl() }}" aria-label="Next">›</a>
        @else
            <span class="page-link disabled" aria-disabled="true">›</span>
        @endif
    </nav>
@endif
