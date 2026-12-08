<?php

namespace App\Services;

use App\Models\FlashDeal;
use App\Models\FlashDealProduct;
use App\Models\Product;

class ProductFlashDealService
{
    public function store(array $data, Product $product)
    {
        $collection = collect($data);

        if ($collection['flash_deal_id']) {
            $flash_deal_product = FlashDealProduct::firstOrNew([
                'flash_deal_id' => $collection['flash_deal_id'], 
                'product_id' => $product->id]
                );
            $flash_deal_product->flash_deal_id = $collection['flash_deal_id'];
            $flash_deal_product->product_id = $product->id;
            // The deal discount lives on flash_deal_products; Product reads it
            // from the active deal (products has no discount columns).
            $flash_deal_product->discount = $collection['flash_discount'] ?? 0;
            $flash_deal_product->discount_type = $collection['flash_discount_type'];
            $flash_deal_product->save();
        }

    }

}
