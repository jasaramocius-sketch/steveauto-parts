<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Search;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Color;
use App\Models\Shop;
use App\Models\Attribute;
use App\Models\AttributeCategory;
use App\Models\VahicalDetail;
use App\Utility\CategoryUtility;
use DB;
use Cache;

class SearchController extends Controller
{
/*
public function index(Request $request, $category_id = null, $brand_id = null)
    {
        $query = $request->keyword;
        $sort_by = $request->sort_by;
        $min_price = $request->min_price;
        $max_price = $request->max_price;
        $seller_id = $request->seller_id;
        $attributes = Attribute::all();
        $selected_attribute_values = array();
        $colors = Color::all();
        $selected_color = null;

        // Vehicle filter values
        $selected_year = $request->vehicle_year;
        $selected_make = $request->vehicle_make;
        $selected_model = $request->vehicle_model;

        $conditions = ['published' => 1];

        if ($brand_id != null) {
            $conditions = array_merge($conditions, ['brand_id' => $brand_id]);
        } elseif ($request->brand != null) {
            $brand_id = (Brand::where('slug', $request->brand)->first() != null) ? Brand::where('slug', $request->brand)->first()->id : null;
            $conditions = array_merge($conditions, ['brand_id' => $brand_id]);
        }

        $products = Product::where($conditions)
            ->where('vendorstock', '<>', 0)
            ->whereNotNull('images')
            ->whereNotIn('images', ['', '[]', 'null']);

        if ($category_id != null) {
            $category_ids = CategoryUtility::children_ids($category_id);
            $category_ids[] = $category_id;

            $products->whereIn('category_id', $category_ids);

            $attribute_ids = AttributeCategory::whereIn('category_id', $category_ids)->pluck('attribute_id')->toArray();
            $attributes = Attribute::whereIn('id', $attribute_ids)->get();
        }

        if ($min_price != null && $max_price != null) {
            $products->whereRaw(commission_price_sql() . ' BETWEEN ? AND ?', [$min_price, $max_price]);
        }

        if ($query != null) {
            $searchController = new SearchController;
            $searchController->store($request);

            // Use FULLTEXT search instead of LIKE for speed
            $ftQuery = '+' . implode('* +', explode(' ', trim($query))) . '*';
            $products->whereRaw('MATCH(name, tags) AGAINST(? IN BOOLEAN MODE)', [$ftQuery]);
        }

        // Vehicle Year/Make/Model filter using product_vehicle table
        if ($selected_year || $selected_make || $selected_model) {
            // Build vehicle query
            $vehicleQuery = DB::table('vahicaldetail');
            if ($selected_year) $vehicleQuery->where('YearID', $selected_year);
            if ($selected_make) $vehicleQuery->where('MakeName', $selected_make);
            if ($selected_model) $vehicleQuery->where('ModelName', $selected_model);
            $bvIds = $vehicleQuery->distinct()->pluck('BaseVehicleID')->toArray();

            if (count($bvIds) > 0) {
                if (count($bvIds) <= 100) {
                    $products->whereRaw(
                        'products.slug IN (SELECT DISTINCT slug COLLATE utf8mb4_general_ci FROM product_vehicle WHERE base_vehicle_id IN (' . implode(',', array_map('intval', $bvIds)) . '))'
                    );
                } else {
                    DB::statement('CREATE TEMPORARY TABLE tmp_vehicle_products (slug VARCHAR(255) PRIMARY KEY)');
                    foreach (array_chunk($bvIds, 1000) as $chunk) {
                        DB::statement(
                            'INSERT IGNORE INTO tmp_vehicle_products SELECT DISTINCT slug FROM product_vehicle WHERE base_vehicle_id IN (' . implode(',', $chunk) . ')'
                        );
                    }
                    $products->whereRaw('products.slug COLLATE utf8mb4_general_ci IN (SELECT slug FROM tmp_vehicle_products)');
                }
            } else {
                $products->whereRaw('1 = 0');
            }
        }

        switch ($sort_by) {
            case 'newest':
                $products->orderBy('created_at', 'desc');
                break;
            case 'oldest':
                $products->orderBy('created_at', 'asc');
                break;
            case 'price-asc':
                $products->orderByRaw(commission_price_sql() . ' asc');
                break;
            case 'price-desc':
                $products->orderByRaw(commission_price_sql() . ' desc');
                break;
            default:
                // Skip ORDER BY when FULLTEXT search is active — sorting 264K+ rows is slow
                // FULLTEXT returns results in relevance order by default
                if ($query == null) {
                    $products->orderBy('id', 'desc');
                }
                break;
        }

        if ($request->has('color') ) {
            $str = '"' . $request->color . '"';
            $products->where('colors', 'like', '%' . $str . '%');
            $selected_color = $request->color;
        }

        if ($request->has('selected_attribute_values')) {
            $selected_attribute_values = $request->selected_attribute_values;
            $products->where(function ($query) use ($selected_attribute_values) {
                foreach ($selected_attribute_values as $key => $value) {
                    $str = '"' . $value . '"';

                    $query->orWhere('choice_options', 'like', '%' . $str . '%');
                }
            });
        }

        $products = filter_products($products)->with('taxes')->paginate(24)->appends(request()->query());

        // Filter out attributes that have no values
        $attributes = $attributes->filter(function ($attribute) {
            return $attribute->attribute_values->count() > 0;
        });

        // Vehicle Year/Make/Model data from vahicaldetail table (cached)
        $vehicle_years = Cache::remember('vehicle_years', 86400, function () {
            return VahicalDetail::select('YearID')->distinct()->orderBy('YearID', 'desc')->pluck('YearID');
        });
        $vehicle_makes = Cache::remember('vehicle_makes', 86400, function () {
            return VahicalDetail::select('MakeName')->distinct()->orderBy('MakeName', 'asc')->pluck('MakeName');
        });

        return view('frontend.product_listing', compact(
            'products', 'query', 'category_id', 'brand_id', 'sort_by', 'seller_id',
            'min_price', 'max_price', 'attributes', 'selected_attribute_values',
            'colors', 'selected_color', 'selected_year', 'selected_make', 'selected_model',
            'vehicle_years', 'vehicle_makes'
        ));
    }

    */

