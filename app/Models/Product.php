<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Category;
use App\Models\Brand;
use App\Models\StockMovement;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Auth;

class Product extends Model
{
    use SoftDeletes;
    protected $table = 'products';

    protected $fillable = [
        'category_id',
        'brand_id',
        'name',
        'slug',
        'content',
        'description',
        'price_buy',
        'price_sale',
        'qty',
        'qty_defective',
        'thumbnail',
        'created_by',
        'updated_by',
        'status'
    ];

    protected $casts = [
        'price_buy' => 'decimal:2',
        'price_sale' => 'decimal:2',
        'qty' => 'integer',
        'qty_defective' => 'integer',
        'status' => 'integer',
        'created_by' => 'integer',
        'updated_by' => 'integer'
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }


    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->where('status', 1)->orderBy('price_sale')->orderBy('price_buy');
    }

    public function allVariants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->orderBy('price_sale')->orderBy('price_buy');
    }

    public function getHasVariantsAttribute(): bool
    {
        return $this->allVariants()->count() > 0;
    }

    public function getPriceRangeAttribute(): array
    {
        $variants = $this->variants; // active ones
        if ($variants->isEmpty()) {
            return [
                'min_buy' => $this->price_buy,
                'max_buy' => $this->price_buy,
                'min_sale' => $this->price_sale,
                'max_sale' => $this->price_sale,
                'min_actual' => ($this->price_sale > 0) ? $this->price_sale : $this->price_buy,
                'max_actual' => ($this->price_sale > 0) ? $this->price_sale : $this->price_buy,
                'has_sale' => !is_null($this->price_sale) && $this->price_sale > 0
            ];
        }

        $buyPrices = $variants->pluck('price_buy')->filter(function($val) { return $val !== null; })->toArray();
        $salePrices = $variants->pluck('price_sale')->filter(function($val) { return $val !== null && $val > 0; })->toArray();

        $actualPrices = $variants->map(function($v) {
            return ($v->price_sale > 0) ? $v->price_sale : $v->price_buy;
        })->toArray();

        return [
            'min_buy' => !empty($buyPrices) ? min($buyPrices) : 0,
            'max_buy' => !empty($buyPrices) ? max($buyPrices) : 0,
            'min_sale' => !empty($salePrices) ? min($salePrices) : null,
            'max_sale' => !empty($salePrices) ? max($salePrices) : null,
            'min_actual' => !empty($actualPrices) ? min($actualPrices) : 0,
            'max_actual' => !empty($actualPrices) ? max($actualPrices) : 0,
            'has_sale' => !empty($salePrices)
        ];
    }

    public function getTotalVariantStockAttribute(): int
    {
        return $this->variants->sum('qty');
    }

    public function syncFromVariants()
    {
        $variants = $this->variants; // active ones
        if ($variants->count() > 0) {
            $this->qty = $variants->sum('qty');
            $this->price_buy = $variants->min('price_buy') ?? 0;
            
            $activeSalePrices = $variants->where('price_sale', '>', 0)->pluck('price_sale');
            if ($activeSalePrices->count() > 0) {
                $this->price_sale = $activeSalePrices->min();
            } else {
                $this->price_sale = null;
            }
            $this->save();
        }
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class)->latest();
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(ProductFavorite::class);
    }

    public function getAverageRatingAttribute(): float
    {
        $count = $this->reviews()->count();
        if ($count === 0) return 0.0;
        return round($this->reviews()->avg('rating'), 1);
    }

    public function getReviewsCountAttribute(): int
    {
        return $this->reviews()->count();
    }

    /**
     * Decrement stock and log movement
     */
    public function decrementStock($qty, $variantId = null, $note = 'Bán hàng (Đơn hàng mới)', $orderId = null)
    {
        if ($variantId) {
            $variant = ProductVariant::find($variantId);
            if ($variant) {
                $variant->decrement('qty', $qty);
            }
        }
        
        $this->decrement('qty', $qty);

        StockMovement::create([
            'product_id' => $this->id,
            'variant_id' => $variantId,
            'type' => 'out',
            'quantity' => -$qty,
            'note' => $note,
            'order_id' => $orderId,
            'created_by' => session('user_site')['id'] ?? Auth::id()
        ]);
    }

    /**
     * Increment stock and log movement
     */
    public function incrementStock($qty, $variantId = null, $note = 'Nhập kho/Hoàn hàng', $orderId = null)
    {
        if ($variantId) {
            $variant = ProductVariant::find($variantId);
            if ($variant) {
                $variant->increment('qty', $qty);
            }
        }
        
        $this->increment('qty', $qty);

        StockMovement::create([
            'product_id' => $this->id,
            'variant_id' => $variantId,
            'type' => 'in',
            'quantity' => $qty,
            'note' => $note,
            'order_id' => $orderId,
            'created_by' => session('user_site')['id'] ?? Auth::id()
        ]);
    }

    /**
     * Add to defective stock and log movement
     */
    public function addDefective($qty, $variantId = null, $note = 'Hàng lỗi/Hỏng', $orderId = null)
    {
        // Currently we don't have qty_defective on ProductVariant, so only on Product
        $this->increment('qty_defective', $qty);

        StockMovement::create([
            'product_id' => $this->id,
            'variant_id' => $variantId,
            'type' => 'in', // Technically it's 'in' to the defective category
            'quantity' => $qty,
            'note' => '[LỖI] ' . $note,
            'order_id' => $orderId,
            'created_by' => session('user_site')['id'] ?? Auth::id()
        ]);
    }
}