@if ($paginator->hasPages())
@php $isAdmin = request()->is('admin') || request()->is('admin/*'); @endphp
@if ($isAdmin) <div class="steve-pagination-wrap"> @endif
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

            {{-- Page numbers — sliding window, max 5 visible at a time --}}
            @php
                $current     = $paginator->currentPage();
                $last        = $paginator->lastPage();
                $maxBtns     = 5;
                $half        = (int) floor($maxBtns / 2);
                $windowStart = max(1, $current - $half);
                $windowEnd   = min($last, $windowStart + $maxBtns - 1);
                $windowStart = max(1, $windowEnd - $maxBtns + 1);
            @endphp

            @for ($page = $windowStart; $page <= $windowEnd; $page++)
                @if ($page == $current)
                    <li class="page-item active" aria-current="page">
                        <span class="page-link">{{ $page }}</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->url($page) }}">{{ $page }}</a>
                    </li>
                @endif
            @endfor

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

    {{-- Admin-only: page info + "go to page" jump (frontend pagination unchanged) --}}
    @if ($isAdmin)
        <span class="ap-page-info">
            {{ translate('Page') }} {{ $paginator->currentPage() }} {{ translate('of') }} {{ $paginator->lastPage() }}
            ({{ $paginator->total() }} {{ translate('total') }})
        </span>
        <span class="ap-page-divider"></span>
        <span class="ap-goto">
            <span class="ap-goto-label">{{ translate('Go to:') }}</span>
            <input type="number" min="1" max="{{ $paginator->lastPage() }}"
                class="form-control form-control-sm ap-goto-input" placeholder="{{ translate('Page') }}"
                onkeydown="if(event.key==='Enter'){event.preventDefault();apGotoPage(this);}">
            <button type="button" class="btn btn-sm ap-goto-btn" onclick="apGotoPage(this)">{{ translate('Go') }}</button>
        </span>
    @endif
@if ($isAdmin) </div> @endif

@if ($isAdmin)
@once
<style>
    .steve-pagination-wrap { display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 14px; padding-top: 15px; }
    .steve-pagination-wrap .ap-page-info { color: var(--primary, #2c4a7c); font-size: 13px; font-weight: 500; }
    .steve-pagination-wrap .ap-page-divider { width: 1px; height: 24px; background: #e0e0e0; display: inline-block; }
    .steve-pagination-wrap .ap-goto { display: inline-flex; align-items: center; gap: 8px; }
    .steve-pagination-wrap .ap-goto-label { color: #555; font-size: 13px; }
    .steve-pagination-wrap .ap-goto-input { width: 64px; text-align: center; border-radius: 8px; }
    .steve-pagination-wrap .ap-goto-btn { background: var(--primary, #2c4a7c); color: #fff; border: 0; border-radius: 8px; min-width: 48px; font-weight: 600; }
    .steve-pagination-wrap .ap-goto-btn:hover { background: #24406b; color: #fff; }
</style>
<script>
    function apGotoPage(el){
        var wrap = el.closest('.steve-pagination-wrap');
        if(!wrap) return;
        var input = wrap.querySelector('.ap-goto-input');
        var last = parseInt(input.getAttribute('max'), 10) || 1;
        var page = parseInt(input.value, 10);
        if(!page || page < 1){ page = 1; }
        if(page > last){ page = last; }
        var url = new URL(window.location.href);
        url.searchParams.set('page', page);
        window.location.href = url.toString();
    }
</script>
@endonce
@endif
@endif