    public function index(Request $request, $category_id = null, $brand_id = null)
{
    $query          = $request->keyword;
    $sort_by        = $request->sort_by;
    $min_price      = $request->min_price;
    $max_price      = $request->max_price;
    $seller_id      = $request->seller_id;
    $attributes     = Attribute::all();
    $selected_attribute_values = array();
    $colors         = Color::all();
    $selected_color = null;

    // Vehicle filter values — now multi-select arrays.
    $selected_years  = $request->vehicle_year  ? (array) $request->vehicle_year  : [];
    $selected_makes  = $request->vehicle_make  ? (array) $request->vehicle_make  : [];
    $selected_models = $request->vehicle_model ? (array) $request->vehicle_model : [];
    // Keep legacy scalar copies for the few places templates still reference them.
    $selected_year   = $selected_years[0]  ?? null;
    $selected_make   = $selected_makes[0]  ?? null;
    $selected_model  = $selected_models[0] ?? null;

    $conditions = [];

    if ($brand_id != null) {
        $conditions = array_merge($conditions, ['brand_id' => $brand_id]);
    } elseif ($request->brand != null) {
        $brand_id = (Brand::where('slug', $request->brand)->first() != null)
            ? Brand::where('slug', $request->brand)->first()->id
            : null;
        $conditions = array_merge($conditions, ['brand_id' => $brand_id]);
    }

    $products = Product::where($conditions);

    // ── CATEGORY FILTER (self + all descendants, on category_id) ───────────────
    $category_ids = [];
    if ($category_id != null) {
        $category_ids = CategoryUtility::children_ids($category_id);
        $category_ids[] = (int) $category_id;

        $products->whereIn('category_id', $category_ids);

        $attribute_ids = AttributeCategory::whereIn('category_id', $category_ids)
            ->pluck('attribute_id')->toArray();
        $attributes = Attribute::whereIn('id', $attribute_ids)->get();
    }
    // ─────────────────────────────────────────────────────────────────────────

    // Product ids for the current SCOPE (a category or a brand page). Computed
    // once and reused by BOTH the vehicle filter and the Year/Make/Model option
    // lists below. Cached 24h. $scopeKey distinguishes cache entries: "cat_14",
    // "brand_5", or null (no scope).
    $scopeProductIds = [];
    $scopeKey = null;
    if ($category_id != null) {
        $scopeKey = "cat_{$category_id}";
        $scopeProductIds = Cache::remember("scope_ids_{$scopeKey}_v3", 86400, function () use ($category_ids) {
            return DB::table('products')
                ->where('status', 1)
                ->whereIn('category_id', $category_ids)
                ->pluck('id')->toArray();
        });
    } elseif ($brand_id != null) {
        $scopeKey = "brand_{$brand_id}";
        $scopeProductIds = Cache::remember("scope_ids_{$scopeKey}_v3", 86400, function () use ($brand_id) {
            return DB::table('products')
                ->where('status', 1)
                ->where('brand_id', $brand_id)
                ->pluck('id')->toArray();
        });
    }

    if ($min_price != null && $max_price != null) {
        $products->whereRaw(commission_price_sql() . ' BETWEEN ? AND ?', [$min_price, $max_price]);
    }

    if ($query != null) {
        $searchController = new SearchController;
        $searchController->store($request);

        // FULLTEXT search instead of LIKE for speed
        apply_name_search($products, $query);
    }

    // ── VEHICLE FILTER ────────────────────────────────────────────────────────
    // product_vehicle now carries year/make/model directly per product_id — no
    // separate vahicaldetail/BaseVehicleID join is needed any more.
    if (!empty($selected_years) || !empty($selected_makes) || !empty($selected_models)) {

        if ($scopeKey !== null) {
            // FAST scoped path (category OR brand): the candidate set is just this
            // scope's product ids ($scopeProductIds — small).
            $selHashVf = md5(json_encode([$selected_years, $selected_makes, $selected_models]));
            $matchIds = Cache::remember("vf_match_{$scopeKey}_{$selHashVf}", 86400, function () use ($scopeProductIds, $selected_years, $selected_makes, $selected_models) {
                if (empty($scopeProductIds)) return [];
                $matching = [];
                foreach (array_chunk($scopeProductIds, 1000) as $chunk) {
                    $sq = DB::table('product_vehicle')->whereIn('product_id', $chunk);
                    if (!empty($selected_years))  $sq->whereIn('year',  $selected_years);
                    if (!empty($selected_makes))  $sq->whereIn('make',  $selected_makes);
                    if (!empty($selected_models)) $sq->whereIn('model', $selected_models);
                    $matching = array_merge($matching, $sq->distinct()->pluck('product_id')->toArray());
                }
                return array_values(array_unique($matching));
            });

            if (empty($matchIds)) {
                $products->whereRaw('1 = 0');
            } else {
                $products->whereIn('id', $matchIds);
            }

        } else {
            // GLOBAL path (hero finder / keyword-search pages, no category/brand to
            // scope to). Direct semi-join on product_vehicle via idx_ymm (year, make,
            // model) — fast (<0.2s) and independent of the vehicle_slug_cache
            // table, whose column layout differs between environments.
            $products->whereIn('id', function ($sq) use ($selected_years, $selected_makes, $selected_models) {
                $sq->select('product_id')->from('product_vehicle');
                if (!empty($selected_years))  $sq->whereIn('year',  $selected_years);
                if (!empty($selected_makes))  $sq->whereIn('make',  $selected_makes);
                if (!empty($selected_models)) $sq->whereIn('model', $selected_models);
            });
        }
    }
    // ─────────────────────────────────────────────────────────────────────────

    switch ($sort_by) {
        // Imported products share created_at timestamps, so the product ID
        // breaks ties: newest/oldest stay meaningful and pages don't overlap.
        case 'newest':
            $products->orderBy('created_at', 'desc')->orderBy('products.id', 'desc');
            break;
        case 'oldest':
            $products->orderBy('created_at', 'asc')->orderBy('products.id', 'asc');
            break;
        case 'price-asc':
            $products->orderByRaw(commission_price_sql() . ' asc')->orderBy('products.id', 'asc');
            break;
        case 'price-desc':
            $products->orderByRaw(commission_price_sql() . ' desc')->orderBy('products.id', 'desc');
            break;
        default:
            // Skip ORDER BY when FULLTEXT is active — results come in relevance order
            if ($query == null) {
                $products->orderBy('id', 'desc');
            }
            break;
    }

    // 'colors' and 'choice_options' (variant attribute columns) no longer exist
    // on products in the current schema — this store has no per-product variants.
    if ($request->has('color')) {
        $selected_color = $request->color;
    }
    if ($request->has('selected_attribute_values')) {
        $selected_attribute_values = $request->selected_attribute_values;
    }

    $products = filter_products($products)
        ->with('taxes')
        ->paginate(24)
        ->appends(request()->query());

    // Filter out attributes that have no values
    $attributes = $attributes->filter(function ($attribute) {
        return $attribute->attribute_values->count() > 0;
    });

    // ── VEHICLE FILTER OPTION LISTS (scope-scoped + cascading + counts) ────────
    // On a category OR brand page, only offer Year/Make/Model values that actually
    // have a product in this scope, cascade each list against the current
    // selection, and show the matching product count next to every value. Cached.
    //
    // IMPORTANT: never JOIN products.slug = product_vehicle.slug directly. The two
    // columns use different collations (general_ci vs unicode_ci); the COLLATE cast
    // drops the slug index and turns this into a ~7-minute full scan of 43.9M rows.
    // Always: pluck the (small) scope slug list first, then whereIn() on it.
    if ($scopeKey !== null) {
        // $scopeProductIds was computed earlier (just after the category/brand
        // filter) and is reused here for the option lists.
        $selHash = md5(json_encode([$selected_years, $selected_makes, $selected_models]));

        // Year list — scoped, narrowed by selected make/model.
        $vehicle_years = Cache::remember("vf_year_{$scopeKey}_{$selHash}_v2", 86400, function () use ($scopeProductIds, $selected_makes, $selected_models) {
            $opts = $this->vehicleFacet($scopeProductIds, 'year', [
                'make' => $selected_makes, 'model' => $selected_models,
            ]);
            krsort($opts); // newest year first
            return $opts;
        });

        // Make list — scoped, narrowed by selected year/model.
        $vehicle_makes = Cache::remember("vf_make_{$scopeKey}_{$selHash}_v2", 86400, function () use ($scopeProductIds, $selected_years, $selected_models) {
            $opts = $this->vehicleFacet($scopeProductIds, 'make', [
                'year' => $selected_years, 'model' => $selected_models,
            ]);
            ksort($opts);
            return $opts;
        });

        // Model list — only once a make is chosen (keeps the DOM light), scoped to
        // this scope + selected makes + selected years.
        $vehicle_models = empty($selected_makes)
            ? []
            : Cache::remember("vf_model_{$scopeKey}_{$selHash}_v2", 86400, function () use ($scopeProductIds, $selected_makes, $selected_years) {
                $opts = $this->vehicleFacet($scopeProductIds, 'model', [
                    'make' => $selected_makes, 'year' => $selected_years,
                ]);
                ksort($opts);
                return $opts;
            });
    } else {
        // Unscoped pages (keyword search only): global lists, no counts (value => null).
        $vehicle_years = Cache::remember('vehicle_years_kv_v2', 86400, function () {
            return DB::table('product_vehicle')->select('year')->whereNotNull('year')->distinct()
                ->orderBy('year', 'desc')->pluck('year')->mapWithKeys(function ($y) { return [$y => null]; })->toArray();
        });
        $vehicle_makes = Cache::remember('vehicle_makes_kv_v2', 86400, function () {
            return DB::table('product_vehicle')->select('make')->whereNotNull('make')->distinct()
                ->orderBy('make', 'asc')->pluck('make')->mapWithKeys(function ($m) { return [$m => null]; })->toArray();
        });
        $vehicle_models = empty($selected_makes)
            ? []
            : Cache::remember('vehicle_models_kv_' . md5(json_encode($selected_makes)) . '_v2', 86400, function () use ($selected_makes) {
                return DB::table('product_vehicle')->whereIn('make', $selected_makes)
                    ->select('model')->whereNotNull('model')->distinct()->orderBy('model', 'asc')
                    ->pluck('model')->mapWithKeys(function ($m) { return [$m => null]; })->toArray();
            });
    }

    return view('frontend.product_listing', compact(
        'products', 'query', 'category_id', 'brand_id', 'sort_by', 'seller_id',
        'min_price', 'max_price', 'attributes', 'selected_attribute_values',
        'colors', 'selected_color',
        'selected_year', 'selected_make', 'selected_model',
        'selected_years', 'selected_makes', 'selected_models',
        'vehicle_years', 'vehicle_makes', 'vehicle_models'
    ));
}

