@php
$best_selling_products = Cache::remember('best_selling_products_v4', 86400, function () {
    // No sales-count column in the current schema — reuse newest visible
    // products as "Best Sellers" (same substitution HomeController::index()
    // uses for today's deal / newest products).
    return filter_products(\App\Models\Product::query())
        ->latest()
        ->limit(15)
        ->get();
});
@endphp


@if (get_setting('best_selling') == 1 && count($best_selling_products) > 0)
    <section class="mb-2 mb-md-3 mt-2 mt-md-3">
        <div class="container">
            <!-- Top Section -->
            <div class="mb-2 mb-md-3">
                <!-- Eyebrow label -->
                <div class="d-flex align-items-center mb-1">
                    <span class="d-inline-block bg-primary mr-2" style="width:28px;height:3px;border-radius:2px;"></span>
                    <span class="text-primary fw-700 fs-12 text-uppercase" style="letter-spacing:2px;">{{ translate('Top Picks') }}</span>
                </div>
                <!-- Title + Links -->
                <div class="d-flex align-items-end justify-content-between">
                    <div>
                        <h2 class="fw-700 text-dark text-uppercase mb-1 fs-20 fs-md-24">{{ translate('Best Sellers') }}</h2>
                        <p class="text-secondary fs-13 mb-0">{{ translate('What other mechanics and DIYers are buying right now') }}</p>
                    </div>
                    <!-- Links -->
                    <div class="d-flex flex-shrink-0 ml-3">
                        <a type="button" class="arrow-prev slide-arrow link-disable text-secondary mr-2" onclick="clickToSlide('slick-prev','section_best_selling')"><i class="las la-angle-left fs-20 fw-600"></i></a>
                        <a type="button" class="arrow-next slide-arrow text-secondary ml-2" onclick="clickToSlide('slick-next','section_best_selling')"><i class="las la-angle-right fs-20 fw-600"></i></a>
                    </div>
                </div>
            </div>
            <!-- Product Section -->
            <div class="px-sm-3">
                <div class="aiz-carousel sm-gutters-16 arrow-none" data-items="6" data-xl-items="5" data-lg-items="4"  data-md-items="3" data-sm-items="2" data-xs-items="2" data-arrows='true' data-infinite='false'>
                    @foreach ($best_selling_products as $key => $product)
                        <div class="carousel-box px-3 position-relative has-transition hov-animate-outline border-right border-top border-bottom @if($key == 0) border-left @endif">
                            @include('frontend.partials.product_box_1',['product' => $product])
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif
