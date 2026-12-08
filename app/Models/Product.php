<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use App;

class Product extends Model
{

    // protected $table = "products_working";
    protected $guarded = ['choice_attributes'];

    protected $with = ['product_translations', 'taxes'];

    protected static function booted()
    {
        static::addGlobalScope('notDeleted', function (Builder $query) {
            $query->where('products.status', 1);
        });
    }

    // products.unit_price is a generated column (GENERATED ALWAYS AS cost), so
    // MySQL silently discards writes to it. Store the price in `cost` instead.
    public function setUnitPriceAttribute($value)
    {
        $this->attributes['cost'] = $value;
    }

    // The catalog schema has no discount columns on products. A product's
    // discount comes from the active flash deal it belongs to (stored on
    // flash_deal_products), so the price helpers that read $product->discount,
    // discount_type and discount_start/end_date apply flash deals unchanged.
    protected $activeFlashDealProductCache = false;

    public function activeFlashDealProduct()
    {
        if ($this->activeFlashDealProductCache === false) {
            $this->activeFlashDealProductCache = static::activeFlashDealProducts()[$this->id] ?? null;
        }
        return $this->activeFlashDealProductCache;
    }

    // All products in currently running flash deals, keyed by product_id.
    // Loaded once per request (a listing page prices dozens of products).
    public static function activeFlashDealProducts()
    {
        static $rows = null;
        if ($rows === null) {
            $now = time();
            $rows = FlashDealProduct::query()
                ->join('flash_deals', 'flash_deals.id', '=', 'flash_deal_products.flash_deal_id')
                ->where('flash_deals.status', 1)
                ->where('flash_deals.start_date', '<=', $now)
                ->where('flash_deals.end_date', '>=', $now)
                ->select('flash_deal_products.*', 'flash_deals.start_date', 'flash_deals.end_date')
                ->get()
                ->keyBy('product_id')
                ->all();
        }
        return $rows;
    }

    public function getDiscountAttribute($value)
    {
        if (array_key_exists('discount', $this->attributes)) {
            return $value;
        }
        return optional($this->activeFlashDealProduct())->discount ?? 0;
    }

    public function getDiscountTypeAttribute($value)
    {
        if (array_key_exists('discount_type', $this->attributes)) {
            return $value;
        }
        return optional($this->activeFlashDealProduct())->discount_type;
    }

    public function getDiscountStartDateAttribute($value)
    {
        if (array_key_exists('discount_start_date', $this->attributes)) {
            return $value;
        }
        return optional($this->activeFlashDealProduct())->start_date;
    }

    public function getDiscountEndDateAttribute($value)
    {
        if (array_key_exists('discount_end_date', $this->attributes)) {
            return $value;
        }
        return optional($this->activeFlashDealProduct())->end_date;
    }

    public function getTranslation($field = '', $lang = false)
    {
        $lang = $lang == false ? App::getLocale() : $lang;
        $product_translations = $this->product_translations->where('lang', $lang)->first();
        return $product_translations != null ? $product_translations->$field : $this->$field;
    }

    public function product_translations()
    {
        return $this->hasMany(ProductTranslation::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class)->where('status', 1);
    }

    // Average of published reviews, rounded to 1 decimal (0 when none). The
    // catalog schema has no products.rating column, so it's computed on
    // demand. Memoised in a plain property, NOT $this->attributes — otherwise
    // a later save() would try to write the non-existent column.
    protected $computedRating = null;

    public function getRatingAttribute()
    {
        if (!$this->exists) {
            return 0;
        }
        return $this->computedRating ??= round((float) $this->reviews()->avg('rating'), 1);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }


    public function taxes()
    {
        return $this->hasMany(ProductTax::class);
    }

    public function flash_deal_product()
    {
        return $this->hasOne(FlashDealProduct::class);
    }

    public function bids()
    {
        return $this->hasMany(AuctionProductBid::class);
    }
}
