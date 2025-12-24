@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi Paginasi">
        <style>
            .pagination .page-link {
                color: #0f5132;
            }
            .pagination .page-link:focus,
            .pagination .page-link:hover {
                color: #0a3622;
                background-color: #e9f5ef;
                border-color: #198754;
            }
            .pagination .page-item.active .page-link {
                background-color: #198754;
                border-color: #198754;
                color: #fff;
            }
            .pagination .page-item.disabled .page-link {
                color: #6c757d;
            }
        </style>
        <ul class="pagination mb-0">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link" style="padding: 0.375rem 0.75rem; font-size: 0.875rem;">‹ Sebelumnya</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" style="padding: 0.375rem 0.75rem; font-size: 0.875rem;">‹ Sebelumnya</a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li class="page-item disabled" aria-disabled="true"><span class="page-link" style="padding: 0.375rem 0.75rem; font-size: 0.875rem;">{{ $element }}</span></li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active" aria-current="page"><span class="page-link" style="padding: 0.375rem 0.75rem; font-size: 0.875rem;">{{ $page }}</span></li>
                        @else
                            <li class="page-item"><a class="page-link" href="{{ $url }}" style="padding: 0.375rem 0.75rem; font-size: 0.875rem;">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next" style="padding: 0.375rem 0.75rem; font-size: 0.875rem;">Berikutnya ›</a>
                </li>
            @else
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link" style="padding: 0.375rem 0.75rem; font-size: 0.875rem;">Berikutnya ›</span>
                </li>
            @endif
        </ul>
    </nav>
@endif
