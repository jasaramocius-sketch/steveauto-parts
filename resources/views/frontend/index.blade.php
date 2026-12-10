@extends('frontend.layouts.app')
@section('content')
    <style>
        /* Flash Sale promo banner (CSS fallback, matches the design) */
        .flash-sale-banner {
            position: relative; display: flex; align-items: center; justify-content: space-between;
            background: linear-gradient(90deg, #e01f26 0%, #b3141a 100%);
            border-radius: 10px; padding: 22px 30px; overflow: hidden; color: #fff;
            transition: box-shadow 0.3s;
        }
        a:hover > .flash-sale-banner { box-shadow: 0 8px 26px rgba(224,31,38,0.35); }
        .flash-sale-banner .fsb-left { display: flex; flex-direction: column; line-height: 1.05; z-index: 2; }
        .flash-sale-banner .fsb-title { font-size: 30px; font-weight: 800; letter-spacing: 1px; text-transform: uppercase; }
        .flash-sale-banner .fsb-sub { font-size: 22px; font-weight: 800; text-transform: uppercase; }
        .flash-sale-banner .fsb-car { font-size: 90px; opacity: 0.22; position: absolute; left: 50%; transform: translateX(-50%); z-index: 1; }
        .flash-sale-banner .fsb-right { display: flex; flex-direction: column; align-items: flex-end; text-align: right; z-index: 2; }
        .flash-sale-banner .fsb-offer { font-size: 14px; font-weight: 600; opacity: 0.95; }
        .flash-sale-banner .fsb-cta { font-size: 18px; font-weight: 800; text-transform: uppercase; }
        @media (max-width: 575.98px) {
            .vehicle-finder { padding: 0 10px; }
            .flash-sale-banner { padding: 16px 18px; }
            .flash-sale-banner .fsb-title { font-size: 22px; }
            .flash-sale-banner .fsb-sub { font-size: 16px; }
            .flash-sale-banner .fsb-car { display: none; }
            .flash-sale-banner .fsb-cta { font-size: 15px; }
        }
        .vehicle-finder { width: 100%; margin-top: 12px; }
        .vehicle-finder-card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 6px 24px rgba(0,0,0,0.15);
            padding: 14px 16px;
        }
        /* space between the compact controls + button */
        .vehicle-finder-card .bootstrap-select,
        .vehicle-finder-card .vf-btn { margin: 5px; }
        /* make the searchable dropdown buttons look like inputs */
        .vehicle-finder-card .bootstrap-select > .dropdown-toggle {
            background: #fff; border: 1px solid #e5e5e5; color: #212529;
        }
        /* fix bootstrap-select double scrollbar: only the inner list scrolls */
        .vehicle-finder-card .bootstrap-select .dropdown-menu { overflow: hidden; }
        .vehicle-finder-card .bootstrap-select .dropdown-menu .inner {
            overflow-x: hidden; overflow-y: auto; max-height: 220px;
        }
        @media (min-width: 992px) {
            .vehicle-finder {
                position: absolute; left: 50%; transform: translateX(-50%);
                bottom: 24px; z-index: 6; margin-top: 0;
                width: calc(100% - 48px); max-width: 900px;
            }
            .vehicle-finder-card { background: rgba(255,255,255,0.97); }
        }
        /* stack full-width on phones */
        @media (max-width: 767.98px) {
            .vehicle-finder-card .bootstrap-select,
            .vehicle-finder-card .vf-btn { width: 100% !important; margin: 5px 0; }
        }
    </style>
    <!-- Sliders & Today's deal -->
    <div class="home-banner-area mb-3" style="">
        <div class="container">
            <div class="d-flex flex-wrap position-relative">
                <div class="position-static d-none d-xl-block">
                    @include('frontend.partials.category_menu')
                </div>

                <!-- Sliders -->
                <div class="home-slider position-relative">
                    @if (get_setting('home_slider_images') != null)
                        <div class="aiz-carousel dots-inside-bottom mobile-img-auto-height" data-autoplay="true">
                            @php $slider_images = json_decode(get_setting('home_slider_images'), true);  @endphp
                            @foreach ($slider_images as $key => $value)
                                <div class="carousel-box">
                                    @php $slider_link = json_decode(get_setting('home_slider_links'), true)[$key] ?? '#'; @endphp
                                    <a href="{{ (!$slider_link || $slider_link === '#') ? '#' : url($slider_link) }}">
                                        <!-- Image -->
                                        <img class="d-block mw-100 img-fit overflow-hidden h-sm-auto h-md-320px h-lg-460px overflow-hidden"
                                            src="{{ uploaded_asset($slider_images[$key]) }}"
                                            alt="{{ env('APP_NAME')}} promo"
                                            onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- Vehicle Finder (Year / Make / Model) -->
                    @php
                        $vf_years = \Illuminate\Support\Facades\Cache::remember('vehicle_years', 86400, function () {
                            return \Illuminate\Support\Facades\DB::table('product_vehicle')->select('year')
                                ->whereNotNull('year')->distinct()->orderBy('year', 'desc')->pluck('year');
                        });
                    @endphp
                    <div class="vehicle-finder">
                        <form action="{{ route('search') }}" method="GET" class="vehicle-finder-card">
                            <div class="d-flex flex-wrap align-items-center justify-content-center">
                                <select name="vehicle_year" id="vf_year" class="aiz-selectpicker vf-select" data-live-search="true" data-size="6" data-width="150px" title="{{ translate('Year') }}">
                                    <option value="">{{ translate('Year') }}</option>
                                    @foreach ($vf_years as $vf_year)
                                        <option value="{{ $vf_year }}">{{ $vf_year }}</option>
                                    @endforeach
                                </select>
                                <select name="vehicle_make" id="vf_make" class="aiz-selectpicker vf-select" data-live-search="true" data-size="6" data-width="160px" title="{{ translate('Make') }}" disabled>
                                    <option value="">{{ translate('Make') }}</option>
                                </select>
                                <select name="vehicle_model" id="vf_model" class="aiz-selectpicker vf-select" data-live-search="true" data-size="6" data-width="170px" title="{{ translate('Model') }}" disabled>
                                    <option value="">{{ translate('Model') }}</option>
                                </select>
                                {{-- Engine intentionally not added — no engine fitment data in the catalog. --}}
                                <button type="submit" class="btn btn-primary fw-700 text-uppercase text-nowrap px-4 vf-btn">
                                    <i class="las la-search mr-1"></i>{{ translate('Find My Parts') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Flash Deal -->
    @php
        $flash_deal = Cache::remember('homepage_flash_deal', 1800, function () {
            return \App\Models\FlashDeal::where('status', 1)->where('featured', 1)->first();
        });
    @endphp
    @if($flash_deal != null && strtotime(date('Y-m-d H:i:s')) >= $flash_deal->start_date && strtotime(date('Y-m-d H:i:s')) <= $flash_deal->end_date)
    <section class="mb-2 mb-md-3 mt-2 mt-md-3">
        <div class="container">
            <!-- Top Section -->
            <div class="d-flex flex-wrap mb-2 mb-md-3 align-items-baseline justify-content-between">
                <!-- Title -->
                <h3 class="fs-16 fs-md-20 fw-700 mb-2 mb-sm-0">
                    <span class="d-inline-block">{{ translate('Flash Sale') }}</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="24" viewBox="0 0 16 24" class="ml-3">
                        <path id="Path_28795" data-name="Path 28795" d="M30.953,13.695a.474.474,0,0,0-.424-.25h-4.9l3.917-7.81a.423.423,0,0,0-.028-.428.477.477,0,0,0-.4-.207H21.588a.473.473,0,0,0-.429.263L15.041,18.151a.423.423,0,0,0,.034.423.478.478,0,0,0,.4.2h4.593l-2.229,9.683a.438.438,0,0,0,.259.5.489.489,0,0,0,.571-.127L30.9,14.164a.425.425,0,0,0,.054-.469Z" transform="translate(-15 -5)" fill="#fcc201"/>
                    </svg>
                </h3>
                <!-- Links -->
                <div>
                    <div class="text-dark d-flex align-items-center mb-0">
                        <a href="{{ route('flash-deals') }}" class="fs-10 fs-md-12 fw-700 text-reset has-transition opacity-60 hov-opacity-100 hov-text-primary animate-underline-primary mr-3">{{ translate('View All Flash Sale') }}</a>
                        <span class=" border-left border-soft-light border-width-2 pl-3">
                            <a href="{{ route('flash-deal-details', $flash_deal->slug) }}" class="fs-10 fs-md-12 fw-700 text-reset has-transition opacity-60 hov-opacity-100 hov-text-primary animate-underline-primary">{{ translate('View All Products from This Flash Sale') }}</a>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Countdown for small device -->
            <div class="bg-white mb-3 d-md-none">
                <div class="aiz-count-down-circle" end-date="{{ date('Y/m/d H:i:s', $flash_deal->end_date) }}"></div>
            </div>

            <div class="row gutters-5 gutters-md-16">
                <!-- Flash Deals Baner & Countdown -->
                <div class="col-xxl-4 col-lg-5 col-6 h-200px h-md-400px h-lg-475px">
                    <div class="h-100 w-100 w-xl-auto" style="background-image: url('{{ uploaded_asset($flash_deal->banner) }}'); background-size: cover; background-position: center center;">
                        <div class="py-5 px-md-3 px-xl-5 d-none d-md-block">
                            <div class="bg-white">
                                <div class="aiz-count-down-circle" end-date="{{ date('Y/m/d H:i:s', $flash_deal->end_date) }}"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Flash Deals Products -->
                <div class="col-xxl-8 col-lg-7 col-6">
                    @php
                        $flash_deals = $flash_deal->flash_deal_products->take(10);
                        $flash_product_ids = $flash_deals->pluck('product_id')->toArray();
                        $flash_products_map = \App\Models\Product::whereIn('id', $flash_product_ids)->get()->keyBy('id');
                    @endphp
                    <div class="aiz-carousel border-top @if(count($flash_deals)>8) border-right @endif arrow-inactive-none arrow-x-0" data-items="5" data-xxl-items="5" data-xl-items="3.5" data-lg-items="3" data-md-items="2" data-sm-items="2.5" data-xs-items="2" data-arrows="true" data-dots="false">
                        @php
                            $init = 0 ;
                            $end = 1 ;
                        @endphp
                        @for ($i = 0; $i < 5; $i++)
                            <div class="carousel-box  @if($i==0) border-left @endif">
                            @foreach ($flash_deals as $key => $flash_deal_product)
                                @if ($key >= $init && $key <= $end)
                                    @php
                                        $product = $flash_products_map->get($flash_deal_product->product_id);
                                    @endphp
                                    {{-- products has no 'published' column; Product::find() already skips deleted (status 0) products. --}}
                                    @if ($product != null)
                                        @php
                                            $product_url = route('product', $product->slug);
                                            if($product->auction_product == 1) {
                                                $product_url = route('auction-product', $product->slug);
                                            }
                                        @endphp
                                        <div class="h-100px h-md-200px h-lg-auto flash-deal-item position-relative text-center border-bottom @if($i!=4) border-right @endif has-transition hov-shadow-out z-1">
                                            <a href="{{ $product_url }}" class="d-block py-md-3 overflow-hidden hov-scale-img" title="{{  $product->getTranslation('name')  }}">
                                                <!-- Image -->
                                                <img src="{{ product_image($product) }}" class="lazyload h-60px h-md-100px h-lg-140px mw-100 mx-auto has-transition"
                                                    alt="{{  $product->getTranslation('name')  }}" onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                                                <!-- Price -->
                                                <div class="fs-10 fs-md-14 mt-md-3 text-center h-md-48px has-transition overflow-hidden pt-md-4 flash-deal-price">
                                                    <span class="d-block text-primary fw-700">{{ home_discounted_base_price($product) }}</span>
                                                    @if(home_base_price($product) != home_discounted_base_price($product))
                                                        <del class="d-block fw-400 text-secondary">{{ home_base_price($product) }}</del>
                                                    @endif
                                                </div>
                                            </a>
                                        </div>
                                    @endif
                                @endif
                            @endforeach
                        
                            @php
                                $init += 2;
                                $end += 2;
                            @endphp
                            </div>
                        @endfor
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- Today's deal -->
    @if(count($todays_deal_products) > 0)
    <section class="mb-2 mb-md-3 mt-2 mt-md-3">
        <div class="container">
            <!-- Banner -->
            @if (get_setting('todays_deal_banner') != null || get_setting('todays_deal_banner_small') != null)
                <div class="overflow-hidden d-none d-md-block">
                    <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}" 
                        data-src="{{ uploaded_asset(get_setting('todays_deal_banner')) }}" 
                        alt="{{ env('APP_NAME') }} promo" class="lazyload img-fit h-100 has-transition" 
                        onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                </div>
                <div class="overflow-hidden d-md-none">
                    <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}" 
                        data-src="{{ get_setting('todays_deal_banner_small') != null ? uploaded_asset(get_setting('todays_deal_banner_small')) : uploaded_asset(get_setting('todays_deal_banner')) }}" 
                        alt="{{ env('APP_NAME') }} promo" class="lazyload img-fit h-100 has-transition" 
                        onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                </div>
            @endif
            <!-- Products -->
            <div class="" style="background-color: {{ get_setting('todays_deal_bg_color', '#3d4666') }}">
                <div class="text-right px-4 px-xl-5 pt-4 pt-md-3">
                    <a href="{{ route('todays-deal') }}" class="fs-12 fw-700 text-white has-transition hov-text-warning">{{ translate('View All') }}</a>
                </div>
                <div class="c-scrollbar-light overflow-hidden pl-5 pr-5 pb-3 pt-2 pb-md-5 pt-md-3">
                    <div class="h-100 d-flex flex-column justify-content-center">
                        <div class="todays-deal aiz-carousel" data-items="7" data-xxl-items="7" data-xl-items="6" data-lg-items="5" data-md-items="4" data-sm-items="3" data-xs-items="2" data-arrows="true" data-dots="false" data-autoplay="true" data-infinite="true">
                            @foreach ($todays_deal_products as $key => $product)
                                <div class="carousel-box h-100 px-3 px-lg-0">
                                    <a href="{{ route('product', $product->slug) }}" class="h-100 overflow-hidden hov-scale-img mx-auto" title="{{  $product->getTranslation('name')  }}">
                                        <!-- Image -->
                                        <div class="img h-80px w-80px rounded-content overflow-hidden mx-auto">
                                            <img class="lazyload img-fit m-auto has-transition"
                                                src="{{ static_asset('assets/img/placeholder.jpg') }}"
                                                data-src="{{ product_image($product) }}"
                                                alt="{{ $product->getTranslation('name') }}"
                                                onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                                        </div>
                                        <!-- Price -->
                                        <div class="fs-14 mt-3 text-center">
                                            <span class="d-block text-white fw-700">{{ home_discounted_base_price($product) }}</span>
                                            @if(home_base_price($product) != home_discounted_base_price($product))
                                                <del class="d-block text-secondary fw-400">{{ home_base_price($product) }}</del>
                                            @endif
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- Featured Products -->
    <div id="section_featured">

    </div>


    <!-- Banner section 1 -->
    @if (get_setting('home_banner1_images') != null)
    <div class="mb-2 mb-md-3 mt-2 mt-md-3">
        <div class="container">
            @php
                $banner_1_imags = json_decode(get_setting('home_banner1_images'));
                $data_md = count($banner_1_imags) >= 2 ? 2 : 1;
                // Labels shown below each banner image (in order).
                $banner_1_labels = ['Engine Parts', 'Interior Parts', 'Body Parts'];
            @endphp
            <div class="w-100">
                <div class="aiz-carousel gutters-16 overflow-hidden arrow-inactive-none arrow-dark arrow-x-15" data-items="{{ count($banner_1_imags) }}" data-xxl-items="{{ count($banner_1_imags) }}" data-xl-items="{{ count($banner_1_imags) }}" data-lg-items="{{ $data_md }}" data-md-items="{{ $data_md }}" data-sm-items="1" data-xs-items="1" data-arrows="true" data-dots="false">
                    @foreach ($banner_1_imags as $key => $value)
                        <div class="carousel-box overflow-hidden hov-scale-img">
                            @php $banner1_link = json_decode(get_setting('home_banner1_links'), true)[$key] ?? '#'; @endphp
                            <a href="{{ (!$banner1_link || $banner1_link === '#') ? '#' : url($banner1_link) }}" class="d-block text-reset overflow-hidden">
                                <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}" data-src="{{ uploaded_asset($value) }}"
                                alt="{{ env('APP_NAME') }} promo" class="img-fluid lazyload w-100 has-transition" onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                            </a>
                            @if (isset($banner_1_labels[$key]))
                                <a href="{{ (!$banner1_link || $banner1_link === '#') ? '#' : url($banner1_link) }}"
                                   class="d-block text-reset text-center fw-700 fs-16 fs-md-18 text-dark hov-text-primary mt-2 mb-2">
                                    {{ translate($banner_1_labels[$key]) }}
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif  

    <!-- Featured Categories -->
    @if (count($featured_categories) > 0)
        <section class="mb-2 mb-md-3 mt-2 mt-md-3">
            <div class="container">
                <!-- Top Section -->
                <div class="mb-2 mb-md-3">
                    <!-- Eyebrow label -->
                    <div class="d-flex align-items-center mb-1">
                        <span class="d-inline-block bg-primary mr-2" style="width:28px;height:3px;border-radius:2px;"></span>
                        <span class="text-primary fw-700 fs-12 text-uppercase" style="letter-spacing:2px;">{{ translate('Browse') }}</span>
                    </div>
                    <!-- Title + Links -->
                    <div class="d-flex align-items-end justify-content-between">
                        <div>
                            <h2 class="fw-700 text-dark text-uppercase mb-1 fs-20 fs-md-24">{{ translate('Featured Categories') }}</h2>
                            <p class="text-secondary fs-13 mb-0">{{ translate('Find the right parts by category') }}</p>
                        </div>
                        <!-- Links -->
                        <div class="d-flex flex-shrink-0 ml-3">
                            <a class="text-blue fs-10 fs-md-12 fw-700 hov-text-primary animate-underline-primary" href="{{ route('categories.all') }}">{{ translate('View All Categories') }}</a>
                        </div>
                    </div>
                </div>
                <!-- Categories -->
                <div class="bg-white px-sm-3">
                    <div class="aiz-carousel sm-gutters-17" data-items="8" data-xxl-items="8" data-xl-items="6" data-lg-items="5" data-md-items="4" data-sm-items="3" data-xs-items="2" data-arrows="true" data-dots="false" data-autoplay="true" data-infinite="true">
                        @foreach ($featured_categories as $key => $category)
                            <div class="carousel-box position-relative text-center has-transition hov-scale-img hov-animate-outline border-right border-top border-bottom @if($key == 0) border-left @endif">
                                <a href="{{ route('products.category', $category->slug) }}" class="d-flex align-items-center justify-content-center h-130px w-130px overflow-hidden">
                                    <img src="{{ product_asset($category->banner) }}" class="lazyload mx-auto has-transition p-2 mw-100"
                                        alt="{{ $category->getTranslation('name') }}" onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                                </a>
                                <h6 class="text-dark mb-3 h-40px text-truncate-2">
                                    <a class="text-reset fw-700 fs-14 hov-text-primary" href="{{ route('products.category', $category->slug) }}" title="{{  $category->getTranslation('name')  }}">{{ $category->getTranslation('name') }}</a>
                                </h6>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>   
    @endif

    <!-- Banner Section 2 -->
    @if (get_setting('home_banner2_images') != null)
    <div class="mb-2 mb-md-3 mt-2 mt-md-3">
        <div class="container">
            @php
                $banner_2_imags = json_decode(get_setting('home_banner2_images'));
                $data_md = count($banner_2_imags) >= 2 ? 2 : 1;
            @endphp
            <div class="aiz-carousel gutters-16 overflow-hidden arrow-inactive-none arrow-dark arrow-x-15" data-items="{{ count($banner_2_imags) }}" data-xxl-items="{{ count($banner_2_imags) }}" data-xl-items="{{ count($banner_2_imags) }}" data-lg-items="{{ $data_md }}" data-md-items="{{ $data_md }}" data-sm-items="1" data-xs-items="1" data-arrows="true" data-dots="false">
                <!-- @foreach ($banner_2_imags as $key => $value) -->
                    <div class="carousel-box overflow-hidden hov-scale-img">
                        @php $banner2_top_link = json_decode(get_setting('home_banner2_links'), true)[0] ?? '#'; @endphp
                        <a href="{{ (!$banner2_top_link || $banner2_top_link === '#') ? '#' : url($banner2_top_link) }}" class="d-block text-reset overflow-hidden">
                            <img src="{{ static_asset('assets/steve-autoparts-after-slider-banner.png') }}" data-src="{{ static_asset('assets/steve-autoparts-after-slider-banner.png') }}" 
                            alt="" class="img-fluid lazyload w-100 has-transition" onerror="this.onerror=null;this.src='{{ static_asset('assets/steve-autoparts-after-slider-banner.png') }}';">
                        </a>
                    </div>
                <!-- @endforeach -->
            </div>
        </div>
    </div>
    @endif

    <!-- Best Selling  -->
    <div id="section_best_selling">

    </div>

    <!-- Promo Banner (between Best Sellers and New Products) -->
    <div class="mb-2 mb-md-3 mt-2 mt-md-3">
        <div class="container">
            <a href="{{ route('search') }}" class="d-block text-reset">
                @if (file_exists(public_path('assets/steve-autoparts-flash-sale-banner.png')))
                    {{-- Client-supplied banner image (drop the PNG at the path below to use it) --}}
                    <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}"
                         data-src="{{ static_asset('assets/steve-autoparts-flash-sale-banner.png') }}"
                         alt="{{ translate('Flash Sale') }}"
                         class="img-fluid lazyload w-100 rounded has-transition">
                @else
                    {{-- CSS fallback banner (renders without any uploaded image) --}}
                    <div class="flash-sale-banner">
                        <div class="fsb-left">
                            <span class="fsb-title">{{ translate('FLASH SALE') }}</span>
                            <span class="fsb-sub">{{ translate('Up to 40% Off') }}</span>
                        </div>
                        <i class="las la-car-side fsb-car" aria-hidden="true"></i>
                        <div class="fsb-right">
                            <span class="fsb-offer">{{ translate('Limited Time Offer.') }}</span>
                            <span class="fsb-cta">{{ translate('Shop Now!') }} <i class="las la-angle-right"></i></span>
                        </div>
                    </div>
                @endif
            </a>
        </div>
    </div>

    <!-- New Products -->
    <div id="section_newest">
        @if (count($newest_products) > 0)
            <section class="mb-2 mb-md-3 mt-2 mt-md-3">
                <div class="container">
                    <!-- Top Section -->
                    <div class="mb-2 mb-md-3">
                        <!-- Eyebrow label -->
                        <div class="d-flex align-items-center mb-1">
                            <span class="d-inline-block bg-primary mr-2" style="width:28px;height:3px;border-radius:2px;"></span>
                            <span class="text-primary fw-700 fs-12 text-uppercase" style="letter-spacing:2px;">{{ translate('Just Arrived') }}</span>
                        </div>
                        <!-- Title + Links -->
                        <div class="d-flex align-items-end justify-content-between">
                            <div>
                                <h2 class="fw-700 text-dark text-uppercase mb-1 fs-20 fs-md-24">{{ translate('New Products') }}</h2>
                                <p class="text-secondary fs-13 mb-0">{{ translate('The latest parts freshly added to our catalog') }}</p>
                            </div>
                            <!-- Links -->
                            <div class="d-flex flex-shrink-0 align-items-center ml-3">
                                <a type="button" class="arrow-prev slide-arrow link-disable text-secondary mr-2" onclick="clickToSlide('slick-prev','section_newest')"><i class="las la-angle-left fs-20 fw-600"></i></a>
                                <a class="text-blue fs-10 fs-md-12 fw-700 hov-text-primary animate-underline-primary" href="{{ route('search',['sort_by'=>'newest']) }}">{{ translate('View All') }}</a>
                                <a type="button" class="arrow-next slide-arrow text-secondary ml-2" onclick="clickToSlide('slick-next','section_newest')"><i class="las la-angle-right fs-20 fw-600"></i></a>
                            </div>
                        </div>
                    </div>
                    <!-- Products Section -->
                    <div class="px-sm-3">
                        <div class="aiz-carousel arrow-none sm-gutters-16" data-items="6" data-xl-items="5" data-lg-items="4"  data-md-items="3" data-sm-items="2" data-xs-items="2" data-arrows='true' data-infinite='false'>
                            @foreach ($newest_products as $key => $new_product)
                            <div class="carousel-box px-3 position-relative has-transition border-right border-top border-bottom @if($key == 0) border-left @endif hov-animate-outline">
                                @include('frontend.partials.product_box_1',['product' => $new_product])
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>   
        @endif
    </div>

    <!-- Banner Section 3 -->
    @if (get_setting('home_banner3_images') != null)
    <div class="mb-2 mb-md-3 mt-2 mt-md-3">
        <div class="container">
            @php 
                $banner_3_imags = json_decode(get_setting('home_banner3_images')); 
                $data_md = count($banner_3_imags) >= 2 ? 2 : 1;
            @endphp
            <div class="aiz-carousel gutters-16 overflow-hidden arrow-inactive-none arrow-dark arrow-x-15" data-items="{{ count($banner_3_imags) }}" data-xxl-items="{{ count($banner_3_imags) }}" data-xl-items="{{ count($banner_3_imags) }}" data-lg-items="{{ $data_md }}" data-md-items="{{ $data_md }}" data-sm-items="1" data-xs-items="1" data-arrows="true" data-dots="false">
                @foreach ($banner_3_imags as $key => $value)
                    <div class="carousel-box overflow-hidden hov-scale-img">
                        @php $banner3_link = json_decode(get_setting('home_banner3_links'), true)[$key] ?? '#'; @endphp
                        <a href="{{ (!$banner3_link || $banner3_link === '#') ? '#' : url($banner3_link) }}" class="d-block text-reset overflow-hidden">
                            <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}" data-src="{{ uploaded_asset($value) }}" 
                            alt="{{ env('APP_NAME') }} promo" class="img-fluid lazyload w-100 has-transition" onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Auction Product -->
    @if(addon_is_activated('auction'))
        <div id="auction_products">

        </div>
    @endif

    <!-- Cupon -->
    @if(get_setting('coupon_system') == 1)
    <div class="mb-2 mb-md-3 mt-2 mt-md-3" style="background-color: {{ get_setting('cupon_background_color', '#292933') }}">
        <div class="container">
            <div class="row py-5">
                <div class="col-xl-8 text-center text-xl-left">
                    <div class="d-lg-flex">
                        <div class="mb-3 mb-lg-0">
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="109.602" height="93.34" viewBox="0 0 109.602 93.34">
                                <defs>
                                  <clipPath id="clip-pathcup">
                                    <path id="Union_10" data-name="Union 10" d="M12263,13778v-15h64v-41h12v56Z" transform="translate(-11966 -8442.865)" fill="none" stroke="#fff" stroke-width="2"/>
                                  </clipPath>
                                </defs>
                                <g id="Group_24326" data-name="Group 24326" transform="translate(-274.201 -5254.611)">
                                  <g id="Mask_Group_23" data-name="Mask Group 23" transform="translate(-3652.459 1785.452) rotate(-45)" clip-path="url(#clip-pathcup)">
                                    <g id="Group_24322" data-name="Group 24322" transform="translate(207 18.136)">
                                      <g id="Subtraction_167" data-name="Subtraction 167" transform="translate(-12177 -8458)" fill="none">
                                        <path d="M12335,13770h-56a8.009,8.009,0,0,1-8-8v-8a8,8,0,0,0,0-16v-8a8.009,8.009,0,0,1,8-8h56a8.009,8.009,0,0,1,8,8v8a8,8,0,0,0,0,16v8A8.009,8.009,0,0,1,12335,13770Z" stroke="none"/>
                                        <path d="M 12335.0009765625 13768.0009765625 C 12338.3095703125 13768.0009765625 12341.0009765625 13765.30859375 12341.0009765625 13762 L 12341.0009765625 13755.798828125 C 12336.4423828125 13754.8701171875 12333.0009765625 13750.8291015625 12333.0009765625 13746 C 12333.0009765625 13741.171875 12336.4423828125 13737.130859375 12341.0009765625 13736.201171875 L 12341.0009765625 13729.9990234375 C 12341.0009765625 13726.6904296875 12338.3095703125 13723.9990234375 12335.0009765625 13723.9990234375 L 12278.9990234375 13723.9990234375 C 12275.6904296875 13723.9990234375 12272.9990234375 13726.6904296875 12272.9990234375 13729.9990234375 L 12272.9990234375 13736.201171875 C 12277.5576171875 13737.1298828125 12280.9990234375 13741.1708984375 12280.9990234375 13746 C 12280.9990234375 13750.828125 12277.5576171875 13754.869140625 12272.9990234375 13755.798828125 L 12272.9990234375 13762 C 12272.9990234375 13765.30859375 12275.6904296875 13768.0009765625 12278.9990234375 13768.0009765625 L 12335.0009765625 13768.0009765625 M 12335.0009765625 13770.0009765625 L 12278.9990234375 13770.0009765625 C 12274.587890625 13770.0009765625 12270.9990234375 13766.412109375 12270.9990234375 13762 L 12270.9990234375 13754 C 12275.4111328125 13753.9990234375 12278.9990234375 13750.4111328125 12278.9990234375 13746 C 12278.9990234375 13741.5888671875 12275.41015625 13738 12270.9990234375 13738 L 12270.9990234375 13729.9990234375 C 12270.9990234375 13725.587890625 12274.587890625 13721.9990234375 12278.9990234375 13721.9990234375 L 12335.0009765625 13721.9990234375 C 12339.412109375 13721.9990234375 12343.0009765625 13725.587890625 12343.0009765625 13729.9990234375 L 12343.0009765625 13738 C 12338.5888671875 13738.0009765625 12335.0009765625 13741.5888671875 12335.0009765625 13746 C 12335.0009765625 13750.4111328125 12338.58984375 13754 12343.0009765625 13754 L 12343.0009765625 13762 C 12343.0009765625 13766.412109375 12339.412109375 13770.0009765625 12335.0009765625 13770.0009765625 Z" stroke="none" fill="#fff"/>
                                      </g>
                                    </g>
                                  </g>
                                  <g id="Group_24321" data-name="Group 24321" transform="translate(-3514.477 1653.317) rotate(-45)">
                                    <g id="Subtraction_167-2" data-name="Subtraction 167" transform="translate(-12177 -8458)" fill="none">
                                      <path d="M12335,13770h-56a8.009,8.009,0,0,1-8-8v-8a8,8,0,0,0,0-16v-8a8.009,8.009,0,0,1,8-8h56a8.009,8.009,0,0,1,8,8v8a8,8,0,0,0,0,16v8A8.009,8.009,0,0,1,12335,13770Z" stroke="none"/>
                                      <path d="M 12335.0009765625 13768.0009765625 C 12338.3095703125 13768.0009765625 12341.0009765625 13765.30859375 12341.0009765625 13762 L 12341.0009765625 13755.798828125 C 12336.4423828125 13754.8701171875 12333.0009765625 13750.8291015625 12333.0009765625 13746 C 12333.0009765625 13741.171875 12336.4423828125 13737.130859375 12341.0009765625 13736.201171875 L 12341.0009765625 13729.9990234375 C 12341.0009765625 13726.6904296875 12338.3095703125 13723.9990234375 12335.0009765625 13723.9990234375 L 12278.9990234375 13723.9990234375 C 12275.6904296875 13723.9990234375 12272.9990234375 13726.6904296875 12272.9990234375 13729.9990234375 L 12272.9990234375 13736.201171875 C 12277.5576171875 13737.1298828125 12280.9990234375 13741.1708984375 12280.9990234375 13746 C 12280.9990234375 13750.828125 12277.5576171875 13754.869140625 12272.9990234375 13755.798828125 L 12272.9990234375 13762 C 12272.9990234375 13765.30859375 12275.6904296875 13768.0009765625 12278.9990234375 13768.0009765625 L 12335.0009765625 13768.0009765625 M 12335.0009765625 13770.0009765625 L 12278.9990234375 13770.0009765625 C 12274.587890625 13770.0009765625 12270.9990234375 13766.412109375 12270.9990234375 13762 L 12270.9990234375 13754 C 12275.4111328125 13753.9990234375 12278.9990234375 13750.4111328125 12278.9990234375 13746 C 12278.9990234375 13741.5888671875 12275.41015625 13738 12270.9990234375 13738 L 12270.9990234375 13729.9990234375 C 12270.9990234375 13725.587890625 12274.587890625 13721.9990234375 12278.9990234375 13721.9990234375 L 12335.0009765625 13721.9990234375 C 12339.412109375 13721.9990234375 12343.0009765625 13725.587890625 12343.0009765625 13729.9990234375 L 12343.0009765625 13738 C 12338.5888671875 13738.0009765625 12335.0009765625 13741.5888671875 12335.0009765625 13746 C 12335.0009765625 13750.4111328125 12338.58984375 13754 12343.0009765625 13754 L 12343.0009765625 13762 C 12343.0009765625 13766.412109375 12339.412109375 13770.0009765625 12335.0009765625 13770.0009765625 Z" stroke="none" fill="#fff"/>
                                    </g>
                                    <g id="Group_24325" data-name="Group 24325">
                                      <rect id="Rectangle_18578" data-name="Rectangle 18578" width="8" height="2" transform="translate(120 5287)" fill="#fff"/>
                                      <rect id="Rectangle_18579" data-name="Rectangle 18579" width="8" height="2" transform="translate(132 5287)" fill="#fff"/>
                                      <rect id="Rectangle_18581" data-name="Rectangle 18581" width="8" height="2" transform="translate(144 5287)" fill="#fff"/>
                                      <rect id="Rectangle_18580" data-name="Rectangle 18580" width="8" height="2" transform="translate(108 5287)" fill="#fff"/>
                                    </g>
                                  </g>
                                </g>
                            </svg>
                        </div>
                        <div class="ml-lg-3">
                            <h5 class="fs-36 fw-400 text-white mb-3">{{ translate(get_setting('cupon_title')) }}</h5>
                            <h5 class="fs-20 fw-400 text-gray">{{ translate(get_setting('cupon_subtitle')) }}</h5>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 text-center text-xl-right mt-4">
                    <a href="{{ route('coupons.all') }}" class="btn text-white hov-bg-white hov-text-dark border border-width-2 fs-16 px-4" style="border-radius: 28px;background: rgba(255, 255, 255, 0.2);box-shadow: 0px 20px 30px rgba(0, 0, 0, 0.16);">{{ translate('View All Coupons') }}</a>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Category wise Products -->
    <div id="section_home_categories" class="mb-2 mb-md-3 mt-2 mt-md-3">

    </div>

    <!-- Classified Product -->
    @if(get_setting('classified_product') == 1)
        @php
            $classified_products = Cache::remember('homepage_classified_products', 3600, function () {
                return \App\Models\CustomerProduct::where('status', '1')->where('published', '1')->take(6)->get();
            });
        @endphp
        @if (count($classified_products) > 0)
            <section class="mb-2 mb-md-3 mt-2 mt-md-3">
                <div class="container">
                    <!-- Top Section -->
                    <div class="d-flex mb-2 mb-md-3 align-items-baseline justify-content-between">
                        <!-- Title -->
                        <h3 class="fs-16 fs-md-20 fw-700 mb-2 mb-sm-0">
                            <span class="">{{ translate('Classified Ads') }}</span>
                        </h3>
                        <!-- Links -->
                        <div class="d-flex">
                            <a class="text-blue fs-10 fs-md-12 fw-700 hov-text-primary animate-underline-primary" href="{{ route('customer.products') }}">{{ translate('View All Products') }}</a>
                        </div>
                    </div>
                    <!-- Banner -->
                    @if (get_setting('classified_banner_image') != null || get_setting('classified_banner_image_small') != null)
                        <div class="mb-3 overflow-hidden hov-scale-img d-none d-md-block">
                            <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}" 
                                data-src="{{ uploaded_asset(get_setting('classified_banner_image')) }}" 
                                alt="{{ env('APP_NAME') }} promo" class="lazyload img-fit h-100 has-transition" 
                                onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                        </div>
                        <div class="mb-3 overflow-hidden hov-scale-img d-md-none">
                            <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}" 
                                data-src="{{ get_setting('classified_banner_image_small') != null ? uploaded_asset(get_setting('classified_banner_image_small')) : uploaded_asset(get_setting('classified_banner_image')) }}" 
                                alt="{{ env('APP_NAME') }} promo" class="lazyload img-fit h-100 has-transition" 
                                onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                        </div>
                    @endif
                    <!-- Products Section -->
                    <div class="bg-white">
                        <div class="row no-gutters border-top border-left">
                            @foreach ($classified_products as $key => $classified_product)
                                <div class="col-xl-4 col-md-6 border-right border-bottom has-transition hov-shadow-out z-1">
                                    <div class="aiz-card-box p-2 has-transition bg-white">
                                        <div class="row hov-scale-img">
                                            <div class="col-4 col-md-5 mb-3 mb-md-0">
                                                <a href="{{ route('customer.product', $classified_product->slug) }}" class="d-block overflow-hidden h-auto h-md-150px text-center">
                                                    <img class="img-fluid lazyload mx-auto has-transition"
                                                        src="{{ static_asset('assets/img/placeholder.jpg') }}"
                                                        data-src="{{ product_image($classified_product) }}"
                                                        alt="{{ $classified_product->getTranslation('name') }}"
                                                        onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                                                </a>
                                            </div>
                                            <div class="col">
                                                <h3 class="fw-400 fs-14 text-dark text-truncate-2 lh-1-4 mb-3 h-35px d-none d-sm-block">
                                                    <a href="{{ route('customer.product', $classified_product->slug) }}" class="d-block text-reset hov-text-primary">{{ $classified_product->getTranslation('name') }}</a>
                                                </h3>
                                                <div class="fs-14 mb-3">
                                                    <span class="text-secondary">{{ $classified_product->user ? $classified_product->user->name : '' }}</span><br>
                                                    <span class="fw-700 text-primary">{{ single_price($classified_product->unit_price) }}</span>
                                                </div>
                                                @if($classified_product->conditon == 'new')
                                                    <span class="badge badge-inline badge-soft-info fs-13 fw-700 p-3 text-info" style="border-radius: 20px;">{{translate('New')}}</span>
                                                @elseif($classified_product->conditon == 'used')
                                                    <span class="badge badge-inline badge-soft-warning fs-13 fw-700 p-3 text-danger" style="border-radius: 20px;">{{translate('Used')}}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @endif
    @endif
    
    <!-- Top Sellers -->
    @php
        $best_selers = Cache::remember('best_selers', 86400, function () {
            return \App\Models\Shop::where('verification_status', 1)->orderBy('num_of_sale', 'desc')->take(5)->get();
        });   
    @endphp
    @if (get_setting('vendor_system_activation') == 1)
        <section class="mb-2 mb-md-3 mt-2 mt-md-3">
            <div class="container">
                <!-- Top Section -->
                <div class="d-flex mb-2 mb-md-3 align-items-baseline justify-content-between">
                    <!-- Title -->
                    <h3 class="fs-16 fs-md-20 fw-700 mb-2 mb-sm-0">
                        <span class="pb-3">{{ translate('Top Sellers') }}</span>
                    </h3>
                    <!-- Links -->
                    <div class="d-flex">
                        <a class="text-blue fs-10 fs-md-12 fw-700 hov-text-primary animate-underline-primary" href="{{ route('sellers') }}">{{ translate('View All Sellers') }}</a>
                    </div>
                </div>
                <!-- Sellers Section -->
                <div class="aiz-carousel arrow-x-0 arrow-inactive-none" data-items="5" data-xxl-items="5" data-xl-items="4" data-lg-items="3.4" data-md-items="2.5" data-sm-items="2" data-xs-items="1.4" data-arrows="true" data-dots="false">
                    @foreach ($best_selers as $key => $seller)
                        @if ($seller->user != null)
                            <div class="carousel-box h-100 position-relative text-center border-right border-top border-bottom @if($key==0) border-left @endif has-transition hov-animate-outline">
                                <div class="position-relative px-3" style="padding-top: 2rem; padding-bottom:2rem;">
                                    <!-- Shop logo & Verification Status -->
                                    <div class="position-relative mx-auto size-100px size-md-120px">
                                        <a href="{{ route('shop.visit', $seller->slug) }}" class="d-flex mx-auto justify-content-center align-item-center size-100px size-md-120px border overflow-hidden hov-scale-img" tabindex="0" style="border: 1px solid #e5e5e5; border-radius: 50%; box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.06);">
                                            <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}"
                                                data-src="{{ uploaded_asset($seller->logo) }}"
                                                alt="{{ $seller->name }}"
                                                class="img-fit lazyload has-transition"
                                                onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                                        </a>
                                        <div class="absolute-top-right z-1 mr-md-2 mt-1 rounded-content bg-white">
                                            @if ($seller->verification_status == 1)
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24.001" height="24" viewBox="0 0 24.001 24">
                                                    <g id="Group_25929" data-name="Group 25929" transform="translate(-480 -345)">
                                                        <circle id="Ellipse_637" data-name="Ellipse 637" cx="12" cy="12" r="12" transform="translate(480 345)" fill="#fff"/>
                                                        <g id="Group_25927" data-name="Group 25927" transform="translate(480 345)">
                                                        <path id="Union_5" data-name="Union 5" d="M0,12A12,12,0,1,1,12,24,12,12,0,0,1,0,12Zm1.2,0A10.8,10.8,0,1,0,12,1.2,10.812,10.812,0,0,0,1.2,12Zm1.2,0A9.6,9.6,0,1,1,12,21.6,9.611,9.611,0,0,1,2.4,12Zm5.115-1.244a1.083,1.083,0,0,0,0,1.529l3.059,3.059a1.081,1.081,0,0,0,1.529,0l5.1-5.1a1.084,1.084,0,0,0,0-1.53,1.081,1.081,0,0,0-1.529,0L11.339,13.05,9.045,10.756a1.082,1.082,0,0,0-1.53,0Z" transform="translate(0 0)" fill="#3490f3"/>
                                                        </g>
                                                    </g>
                                                </svg>
                                            @else
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24.001" height="24" viewBox="0 0 24.001 24">
                                                    <g id="Group_25929" data-name="Group 25929" transform="translate(-480 -345)">
                                                        <circle id="Ellipse_637" data-name="Ellipse 637" cx="12" cy="12" r="12" transform="translate(480 345)" fill="#fff"/>
                                                        <g id="Group_25927" data-name="Group 25927" transform="translate(480 345)">
                                                        <path id="Union_5" data-name="Union 5" d="M0,12A12,12,0,1,1,12,24,12,12,0,0,1,0,12Zm1.2,0A10.8,10.8,0,1,0,12,1.2,10.812,10.812,0,0,0,1.2,12Zm1.2,0A9.6,9.6,0,1,1,12,21.6,9.611,9.611,0,0,1,2.4,12Zm5.115-1.244a1.083,1.083,0,0,0,0,1.529l3.059,3.059a1.081,1.081,0,0,0,1.529,0l5.1-5.1a1.084,1.084,0,0,0,0-1.53,1.081,1.081,0,0,0-1.529,0L11.339,13.05,9.045,10.756a1.082,1.082,0,0,0-1.53,0Z" transform="translate(0 0)" fill="red"/>
                                                        </g>
                                                    </g>
                                                </svg>
                                            @endif
                                        </div>
                                    </div>
                                    <!-- Shop name -->
                                    <h2 class="fs-14 fw-700 text-dark text-truncate-2 h-40px mt-3 mt-md-4 mb-0 mb-md-3">
                                        <a href="{{ route('shop.visit', $seller->slug) }}" class="text-reset hov-text-primary" tabindex="0">{{ $seller->name }}</a>
                                    </h2>
                                    <!-- Shop Rating -->
                                    <div class="rating rating-mr-1 text-dark mb-3">
                                        {{ renderStarRating($seller->rating) }}
                                        <span class="opacity-60 fs-14">({{ $seller->num_of_reviews }}
                                            {{ translate('Reviews') }})</span>
                                    </div>
                                    <!-- Visit Button -->
                                    <a href="{{ route('shop.visit', $seller->slug) }}" class="btn-visit">
                                        <span class="circle" aria-hidden="true">
                                            <span class="icon arrow"></span>
                                        </span>
                                        <span class="button-text">{{ translate('Visit Store') }}</span>
                                    </a>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Banner Section 2 -->
    @if (get_setting('home_banner2_images') != null)
    <div class="mb-2 mb-md-3 mt-2 mt-md-3">
        <div class="container">
            @php
                $banner_2_imags = json_decode(get_setting('home_banner2_images'));
                $data_md = count($banner_2_imags) >= 2 ? 2 : 1;
            @endphp
            <div class="aiz-carousel gutters-16 overflow-hidden arrow-inactive-none arrow-dark arrow-x-15" data-items="{{ count($banner_2_imags) }}" data-xxl-items="{{ count($banner_2_imags) }}" data-xl-items="{{ count($banner_2_imags) }}" data-lg-items="{{ $data_md }}" data-md-items="{{ $data_md }}" data-sm-items="1" data-xs-items="1" data-arrows="true" data-dots="false">
                @foreach ($banner_2_imags as $key => $value)
                    <div class="carousel-box overflow-hidden hov-scale-img">
                        @php $banner2_link = json_decode(get_setting('home_banner2_links'), true)[$key] ?? '#'; @endphp
                        <a href="{{ (!$banner2_link || $banner2_link === '#') ? '#' : url($banner2_link) }}" class="d-block text-reset overflow-hidden">
                            <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}" data-src="{{ uploaded_asset($value) }}" 
                            alt="{{ env('APP_NAME') }} promo" class="img-fluid lazyload w-100 has-transition" onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
    
    <!-- Top Brands -->
    @if (get_setting('top_brands') != null)
        <section class="mb-2 mb-md-3 mt-2 mt-md-3">
            <div class="container">
                <!-- Top Section -->
                <div class="mb-2 mb-md-3">
                    <!-- Eyebrow label -->
                    <div class="d-flex align-items-center mb-1">
                        <span class="d-inline-block bg-primary mr-2" style="width:28px;height:3px;border-radius:2px;"></span>
                        <span class="text-primary fw-700 fs-12 text-uppercase" style="letter-spacing:2px;">{{ translate('Trusted Names') }}</span>
                    </div>
                    <!-- Title + Links -->
                    <div class="d-flex align-items-end justify-content-between">
                        <div>
                            <h2 class="fw-700 text-dark text-uppercase mb-1 fs-20 fs-md-24">{{ translate('Top Brands') }}</h2>
                            <p class="text-secondary fs-13 mb-0">{{ translate('Shop from brands you know and trust') }}</p>
                        </div>
                        <!-- Links -->
                        <div class="d-flex flex-shrink-0 ml-3">
                            <a class="text-blue fs-10 fs-md-12 fw-700 hov-text-primary animate-underline-primary" href="{{ route('brands.all') }}">{{ translate('View All Brands') }}</a>
                        </div>
                    </div>
                </div>
                <!-- Brands Section -->
                <div class="row row-cols-xxl-6 row-cols-xl-6 row-cols-lg-4 row-cols-md-4 row-cols-2 gutters-8">
                    @php
                        $top_brands = json_decode(get_setting('top_brands'));
                        $top_brands_map = Cache::remember('homepage_top_brands', 3600, function () use ($top_brands) {
                            return \App\Models\Brand::whereIn('id', $top_brands)->get()->keyBy('id');
                        });
                    @endphp
                    @foreach ($top_brands as $value)
                        @php $brand = $top_brands_map->get($value); @endphp
                        @if ($brand != null)
                            <div class="col mb-4">
                                <a href="{{ route('products.brand', $brand->slug) }}"
                                   class="d-flex flex-column align-items-center justify-content-center text-reset bg-white border rounded shadow-sm h-100 p-3 hov-shadow-out has-transition">
                                    <span class="d-flex align-items-center justify-content-center w-100" style="height:70px;">
                                        <img src="{{ uploaded_asset($brand->logo) }}" class="lazyload mw-100 has-transition" style="max-height:60px;object-fit:contain;"
                                            alt="{{ $brand->getTranslation('name') }}" onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                                    </span>
                                    <p class="text-center text-dark fs-12 fs-md-14 fw-700 mt-2 mb-0">{{ $brand->getTranslation('name') }}</p>
                                </a>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Buy With Confidence -->
    <section class="mt-4 mt-md-5">
        <div class="container">
            <div class="bg-light rounded p-4 p-md-5">
                <!-- Heading -->
                <div class="d-flex align-items-center mb-2">
                    <span class="d-inline-block bg-primary mr-2" style="width:28px;height:3px;border-radius:2px;"></span>
                    <span class="text-primary fw-700 fs-12 text-uppercase" style="letter-spacing:2px;">{{ translate("Why Steve's") }}</span>
                </div>
                <h2 class="fw-700 text-dark text-uppercase mb-2 fs-20 fs-md-24">{{ translate('Buy With Confidence') }}</h2>
                <p class="text-dark fs-14 mb-4 mb-md-3">{{ translate("40 years of getting it right. Here's how we make sure you get the right part, every time.") }}</p>

                <!-- Feature cards -->
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 gutters-16">
                    @php
                        $confidence_features = [
                            ['icon' => 'la-box',           'title' => 'Fitment Guarantee', 'text' => 'Enter your VIN or vehicle specs and we show only parts that fit. Wrong part? We cover return shipping.'],
                            ['icon' => 'la-shipping-fast',  'title' => 'Fast Shipping',     'text' => '5 distribution centers coast-to-coast. Most orders arrive in 1–3 business days. Free over $99.'],
                            ['icon' => 'la-undo-alt',       'title' => '30-Day Returns',    'text' => "Parts don't fit or change your mind? Return within 30 days. No restocking fee on most items."],
                            ['icon' => 'la-wrench',         'title' => 'Mechanic Tested',   'text' => 'Every brand we carry is vetted by ASE-certified technicians. No junk, no knock-offs, no surprises.'],
                        ];
                    @endphp
                    @foreach ($confidence_features as $feature)
                        <div class="col mb-3">
                            <div class="bg-white border rounded h-100 text-center px-3 py-4 px-md-4">
                                <i class="las {{ $feature['icon'] }} text-primary d-block mb-3" style="font-size:36px;" aria-hidden="true"></i>
                                <h5 class="fw-700 text-dark text-uppercase fs-14 fs-md-16 mb-3">{{ translate($feature['title']) }}</h5>
                                <p class="text-dark fs-13 mb-0">{{ translate($feature['text']) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Not sure what fits -->
                @php $confidence_phone = get_setting('helpline_number') ?: '1-800-555-AUTO'; @endphp
                <div class="bg-white border rounded mt-3 p-3 p-md-4 d-flex flex-column flex-md-row align-items-md-center">
                    <div class="d-flex align-items-center mb-3 mb-md-0 mr-md-4 flex-shrink-0">
                        <i class="las la-search text-primary mr-2" style="font-size:26px;" aria-hidden="true"></i>
                        <span class="fw-700 text-dark text-uppercase fs-14 fs-md-16">{{ translate('Not Sure What Fits?') }}</span>
                    </div>
                    <p class="text-dark fs-14 mb-3 mb-md-0 mr-md-4">{{ translate("Call our parts hotline with your VIN and a real mechanic will match you. We read the diagrams so you don't have to.") }}</p>
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $confidence_phone) }}" class="btn btn-primary fw-700 text-uppercase fs-12 px-3 ml-md-auto flex-shrink-0">{{ $confidence_phone }}</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Leading Brands, Real Reviews -->
    <section class="mt-4 mt-md-5 mb-4 mb-md-5">
        <div class="container">
            <!-- Heading -->
            <div class="d-flex align-items-center mb-2">
                <span class="d-inline-block bg-primary mr-2" style="width:28px;height:3px;border-radius:2px;"></span>
                <span class="text-primary fw-700 fs-12 text-uppercase" style="letter-spacing:2px;">{{ translate('Trusted Brands') }}</span>
            </div>
            <h2 class="fw-700 text-dark text-uppercase mb-2 fs-20 fs-md-24">{{ translate('Leading Brands, Real Reviews') }}</h2>
            <p class="text-dark fs-14 mb-4 mb-md-3">{{ translate('We carry the brands you trust. See what real customers are saying.') }}</p>

            <!-- Review cards -->
            <div class="row row-cols-1 row-cols-md-3 gutters-16">
                @php
                    $customer_reviews = [
                        ['stars' => 5, 'text' => 'Ordered brake rotors on Sunday evening, arrived Tuesday morning. Fit perfectly on my F-150. Saved $120 vs. the dealer.', 'name' => 'Mike R.', 'meta' => 'Ford F-150 Owner, Austin TX'],
                        ['stars' => 5, 'text' => 'The vehicle finder saved me from buying the wrong alternator. Customer service even sent a diagram to confirm. Will be back.', 'name' => 'Denise K.', 'meta' => 'Honda Civic, Chicago IL'],
                        ['stars' => 4, 'text' => "I run a small shop and Steve's is my go-to for belts, filters, and fluids. Consistent stock, fair pricing, never had a fitment issue.", 'name' => 'Luis M.', 'meta' => 'LM Auto Repair, Phoenix AZ'],
                    ];
                @endphp
                @foreach ($customer_reviews as $review)
                    <div class="col mb-3">
                        <div class="bg-white border rounded h-100 p-4">
                            <div class="mb-3" style="color:#f5a623;">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="{{ $i <= $review['stars'] ? 'las' : 'lar' }} la-star fs-16" aria-hidden="true"></i>
                                @endfor
                            </div>
                            <p class="text-dark fs-14 font-italic mb-3">"{{ translate($review['text']) }}"</p>
                            <p class="mb-0 fs-14"><span class="fw-700 text-dark">{{ $review['name'] }}</span> <span class="text-dark">— {{ $review['meta'] }}</span></p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

