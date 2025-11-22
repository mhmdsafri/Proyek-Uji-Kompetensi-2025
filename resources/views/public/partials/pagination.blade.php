@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex-nowrap">
        <ul class="pagination pagination-sm justify-content-center gap-2 mb-0 flex-nowrap">
            @if ($paginator->onFirstPage())
                <li class="page-item disabled" aria-disabled="true" aria-label="Sebelumnya">
                    <span class="page-link rounded-pill border-0 shadow-sm bg-light text-muted d-inline-flex align-items-center gap-1 px-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                        <span class="d-none d-sm-inline">Prev</span>
                    </span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link rounded-pill border-0 shadow-sm d-inline-flex align-items-center gap-1 px-3" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Sebelumnya">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                        <span class="d-none d-sm-inline">Prev</span>
                    </a>
                </li>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="page-item disabled" aria-disabled="true"><span class="page-link rounded-pill border-0 bg-light text-muted">{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active" aria-current="page">
                                <span class="page-link rounded-pill border-0 shadow-sm px-3">{{ $page }}</span>
                            </li>
                        @else
                            <li class="page-item"><a class="page-link rounded-pill border-0 shadow-sm px-3" href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link rounded-pill border-0 shadow-sm d-inline-flex align-items-center gap-1 px-3" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Berikutnya">
                        <span class="d-none d-sm-inline">Next</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                    </a>
                </li>
            @else
                <li class="page-item disabled" aria-disabled="true" aria-label="Berikutnya">
                    <span class="page-link rounded-pill border-0 shadow-sm bg-light text-muted d-inline-flex align-items-center gap-1 px-3">
                        <span class="d-none d-sm-inline">Next</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                    </span>
                </li>
            @endif
        </ul>
    </nav>
@endif
