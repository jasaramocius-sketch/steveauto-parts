@extends('frontend.layouts.app')

@if (isset($category_id))
    @php
        $meta_title = \App\Models\Category::find($category_id)->meta_title;
        $meta_description = \App\Models\Category::find($category_id)->meta_description;
    @endphp
@elseif (isset($brand_id))
    @php
        $meta_title = \App\Models\Brand::find($brand_id)->meta_title;
        $meta_description = \App\Models\Brand::find($brand_id)->meta_description;
    @endphp
@else
    @php
        $meta_title         = get_setting('meta_title');
        $meta_description   = get_setting('meta_description');
    @endphp
@endif

@section('meta_title'){{ $meta_title }}@stop
@section('meta_description'){{ $meta_description }}@stop

@section('meta')
    <!-- Schema.org markup for Google+ -->
    <meta itemprop="name" content="{{ $meta_title }}">
    <meta itemprop="description" content="{{ $meta_description }}">

    <!-- Twitter Card data -->
    <meta name="twitter:title" content="{{ $meta_title }}">
    <meta name="twitter:description" content="{{ $meta_description }}">

    <!-- Open Graph data -->
    <meta property="og:title" content="{{ $meta_title }}" />
    <meta property="og:description" content="{{ $meta_description }}" />
@endsection

