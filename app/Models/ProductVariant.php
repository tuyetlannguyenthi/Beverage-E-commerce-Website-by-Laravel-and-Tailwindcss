<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariant extends Model
{
    protected $table = 'product_variants';
    protected $fillable = ['product_id', 'name', 'type', 'volume', 'price_cost', 'price_buy', 'price_sale', 'qty', 'status', 'thumbnail'];

    protected $casts = [
        'price_cost' => 'float',
        'price_buy' => 'float',
        'price_sale' => 'float',
        'qty' => 'integer',
        'status' => 'integer',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get variant display name (e.g., "Lon 330ml")
     */
    public function getDisplayNameAttribute(): string
    {
        $parts = [];
        if ($this->type) {
            $parts[] = $this->type;
        }
        if ($this->volume) {
            $parts[] = $this->volume;
        }
        return !empty($parts) ? implode(' ', $parts) : "Variant {$this->id}";
    }
}

