@php
    $cat_map = Cache::remember('categories_by_id', 3600, function () {
        return \App\Models\Category::all()->keyBy('id');
    });
    $cat_counts = category_product_counts();
@endphp
<div class="card-columns">
    @foreach (\App\Utility\CategoryUtility::get_immediate_children_ids($category->id) as $key => $first_level_id)
        @php
            $l1 = $cat_map[$first_level_id] ?? null;
            if (!$l1) continue;
            $l1_count = (int) ($cat_counts[$first_level_id] ?? 0);
            if ($l1_count === 0) continue;
        @endphp
        <div class="card shadow-none border-0">
            <ul class="list-unstyled mb-3">
                <li class="fs-14 fw-700 mb-3">
                    <a class="text-reset hov-text-primary" href="{{ route('products.category', $l1->slug) }}">
                        {{ $l1->getTranslation('name') }}
                        <span class="text-secondary fs-12 fw-400">({{ $l1_count }})</span>
                    </a>
                </li>
            </ul>
        </div>
    @endforeach
</div>
