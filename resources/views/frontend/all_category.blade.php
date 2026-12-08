@extends('frontend.layouts.app')

@section('content')
<style>
    .ap-search-bar { max-width: 480px; }
    .ap-view-toggle .btn {
        border: 1px solid #e5e5e5; background: #fff; color: #555;
        font-size: 13px; padding: 6px 14px; border-radius: 0;
    }
    .ap-view-toggle .btn:first-child { border-radius: 4px 0 0 4px; }
    .ap-view-toggle .btn:last-child  { border-radius: 0 4px 4px 0; }
    .ap-view-toggle .btn.active {
        background: var(--primary, #e62e04); color: #fff; border-color: var(--primary, #e62e04);
    }

    /* ===== Card (grid) view ===== */
    .ap-cat-card {
        display: block; height: 100%;
        background: #fff;
        border: 1px solid #ececec;
        border-radius: 8px;
        overflow: hidden;
        /* Shadow is always on; hover only lifts the card. */
        box-shadow: 0 4px 14px rgba(0,0,0,.08);
        transition: transform .25s ease;
        text-decoration: none; color: inherit;
    }
    .ap-cat-card:hover {
        transform: translateY(-5px);
        text-decoration: none; color: inherit;
    }
    .ap-cat-banner {
        position: relative;
        width: 100%; aspect-ratio: 16 / 9;
        background: #fff;
        border-bottom: 1px solid #f1f1f1;
        display: flex; align-items: center; justify-content: center;
        overflow: hidden;
    }
    /* Category images are product photos (mostly square, white background):
       show the whole part centred instead of cropping it to the 16:9 box. */
    .ap-cat-banner img {
        width: 100%; height: 100%; object-fit: contain;
        padding: 12px;
        transition: transform .2s;
    }
    .ap-cat-card:hover .ap-cat-banner img { transform: scale(1.04); }
    .ap-cat-letter {
        width: 72px; height: 72px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-weight: 700; font-size: 32px;
    }
    .ap-cat-body { padding: 14px 16px; }
    .ap-cat-name {
        font-size: 16px; font-weight: 700; color: #333; margin-bottom: 6px; line-height: 1.3;
    }
    .ap-cat-meta {
        font-size: 12px; color: #888; display: flex; gap: 12px; flex-wrap: wrap;
    }
    .ap-cat-meta strong { color: #e62e04; font-weight: 700; }

    /* ===== List view ===== */
    .ap-list-section {
        background: #fff; border: 1px solid #ececec; margin-bottom: 16px;
    }
    .ap-list-header {
        display: flex; align-items: center; gap: 14px;
        padding: 14px 18px; border-bottom: 1px solid #f3f3f3;
    }
    .ap-list-thumb {
        flex: 0 0 48px; width: 48px; height: 48px;
        border-radius: 50%; overflow: hidden;
        display: flex; align-items: center; justify-content: center;
        background: #fff; border: 1px solid #eee;
    }
    .ap-list-thumb img { width: 100%; height: 100%; object-fit: contain; padding: 4px; }
    .ap-list-thumb .ap-cat-letter { width: 100%; height: 100%; font-size: 18px; }
    .ap-list-title {
        font-size: 18px; font-weight: 700; color: #333; text-decoration: none; flex: 1 1 auto;
    }
    .ap-list-title:hover { color: #e62e04; text-decoration: none; }
    .ap-list-count { font-size: 12px; color: #888; }
    .ap-list-children {
        padding: 14px 18px;
        display: grid; gap: 16px;
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    @media (min-width: 768px) { .ap-list-children { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
    @media (min-width: 992px) { .ap-list-children { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
    .ap-list-child h6 a { color: #333; font-weight: 700; font-size: 14px; }
    .ap-list-child h6 a:hover { color: #e62e04; }
    .ap-list-child ul { padding: 0; margin: 0; list-style: none; }
    .ap-list-child ul li { margin-bottom: 6px; }
    .ap-list-child ul li a { font-size: 13px; color: #555; }
    .ap-list-child ul li a:hover { color: #e62e04; }
    .ap-list-child ul.collapsed li:nth-child(n+6) { display: none; }
    .show-hide-cetegoty {
        font-size: 12px; color: #e62e04; font-weight: 700; cursor: pointer;
        display: inline-block; margin-top: 4px;
    }

    .ap-empty { padding: 60px 20px; text-align: center; color: #888; background: #fff; }

    @media (max-width: 575.98px) {
        .ap-cat-name  { font-size: 14px; }
        .ap-cat-meta  { font-size: 11px; gap: 8px; }
        .ap-list-title{ font-size: 16px; }
    }
</style>

    <!-- Breadcrumb -->
    <section class="mb-3 mb-md-4 pt-3 pt-md-4">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 text-center text-lg-left">
                    <h1 class="fw-700 fs-20 fs-md-24 text-dark mb-2 mb-lg-0">{{ translate('All Categories') }}</h1>
                </div>
                <div class="col-lg-6">
                    <ul class="breadcrumb bg-transparent p-0 justify-content-center justify-content-lg-end mb-0">
                        <li class="breadcrumb-item has-transition opacity-60 hov-opacity-100">
                            <a class="text-reset" href="{{ route('home') }}">{{ translate('Home') }}</a>
                        </li>
                        <li class="text-dark fw-600 breadcrumb-item">{{ translate('All Categories') }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    @php $palette = ['#FB8C00','#43A047','#1E88E5','#8E24AA','#E53935','#00ACC1','#5E35B1','#3949AB','#039BE5','#7CB342']; @endphp

    @if ($category_count === 0)
        <section class="container mb-5">
            <div class="ap-empty">
                <i class="las la-folder-open fs-30 d-block mb-3 text-secondary"></i>
                <h4 class="fs-16 fw-700 text-dark">{{ translate('No categories listed yet') }}</h4>
            </div>
        </section>
    @else
        <!-- Search + view toggle -->
        <section class="mb-3 mb-md-4">
            <div class="container">
                <div class="bg-white p-3 p-md-4">
                    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between">
                        <div class="ap-search-bar w-100 mb-3 mb-md-0">
                            <div class="position-relative">
                                <i class="las la-search position-absolute" style="left: 12px; top: 50%; transform: translateY(-50%); color: #aaa; font-size: 18px;"></i>
                                <input type="text" id="cat-filter" class="form-control" placeholder="{{ translate('Filter categories…') }}" style="padding-left: 38px;" autocomplete="off">
                            </div>
                        </div>
                        <div class="ap-view-toggle ml-md-3">
                            <button type="button" class="btn active" data-view="grid"><i class="las la-th-large mr-1"></i>{{ translate('Grid') }}</button>
                            <button type="button" class="btn" data-view="list"><i class="las la-list mr-1"></i>{{ translate('List') }}</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {!! $category_grid !!}

        <div id="cat-empty-state" class="container mb-5 d-none">
            <div class="ap-empty">
                <i class="las la-search fs-30 d-block mb-3 text-secondary"></i>
                <p class="fs-14 mb-0">{{ translate('No categories match your search.') }}</p>
            </div>
        </div>
    @endif
@endsection

@section('script')
<script>
    (function () {
        // ---- Search filter ----
        var input = document.getElementById('cat-filter');
        var empty = document.getElementById('cat-empty-state');
        if (input) {
            input.addEventListener('input', function () {
                var q = input.value.trim().toLowerCase();
                var anyVisible = false;
                document.querySelectorAll('.cat-card-wrap').forEach(function (el) {
                    var match = !q || el.dataset.name.indexOf(q) !== -1;
                    el.style.display = match ? '' : 'none';
                    if (match) anyVisible = true;
                });
                if (empty) empty.classList.toggle('d-none', anyVisible);
            });
        }

        // ---- View toggle (Grid / List) with localStorage persistence ----
        var btns  = document.querySelectorAll('.ap-view-toggle .btn');
        var grid  = document.getElementById('view-grid');
        var list  = document.getElementById('view-list');

        function applyView(view) {
            if (!grid || !list) return;
            if (view === 'list') {
                grid.classList.add('d-none'); list.classList.remove('d-none');
            } else {
                list.classList.add('d-none'); grid.classList.remove('d-none');
                view = 'grid';
            }
            btns.forEach(function (b) {
                b.classList.toggle('active', b.dataset.view === view);
            });
            try { localStorage.setItem('ap_cat_view', view); } catch (e) {}
        }
        btns.forEach(function (b) {
            b.addEventListener('click', function () { applyView(b.dataset.view); });
        });
        var saved = 'grid';
        try { saved = localStorage.getItem('ap_cat_view') || 'grid'; } catch (e) {}
        applyView(saved);

        // ---- More / Less on grand-child lists (list view) ----
        document.addEventListener('click', function (ev) {
            var t = ev.target.closest('.show-hide-cetegoty');
            if (!t) return;
            var ul = t.parentNode.querySelector('ul');
            if (!ul) return;
            var isCollapsed = ul.classList.contains('collapsed');
            ul.classList.toggle('collapsed', !isCollapsed);
            t.innerHTML = isCollapsed
                ? '{{ translate("Less") }} <i class="las la-angle-up"></i>'
                : '{{ translate("More") }} <i class="las la-angle-down"></i>';
        });
    })();
</script>
@endsection
