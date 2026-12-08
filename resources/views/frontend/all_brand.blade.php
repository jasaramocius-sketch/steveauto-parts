@extends('frontend.layouts.app')

@section('content')
<style>
    .ap-search-bar {
        max-width: 480px;
    }
    .ap-letter-jump {
        display: flex; flex-wrap: wrap; gap: 4px;
    }
    .ap-letter-jump a {
        display: inline-flex; align-items: center; justify-content: center;
        width: 28px; height: 28px;
        color: #555; background: #fff; border: 1px solid #e5e5e5;
        font-size: 12px; font-weight: 700; border-radius: 4px;
        text-decoration: none; transition: all .15s;
    }
    .ap-letter-jump a:hover {
        background: var(--primary, #e62e04); color: #fff; border-color: var(--primary, #e62e04);
    }
    .ap-letter-jump a.disabled {
        opacity: .35; pointer-events: none;
    }
    .ap-brand-card {
        display: flex; flex-direction: column; align-items: center;
        padding: 18px 12px; height: 100%;
        background: #fff;
        transition: box-shadow .2s, transform .2s;
        text-decoration: none; color: inherit;
    }
    .ap-brand-card:hover {
        box-shadow: 0 6px 20px rgba(0,0,0,.08);
        transform: translateY(-2px);
        text-decoration: none;
    }
    .ap-brand-card.disabled {
        opacity: .5; pointer-events: none;
    }
    .ap-brand-thumb {
        width: 100%; aspect-ratio: 1 / 1;
        display: flex; align-items: center; justify-content: center;
        background: #fafafa; border-radius: 4px;
        margin-bottom: 12px; overflow: hidden;
    }
    .ap-brand-thumb img {
        max-width: 80%; max-height: 80%; object-fit: contain;
    }
    .ap-brand-thumb .ap-letter-avatar {
        width: 56px; height: 56px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-weight: 700; font-size: 24px;
    }
    .ap-brand-name {
        font-weight: 700; font-size: 14px; text-align: center; color: #333;
        line-height: 1.3; min-height: 36px;
    }
    .ap-brand-count {
        font-size: 11px; color: #888; margin-top: 4px;
    }
    .ap-letter-heading {
        position: sticky; top: 56px; z-index: 5;
        background: #fff; padding: 8px 16px;
        font-size: 16px; font-weight: 700; color: #333;
        border-left: 3px solid var(--primary, #e62e04);
    }
    .ap-empty {
        padding: 60px 20px; text-align: center; color: #888;
    }
    @media (max-width: 575.98px) {
        .ap-letter-jump { display: none; }
        .ap-letter-heading { top: 0; font-size: 14px; }
        .ap-brand-name { font-size: 12px; min-height: 32px; }
        .ap-brand-thumb .ap-letter-avatar { width: 44px; height: 44px; font-size: 18px; }
    }
</style>

    <!-- Breadcrumb -->
    <section class="mb-3 mb-md-4 pt-3 pt-md-4">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 text-lg-left text-center">
                    <h1 class="fw-700 fs-20 fs-md-24 text-dark mb-2 mb-lg-0">{{ translate('All Brands') }}</h1>
                </div>
                <div class="col-lg-6">
                    <ul class="breadcrumb justify-content-center justify-content-lg-end bg-transparent p-0 mb-0">
                        <li class="breadcrumb-item has-transition opacity-60 hov-opacity-100">
                            <a class="text-reset" href="{{ route('home') }}">{{ translate('Home') }}</a>
                        </li>
                        <li class="text-dark fw-600 breadcrumb-item">{{ translate('All Brands') }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    @php
        // Group brands by first letter (uppercase, ASCII).
        $groups = [];
        foreach ($brands as $b) {
            $letter = strtoupper(substr(trim($b->getTranslation('name')), 0, 1));
            if (!preg_match('/[A-Z]/', $letter)) { $letter = '#'; }
            $groups[$letter][] = $b;
        }
        // Order sections A-Z then '#' last (plain ksort() would put '#' first,
        // since '#' sorts before 'A' in ASCII).
        $alphabet = array_merge(range('A','Z'), ['#']);
        $ordered_groups = [];
        foreach ($alphabet as $L) {
            if (isset($groups[$L])) {
                $ordered_groups[$L] = $groups[$L];
            }
        }
        $groups = $ordered_groups;
        $present_letters = array_keys($groups);
        $palette = ['#FB8C00','#43A047','#1E88E5','#8E24AA','#E53935','#00ACC1','#5E35B1','#3949AB'];
    @endphp

    @if (count($brands) === 0)
        <section class="container mb-5">
            <div class="ap-empty bg-white">
                <i class="las la-tag fs-30 d-block mb-3 text-secondary"></i>
                <h4 class="fs-16 fw-700 text-dark">{{ translate('No brands listed yet') }}</h4>
                <p class="fs-13 text-secondary mb-0">{{ translate('Check back soon — new brands are being added.') }}</p>
            </div>
        </section>
    @else
        <!-- Search + alphabet jump -->
        <section class="mb-3 mb-md-4">
            <div class="container">
                <div class="bg-white p-3 p-md-4">
                    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between">
                        <div class="ap-search-bar w-100 mb-3 mb-md-0">
                            <div class="position-relative">
                                <i class="las la-search position-absolute" style="left: 12px; top: 50%; transform: translateY(-50%); color: #aaa; font-size: 18px;"></i>
                                <input type="text" id="brand-filter" class="form-control" placeholder="{{ translate('Filter brands…') }}" style="padding-left: 38px;" autocomplete="off">
                            </div>
                        </div>
                        <div class="ap-letter-jump ml-md-3">
                            @foreach ($alphabet as $L)
                                <a href="#letter-{{ $L === '#' ? 'hash' : $L }}" class="@if (!in_array($L, $present_letters)) disabled @endif" data-letter="{{ $L }}">{{ $L }}</a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Brand groups -->
        <section class="mb-4 mb-md-5">
            <div class="container">
                @foreach ($groups as $letter => $letter_brands)
                    <div class="brand-letter-section mb-4" data-letter="{{ $letter }}">
                        <h2 id="letter-{{ $letter === '#' ? 'hash' : $letter }}" class="ap-letter-heading">{{ $letter }}</h2>
                        <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 row-cols-xl-6 no-gutters border-top border-left border-soft-light bg-white">
                            @foreach ($letter_brands as $brand)
                                @php
                                    $bname = $brand->getTranslation('name');
                                    $disabled = $brand->product_count === 0;
                                    $href = $disabled ? 'javascript:void(0)' : route('products.brand', $brand->slug);
                                    $avatar_color = $palette[$brand->id % count($palette)];
                                @endphp
                                <div class="col border-right border-bottom border-soft-light brand-card-wrap" data-name="{{ strtolower($bname) }}">
                                    <a href="{{ $href }}" class="ap-brand-card @if($disabled) disabled @endif" title="{{ $bname }}">
                                        <div class="ap-brand-thumb">
                                            @if (!empty($brand->logo))
                                                <img src="{{ static_asset('assets/img/placeholder.jpg') }}"
                                                     data-src="{{ uploaded_asset($brand->logo) }}"
                                                     alt="{{ $bname }}"
                                                     class="lazyload"
                                                     onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                                            @else
                                                <div class="ap-letter-avatar" style="background-color: {{ $avatar_color }};">
                                                    {{ strtoupper(substr($bname, 0, 1)) }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="ap-brand-name">{{ $bname }}</div>
                                        <div class="ap-brand-count">
                                            @if ($disabled)
                                                {{ translate('No products') }}
                                            @else
                                                {{ $brand->product_count }} {{ translate('products') }}
                                            @endif
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <div id="brand-empty-state" class="ap-empty bg-white d-none">
                    <i class="las la-search fs-30 d-block mb-3 text-secondary"></i>
                    <p class="fs-14 mb-0">{{ translate('No brands match your search.') }}</p>
                </div>
            </div>
        </section>
    @endif
@endsection

@section('script')
<script>
    (function () {
        var input = document.getElementById('brand-filter');
        if (!input) return;
        var sections = document.querySelectorAll('.brand-letter-section');
        var empty    = document.getElementById('brand-empty-state');

        input.addEventListener('input', function () {
            var q = input.value.trim().toLowerCase();
            var anyVisible = false;
            sections.forEach(function (section) {
                var cards = section.querySelectorAll('.brand-card-wrap');
                var sectionVisible = false;
                cards.forEach(function (card) {
                    var match = !q || card.dataset.name.indexOf(q) !== -1;
                    card.style.display = match ? '' : 'none';
                    if (match) { sectionVisible = true; anyVisible = true; }
                });
                section.style.display = sectionVisible ? '' : 'none';
            });
            empty.classList.toggle('d-none', anyVisible);
        });
    })();
</script>
@endsection
