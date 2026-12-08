@if ($paginator->hasPages())
    <nav aria-label="{{ __('Pagination') }}" class="steve-pagination">
        <ul class="pagination">
            {{-- Previous --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link page-arrow" aria-hidden="true">
                        <i class="las la-angle-left"></i>
                    </span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link page-arrow" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="{{ __('Previous') }}">
                        <i class="las la-angle-left"></i>
                    </a>
                </li>
            @endif

            {{-- Current page indicator (simple paginator has no total page count) --}}
            <li class="page-item active" aria-current="page">
                <span class="page-link">{{ $paginator->currentPage() }}</span>
            </li>

            {{-- Next --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link page-arrow" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="{{ __('Next') }}">
                        <i class="las la-angle-right"></i>
                    </a>
                </li>
            @else
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link page-arrow" aria-hidden="true">
                        <i class="las la-angle-right"></i>
                    </span>
                </li>
            @endif
        </ul>
    </nav>
@endif
