<?php

namespace App\Http\Middleware;

use Closure;

/**
 * The catalog belongs to the store: products have no owner (no products.user_id),
 * so seller-side product, bulk upload, review and coupon pages cannot work and
 * used to fail with a 500. Send the seller back to the dashboard instead.
 */
class SellerCatalogDisabled
{
    public function handle($request, Closure $next)
    {
        $message = translate('Products are managed by the store, so this section is not available for sellers.');

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['result' => false, 'message' => $message], 403);
        }

        flash($message)->warning();
        return redirect()->route('seller.dashboard');
    }
}
