{{-- Grid + list of every category. Rendered once and cached by HomeController::all_categories(). --}}
@php $palette = ['#FB8C00','#43A047','#1E88E5','#8E24AA','#E53935','#00ACC1','#5E35B1','#3949AB','#039BE5','#7CB342']; @endphp
        <!-- ============== GRID VIEW ============== -->
        <section id="view-grid" class="mb-4 mb-md-5">
            <div class="container">
                <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 gutters-16">
                    @foreach ($categories as $cat)
                        @php
                            $cname = $cat->getTranslation('name');
                            $href  = route('products.category', $cat->slug);
                            $color = $palette[$cat->id % count($palette)];
                        @endphp
                        <div class="col mb-3 cat-card-wrap" data-name="{{ strtolower($cname) }}">
                            <a href="{{ $href }}" class="ap-cat-card" title="{{ $cname }}">
                                <div class="ap-cat-banner">
                                    @if (!empty($cat->banner))
                                        <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}"
                                             data-src="{{ product_asset($cat->banner) }}"
                                             alt="{{ $cname }}"
                                             class="lazyload"
                                             onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                                    @else
                                        <div class="ap-cat-letter" style="background-color: {{ $color }};">
                                            {{ strtoupper(substr($cname, 0, 1)) }}
                                        </div>
                                    @endif
                                </div>
                                <div class="ap-cat-body">
                                    <div class="ap-cat-name">{{ $cname }}</div>
                                    <div class="ap-cat-meta">
                                        <span><strong>{{ $cat->total_count }}</strong> {{ translate('products') }}</span>
                                        @if ($cat->subcategory_count > 0)
                                            <span><strong>{{ $cat->subcategory_count }}</strong> {{ translate('sub-categories') }}</span>
                                        @endif
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- ============== LIST VIEW ============== -->
        <section id="view-list" class="mb-4 mb-md-5 d-none">
            <div class="container">
                @foreach ($categories as $cat)
                    @php
                        $cname = $cat->getTranslation('name');
                        $color = $palette[$cat->id % count($palette)];
                        $children = $by_parent[$cat->id] ?? [];
                    @endphp
                    <div class="ap-list-section cat-card-wrap" data-name="{{ strtolower($cname) }}">
                        <div class="ap-list-header">
                            <div class="ap-list-thumb">
                                @if (!empty($cat->banner))
                                    <img src="{{ product_asset($cat->banner) }}" alt="{{ $cname }}">
                                @else
                                    <div class="ap-cat-letter" style="background-color: {{ $color }};">{{ strtoupper(substr($cname, 0, 1)) }}</div>
                                @endif
                            </div>
                            <a href="{{ route('products.category', $cat->slug) }}" class="ap-list-title">{{ $cname }}</a>
                            <span class="ap-list-count">{{ $cat->total_count }} {{ translate('products') }}</span>
                        </div>
                        @if (count($children) > 0)
                            <div class="ap-list-children">
                                @foreach ($children as $child)
                                    @php $grand = $by_parent[$child->id] ?? []; @endphp
                                    <div class="ap-list-child">
                                        <h6>
                                            <a href="{{ route('products.category', $child->slug) }}" class="text-reset">{{ $child->getTranslation('name') }}</a>
                                        </h6>
                                        @if (count($grand) > 0)
                                            <ul class="@if (count($grand) > 5) collapsed @endif">
                                                @foreach ($grand as $gc)
                                                    <li><a href="{{ route('products.category', $gc->slug) }}" class="text-reset">{{ $gc->getTranslation('name') }}</a></li>
                                                @endforeach
                                            </ul>
                                            @if (count($grand) > 5)
                                                <a class="show-hide-cetegoty">{{ translate('More') }} <i class="las la-angle-down"></i></a>
                                            @endif
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>

