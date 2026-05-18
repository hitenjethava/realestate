@if ($paginator->hasPages())
    <nav class="admin-pagination" aria-label="Pagination">
        <div class="admin-pagination-summary">
            Showing {{ $paginator->firstItem() ?? 0 }} to {{ $paginator->lastItem() ?? 0 }} of {{ $paginator->total() }} results
        </div>

        <div class="admin-pagination-links">
            @if ($paginator->onFirstPage())
                <span class="admin-page-btn disabled">Previous</span>
            @else
                <a class="admin-page-btn" href="{{ $paginator->previousPageUrl() }}" rel="prev">Previous</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="admin-page-ellipsis">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="admin-page-btn active">{{ $page }}</span>
                        @else
                            <a class="admin-page-btn" href="{{ $url }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a class="admin-page-btn" href="{{ $paginator->nextPageUrl() }}" rel="next">Next</a>
            @else
                <span class="admin-page-btn disabled">Next</span>
            @endif
        </div>
    </nav>
@endif
