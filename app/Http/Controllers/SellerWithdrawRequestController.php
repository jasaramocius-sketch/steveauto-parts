<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SellerWithdrawRequest;
use App\Models\User;
use Auth;

class SellerWithdrawRequestController extends Controller
{
    public function __construct() {
        // Staff Permission Check
        $this->middleware(['permission:view_seller_payout_requests'])->only('index');
        $this->middleware(['permission:pay_to_seller'])->only('payment_modal');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index(Request $request)
    {
        $status = $request->status;
        $sort_search = $request->search;

        $seller_withdraw_requests = SellerWithdrawRequest::with(['user' => function ($q) {
            $q->withoutGlobalScope('notDeleted')->with('shop');
        }])->latest();

        if ($status === 'pending') {
            $seller_withdraw_requests->where('status', 0);
        } elseif ($status === 'paid') {
            $seller_withdraw_requests->where('status', 1);
        }
        if ($sort_search != null) {
            $seller_withdraw_requests->whereHas('user', function ($q) use ($sort_search) {
                $q->withoutGlobalScope('notDeleted')->where(function ($u) use ($sort_search) {
                    $u->where('name', 'like', '%' . $sort_search . '%')
                        ->orWhere('email', 'like', '%' . $sort_search . '%')
                        ->orWhereHas('shop', function ($s) use ($sort_search) {
                            $s->where('name', 'like', '%' . $sort_search . '%');
                        });
                });
            });
        }

        $counts = [
            'all'     => SellerWithdrawRequest::count(),
            'pending' => SellerWithdrawRequest::where('status', 0)->count(),
            'paid'    => SellerWithdrawRequest::where('status', 1)->count(),
            'pending_amount' => SellerWithdrawRequest::where('status', 0)->sum('amount'),
        ];

        $seller_withdraw_requests = $seller_withdraw_requests->paginate(15);

        // Opening the list counts as seeing the new requests.
        SellerWithdrawRequest::where('viewed', 0)->update(['viewed' => 1]);

        return view('backend.sellers.seller_withdraw_requests.index', compact('seller_withdraw_requests', 'status', 'sort_search', 'counts'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $seller_withdraw_request = new SellerWithdrawRequest;
        $seller_withdraw_request->user_id = Auth::user()->id;
        $seller_withdraw_request->amount = $request->amount;
        $seller_withdraw_request->message = $request->message;
        $seller_withdraw_request->status = '0';
        $seller_withdraw_request->viewed = '0';
        if ($seller_withdraw_request->save()) {
            flash(translate('Request has been sent successfully'))->success();
            return redirect()->route('withdraw_requests.index');
        }
        else{
            flash(translate('Something went wrong'))->error();
            return back();
        }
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
    public function edit($id)
    {
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function payment_modal(Request $request)
    {
        $seller_withdraw_request = SellerWithdrawRequest::findOrFail($request->seller_withdraw_request_id);
        $user = User::where('user_type', 'seller')->findOrFail($seller_withdraw_request->user_id);
        return view('backend.sellers.seller_withdraw_requests.payment_modal', compact('user','seller_withdraw_request'));
    }

    public function message_modal(Request $request)
    {
        $seller_withdraw_request = SellerWithdrawRequest::findOrFail($request->id);
        if (Auth::user()->user_type == 'seller') {
            return view('frontend.partials.withdraw_message_modal', compact('seller_withdraw_request'));
        }
        elseif (Auth::user()->user_type == 'admin' || Auth::user()->user_type == 'staff') {
            return view('backend.sellers.seller_withdraw_requests.withdraw_message_modal', compact('seller_withdraw_request'));
        }
    }
}
