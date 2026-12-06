@if ($paginator->hasPages())
    <nav class="catalog-pagination" aria-label="Sayfalama">
        <span>
            Sayfa <strong class="font-mono">{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</strong>
            — Toplam <strong class="font-mono">{{ $paginator->total() }}</strong> kayıt
        </span>

        <div class="pagination-links">
            @if ($paginator->onFirstPage())
                <span class="page-btn is-disabled">← Önceki</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="page-btn">← Önceki</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="page-btn is-disabled">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="page-btn is-current" aria-current="page">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="page-btn">Sonraki →</a>
            @else
                <span class="page-btn is-disabled">Sonraki →</span>
            @endif
        </div>
    </nav>
@endif
