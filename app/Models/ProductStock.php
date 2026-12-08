<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductStock extends Model
{
    // protected $table = 'products';
    protected $fillable = ['product_id', 'variant', 'sku', 'price', 'qty', 'image'];
    //
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function wholesalePrices()
    {
        return $this->hasMany(WholesalePrice::class);
    }

    public function getProductIdAttribute()
    {
        return $this->id;
    }

    public function getPriceAttribute()
    {
        return $this->unit_price;
    }

    public function getSkuAttribute()
    {
        return $this->id;
    }

    public function setProductIdAttribute($value)
    {
        $this->attributes['id'] = $value;
    }

    public function setPriceAttribute($value)
    {
        $this->unit_price = $value;
    }

    public function setQtyAttribute($value)
    {
        $this->attributes['vendorstock'] = $value;
    }
}
