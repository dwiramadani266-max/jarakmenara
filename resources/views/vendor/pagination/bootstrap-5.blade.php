@if ($paginator->hasPages())
    @php
        $currentPage = $paginator->currentPage();
        $lastPage = $paginator->lastPage();
        
        $windowPages = [];
        $showStartEllipsis = false;
        $showEndEllipsis = false;
        $showFirstPage = false;
        $showLastPage = false;

        if ($lastPage <= 7) {
            $windowPages = range(1, $lastPage);
        } else {
            if ($currentPage <= 4) {
                $windowPages = range(1, 5);
                $showEndEllipsis = true;
                $showLastPage = true;
            } elseif ($currentPage >= $lastPage - 3) {
                $showFirstPage = true;
                $showStartEllipsis = true;
                $windowPages = range($lastPage - 4, $lastPage);
            } else {
                $showFirstPage = true;
                $showStartEllipsis = true;
                $windowPages = range($currentPage - 2, $currentPage + 2);
                $showEndEllipsis = true;
                $showLastPage = true;
            }
        }
    @endphp

    <nav class="d-flex justify-content-end align-items-center">
        <ul class="pagination mb-0">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">
                    <span class="page-link" aria-hidden="true">&lsaquo;</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="@lang('pagination.previous')">&lsaquo;</a>
                </li>
            @endif

            {{-- First Page Link --}}
            @if ($showFirstPage)
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->url(1) }}">1</a>
                </li>
            @endif

            {{-- Start Ellipsis --}}
            @if ($showStartEllipsis)
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link">&hellip;</span>
                </li>
            @endif

            {{-- Window Pages --}}
            @foreach ($windowPages as $page)
                @if ($page == $currentPage)
                    <li class="page-item active" aria-current="page">
                        <span class="page-link">{{ $page }}</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->url($page) }}">{{ $page }}</a>
                    </li>
                @endif
            @endforeach

            {{-- End Ellipsis --}}
            @if ($showEndEllipsis)
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link">&hellip;</span>
                </li>
            @endif

            {{-- Last Page Link --}}
            @if ($showLastPage)
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->url($lastPage) }}">{{ $lastPage }}</a>
                </li>
            @endif

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="@lang('pagination.next')">&rsaquo;</a>
                </li>
            @else
                <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.next')">
                    <span class="page-link" aria-hidden="true">&rsaquo;</span>
                </li>
            @endif
        </ul>
    </nav>
@endif
