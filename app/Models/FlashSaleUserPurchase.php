<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FlashSaleUserPurchase extends Model
{
    protected $table = 'flash_sale_user_purchases';

    protected $fillable = [
        'flash_sale_product_id',
        'user_id',
        'campaign_date',
        'slot_id',
        'quantity',
        'purchased_at',
    ];

    public function flashSaleProduct(): BelongsTo
    {
        return $this->belongsTo(FlashSaleProduct::class, 'flash_sale_product_id');
    }
}
