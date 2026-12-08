<?php

namespace App\Http\Controllers\Seller;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Payment;
use App\Models\SellerWithdrawRequest;
use Auth;
use Carbon\Carbon;
use DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Products have no owner in this catalog (no products.user_id), so the
        // dashboard shows the seller's orders, balance and payouts instead.
        $user_id = Auth::user()->id;

        $data['last_7_days_sales'] = Order::where('created_at', '>=', Carbon::now()->subDays(7))
                                ->where('seller_id', '=', $user_id)
                                ->where('delivery_status', '=', 'delivered')
                                ->select(DB::raw("sum(grand_total) as total, DATE_FORMAT(created_at, '%d %b') as date"))
                                ->groupBy(DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d')"))
                                ->get()->pluck('total', 'date');

        $data['total_orders'] = Order::where('seller_id', $user_id)->count();
        $data['total_sales'] = OrderDetail::where('seller_id', $user_id)
            ->whereHas('order', function ($q) {
                $q->where('payment_status', 'paid');
            })->sum('price');

        $paid = Order::where('seller_id', $user_id)->where('payment_status', 'paid');
        $data['sold_this_month'] = (clone $paid)->where('created_at', '>=', Carbon::now()->startOfMonth())->sum('grand_total');
        $data['sold_last_month'] = (clone $paid)
            ->whereBetween('created_at', [Carbon::now()->subMonthNoOverflow()->startOfMonth(), Carbon::now()->startOfMonth()])
            ->sum('grand_total');

        $month_counts = OrderDetail::where('seller_id', $user_id)
            ->where('created_at', '>=', Carbon::now()->startOfMonth())
            ->select('delivery_status', DB::raw('count(*) as total'))
            ->groupBy('delivery_status')
            ->pluck('total', 'delivery_status');
        $data['month_orders'] = [
            'pending'    => (int) ($month_counts['pending'] ?? 0),
            'on_the_way' => (int) ($month_counts['on_the_way'] ?? 0),
            'delivered'  => (int) ($month_counts['delivered'] ?? 0),
            'cancelled'  => (int) ($month_counts['cancelled'] ?? 0),
        ];

        $payouts = Payment::where('seller_id', $user_id)
            ->whereRaw("COALESCE(payment_method, '') != 'Seller paid to admin'");
        $data['payout_total'] = (clone $payouts)->sum('amount');
        $data['last_payout'] = (clone $payouts)->latest()->first();
        $data['pending_withdraw'] = SellerWithdrawRequest::where('user_id', $user_id)->where('status', 0)->sum('amount');
        $data['pending_withdraw_count'] = SellerWithdrawRequest::where('user_id', $user_id)->where('status', 0)->count();

        return view('seller.dashboard', $data);
    }
}
