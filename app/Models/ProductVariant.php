<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariant extends Model
{
    protected $table = 'product_variants';
    protected $fillable = ['product_id', 'name', 'price_buy', 'price_sale', 'qty', 'status'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}

