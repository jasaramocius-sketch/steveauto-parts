<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\CategoryTranslation;
use App\Utility\CategoryUtility;
use Illuminate\Support\Str;
use Cache;

class CategoryController extends Controller
{
    public function __construct() {
        // Staff Permission Check
        $this->middleware(['permission:view_product_categories'])->only('index');
        $this->middleware(['permission:add_product_category'])->only('create');
        $this->middleware(['permission:edit_product_category'])->only('edit');
        $this->middleware(['permission:delete_product_category'])->only('destroy');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $sort_search =null;
        $categories = Category::orderBy('name', 'asc');
        if ($request->has('search')){
            $sort_search = $request->search;
            $categories = $categories->where('name', 'like', '%'.$sort_search.'%');
        }

        // Parent / Sub category filter (no parent_id = parent, has parent_id = sub).
        $category_filter = $request->category_filter;
        if ($category_filter == 'parent') {
            $categories = $categories->whereNull('parent_id');
        } elseif ($category_filter == 'sub') {
            $categories = $categories->whereNotNull('parent_id');
        }

        $categories = $categories->paginate(15)->appends(request()->query());
        return view('backend.product.categories.index', compact('categories', 'sort_search', 'category_filter'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // Parent <select> options come from category_options_html() (cached).
        return view('backend.product.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    // Category picker search (admin product/category forms and filters):
    // up to 50 categories whose "Parent › Child" path matches the query.
    public function options(Request $request)
    {
        $q = mb_strtolower(trim((string) $request->q));
        $exclude = array_flip(array_map('intval', (array) $request->exclude));
        $out = [];
        foreach (category_path_list() as $id => $path) {
            if (isset($exclude[$id])) {
                continue;
            }
            if ($q === '' || mb_strpos(mb_strtolower($path), $q) !== false) {
                $out[] = ['id' => $id, 'text' => $path];
                if (count($out) >= 50) {
                    break;
                }
            }
        }
        return response()->json($out);
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|max:255']);
        // Prevent duplicate category names (case-insensitive; ignores soft-deleted).
        if (Category::where('name', $request->name)->exists()) {
            flash(translate('A category with this name already exists.'))->warning();
            return back()->withInput();
        }

        $category = new Category;
        $category->name = $request->name;
        $category->banner = $request->banner;
        $category->icon = $request->icon;
        $category->cover_image = $request->cover_image;

        if ($request->filled('parent_id') && $request->parent_id != "0") {
            $category->parent_id = $request->parent_id;

            $parent = Category::find($request->parent_id);
            $category->level = $parent->level + 1 ;
        }
        else {
            // The catalog tree is 1-based: top-level categories are level 1.
            $category->level = 1;
        }

        if ($request->slug != null) {
            $category->slug = preg_replace('/[^A-Za-z0-9\-]/', '', str_replace(' ', '-', $request->slug));
        }
        else {
            $category->slug = preg_replace('/[^A-Za-z0-9\-]/', '', str_replace(' ', '-', $request->name)).'-'.Str::random(5);
        }

        $category->save();

        $category->attributes()->sync($request->filtering_attributes);

        $category_translation = CategoryTranslation::firstOrNew(['lang' => env('DEFAULT_LANGUAGE'), 'category_id' => $category->id]);
        $category_translation->name = $request->name;
        $category_translation->save();

        Cache::forget('homepage_category_menu');
        Cache::forget('categories_level_0');
        clear_category_tree_cache();
        flash(translate('Category has been inserted successfully'))->success();
        return redirect()->route('categories.index');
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
    public function edit(Request $request, $id)
    {
        $lang = $request->lang;
        $category = Category::findOrFail($id);
        // A category can't be moved under itself or one of its descendants.
        $excluded_parent_ids = array_merge(CategoryUtility::children_ids($category->id, true), [$category->id]);

        return view('backend.product.categories.edit', compact('category', 'excluded_parent_ids', 'lang'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate(['name' => 'required|max:255']);
        $category = Category::findOrFail($id);
        if($request->lang == env("DEFAULT_LANGUAGE")){
            $category->name = $request->name;
        }
        $category->banner = $request->banner;
        $category->icon = $request->icon;
        $category->cover_image = $request->cover_image;

        $previous_level = $category->level;

        if ($request->filled('parent_id') && $request->parent_id != "0") {
            $category->parent_id = $request->parent_id;

            $parent = Category::find($request->parent_id);
            $category->level = $parent->level + 1 ;
        }
        else{
            // Top-level = NULL parent (categories_ibfk_1 FK rejects 0) and
            // level 1 (the catalog tree is 1-based).
            $category->parent_id = null;
            $category->level = 1;
        }

        if($category->level > $previous_level){
            CategoryUtility::move_level_down($category->id);
        }
        elseif ($category->level < $previous_level) {
            CategoryUtility::move_level_up($category->id);
        }

        if ($request->slug != null) {
            $category->slug = strtolower($request->slug);
        }
        else {
            $category->slug = preg_replace('/[^A-Za-z0-9\-]/', '', str_replace(' ', '-', $request->name)).'-'.Str::random(5);
        }

        $category->save();

        $category->attributes()->sync($request->filtering_attributes);

        $category_translation = CategoryTranslation::firstOrNew(['lang' => $request->lang, 'category_id' => $category->id]);
        $category_translation->name = $request->name;
        $category_translation->save();

        Cache::forget('featured_categories');
        Cache::forget('homepage_category_menu');
        Cache::forget('categories_level_0');
        clear_category_tree_cache();
        flash(translate('Category has been updated successfully'))->success();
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
        $category = Category::findOrFail($id);

        // Delete this category and all its descendants.
        $ids = CategoryUtility::children_ids($id);
        $ids[] = $id;

        // products.category_id has a foreign key, and deleted products keep their
        // row (status 0), so any category that ever had products can't be removed.
        $product_count = Product::withoutGlobalScopes()->whereIn('category_id', $ids)->count();
        if ($product_count > 0) {
            flash(translate('This category cannot be deleted because it or its subcategories have products').' ('.$product_count.'). '.translate('Move the products to another category first.'))->error();
            return back();
        }

        Category::whereIn('id', $ids)->delete();

        Cache::forget('featured_categories');
        Cache::forget('homepage_category_menu');
        Cache::forget('categories_level_0');
        clear_category_tree_cache();

        flash(translate('Category has been deleted successfully'))->success();
        return redirect()->route('categories.index');
    }

    public function updateFeatured(Request $request)
    {
        // No 'featured' column in the current schema — no-op for now.
        return 1;
    }
}
