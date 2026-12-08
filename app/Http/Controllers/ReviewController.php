<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Product;
use App\Models\OrderDetail;
use Auth;

class ReviewController extends Controller
{
    public function __construct() {
        // Staff Permission Check
        $this->middleware(['permission:view_product_reviews'])->only('index');
        $this->middleware(['permission:publish_product_review'])->only('updatePublished');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $reviews = Review::query();
        if($request->rating){
            $reviews->orderBy('rating', explode(",",$request->rating)[1]);
        }
        $reviews = $reviews->orderBy('created_at', 'desc')->paginate(15);
        return view('backend.product.reviews.index', compact('reviews'));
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
        // Server-side rules (the button checks too, but the URL can be posted directly).
        if (!Auth::check() || Auth::user()->user_type != 'customer') {
            flash(translate('Please login as a customer to review this product.'))->warning();
            return back();
        }
        if (!user_has_purchased($request->product_id)) {
            flash(translate('Sorry, you need to buy this product to give a review.'))->warning();
            return back();
        }
        if (Review::where('user_id', Auth::user()->id)->where('product_id', $request->product_id)->exists()) {
            flash(translate('You have already reviewed this product.'))->warning();
            return back();
        }
        $request->validate(['rating' => 'required|integer|min:1|max:5', 'comment' => 'required']);

        $review = new Review;
        $review->product_id = $request->product_id;
        $review->user_id = Auth::user()->id;
        $review->rating = $request->rating;
        $review->comment = $request->comment;
        $review->photos = implode(',', (array) $request->photos);
        $review->viewed = '0';
        $review->save();
        $product = Product::findOrFail($request->product_id);
        // No products.rating column in the catalog schema: the product's
        // rating is computed from its published reviews (Product::getRatingAttribute).

        if($product->added_by == 'seller'){
            $seller = $product->user->shop;
            $seller->rating = (($seller->rating*$seller->num_of_reviews)+$review->rating)/($seller->num_of_reviews + 1);
            $seller->num_of_reviews += 1;
            $seller->save();
        }

        flash(translate('Review has been submitted successfully'))->success();
        return back();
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

    public function updatePublished(Request $request)
    {
        $review = Review::findOrFail($request->id);
        $review->status = $request->status;
        $review->save();

        $product = Product::findOrFail($review->product->id);
        // No products.rating column in the catalog schema: the product's
        // rating is computed from its published reviews (Product::getRatingAttribute).

        if($product->added_by == 'seller'){
            $seller = $product->user->shop;
            if ($review->status) {
                $seller->rating = (($seller->rating*$seller->num_of_reviews)+$review->rating)/($seller->num_of_reviews + 1);
                $seller->num_of_reviews += 1;
            }
            else {
                $seller->rating = (($seller->rating*$seller->num_of_reviews)-$review->rating)/max(1, $seller->num_of_reviews - 1);
                $seller->num_of_reviews -= 1;
            }

            $seller->save();
        }

        return 1;
    }

    public function product_review_modal(Request $request){
        if (!user_has_purchased($request->product_id)) {
            return response()->json(['message' => translate('Sorry, you need to buy this product to give a review.')], 403);
        }
        $product = Product::where('id',$request->product_id)->first();
        $review = Review::where('user_id',Auth::user()->id)->where('product_id',$product->id)->first();
        return view('frontend.user.product_review_modal', compact('product','review'));
    }

    /**
     * Customer "Reviews" tab: lists every product the customer has purchased
     * along with its review status (pending vs already reviewed).
     */
    public function my_reviews(Request $request)
    {
        $user_id = Auth::user()->id;

        // Distinct products this customer has purchased (excludes soft-deleted orders).
        $purchased_ids = OrderDetail::whereIn('order_id', function ($q) use ($user_id) {
                $q->select('id')->from('orders')
                  ->where('user_id', $user_id)
                  ->where('is_deleted', 0);
            })
            ->whereNotNull('product_id')
            ->pluck('product_id')
            ->unique()
            ->values();

        // Keep only products that still exist (Product global scope hides deleted ones).
        $existing_ids = Product::whereIn('id', $purchased_ids)->pluck('id');
        $all_ids = $purchased_ids->intersect($existing_ids)->values();

        // This user's reviews for those products, keyed by product_id.
        $reviews = Review::where('user_id', $user_id)
            ->whereIn('product_id', $all_ids)
            ->get()
            ->keyBy('product_id');

        $reviewed_ids = $all_ids->filter(fn ($id) => $reviews->has($id))->values();
        $pending_ids  = $all_ids->reject(fn ($id) => $reviews->has($id))->values();

        // Filter tab: all | pending | reviewed
        $filter = $request->get('filter', 'all');
        $ids = $filter == 'pending' ? $pending_ids : ($filter == 'reviewed' ? $reviewed_ids : $all_ids);

        $products = Product::whereIn('id', $ids)->orderByRaw('FIELD(id, ' . ($ids->count() ? $ids->implode(',') : '0') . ')')->paginate(15);

        $counts = [
            'all'      => $all_ids->count(),
            'pending'  => $pending_ids->count(),
            'reviewed' => $reviewed_ids->count(),
        ];

        return view('frontend.user.my_reviews', compact('products', 'reviews', 'filter', 'counts'));
    }
}