    /**
     * Distinct vehicle attribute values (+ product counts) available for a set of
     * product ids, optionally narrowed by selections in the OTHER dimensions.
     *
     * Returns an associative array [value => productCount], e.g. ['Toyota' => 42].
     *
     * @param  array  $productIds    product ids in the current category/brand scope
     * @param  string $field         'year' | 'make' | 'model'
     * @param  array  $otherFilters  ['make' => [...selected makes], ...]
     */
    private function vehicleFacet(array $productIds, $field, array $otherFilters)
    {
        if (empty($productIds)) {
            return [];
        }

        $result = [];
        // Chunk ids so the IN() list stays sane on large categories. Chunks are
        // disjoint id sets, so summing COUNT(DISTINCT product_id) across them is exact.
        foreach (array_chunk($productIds, 1000) as $chunk) {
            $q = DB::table('product_vehicle')->whereIn('product_id', $chunk);

            foreach ($otherFilters as $col => $vals) {
                if (!empty($vals)) {
                    $q->whereIn($col, $vals);
                }
            }

            $rows = $q->groupBy($field)
                ->select("{$field} as v", DB::raw('COUNT(DISTINCT product_id) as c'))
                ->pluck('c', 'v')->toArray();

            foreach ($rows as $v => $c) {
                $result[$v] = ($result[$v] ?? 0) + $c;
            }
        }

        return $result;
    }