@endsection

@section('script')
    <script>
        $(document).ready(function(){
            $.post('{{ route('home.section.featured') }}', {_token:'{{ csrf_token() }}'}, function(data){
                $('#section_featured').html(data);
                AIZ.plugins.slickCarousel();
            });
            $.post('{{ route('home.section.best_selling') }}', {_token:'{{ csrf_token() }}'}, function(data){
                $('#section_best_selling').html(data);
                AIZ.plugins.slickCarousel();
            });
            @if (Route::has('home.section.auction_products'))
            $.post('{{ route('home.section.auction_products') }}', {_token:'{{ csrf_token() }}'}, function(data){
                $('#auction_products').html(data);
                AIZ.plugins.slickCarousel();
            });
            @endif
            $.post('{{ route('home.section.home_categories') }}', {_token:'{{ csrf_token() }}'}, function(data){
                $('#section_home_categories').html(data);
                AIZ.plugins.slickCarousel();
            });
            $.post('{{ route('home.section.best_sellers') }}', {_token:'{{ csrf_token() }}'}, function(data){
                $('#section_best_sellers').html(data);
                AIZ.plugins.slickCarousel();
            });

            // Vehicle Finder — cascading Year -> Make -> Model (searchable selectpickers)
            var vfMake = $('#vf_make'), vfModel = $('#vf_model');
            function vfReset($sel, placeholder){
                $sel.prop('disabled', true).html('<option value="">'+placeholder+'</option>');
                if ($sel.data('selectpicker')) { $sel.selectpicker('refresh'); }
            }
            function vfFill($sel, items){
                $.each(items, function(i, v){ $sel.append($('<option>').val(v).text(v)); });
                $sel.prop('disabled', false);
                if ($sel.data('selectpicker')) { $sel.selectpicker('refresh'); }
            }
            $('#vf_year').on('change', function(){
                var year = $(this).val();
                vfReset(vfMake, '{{ translate('Make') }}');
                vfReset(vfModel, '{{ translate('Model') }}');
                if(!year) return;
                $.get('{{ route('vehicle.makes') }}', {year: year}, function(makes){ vfFill(vfMake, makes); });
            });
            $('#vf_make').on('change', function(){
                var year = $('#vf_year').val(), make = $(this).val();
                vfReset(vfModel, '{{ translate('Model') }}');
                if(!make) return;
                $.get('{{ route('vehicle.models.filtered') }}', {year: year, make: make}, function(models){ vfFill(vfModel, models); });
            });
        });
    </script>
@endsection
