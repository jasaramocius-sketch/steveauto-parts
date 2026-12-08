<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use App\Models\Shop;
use Carbon\Carbon;
use Artisan;
use Cache;
use CoreComponentRepository;

class AdminController extends Controller
{
    /**
     * Show the admin dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function admin_dashboard(Request $request)
    {   
        CoreComponentRepository::initializeCache();
        $root_categories = Category::whereNull('parent_id')->get();

        // ---- KPI metrics ----
        $total_revenue   = Order::where('payment_status', 'paid')->sum('grand_total');
        $total_orders    = Order::count();
        $total_customers = User::where('user_type', 'customer')->whereNotNull('email_verified_at')->count();
        $total_sellers   = Shop::count();
        // Product stats scan all ~760k products: one aggregate query, cached
        // 10 minutes (the dashboard previously ran 6 separate full scans).
        $product_stats = Cache::remember('dashboard_product_stats', 600, function () {
            $row = Product::selectRaw('COUNT(*) as total,
                    SUM(vendor_stock > 0) as in_stock,
                    SUM(vendor_stock IS NULL OR vendor_stock <= 0) as out_of_stock')->first();
            return [
                'total'        => (int) $row->total,
                'in_stock'     => (int) $row->in_stock,
                'out_of_stock' => (int) $row->out_of_stock,
                'low_stock'    => Product::where('vendor_stock', '>', 0)
                    ->where('vendor_stock', '<=', 10)
                    ->orderBy('vendor_stock', 'asc')
                    ->limit(5)->get(),
            ];
        });
        $total_products  = $product_stats['total'];
        $pending_orders  = Order::where('delivery_status', 'pending')->count();

        // ---- 12-month orders & revenue trend (cached) ----
        $monthly_data = Cache::remember('dashboard_monthly_data', 21600, function () {
            $labels = [];
            $orders = [];
            $revenue = [];
            for ($i = 11; $i >= 0; $i--) {
                $month = Carbon::now()->subMonths($i);
                $start = $month->copy()->startOfMonth();
                $end   = $month->copy()->endOfMonth();
                $labels[]  = $month->format('M Y');
                $orders[]  = Order::whereBetween('created_at', [$start, $end])->count();
                $revenue[] = round((float) Order::whereBetween('created_at', [$start, $end])
                    ->where('payment_status', 'paid')->sum('grand_total'), 2);
            }
            return compact('labels', 'orders', 'revenue');
        });

        // ---- Order status breakdown ----
        $order_status = [
            'pending'    => Order::where('delivery_status', 'pending')->count(),
            'confirmed'  => Order::where('delivery_status', 'confirmed')->count(),
            'on_the_way' => Order::where('delivery_status', 'on_the_way')->count(),
            'delivered'  => Order::where('delivery_status', 'delivered')->count(),
            'cancelled'  => Order::where('delivery_status', 'cancelled')->count(),
        ];

        // ---- Recent orders ----
        $recent_orders = Order::orderBy('created_at', 'desc')->limit(5)->get();

        // ---- Low stock products ----
        $low_stock_products = $product_stats['low_stock'];

        // ---- Per-root-category sale & stock totals (single aggregate query each, cached) ----
        $category_data = Cache::remember('dashboard_category_data', 21600, function () use ($root_categories) {
            $rows = [];
            foreach ($root_categories as $category) {
                $category_ids = \App\Utility\CategoryUtility::children_ids($category->id);
                $category_ids[] = $category->id;
                // Aggregate in SQL instead of hydrating every product model just to sum a column.
                // No sales-count column in the current schema — 'sale' is left at 0.
                $agg = Product::whereIn('category_id', $category_ids)
                    ->selectRaw('COALESCE(SUM(vendor_stock), 0) as qty')
                    ->first();
                $rows[] = [
                    'name' => $category->getTranslation('name'),
                    'sale' => 0,
                    'qty'  => (int) $agg->qty,
                ];
            }
            return $rows;
        });
        $top_sale_categories  = collect($category_data)->sortByDesc('sale')->take(8)->values();
        $top_stock_categories = collect($category_data)->sortByDesc('qty')->take(8)->values();

        return view('backend.dashboard', compact(
            'root_categories',
            'total_revenue', 'total_orders', 'total_customers', 'total_sellers', 'total_products', 'pending_orders',
            'monthly_data', 'order_status', 'recent_orders', 'low_stock_products', 'product_stats',
            'top_sale_categories', 'top_stock_categories'
        ));
    }

    function clearCache(Request $request)
    {
        Artisan::call('optimize:clear');
        flash(translate('Cache cleared successfully'))->success();
        return back();
    }
}