    public function listing(Request $request)
    {
        return $this->index($request);
    }

    public function listingByCategory(Request $request, $category_slug)
    {
        $category = Category::where('slug', $category_slug)->first();
        if ($category != null) {
            return $this->index($request, $category->id);
        }
        abort(404);
    }

    public function listingByBrand(Request $request, $brand_slug)
    {
        $brand = Brand::where('slug', $brand_slug)->first();
        if ($brand != null) {
            return $this->index($request, null, $brand->id);
        }
        abort(404);
    }

    // Vehicle Models AJAX endpoint
    public function getVehicleModels(Request $request)
    {
        $models = Cache::remember('vehicle_models', 86400, function () {
            return DB::table('product_vehicle')->select('model')->whereNotNull('model')
                ->distinct()->orderBy('model', 'asc')->pluck('model');
        });
        return response()->json($models);
    }

    // Vehicle Makes for a given Year (cascading hero finder)
    public function getVehicleMakes(Request $request)
    {
        $year = $request->year;
        if (!$year) {
            return response()->json([]);
        }
        $makes = Cache::remember('vehicle_makes_for_' . $year, 86400, function () use ($year) {
            return DB::table('product_vehicle')->where('year', $year)
                ->select('make')->whereNotNull('make')->distinct()->orderBy('make', 'asc')->pluck('make');
        });
        return response()->json($makes);
    }

