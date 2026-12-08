<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\User;

class PaymentController extends Controller
{
    public function __construct() {
        // Staff Permission Check
        $this->middleware(['permission:seller_payment_history'])->only('payment_histories', 'show');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    // public function index()
    // {
    //     $payments = Payment::where('seller_id', Auth::user()->seller->id)->paginate(9);
    //     return view('seller.payment_history', compact('payments'));
    // }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function payment_histories(Request $request)
    {
        $sort_search = $request->search;
        $type = $request->type;

        $payments = Payment::with(['seller' => function ($q) {
            // Keep history readable after a seller is soft-deleted.
            $q->withoutGlobalScope('notDeleted')->with('shop');
        }])->latest();

        if ($sort_search != null) {
            $seller_ids = User::withoutGlobalScope('notDeleted')
                ->where('user_type', 'seller')
                ->where(function ($q) use ($sort_search) {
                    $q->where('name', 'like', '%' . $sort_search . '%')
                        ->orWhere('email', 'like', '%' . $sort_search . '%')
                        ->orWhereHas('shop', function ($s) use ($sort_search) {
                            $s->where('name', 'like', '%' . $sort_search . '%');
                        });
                })->pluck('id');
            $payments->where(function ($q) use ($seller_ids, $sort_search) {
                $q->whereIn('seller_id', $seller_ids)->orWhere('txn_code', 'like', '%' . $sort_search . '%');
            });
        }
        if ($type == 'payout') {
            $payments->whereRaw("COALESCE(payment_method, '') != 'Seller paid to admin'");
        } elseif ($type == 'received') {
            $payments->where('payment_method', 'Seller paid to admin');
        }

        $totals = [
            'paid_out' => Payment::where('payment_method', '!=', 'Seller paid to admin')->sum('amount'),
            'received' => Payment::where('payment_method', 'Seller paid to admin')->sum('amount'),
            'count'    => Payment::count(),
        ];

        $payments = $payments->paginate(15);
        return view('backend.sellers.payment_histories.index', compact('payments', 'sort_search', 'type', 'totals'));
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
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $user = User::withoutGlobalScope('notDeleted')->where('user_type', 'seller')->findOrFail(decrypt($id));
        $payments = Payment::where('seller_id', $user->id)->latest()->paginate(20);
        $total_paid = Payment::where('seller_id', $user->id)->whereRaw("COALESCE(payment_method, '') != 'Seller paid to admin'")->sum('amount');
        return view('backend.sellers.payment', compact('payments', 'user', 'total_paid'));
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
}
