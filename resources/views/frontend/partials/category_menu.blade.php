<div class="aiz-category-menu bg-white rounded-0 border-top" id="category-sidebar" style="width:270px;">
    @php
        $palette = ['#FB8C00','#43A047','#1E88E5','#8E24AA','#E53935','#00ACC1','#5E35B1','#3949AB','#039BE5','#7CB342'];

        // Line-icon for each category. Exact slug first, then keyword match on the
        // name, then a generic fallback — so renamed / future categories still get
        // a sensible icon.
        $cat_icon_by_slug = [
            'brake'                            => 'la-compact-disc',
            'engine'                           => 'la-cogs',
            'belts-and-cooling'                => 'la-fan',
            'steering'                         => 'la-dharmachakra',
            'suspension'                       => 'la-car-crash',
            'driveline-and-axles'              => 'la-cog',
            'transfer-case'                    => 'la-cog',
            'transmission'                     => 'la-cogs',
            'air-and-fuel-delivery'            => 'la-gas-pump',
            'ignition'                         => 'la-bolt',
            'electrical-charging-and-starting' => 'la-bolt',
            'electrical-lighting-and-body'     => 'la-lightbulb',
            'body'                             => 'la-car-side',
            'hvac'                             => 'la-snowflake',
            'emission-control'                 => 'la-smog',
            'accessories-and-fluids'           => 'la-oil-can',
            'tools-and-equipment'              => 'la-tools',
            'hardware-and-service-supplies'    => 'la-wrench',
            'wiper-and-washer'                 => 'la-tint',
        ];
        $cat_icon_keywords = [
            'brake' => 'la-compact-disc', 'engine' => 'la-cogs', 'cool' => 'la-fan',
            'belt' => 'la-fan', 'radiator' => 'la-fan', 'steer' => 'la-dharmachakra',
            'suspension' => 'la-car-crash', 'shock' => 'la-car-crash', 'strut' => 'la-car-crash',
            'spring' => 'la-car-crash', 'drive' => 'la-cog', 'axle' => 'la-cog',
            'differential' => 'la-cog', 'transmission' => 'la-cogs', 'gear' => 'la-cogs',
            'fuel' => 'la-gas-pump', 'air' => 'la-gas-pump', 'ignit' => 'la-bolt',
            'spark' => 'la-bolt', 'electric' => 'la-bolt', 'charg' => 'la-bolt',
            'batter' => 'la-bolt', 'light' => 'la-lightbulb', 'lamp' => 'la-lightbulb',
            'body' => 'la-car-side', 'door' => 'la-car-side', 'hood' => 'la-car-side',
            'hvac' => 'la-snowflake', 'heat' => 'la-snowflake', 'climate' => 'la-snowflake',
            'emission' => 'la-smog', 'exhaust' => 'la-smog', 'fluid' => 'la-oil-can',
            'oil' => 'la-oil-can', 'lubric' => 'la-oil-can', 'tool' => 'la-tools',
            'hardware' => 'la-wrench', 'fasten' => 'la-wrench', 'service' => 'la-wrench',
            'wiper' => 'la-tint', 'wash' => 'la-tint', 'water' => 'la-tint',
        ];
    @endphp
    <ul class="list-unstyled categories no-scrollbar mb-0 text-left">
        @foreach (Cache::remember('homepage_category_menu_v5', 3600, function () {
            // Surface the categories that actually have visible (status=1, has image,
            // has stock, has price) products first. Tiebreak by id (ASC).
            $productCounts = \DB::table('products')
                ->select('category_id', \DB::raw('COUNT(*) AS cnt'))
                ->where('status', 1)
                ->whereNotNull('main_image')
                ->where('main_image', '!=', '')
                ->where('vendor_stock', '>', 0)
                ->where('unit_price', '>', 0)
                ->groupBy('category_id');
            return \App\Models\Category::select('categories.*')
                ->leftJoinSub($productCounts, 'pcnt', 'pcnt.category_id', '=', 'categories.id')
                ->whereNull('categories.parent_id')
                ->orderByRaw('COALESCE(pcnt.cnt, 0) DESC')
                ->orderBy('categories.id', 'asc')
                ->limit(10)
                ->get();
        }) as $key => $category)
            @php
                $cname = $category->getTranslation('name');
                $has_icon = !empty($category->icon);
                $color = $palette[$category->id % count($palette)];

                // Resolve the line-icon: exact slug → keyword on name → fallback.
                $cat_icon = $cat_icon_by_slug[$category->slug] ?? null;
                if (!$cat_icon) {
                    $needle = strtolower($cname . ' ' . $category->slug);
                    foreach ($cat_icon_keywords as $kw => $ic) {
                        if (strpos($needle, $kw) !== false) { $cat_icon = $ic; break; }
                    }
                }
                $cat_icon = $cat_icon ?? 'la-car';
            @endphp
            @php
                $cm_counts = category_product_counts();
                $cm_count  = (int) ($cm_counts[$category->id] ?? 0);
            @endphp
            <li class="category-nav-element border border-top-0" data-id="{{ $category->id }}">
                <a href="{{ route('products.category', $category->slug) }}" class="text-truncate text-dark px-4 fs-14 d-block hov-column-gap-1">
                    @if ($has_icon)
                        <img class="cat-image lazyload mr-2 opacity-60"
                            src="{{ static_asset('assets/img/placeholder.jpg') }}"
                            data-src="{{ product_asset($category->icon) }}"
                            width="16"
                            alt="{{ $cname }}"
                            onerror="this.onerror=null;this.style.display='none';">
                    @else
                        <i class="las {{ $cat_icon }} mr-2"
                           style="width:18px;font-size:18px;line-height:1;text-align:center;color:{{ $color }};vertical-align:middle;"
                           aria-hidden="true"></i>
                    @endif
                    <span class="cat-name has-transition">{{ $cname }}</span>
                    @if ($cm_count > 0)
                        <span class="ml-1 text-secondary fs-12">({{ $cm_count }})</span>
                    @endif
                </a>
                @if(count(Cache::remember('cat_children_' . $category->id, 3600, function () use ($category) { return \App\Utility\CategoryUtility::get_immediate_children_ids($category->id); }))>0)
                    <div class="sub-cat-menu c-scrollbar-light border p-4 shadow-none">
                        <div class="c-preloader text-center absolute-center">
                            <i class="las la-spinner la-spin la-3x opacity-70"></i>
                        </div>
                    </div>
                @endif
            </li>
        @endforeach
    </ul>
</div>
