<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FlashSaleProduct extends Model
{
    protected $table = 'flash_sale_products';

    protected $fillable = [
        'campaign_id',
        'product_id',
        'flash_sale_price',
        'flash_sale_stock',
        'sold_count',
        'user_limit',
    ];

    protected $casts = [
        'flash_sale_price' => 'decimal:2',
        'flash_sale_stock' => 'integer',
        'sold_count' => 'integer',
        'user_limit' => 'integer',
    ];

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(FlashSaleCampaign::class, 'campaign_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function holds(): HasMany
    {
        return $this->hasMany(FlashSaleHold::class, 'flash_sale_product_id');
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(FlashSaleUserPurchase::class, 'flash_sale_product_id');
    }

    public function getAvailableStockAttribute(): int
    {
        return max(0, (int) $this->flash_sale_stock - (int) $this->sold_count);
    }
}
