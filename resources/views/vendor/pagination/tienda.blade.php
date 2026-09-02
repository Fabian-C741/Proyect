@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Paginación" class="pagination">
        {{-- Botón Anterior --}}
        <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
           class="page-btn {{ ($paginator->onFirstPage()) ? 'btn-disabled' : '' }}"
           aria-label="Página anterior">
            &larr; Anterior
        </a>

        {{-- Números de página --}}
        @php
            $current = $paginator->currentPage();
            $last = $paginator->lastPage();
            $start = max(1, $current - 2);
            $end = min($last, $current + 2);
        @endphp

        @if ($start > 1)
            <a href="{{ $paginator->url(1) }}" class="page-btn page-num">1</a>
            @if ($start > 2)
                <span class="page-dots">...</span>
            @endif
        @endif

        @for ($i = $start; $i <= $end; $i++)
            <a href="{{ $paginator->url($i) }}"
               class="page-btn page-num {{ ($current == $i) ? 'page-active' : '' }}"
               aria-label="Página {{ $i }}">
                {{ $i }}
            </a>
        @endfor

        @if ($end < $last)
            @if ($end < $last - 1)
                <span class="page-dots">...</span>
            @endif
            <a href="{{ $paginator->url($last) }}" class="page-btn page-num">{{ $last }}</a>
        @endif

        {{-- Botón Siguiente --}}
        <a href="{{ $paginator->nextPageUrl() }}" rel="next"
           class="page-btn {{ ($paginator->hasMorePages()) ? '' : 'btn-disabled' }}"
           aria-label="Página siguiente">
            Siguiente &rarr;
        </a>
    </nav>
@endif