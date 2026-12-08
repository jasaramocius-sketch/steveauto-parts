<style>
    /* Fixed-height gallery: tall/narrow photos (e.g. belts) used to stretch the
       page because each slide took the image's natural height. The photo is
       now fitted inside the box, never cropped or distorted. */
    .product-gallery .carousel-box {
        height: 450px;
        display: flex !important;
        align-items: center;
        justify-content: center;
        background: #fff;
    }
    .product-gallery .carousel-box img {
        max-width: 100%;
        max-height: 100%;
        width: auto;
        object-fit: contain;
    }
    .product-gallery-thumb .carousel-box img { object-fit: contain; }
    @media (max-width: 767.98px) {
        .product-gallery .carousel-box { height: 320px; }
    }
</style>
<div class="sticky-top z-3 row gutters-10">
    <!-- Gallery Images -->
    <div class="col-12">
        <div class="aiz-carousel product-gallery arrow-inactive-transparent arrow-lg-none"
            data-nav-for='.product-gallery-thumb' data-fade='true' data-arrows='true'>
            @foreach ($galleryImages as $key => $image)
                <div class="carousel-box img-zoom rounded-0">
                    <img class="img-fluid h-auto lazyload mx-auto"
                        src="{{ static_asset('assets/img/placeholder.jpg') }}"
                        data-src="{{ product_asset($image) }}"
                        onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                </div>
            @endforeach
        </div>
    </div>
    <!-- Thumbnail Images -->
    <div class="col-12 mt-3 d-none d-lg-block">
        <div class="aiz-carousel product-gallery-thumb" data-items='7' data-nav-for='.product-gallery'
            data-focus-select='true' data-arrows='true' data-vertical='false' data-auto-height='true'>
            @foreach ($galleryImages as $key => $image)
                <div class="carousel-box c-pointer rounded-0">
                    <img class="lazyload mw-100 size-60px mx-auto border p-1"
                        src="{{ static_asset('assets/img/placeholder.jpg') }}"
                        data-src="{{ product_asset($image) }}"
                        onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                </div>
            @endforeach
        </div>
    </div>


</div>