    // Vehicle Models for a given Year + Make (cascading hero finder)
    public function getVehicleModelsFiltered(Request $request)
    {
        $year = $request->year;
        $make = $request->make;
        if (!$year || !$make) {
            return response()->json([]);
        }
        $models = Cache::remember('vehicle_models_for_' . $year . '_' . md5($make), 86400, function () use ($year, $make) {
            return DB::table('product_vehicle')->where('year', $year)->where('make', $make)
                ->select('model')->whereNotNull('model')->distinct()->orderBy('model', 'asc')->pluck('model');
        });
        return response()->json($models);
    }

    //Suggestional Search
    public function ajax_search(Request $request)
    {
        // No 'tags' column in the current schema — keyword suggestions are
        // deferred; this only returns matching products now.
        $keywords = array();
        $query = $request->search;

        $products_query = apply_name_search(filter_products(Product::query()), $query);
        $products = $products_query->take(3)->get();

        $categories =[]; // Category::where('name', 'like', '%' . $query . '%')->get()->take(3);

        $shops = [];  // Shop::whereIn('user_id', verified_sellers_id())->where('name', 'like', '%' . $query . '%')->get()->take(3);

        if (sizeof($keywords) > 0 || sizeof($categories) > 0 || sizeof($products) > 0 || sizeof($shops) > 0) {
            return view('frontend.partials.search_content', compact('products', 'categories', 'keywords', 'shops'));
        }
        return '0';
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $search = Search::where('query', $request->keyword)->first();
        if ($search != null) {
            $search->count = $search->count + 1;
            $search->save();
        } else {
            $search = new Search;
            $search->query = $request->keyword;
            $search->save();
        }
    }
}
