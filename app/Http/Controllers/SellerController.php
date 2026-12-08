<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Models\Seller;
use App\Models\User;
use App\Models\Shop;
use App\Models\OrderDetail;
use App\Models\Payment;
use App\Models\SellerWithdrawRequest;
use App\Notifications\EmailVerificationNotification;
use Illuminate\Support\Facades\Cache;

class SellerController extends Controller
{
    public function __construct() {
        // Staff Permission Check
        $this->middleware(['permission:view_all_seller'])->only('index', 'show', 'show_verification_request');
        $this->middleware(['permission:login_as_seller'])->only('login');
        $this->middleware(['permission:pay_to_seller'])->only('payment_modal');
        $this->middleware(['permission:edit_seller'])->only('create', 'store', 'edit', 'update');
        $this->middleware(['permission:delete_seller'])->only('destroy', 'bulk_seller_delete', 'deleted', 'restore');
        $this->middleware(['permission:ban_seller'])->only('ban');
        $this->middleware(['permission:approve_seller'])->only('updateApproved', 'approve_seller', 'reject_seller');
    }

    /**
     * Shops owned by live seller accounts. whereHas (not a raw subquery) so the
     * User notDeleted scope applies and soft-deleted sellers drop out.
     */
    private function sellerShops()
    {
        return Shop::whereHas('user', function ($q) {
            $q->where('user_type', 'seller');
        });
    }

    public function index(Request $request)
    {
        $sort_search = $request->search;
        $status = $request->status;

        $shops = $this->sellerShops()
            ->select('shops.*')
            ->selectSub(
                OrderDetail::selectRaw('count(distinct order_id)')->whereColumn('order_details.seller_id', 'shops.user_id'),
                'orders_count'
            )
            ->latest();

        if ($sort_search != null) {
            $shops->where(function ($q) use ($sort_search) {
                $q->where('name', 'like', '%' . $sort_search . '%')
                    ->orWhere('phone', 'like', '%' . $sort_search . '%')
                    ->orWhereHas('user', function ($u) use ($sort_search) {
                        $u->where('name', 'like', '%' . $sort_search . '%')
                            ->orWhere('email', 'like', '%' . $sort_search . '%')
                            ->orWhere('phone', 'like', '%' . $sort_search . '%');
                    });
            });
        }

        switch ($status) {
            case 'approved':
                $shops->where('verification_status', 1);
                break;
            case 'pending':
                $shops->where('verification_status', '!=', 1)->whereNotNull('verification_info');
                break;
            case 'not_approved':
                $shops->where('verification_status', '!=', 1);
                break;
            case 'banned':
                $shops->whereHas('user', function ($q) {
                    $q->where('banned', 1);
                });
                break;
        }

        $shops = $shops->paginate(15);

        $stats = [
            'total'    => $this->sellerShops()->count(),
            'approved' => $this->sellerShops()->where('verification_status', 1)->count(),
            'pending'  => $this->sellerShops()->where('verification_status', '!=', 1)->whereNotNull('verification_info')->count(),
            'banned'   => $this->sellerShops()->whereHas('user', function ($q) { $q->where('banned', 1); })->count(),
            'due'      => $this->sellerShops()->where('admin_to_pay', '>', 0)->sum('admin_to_pay'),
        ];

        return view('backend.sellers.index', compact('shops', 'sort_search', 'status', 'stats'));
    }

    public function create()
    {
        return view('backend.sellers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:191',
            'email'        => 'required|email|max:191|unique:users,email',
            'phone'        => 'nullable|string|max:30',
            'password'     => 'required|string|min:6|confirmed',
            'shop_name'    => 'required|string|max:200',
            'shop_phone'   => 'nullable|string|max:30',
            'shop_address' => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($request) {
            $user = new User;
            $user->name = $request->name;
            $user->email = $request->email;
            $user->phone = $request->phone;
            $user->user_type = 'seller';
            $user->password = Hash::make($request->password);
            if (get_setting('email_verification') != 1) {
                $user->email_verified_at = now();
            }
            $user->save();

            $seller = new Seller;
            $seller->user_id = $user->id;
            $seller->save();

            $shop = new Shop;
            $shop->user_id = $user->id;
            $shop->name = $request->shop_name;
            $shop->phone = $request->shop_phone;
            $shop->address = $request->shop_address;
            $shop->slug = $this->uniqueSlug($request->shop_name);
            $shop->verification_status = $request->boolean('approve') ? 1 : 0;
            $shop->save();

            if (get_setting('email_verification') == 1) {
                try {
                    $user->notify(new EmailVerificationNotification());
                } catch (\Exception $e) {
                    // Mail failure must not lose the account; the seller can resend.
                }
            }
        });

        Cache::forget('verified_sellers_id');
        flash(translate('Seller has been inserted successfully'))->success();
        return redirect()->route('sellers.index');
    }

    public function show($id)
    {
        $shop = $this->sellerShops()->findOrFail($id);
        $user = $shop->user;

        $stats = [
            'orders'  => OrderDetail::where('seller_id', $user->id)->distinct()->count('order_id'),
            'sales'   => OrderDetail::where('seller_id', $user->id)->where('payment_status', 'paid')->sum('price'),
            'paid'    => Payment::where('seller_id', $user->id)->whereRaw("COALESCE(payment_method, '') != 'Seller paid to admin'")->sum('amount'),
            'pending' => SellerWithdrawRequest::where('user_id', $user->id)->where('status', 0)->sum('amount'),
        ];

        $payments = Payment::where('seller_id', $user->id)->latest()->take(10)->get();
        $withdraw_requests = SellerWithdrawRequest::where('user_id', $user->id)->latest()->take(10)->get();
        $verification_info = $shop->verification_info ? json_decode($shop->verification_info) : null;

        return view('backend.sellers.show', compact('shop', 'user', 'stats', 'payments', 'withdraw_requests', 'verification_info'));
    }

