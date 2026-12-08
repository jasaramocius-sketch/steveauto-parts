<div class="py-2 reviews-area">
    <ul class="list-group list-group-flush">
        @foreach ($reviews as $key => $review)
            @if ($review->user != null)
                <li class="media list-group-item d-flex px-3 px-md-4 py-2 border-0">
                    <!-- Review User Image -->
                    <span class="mr-2 flex-shrink-0" style="width:40px;height:40px;border-radius:50%;overflow:hidden;display:inline-block;">
                        @if ($review->user->avatar_original != null)
                            <img class="lazyload img-fit h-100 w-100"
                                src="{{ static_asset('assets/img/placeholder.jpg') }}"
                                onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';"
                                data-src="{{ uploaded_asset($review->user->avatar_original) }}">
                        @else
                            <span class="d-flex align-items-center justify-content-center h-100 w-100 text-white fw-700 fs-14"
                                style="background: {{ name_to_color($review->user->name) }};">{{ name_initial($review->user->name) }}</span>
                        @endif
                    </span>
                    <div class="media-body text-left">
                        <!-- Review User Name + Date (one line) -->
                        <div class="mb-0">
                            <span class="fs-14 fw-600">{{ $review->user->name }}</span>
                            <span class="opacity-60 fs-12 ml-2">{{ date('d-m-Y', strtotime($review->created_at)) }}</span>
                        </div>
                        <!-- Review ratting -->
                        <span class="rating rating-mr-1" style="font-size:12px;">
                            @for ($i = 0; $i < $review->rating; $i++)
                                <i class="las la-star active"></i>
                            @endfor
                            @for ($i = 0; $i < 5 - $review->rating; $i++)
                                <i class="las la-star"></i>
                            @endfor
                        </span>
                        <!-- Review Comment -->
                        <p class="comment-text mt-1 mb-0 fs-14">
                            {{ $review->comment }}
                        </p>
                        <!-- Review Images -->
                        <div class="spotlight-group d-flex flex-wrap">
                            @if($review->photos != null)
                                @foreach (explode(',', $review->photos) as $photo)
                                <a class="spotlight mr-2 mr-md-3 mb-2 mb-md-3 size-60px size-md-90px border overflow-hidden has-transition hov-scale-img hov-border-primary" href="{{ uploaded_asset($photo) }}">
                                    <img class="img-fit h-100 lazyload has-transition"
                                            src="{{ static_asset('assets/img/placeholder.jpg') }}"
                                            data-src="{{ uploaded_asset($photo) }}"
                                            onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                                </a>
                                @endforeach
                            @endif
                        </div>
                        <!-- Variation -->
                        @php
                            $OrderDetail = \App\Models\OrderDetail::with(['order' => function ($q) use($review) {
                                                $q->where('user_id', $review->user_id);
                                            }])->where('product_id', $review->product_id)->where('delivery_status', 'delivered')->first();
                        @endphp
                        @if ($OrderDetail && $OrderDetail->variation)
                            <small class="text-secondary fs-12">{{ translate('Variation :') }} {{ $OrderDetail->variation }}</small>
                        @endif
                    </div>
                </li>
            @endif
        @endforeach
    </ul>

    @if (count($reviews) <= 0)
        <div class="text-center fs-18 opacity-70">
            {{ translate('There have been no reviews for this product yet.') }}
        </div>
    @endif
    
    <!-- Pagination -->
    <div class="aiz-pagination product-reviews-pagination py-2 px-4 d-flex justify-content-end">
        {{ $reviews->links() }}
    </div>
</div>
