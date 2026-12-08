<?php

namespace App\Http\Controllers;

use AizPackages\CombinationGenerate\Services\CombinationService;
use App\Http\Requests\ProductRequest;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductTranslation;
use App\Models\Category;
use App\Models\ProductTax;
use App\Models\AttributeValue;
use App\Models\Cart;
use Carbon\Carbon;
use Combinations;
use CoreComponentRepository;
use Artisan;
use Cache;
use Str;
use App\Services\ProductService;
use App\Services\ProductTaxService;
use App\Services\ProductFlashDealService;
use App\Services\ProductStockService;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    protected $productService;
    protected $productTaxService;
    protected $productFlashDealService;
    protected $productStockService;

    public function __construct(
        ProductService $productService,
        ProductTaxService $productTaxService,
        ProductFlashDealService $productFlashDealService,
        ProductStockService $productStockService
    ) {
        $this->productService = $productService;
        $this->productTaxService = $productTaxService;
        $this->productFlashDealService = $productFlashDealService;
        $this->productStockService = $productStockService;

        // Staff Permission Check
        $this->middleware(['permission:add_new_product'])->only('create');
        $this->middleware(['permission:show_all_products'])->only('all_products');
        $this->middleware(['permission:show_in_house_products'])->only('admin_products');
        $this->middleware(['permission:show_seller_products'])->only('seller_products');
        $this->middleware(['permission:product_edit'])->only('admin_product_edit', 'seller_product_edit');
        $this->middleware(['permission:product_duplicate'])->only('duplicate');
        $this->middleware(['permission:product_delete'])->only('destroy');
    }
    /**
     * Apply a fast product-name search to a query builder.
     *
     * Uses the FULLTEXT index (ft_prod_name) via MATCH ... AGAINST in boolean
     * mode for terms long enough for the engine (>= 3 chars per token), which
     * is index-backed and avoids the full-table scan caused by LIKE '%term%'.
     * Falls back to LIKE only for very short terms the full-text index ignores.
     */
    private function applyProductSearch($products, $search)
    {
        $term = trim((string) $search);
        if ($term !== '' && !preg_match('/\s/', $term) && strpos($term, '-') !== false) {
            // Looks like a slug (or a pasted product URL) — match on slug,
            // exact/prefix first (idx_products_slug), then contains.
            $slug = trim(preg_replace('#^.*/product/#', '', $term), '/ ');
            $like = addcslashes($slug, '%_\\');
            if (Product::where('slug', 'like', $like . '%')->exists()) {
                return $products->where('products.slug', 'like', $like . '%');
            }
            if (Product::where('slug', 'like', '%' . $like . '%')->exists()) {
                return $products->where('products.slug', 'like', '%' . $like . '%');
            }
        }
        return apply_name_search($products, $search);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function admin_products(Request $request)
    {
        CoreComponentRepository::instantiateShopRepository();

        $type = 'In House';
        $col_name = null;
        $query = null;
        $sort_search = null;

        $products = Product::query();

        if ($request->type != null) {
            [$col_name, $query] = $this->productSort($request->type);
            if ($col_name) {
                $products = $products->orderBy($col_name, $query);
            }
            $sort_type = $request->type;
        }
        if ($request->search != null) {
            $sort_search = $request->search;
            $products = $this->applyProductSearch($products, $sort_search);
        }

        $products = $products->orderBy('products.id', 'desc')->paginate(15);

        return view('backend.product.products.index', compact('products', 'type', 'col_name', 'query', 'sort_search'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function seller_products(Request $request)
    {
        $col_name = null;
        $query = null;
        $seller_id = null;
        $sort_search = null;
        // No seller/added_by ownership concept in the current schema — this
        // view is effectively unused until seller support is reintroduced.
        $products = Product::query();
        if ($request->search != null) {
            $products = $this->applyProductSearch($products, $request->search);
            $sort_search = $request->search;
        }
        if ($request->type != null) {
            [$col_name, $query] = $this->productSort($request->type);
            if ($col_name) {
                $products = $products->orderBy($col_name, $query);
            }
            $sort_type = $request->type;
        }

        $products = $products->orderBy('products.id', 'desc')->paginate(15);
        $type = 'Seller';

        return view('backend.product.products.index', compact('products', 'type', 'col_name', 'query', 'seller_id', 'sort_search'));
    }

    public function all_products(Request $request)
    {
        $col_name = null;
        $query = null;
        $seller_id = null;
        $sort_search = null;

        // No default order here — ordering is decided once at the end so an
        // explicit "Sort By" actually becomes the PRIMARY sort (previously a
        // hardcoded created_at sort made every Sort By a no-op).
        $products = Product::query();

        if ($request->search != null) {
            $sort_search = $request->search;
            $products = $this->applyProductSearch($products, $sort_search);
        }

        // Category filter (matches the category itself + its subcategories).
        $category_id = $request->category_id;
        if (!empty($category_id)) {
            $catIds = [];
            foreach ((array) $category_id as $cid) {
                $catIds = array_merge($catIds, \App\Utility\CategoryUtility::children_ids($cid), [(int) $cid]);
            }
            $catIds = array_unique($catIds);
            $products = $products->whereIn('category_id', $catIds);
        }

        // Stock / image filters (WHERE only — ordering handled below).
        // Multi-select: stock options (in/low/out) OR together, image options
        // (with/without) OR together, and the two groups AND across each other.
        $stock_filter = $request->stock_filter;
        if (!empty($stock_filter)) {
            $filters = (array) $stock_filter;

            $stockOpts = array_intersect($filters, ['in_stock', 'low_stock', 'out_of_stock']);
            if (!empty($stockOpts)) {
                $products = $products->where(function ($q) use ($stockOpts) {
                    foreach ($stockOpts as $opt) {
                        if ($opt == 'in_stock') {
                            $q->orWhere('vendor_stock', '>=', 1);
                        } elseif ($opt == 'low_stock') {
                            $q->orWhere(function ($qq) {
                                $qq->where('vendor_stock', '>=', 1)->where('vendor_stock', '<=', 5);
                            });
                        } elseif ($opt == 'out_of_stock') {
                            $q->orWhere('vendor_stock', 0);
                        }
                    }
                });
            }

            $imageOpts = array_intersect($filters, ['with_image', 'without_image']);
            if (!empty($imageOpts)) {
                $products = $products->where(function ($q) use ($imageOpts) {
                    foreach ($imageOpts as $opt) {
                        // Same rule as the storefront: a bare file name with no
                        // uploaded file counts as "without image".
                        if ($opt == 'without_image') {
                            $q->orWhereRaw('NOT ' . has_display_image_sql() . ' OR products.main_image IS NULL');
                        } elseif ($opt == 'with_image') {
                            $q->orWhereRaw(has_display_image_sql());
                        }
                    }
                });
            }
        }

        // Ordering: an explicit Sort By wins; else low-stock shows lowest first;
        // otherwise newest first. This lets every filter combine correctly.
        if ($request->type != null && $this->productSort($request->type)[0]) {
            [$col_name, $query] = $this->productSort($request->type);
            $products = $products->orderBy($col_name, $query)->orderBy('products.id', 'desc');
        } elseif (!empty($stock_filter) && in_array('low_stock', (array) $stock_filter)) {
            $products = $products->orderBy('vendor_stock', 'asc');
        } else {
            $products = $products->orderBy('products.id', 'desc');
        }

        $products = $products->paginate(15)->appends(request()->query());
        $type = 'All';

        return view('backend.product.products.index', compact('products', 'type', 'col_name', 'query', 'seller_id', 'sort_search', 'stock_filter', 'category_id'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        CoreComponentRepository::initializeCache();

        // Category <select> options come from category_options_html() (cached).
        return view('backend.product.products.create');
    }

    public function add_more_choice_option(Request $request)
    {
        $all_attribute_values = AttributeValue::with('attribute')->where('attribute_id', $request->attribute_id)->get();

        $html = '';

        foreach ($all_attribute_values as $row) {
            $html .= '<option value="' . $row->value . '">' . $row->value . '</option>';
        }

        echo json_encode($html);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    // "column,direction" from the Sort By filter. Only real, sortable product
    // columns are accepted; rating / num_of_sale no longer exist and crashed.
    private function productSort($type)
    {
        $parts = explode(',', (string) $type);
        $col = $parts[0] ?? null;
        $dir = strtolower($parts[1] ?? 'asc') === 'desc' ? 'desc' : 'asc';
        return in_array($col, ['unit_price', 'id', 'created_at', 'vendor_stock']) ? [$col, $dir] : [null, null];
    }

    public function store(ProductRequest $request)
    {
        // One transaction: a failure part-way (tax, flash deal, translation)
        // must not leave a half-saved product behind.
        DB::beginTransaction();
        try {
            $product = $this->productService->store($request->except([
                '_token', 'sku', 'choice', 'tax_id', 'tax', 'tax_type', 'flash_deal_id', 'flash_discount', 'flash_discount_type'
            ]));
            $request->merge(['product_id' => $product->id]);

            //VAT & Tax
            if ($request->tax_id) {
                $this->productTaxService->store($request->only([
                    'tax_id', 'tax', 'tax_type', 'product_id'
                ]));
            }

            //Flash Deal
            $this->productFlashDealService->store($request->only([
                'flash_deal_id', 'flash_discount', 'flash_discount_type'
            ]), $product);

            // Stock is stored on the product row itself (products.vendor_stock, set
            // in ProductService::store); the legacy product_stocks table isn't used.

            // Product Translations
            $request->merge(['lang' => env('DEFAULT_LANGUAGE')]);
            ProductTranslation::create($request->only([
                'lang', 'name', 'unit', 'description', 'product_id'
            ]));
            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);
            flash(translate('The product could not be saved, so nothing was changed. Please check the form and try again.'))->error();
            return back()->withInput();
        }

        flash(translate('Product has been inserted successfully'))->success();

        Artisan::call('view:clear');
        Artisan::call('cache:clear');

        return redirect()->route('products.all');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function admin_product_edit(Request $request, $id)
    {
        CoreComponentRepository::initializeCache();

        $product = Product::findOrFail($id);
        if ($product->digital == 1) {
            return redirect('admin/digitalproducts/' . $id . '/edit');
        }

        $lang = $request->lang;
        $tags = json_decode($product->tags);
        return view('backend.product.products.edit', compact('product', 'tags', 'lang'));
    }

    /**
     * Admin-facing product details page. Displays product info and lets the
     * admin edit stock quantity (vendorstock) and commission (%).
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function admin_product_details($id)
    {
        $product = Product::with(['category', 'brand', 'user'])->findOrFail($id);
        return view('backend.product.products.details', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function seller_product_edit(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        if ($product->digital == 1) {
            return redirect('digitalproducts/' . $id . '/edit');
        }
        $lang = $request->lang;
        $tags = json_decode($product->tags);
        // $categories = Category::all();
        return view('backend.product.products.edit', compact('product', 'tags', 'lang'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(ProductRequest $request, Product $product)
    {
        // One transaction: a failure part-way (tax, flash deal, translation)
        // must not leave a half-saved product behind.
        DB::beginTransaction();
        try {
            //Product
            $product = $this->productService->update($request->except([
                '_token', 'sku', 'choice', 'tax_id', 'tax', 'tax_type', 'flash_deal_id', 'flash_discount', 'flash_discount_type'
            ]), $product);

            //Flash Deal
            $this->productFlashDealService->store($request->only([
                'flash_deal_id', 'flash_discount', 'flash_discount_type'
            ]), $product);

            //VAT & Tax
            if ($request->tax_id) {
                ProductTax::where('product_id', $product->id)->delete();
                // store() merges product_id before calling the service; update() did
                // not, so ProductTaxService threw "Undefined array key product_id"
                // whenever a tax row existed. Mirror the create path.
                $request->merge(['product_id' => $product->id]);
                $this->productTaxService->store($request->only([
                    'tax_id', 'tax', 'tax_type', 'product_id'
                ]));
            }

            // Product Translations
            ProductTranslation::updateOrCreate(
                $request->only([
                    'lang', 'product_id'
                ]),
                $request->only([
                    'name', 'unit', 'description'
                ])
            );
            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);
            flash(translate('The product could not be saved, so nothing was changed. Please check the form and try again.'))->error();
            return back()->withInput();
        }

        flash(translate('Product has been updated successfully'))->success();

        Artisan::call('view:clear');
        Artisan::call('cache:clear');

        return back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // Soft delete: keep the row (and its translations/taxes) so it can be
        // restored. The Product model's global `notDeleted` scope hides
        // status = 0 rows from the storefront and admin lists.
        $product->status = 0;

        if ($product->save()) {
            // Remove from active carts (transient data) so a hidden product
            // doesn't linger in anyone's cart.
            Cart::where('product_id', $id)->delete();

            flash(translate('Product has been deleted successfully'))->success();

            Artisan::call('view:clear');
            Artisan::call('cache:clear');

            // Deleted from its own details page: that page is gone now.
            if (str_contains(url()->previous(), '/admin/products/admin/')) {
                return redirect()->route('products.all');
            }
            return back();
        } else {
            flash(translate('Something went wrong'))->error();
            return back();
        }
    }

    public function bulk_product_delete(Request $request)
    {
        if ($request->id) {
            foreach ($request->id as $product_id) {
                $this->destroy($product_id);
            }
        }

        return 1;
    }

    /**
     * Duplicates the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function duplicate(Request $request, $id)
    {
        $product = Product::find($id);

        $product_new = $product->replicate();
        $product_new->slug = $product_new->slug . '-' . Str::random(5);
        $product_new->save();

        //Product Stock
        // Note: ProductStock relationship removed. Stock info is stored directly on Product model.
        // $this->productStockService->product_duplicate_store($product->stocks, $product_new);

        //VAT & Tax
        $this->productTaxService->product_duplicate_store($product->taxes, $product_new);

        flash(translate('Product has been duplicated successfully'))->success();
        if ($request->type == 'In House')
            return redirect()->route('products.all');
        elseif ($request->type == 'Seller')
            return redirect()->route('products.seller');
        elseif ($request->type == 'All')
            return redirect()->route('products.all');
    }

    public function get_products_by_brand(Request $request)
    {
        $products = Product::where('brand_id', $request->brand_id)->get();
        return view('partials.product_select', compact('products'));
    }

    public function updateTodaysDeal(Request $request)
    {
        $product = Product::findOrFail($request->id);
        $product->todays_deal = $request->status ? 1 : 0;
        $product->save();
        clear_product_price_caches($product);
        return 1;
    }

    public function updatePublished(Request $request)
    {
        // No 'published' column in the current schema — visibility is driven
        // by 'status' (set from pricing availability), not an admin toggle.
        return 1;
    }

    // Inline edit of stock quantity from the admin product list. Bound to
    // `vendor_stock` — the field this store uses for stock/availability.
    public function updateQuantity(Request $request)
    {
        $product = Product::findOrFail($request->id);
        $product->vendor_stock = (int) $request->quantity;
        $product->save();
        return 1;
    }

    // Inline edit of commission (%) from the admin product list.
    public function updateCommission(Request $request)
    {
        $request->validate(['commission' => 'required|numeric|min:0|max:999']);

        $product = Product::findOrFail($request->id);
        $product->commission = round((float) $request->commission, 2);
        $product->save();

        // Homepage sections cache product models (commission included) — refresh them.
        clear_product_price_caches($product);
        return response()->json([
            'status' => 1,
            'total'  => single_price(apply_commission($product, $product->unit_price)),
        ]);
    }

    public function updateProductApproval(Request $request)
    {
        // No 'approved' column in the current schema — deferred, no-op.
        return 1;
    }

    public function updateFeatured(Request $request)
    {
        $product = Product::findOrFail($request->id);
        $product->featured = $request->status ? 1 : 0;
        $product->save();
        clear_product_price_caches($product);
        return 1;
    }

    public function sku_combination(Request $request)
    {
        $options = array();
        if ($request->has('colors_active') && $request->has('colors') && count($request->colors) > 0) {
            $colors_active = 1;
            array_push($options, $request->colors);
        } else {
            $colors_active = 0;
        }

        $unit_price = $request->unit_price;
        $product_name = $request->name;

        if ($request->has('choice_no')) {
            foreach ($request->choice_no as $key => $no) {
                $name = 'choice_options_' . $no;
                // foreach (json_decode($request[$name][0]) as $key => $item) {
                if (isset($request[$name])) {
                    $data = array();
                    foreach ($request[$name] as $key => $item) {
                        // array_push($data, $item->value);
                        array_push($data, $item);
                    }
                    array_push($options, $data);
                }
            }
        }

        $combinations = (new CombinationService())->generate_combination($options);
        return view('backend.product.products.sku_combinations', compact('combinations', 'unit_price', 'colors_active', 'product_name'));
    }

    public function sku_combination_edit(Request $request)
    {
        $product = Product::findOrFail($request->id);

        $options = array();
        if ($request->has('colors_active') && $request->has('colors') && count($request->colors) > 0) {
            $colors_active = 1;
            array_push($options, $request->colors);
        } else {
            $colors_active = 0;
        }

        $product_name = $request->name;
        $unit_price = $request->unit_price;

        if ($request->has('choice_no')) {
            foreach ($request->choice_no as $key => $no) {
                $name = 'choice_options_' . $no;
                // foreach (json_decode($request[$name][0]) as $key => $item) {
                if (isset($request[$name])) {
                    $data = array();
                    foreach ($request[$name] as $key => $item) {
                        // array_push($data, $item->value);
                        array_push($data, $item);
                    }
                    array_push($options, $data);
                }
            }
        }

        $combinations = (new CombinationService())->generate_combination($options);
        return view('backend.product.products.sku_combinations_edit', compact('combinations', 'unit_price', 'colors_active', 'product_name', 'product'));
    }
}