    public function edit($id)
    {
        $shop = $this->sellerShops()->findOrFail(decrypt($id));
        return view('backend.sellers.edit', compact('shop'));
    }

    public function update(Request $request, $id)
    {
        $shop = $this->sellerShops()->findOrFail($id);
        $user = $shop->user;

        $request->validate([
            'name'         => 'required|string|max:191',
            'email'        => ['required', 'email', 'max:191', Rule::unique('users', 'email')->ignore($user->id)],
            'phone'        => 'nullable|string|max:30',
            'password'     => 'nullable|string|min:6|confirmed',
            'shop_name'    => 'required|string|max:200',
            'shop_phone'   => 'nullable|string|max:30',
            'shop_address' => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($request, $shop, $user) {
            $user->name = $request->name;
            $user->email = $request->email;
            $user->phone = $request->phone;
            if (strlen($request->password) > 0) {
                $user->password = Hash::make($request->password);
            }
            $user->save();

            $shop->name = $request->shop_name;
            $shop->phone = $request->shop_phone;
            $shop->address = $request->shop_address;
            $shop->save();
        });

        flash(translate('Seller has been updated successfully'))->success();
        return redirect()->route('sellers.show', $shop->id);
    }

    /**
     * Soft delete, same as customers: the account is hidden by the User
     * notDeleted scope and can be restored. The shop is taken offline
     * (un-approved) so the storefront stops listing it. Orders and payment
     * history are kept — they are the store's financial records.
     */
    private function softDelete(Shop $shop)
    {
        $shop->verification_status = 0;
        $shop->save();

        $user = $shop->user;
        $user->is_deleted = 1;
        $user->deleted_at = now();
        $user->save();
    }

    public function destroy($id)
    {
        $this->softDelete($this->sellerShops()->findOrFail($id));
        Cache::forget('verified_sellers_id');

        flash(translate('Seller has been deleted successfully'))->success();
        return redirect()->route('sellers.index');
    }

    public function bulk_seller_delete(Request $request)
    {
        if ($request->id) {
            foreach ($this->sellerShops()->whereIn('id', (array) $request->id)->get() as $shop) {
                $this->softDelete($shop);
            }
            Cache::forget('verified_sellers_id');
        }

        return 1;
    }

    public function deleted(Request $request)
    {
        $sort_search = $request->search;
        $users = User::withoutGlobalScope('notDeleted')
            ->where('user_type', 'seller')
            ->where('is_deleted', 1)
            ->with('shop')
            ->orderBy('deleted_at', 'desc');
        if ($sort_search != null) {
            $users->where(function ($q) use ($sort_search) {
                $q->where('name', 'like', '%' . $sort_search . '%')->orWhere('email', 'like', '%' . $sort_search . '%');
            });
        }
        $users = $users->paginate(15);
        return view('backend.sellers.deleted', compact('users', 'sort_search'));
    }

    public function restore($id)
    {
        $user = User::withoutGlobalScope('notDeleted')->where('user_type', 'seller')->findOrFail($id);
        $user->is_deleted = 0;
        $user->deleted_at = null;
        $user->save();

        flash(translate('Seller account has been restored. Approve the shop again to list it on the storefront.'))->success();
        return redirect()->route('sellers.deleted');
    }

    public function show_verification_request($id)
    {
        return redirect()->to(route('sellers.show', $id) . '#verification');
    }

    public function approve_seller($id)
    {
        $shop = $this->sellerShops()->findOrFail($id);
        $shop->verification_status = 1;
        $shop->save();
        Cache::forget('verified_sellers_id');

        flash(translate('Seller has been approved successfully'))->success();
        return back();
    }

    public function reject_seller($id)
    {
        $shop = $this->sellerShops()->findOrFail($id);
        $shop->verification_status = 0;
        $shop->verification_info = null;
        $shop->save();
        Cache::forget('verified_sellers_id');

        flash(translate('Seller verification request has been rejected successfully'))->success();
        return back();
    }

    public function payment_modal(Request $request)
    {
        $shop = $this->sellerShops()->findOrFail($request->id);
        return view('backend.sellers.payment_modal', compact('shop'));
    }

    public function updateApproved(Request $request)
    {
        $shop = $this->sellerShops()->findOrFail($request->id);
        $shop->verification_status = $request->status == 1 ? 1 : 0;
        if ($shop->save()) {
            Cache::forget('verified_sellers_id');
            return 1;
        }
        return 0;
    }

    public function login($id)
    {
        $shop = $this->sellerShops()->findOrFail(decrypt($id));
        auth()->login($shop->user, true);

        return redirect()->route('seller.dashboard');
    }

    public function ban($id)
    {
        $shop = $this->sellerShops()->findOrFail($id);
        $user = $shop->user;

        if ($user->banned == 1) {
            $user->banned = 0;
            flash(translate('Seller has been unbanned successfully'))->success();
        } else {
            $user->banned = 1;
            flash(translate('Seller has been banned successfully'))->success();
        }

        $user->save();
        return back();
    }

    private function uniqueSlug($name)
    {
        $base = Str::slug($name) ?: 'shop';
        $slug = $base;
        $i = 1;
        while (Shop::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }
}