@section('content')

    <section class="mb-4 pt-4">
        <div class="container sm-px-0 pt-2">
            <form class="" id="search-form" action="" method="GET">
                <div class="row">

                    <!-- Sidebar Filters -->
                    <div class="col-xl-3">
                        <div class="aiz-filter-sidebar collapse-sidebar-wrap sidebar-xl sidebar-right z-1035">
                            <div class="overlay overlay-fixed dark c-pointer" data-toggle="class-toggle" data-target=".aiz-filter-sidebar" data-same=".filter-sidebar-thumb"></div>
                            <div class="collapse-sidebar c-scrollbar-light text-left">
                                <div class="d-flex d-xl-none justify-content-between align-items-center pl-3 border-bottom">
                                    <h3 class="h6 mb-0 fw-600">{{ translate('Filters') }}</h3>
                                    <button type="button" class="btn btn-sm p-2 filter-sidebar-thumb" data-toggle="class-toggle" data-target=".aiz-filter-sidebar" >
                                        <i class="las la-times la-2x"></i>
                                    </button>
                                </div>

                                <!-- Categories -->
                                @php
                                    // Single query for every category we might render here,
                                    // keyed by id so the loop below uses zero further queries.
                                    $cat_map = Cache::remember('categories_by_id', 3600, function () {
                                        return \App\Models\Category::all()->keyBy('id');
                                    });
                                    $cat_counts = category_product_counts();

                                    $current_cat = isset($category_id) ? ($cat_map[$category_id] ?? null) : null;
                                    $parent_cat  = ($current_cat && (int) $current_cat->parent_id !== 0)
                                        ? ($cat_map[$current_cat->parent_id] ?? null) : null;
                                @endphp
                                <div class="bg-white border mb-3">
                                    <div class="fs-16 fw-700 p-3">
                                        <a href="#collapse_1" class="dropdown-toggle filter-section text-dark d-flex align-items-center justify-content-between" data-toggle="collapse">
                                            {{ translate('Categories')}}
                                        </a>
                                    </div>
                                    <div class="collapse show" id="collapse_1">
                                        <ul class="p-3 mb-0 list-unstyled">
                                            @if (!$current_cat)
                                                @foreach (Cache::remember('categories_level_0', 3600, function () { return \App\Models\Category::whereNull('parent_id')->get(); }) as $category)
                                                    @php $count = (int) ($cat_counts[$category->id] ?? 0); @endphp
                                                    <li class="mb-3 text-dark">
                                                        @if ($count > 0)
                                                            <a class="text-reset fs-14 hov-text-primary d-inline-flex align-items-center" href="{{ route('products.category', $category->slug) }}">
                                                                <span>{{ $category->getTranslation('name') }}</span>
                                                                <span class="ml-1 text-secondary fs-12">({{ $count }})</span>
                                                            </a>
                                                        @else
                                                            <span class="fs-14 text-secondary opacity-50" style="cursor:not-allowed;" title="{{ translate('No products yet') }}">
                                                                {{ $category->getTranslation('name') }} <span class="fs-12">(0)</span>
                                                            </span>
                                                        @endif
                                                    </li>
                                                @endforeach
                                            @else
                                                <li class="mb-3">
                                                    <a class="text-reset fs-14 fw-600 hov-text-primary" href="{{ route('search') }}">
                                                        <i class="las la-angle-left"></i>
                                                        {{ translate('All Categories')}}
                                                    </a>
                                                </li>
                                                @if ($parent_cat)
                                                    @php $pcount = (int) ($cat_counts[$parent_cat->id] ?? 0); @endphp
                                                    <li class="mb-3">
                                                        <a class="text-reset fs-14 fw-600 hov-text-primary d-inline-flex align-items-center" href="{{ route('products.category', $parent_cat->slug) }}">
                                                            <i class="las la-angle-left"></i>
                                                            <span>{{ $parent_cat->getTranslation('name') }}</span>
                                                            <span class="ml-1 text-secondary fs-12 fw-400">({{ $pcount }})</span>
                                                        </a>
                                                    </li>
                                                @endif
                                                @php $ccount = (int) ($cat_counts[$current_cat->id] ?? 0); @endphp
                                                <li class="mb-3">
                                                    <a class="text-reset fs-14 fw-600 hov-text-primary d-inline-flex align-items-center" href="{{ route('products.category', $current_cat->slug) }}">
                                                        <i class="las la-angle-left"></i>
                                                        <span>{{ $current_cat->getTranslation('name') }}</span>
                                                        <span class="ml-1 text-secondary fs-12 fw-400">({{ $ccount }})</span>
                                                    </a>
                                                </li>
                                                @foreach (\App\Utility\CategoryUtility::get_immediate_children_ids($current_cat->id) as $key => $id)
                                                    @php
                                                        $child = $cat_map[$id] ?? null;
                                                        if (!$child) continue;
                                                        $kcount = (int) ($cat_counts[$id] ?? 0);
                                                    @endphp
                                                    <li class="ml-4 mb-3">
                                                        @if ($kcount > 0)
                                                            <a class="text-reset fs-14 hov-text-primary d-inline-flex align-items-center" href="{{ route('products.category', $child->slug) }}">
                                                                <span>{{ $child->getTranslation('name') }}</span>
                                                                <span class="ml-1 text-secondary fs-12">({{ $kcount }})</span>
                                                            </a>
                                                        @else
                                                            <span class="fs-14 text-secondary opacity-50" style="cursor:not-allowed;" title="{{ translate('No products yet') }}">
                                                                {{ $child->getTranslation('name') }} <span class="fs-12">(0)</span>
                                                            </span>
                                                        @endif
                                                    </li>
                                                @endforeach
                                            @endif
                                        </ul>
                                    </div>
                                </div>

                                <!-- Price range -->
                                <div class="bg-white border mb-3">
                                    <div class="fs-16 fw-700 p-3">
                                        {{ translate('Price range')}}
                                    </div>
                                    <div class="p-3 mr-3">
                                        <div class="aiz-range-slider">
                                            <div
                                                id="input-slider-range"
                                                data-range-value-min="{{ Cache::remember('product_min_price_v4', 3600, function() { return \App\Models\Product::selectRaw('MIN(' . commission_price_sql() . ') AS p')->value('p') ?? 0; }) }}"
                                                data-range-value-max="{{ Cache::remember('product_max_price_v4', 3600, function() { return \App\Models\Product::selectRaw('MAX(' . commission_price_sql() . ') AS p')->value('p') ?? 0; }) }}"
                                            ></div>

                                            <div class="row mt-2">
                                                <div class="col-6">
                                                    <span class="range-slider-value value-low fs-14 fw-600 opacity-70"
                                                        @if (isset($min_price))
                                                            data-range-value-low="{{ $min_price }}"
                                                        @elseif(($page_min = $products->min(fn ($p) => round(apply_commission($p, $p->unit_price), 2))) > 0)
                                                            data-range-value-low="{{ $page_min }}"
                                                        @else
                                                            data-range-value-low="0"
                                                        @endif
                                                        id="input-slider-range-value-low"
                                                    ></span>
                                                </div>
                                                <div class="col-6 text-right">
                                                    <span class="range-slider-value value-high fs-14 fw-600 opacity-70"
                                                        @if (isset($max_price))
                                                            data-range-value-high="{{ $max_price }}"
                                                        @elseif(($page_max = $products->max(fn ($p) => round(apply_commission($p, $p->unit_price), 2))) > 0)
                                                            data-range-value-high="{{ $page_max }}"
                                                        @else
                                                            data-range-value-high="0"
                                                        @endif
                                                        id="input-slider-range-value-high"
                                                    ></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Hidden Items -->
                                    <input type="hidden" name="min_price" value="">
                                    <input type="hidden" name="max_price" value="">
                                </div>

                                {{-- Year / Make / Model: always-visible multi-select checkbox filters with search. --}}
                                <style>
                                    .veh-filter-search {
                                        position: relative;
                                        padding: .5rem .75rem .25rem;
                                    }
                                    .veh-filter-search input {
                                        width: 100%;
                                        padding: .35rem .6rem .35rem 1.9rem;
                                        font-size: 12px;
                                        border: 1px solid #e5e5e5;
                                        border-radius: 3px;
                                        background: #fafafa;
                                    }
                                    .veh-filter-search input:focus {
                                        outline: none;
                                        border-color: #e62e04;
                                        background: #fff;
                                    }
                                    .veh-filter-search i {
                                        position: absolute;
                                        left: 1.25rem;
                                        top: 50%;
                                        transform: translateY(-50%);
                                        color: #aaa;
                                        font-size: 14px;
                                        pointer-events: none;
                                    }
                                    .veh-checkbox-list { max-height: 220px; overflow-y: auto; padding: .25rem 1rem .75rem; }
                                    .veh-checkbox-list::-webkit-scrollbar { width: 6px; }
                                    .veh-checkbox-list::-webkit-scrollbar-thumb { background: #d0d0d0; border-radius: 3px; }
                                    .veh-checkbox-list label { display: flex; align-items: center; gap: .5rem; margin-bottom: .35rem; font-size: 13px; cursor: pointer; }
                                    .veh-checkbox-list label input { margin: 0; }
                                    .veh-checkbox-list label.veh-hidden { display: none; }
                                    .veh-empty-msg { font-size: 12px; color: #999; padding: .5rem 0; display: none; }
                                </style>

                                <!-- Year -->
                                <div class="bg-white border mb-3">
                                    <div class="fs-16 fw-700 p-3">
                                        <a href="#" class="dropdown-toggle text-dark filter-section d-flex align-items-center justify-content-between"
                                            data-toggle="collapse" data-target="#collapse_veh_year">
                                            {{ translate('Year') }}
                                        </a>
                                    </div>
                                    <div class="collapse @if(!empty($selected_years)) show @endif" id="collapse_veh_year">
                                        <div class="veh-filter-search">
                                            <i class="las la-search"></i>
                                            <input type="text" placeholder="{{ translate('Search year…') }}" data-veh-filter="#veh-list-year" autocomplete="off">
                                        </div>
                                        <div class="veh-checkbox-list" id="veh-list-year">
                                            @foreach($vehicle_years as $year => $count)
                                                <label data-veh-name="{{ strtolower($year) }}">
                                                    <input type="checkbox" name="vehicle_year[]" value="{{ $year }}"
                                                        @if(in_array($year, $selected_years)) checked @endif
                                                        onchange="filter()">
                                                    <span>{{ $year }}@if($count !== null) <span class="text-secondary fs-12">({{ $count }})</span>@endif</span>
                                                </label>
                                            @endforeach
                                            <p class="veh-empty-msg">{{ translate('No match.') }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Make -->
                                <div class="bg-white border mb-3">
                                    <div class="fs-16 fw-700 p-3">
                                        <a href="#" class="dropdown-toggle text-dark filter-section d-flex align-items-center justify-content-between"
                                            data-toggle="collapse" data-target="#collapse_veh_make">
                                            {{ translate('Make') }}
                                        </a>
                                    </div>
                                    <div class="collapse @if(!empty($selected_makes)) show @endif" id="collapse_veh_make">
                                        <div class="veh-filter-search">
                                            <i class="las la-search"></i>
                                            <input type="text" placeholder="{{ translate('Search make…') }}" data-veh-filter="#veh-list-make" autocomplete="off">
                                        </div>
                                        <div class="veh-checkbox-list" id="veh-list-make">
                                            @foreach($vehicle_makes as $make => $count)
                                                <label data-veh-name="{{ strtolower($make) }}">
                                                    <input type="checkbox" name="vehicle_make[]" value="{{ $make }}"
                                                        @if(in_array($make, $selected_makes)) checked @endif
                                                        onchange="filter()">
                                                    <span>{{ $make }}@if($count !== null) <span class="text-secondary fs-12">({{ $count }})</span>@endif</span>
                                                </label>
                                            @endforeach
                                            <p class="veh-empty-msg">{{ translate('No match.') }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Model -->
                                <div class="bg-white border mb-3">
                                    <div class="fs-16 fw-700 p-3">
                                        <a href="#" class="dropdown-toggle text-dark filter-section d-flex align-items-center justify-content-between"
                                            data-toggle="collapse" data-target="#collapse_veh_model">
                                            {{ translate('Model') }}
                                        </a>
                                    </div>
                                    <div class="collapse @if(!empty($selected_models)) show @endif" id="collapse_veh_model">
                                        @if (count($vehicle_models) === 0)
                                            <div class="veh-checkbox-list">
                                                <p class="fs-12 text-secondary mb-0">{{ translate('Select one or more Makes to see models.') }}</p>
                                            </div>
                                        @else
                                            <div class="veh-filter-search">
                                                <i class="las la-search"></i>
                                                <input type="text" placeholder="{{ translate('Search model…') }}" data-veh-filter="#veh-list-model" autocomplete="off">
                                            </div>
                                            <div class="veh-checkbox-list" id="veh-list-model">
                                                @foreach($vehicle_models as $model => $count)
                                                    <label data-veh-name="{{ strtolower($model) }}">
                                                        <input type="checkbox" name="vehicle_model[]" value="{{ $model }}"
                                                            @if(in_array($model, $selected_models)) checked @endif
                                                            onchange="filter()">
                                                        <span>{{ $model }}@if($count !== null) <span class="text-secondary fs-12">({{ $count }})</span>@endif</span>
                                                    </label>
                                                @endforeach
                                                <p class="veh-empty-msg">{{ translate('No match.') }}</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <script>
                                    (function () {
                                        document.querySelectorAll('[data-veh-filter]').forEach(function (input) {
                                            input.addEventListener('input', function () {
                                                var list = document.querySelector(input.getAttribute('data-veh-filter'));
                                                if (!list) return;
                                                var q = input.value.trim().toLowerCase();
                                                var any = false;
                                                list.querySelectorAll('label[data-veh-name]').forEach(function (l) {
                                                    var match = !q || l.dataset.vehName.indexOf(q) !== -1;
                                                    l.classList.toggle('veh-hidden', !match);
                                                    if (match) any = true;
                                                });
                                                var empty = list.querySelector('.veh-empty-msg');
                                                if (empty) empty.style.display = any ? 'none' : 'block';
                                            });
                                        });
                                    })();
                                </script>

                                <!-- Attributes -->
                                @foreach ($attributes as $attribute)
                                    @php
                                        $attrNameLower = strtolower(trim($attribute->name));
                                        $isVehicleAttr = in_array($attrNameLower, ['year', 'make', 'model']);
                                    @endphp

                                    @if($isVehicleAttr)
                                        {{-- Skip: Year/Make/Model are rendered above as always-visible checkbox filters. --}}
                                    @elseif($attribute->attribute_values->count() > 0)
                                        {{-- Other attributes: checkbox list (only if has values) --}}
                                        <div class="bg-white border mb-3">
                                            <div class="fs-16 fw-700 p-3">
                                                <a href="#" class="dropdown-toggle text-dark filter-section collapsed d-flex align-items-center justify-content-between"
                                                    data-toggle="collapse" data-target="#collapse_{{ str_replace(' ', '_', $attribute->name) }}" style="white-space: normal;">
                                                    {{ $attribute->getTranslation('name') }}
                                                </a>
                                            </div>
                                            @php
                                                $show = '';
                                                foreach ($attribute->attribute_values as $attribute_value){
                                                    if(in_array($attribute_value->value, $selected_attribute_values)){
                                                        $show = 'show';
                                                    }
                                                }
                                            @endphp
                                            <div class="collapse {{ $show }}" id="collapse_{{ str_replace(' ', '_', $attribute->name) }}">
                                                <div class="p-3 aiz-checkbox-list">
                                                    @foreach ($attribute->attribute_values as $attribute_value)
                                                        <label class="aiz-checkbox mb-3">
                                                            <input
                                                                type="checkbox"
                                                                name="selected_attribute_values[]"
                                                                value="{{ $attribute_value->value }}" @if (in_array($attribute_value->value, $selected_attribute_values)) checked @endif
                                                                onchange="filter()"
                                                            >
                                                            <span class="aiz-square-check"></span>
                                                            <span class="fs-14 fw-400 text-dark">{{ $attribute_value->value }}</span>
                                                        </label>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                                    
                                <!-- Color -->
                                @if (get_setting('color_filter_activation'))
                                    <div class="bg-white border mb-3">
                                        <div class="fs-16 fw-700 p-3">
                                            <a href="#" class="dropdown-toggle text-dark filter-section collapsed d-flex align-items-center justify-content-between" data-toggle="collapse" data-target="#collapse_color">
                                                {{ translate('Filter by color')}}
                                            </a>
                                        </div>
                                        @php
                                            $show = '';
                                            foreach ($colors as $key => $color){
                                                if(isset($selected_color) && $selected_color == $color->code){
                                                    $show = 'show';
                                                }
                                            }
                                        @endphp
                                        <div class="collapse {{ $show }}" id="collapse_color">
                                            <div class="p-3 aiz-radio-inline">
                                                @foreach ($colors as $key => $color)
                                                <label class="aiz-megabox pl-0 mr-2" data-toggle="tooltip" data-title="{{ $color->name }}">
                                                    <input
                                                        type="radio"
                                                        name="color"
                                                        value="{{ $color->code }}"
                                                        onchange="filter()"
                                                        @if(isset($selected_color) && $selected_color == $color->code) checked @endif
                                                    >
                                                    <span class="aiz-megabox-elem rounded d-flex align-items-center justify-content-center p-1 mb-2">
                                                        <span class="size-30px d-inline-block rounded" style="background: {{ $color->code }};"></span>
                                                    </span>
                                                </label>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <!-- Contents -->
                    <div class="col-xl-9">
                        
                        <!-- Breadcrumb -->
                        <ul class="breadcrumb bg-transparent py-0 px-1">
                            <li class="breadcrumb-item has-transition opacity-50 hov-opacity-100">
                                <a class="text-reset" href="{{ route('home') }}">{{ translate('Home')}}</a>
                            </li>
                            @if(!isset($category_id))
                                <li class="breadcrumb-item fw-700  text-dark">
                                    "{{ translate('All Categories')}}"
                                </li>
                            @else
                                <li class="breadcrumb-item opacity-50 hov-opacity-100">
                                    <a class="text-reset" href="{{ route('search') }}">{{ translate('All Categories')}}</a>
                                </li>
                            @endif
                            @if(isset($category_id))
                                <li class="text-dark fw-600 breadcrumb-item">
                                    "{{ \App\Models\Category::find($category_id)->getTranslation('name') }}"
                                </li>
                            @endif
                        </ul>
                        
                        @php
                            // Detect any active filter so we can offer a "Clear all" link.
                            $has_active_filters = !empty($selected_years)
                                || !empty($selected_makes)
                                || !empty($selected_models)
                                || (isset($selected_color) && $selected_color)
                                || (isset($selected_attribute_values) && !empty($selected_attribute_values))
                                || !empty($min_price)
                                || !empty($max_price)
                                || !empty($brand_id)
                                || !empty($sort_by);
                        @endphp

                        <!-- Top Filters -->
                        <div class="text-left  mb-4">
                            <div class="row gutters-5 flex-wrap align-items-center">
                                <div class="col-lg col-10">
                                    <h1 class="fs-20 fs-md-24 fw-700 text-dark mb-0 d-flex align-items-center flex-wrap">
                                        <span>
                                            @if(isset($category_id))
                                                {{ \App\Models\Category::find($category_id)->getTranslation('name') }}
                                            @elseif(isset($query))
                                                {{ translate('Search result for ') }}"{{ $query }}"
                                            @else
                                                {{ translate('All Products') }}
                                            @endif
                                        </span>
                                        @if ($has_active_filters)
                                            <a href="{{ url()->current() }}"
                                               class="ml-3 d-inline-flex align-items-center text-decoration-none"
                                               style="font-size:12px; font-weight:600; padding:.3rem .7rem; border:1px solid #e62e04; border-radius:20px; color:#e62e04; background:#fff; white-space:nowrap;"
                                               onmouseover="this.style.background='#e62e04';this.style.color='#fff';"
                                               onmouseout="this.style.background='#fff';this.style.color='#e62e04';"
                                               title="{{ translate('Clear filter') }}">
                                                <i class="las la-times mr-1"></i>{{ translate('Clear filter') }}
                                            </a>
                                        @endif
                                    </h1>
                                    <input type="hidden" name="keyword" value="{{ $query }}">
                                </div>
                                <div class="col-2 col-lg-auto d-xl-none mb-lg-3 text-right">
                                    <button type="button" class="btn btn-icon p-0" data-toggle="class-toggle" data-target=".aiz-filter-sidebar">
                                        <i class="la la-filter la-2x"></i>
                                    </button>
                                </div>
                                <div class="col-6 col-lg-auto w-lg-200px ">
                                    @if (Route::currentRouteName() != 'products.brand')
                                        <select class="form-control form-control-sm aiz-selectpicker rounded-0" data-live-search="true" name="brand" onchange="filter()">
                                            <option value="">{{ translate('Brands')}}</option>
                                            @foreach (\App\Models\Brand::all() as $brand)
                                                <option value="{{ $brand->slug }}" @isset($brand_id) @if ($brand_id == $brand->id) selected @endif @endisset>{{ $brand->getTranslation('name') }}</option>
                                            @endforeach
                                        </select>
                                    @endif
                                </div>
                                <div class="col-6 col-lg-auto w-lg-200px">
                                    <select class="form-control form-control-sm aiz-selectpicker rounded-0" name="sort_by" onchange="filter()">
                                        <option value="">{{ translate('Sort by')}}</option>
                                        <option value="newest" @isset($sort_by) @if ($sort_by == 'newest') selected @endif @endisset>{{ translate('Newest')}}</option>
                                        <option value="oldest" @isset($sort_by) @if ($sort_by == 'oldest') selected @endif @endisset>{{ translate('Oldest')}}</option>
                                        <option value="price-asc" @isset($sort_by) @if ($sort_by == 'price-asc') selected @endif @endisset>{{ translate('Price low to high')}}</option>
                                        <option value="price-desc" @isset($sort_by) @if ($sort_by == 'price-desc') selected @endif @endisset>{{ translate('Price high to low')}}</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Products -->
                        @if ($products->count() === 0)
                            <div class="px-3 py-5">
                                <div class="bg-white text-center py-5 px-3 border" style="border-radius:4px;">
                                    <i class="las la-box-open" style="font-size:48px; color:#bbb;"></i>
                                    <h4 class="fs-16 fw-700 text-dark mt-3 mb-2">
                                        {{ translate('No products listed here yet') }}
                                    </h4>
                                    <p class="fs-13 text-secondary mb-4">
                                        @if(isset($category_id))
                                            {{ translate('This category does not have any products with images at the moment.') }}
                                        @elseif(isset($query) && $query)
                                            {{ translate('No products matched your search.') }}
                                        @else
                                            {{ translate('Check back soon — new products are being added.') }}
                                        @endif
                                    </p>
                                    <a href="{{ route('categories.all') }}" class="btn btn-primary px-4 mr-2">
                                        <i class="las la-th-large mr-1"></i>{{ translate('Browse all categories') }}
                                    </a>
                                    <a href="{{ route('brands.all') }}" class="btn btn-outline-secondary px-4">
                                        {{ translate('View all brands') }}
                                    </a>
                                </div>
                            </div>
                        @else
                            <div class="px-3">
                                <div class="row gutters-16 row-cols-xxl-4 row-cols-xl-3 row-cols-lg-4 row-cols-md-3 row-cols-2 border-top border-left">
                                    @foreach ($products as $key => $product)
                                        <div class="col border-right border-bottom has-transition hov-shadow-out z-1">
                                            @include('frontend.partials.product_box_1',['product' => $product])
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="aiz-pagination mt-4">
                                {{ $products->appends(request()->input())->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </section>

@endsection

@section('script')
    <script type="text/javascript">
        function filter(){
            $('#search-form').submit();
        }

        function rangefilter(arg){
            $('input[name=min_price]').val(arg[0]);
            $('input[name=max_price]').val(arg[1]);
            filter();
        }
    </script>
@endsection
