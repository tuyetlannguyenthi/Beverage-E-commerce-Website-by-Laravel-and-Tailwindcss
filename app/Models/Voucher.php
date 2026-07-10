<?php

namespace App\Models;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Voucher extends Model
{
    use HasFactory;

    protected $table = 'vouchers';

    protected $fillable = [
        'code',
        'type',
        'value',
        'description',
        'minimum_order_amount',
        'max_quantity',
        'remaining_quantity',
        'per_user_limit',
        'target_category_id',
        'target_customer_type',
        'gift_product_id',
        'status',
        'expires_at',
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'minimum_order_amount' => 'decimal:2',
        'expires_at' => 'datetime',
    ];

    public function targetCategory(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'target_category_id');
    }

    public function giftProduct(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'gift_product_id');
    }

    public function walletUsers(): HasMany
    {
        return $this->hasMany(VoucherUser::class);
    }

    public function redemptions(): HasMany
    {
        return $this->hasMany(VoucherRedemption::class);
    }

    public function isExpired(): bool
    {
        return $this->expires_at && Carbon::now()->greaterThan($this->expires_at);
    }

    public function isActive(): bool
    {
        return $this->status === 'active' && !$this->isExpired() && $this->remaining_quantity > 0;
    }

    public function computeDiscount(float $subtotal, float $shippingAmount = 0): array
    {
        $discount = 0;
        $shippingDiscount = 0;
        $note = null;

        switch ($this->type) {
            case 'fixed':
                $discount = min($this->value, $subtotal);
                break;
            case 'percent':
                $discount = round($subtotal * ($this->value / 100), 2);
                break;
            case 'free_shipping':
                $shippingDiscount = $shippingAmount;
                break;
            case 'gift':
                $note = 'Tặng 1 chai nước mới ra mắt.';
                break;
        }

        return [
            'discount_amount' => max(0, $discount),
            'shipping_discount' => max(0, $shippingDiscount),
            'note' => $note,
        ];
    }

    public function satisfiesCustomerType(User $user): bool
    {
        switch ($this->target_customer_type) {
            case 'new_customer':
                return $user->orders()->count() === 0;
            case 'resurrect':
                $lastOrder = $user->orders()->latest('created_at')->first();
                return $lastOrder === null || now()->diffInDays($lastOrder->created_at) >= 30;
            case 'vip':
                return in_array($user->membership_level, ['gold', 'diamond']);
            default:
                return true;
        }
    }

    public function canApplyToCart(array $cart): bool
    {
        if (!$this->target_category_id) {
            return true;
        }

        foreach ($cart as $item) {
            $productId = (int)explode(':', (string)$item['product_id'])[0];
            $product = Product::find($productId);
            if (!$product || !$product->category || $product->category->id !== $this->target_category_id) {
                return false;
            }
        }

        return true;
    }
}
