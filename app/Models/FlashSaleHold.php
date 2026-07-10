<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FlashSaleHold extends Model
{
    protected $table = 'flash_sale_holds';

    protected $fillable = [
        'flash_sale_product_id',
        'user_id',
        'quantity',
        'expires_at',
    ];

    public function flashSaleProduct(): BelongsTo
    {
        return $this->belongsTo(FlashSaleProduct::class, 'flash_sale_product_id');
    }
}
