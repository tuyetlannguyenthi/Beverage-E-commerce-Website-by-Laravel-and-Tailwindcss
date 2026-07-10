<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Product;
use App\Models\Voucher;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use SoftDeletes;
    protected $table = 'order';
    protected $fillable = [
        // Thông tin người đặt hàng / giao hàng - cho phép khách chỉnh sửa khi status=1
        'user_id',
        'name',
        'email',
        'phone',
        'address',
        'note',
        'created_by',
        'updated_by',

        // Trạng thái & thanh toán
        'status',
        'payment',
        'shipping_fee',

        // Voucher fields - không cho phép khách tự sửa
        'voucher_id',
        'voucher_code',
        'discount_total',
        'shipping_discount',
        'free_shipping',
        'gift_product_id',
        'voucher_note',

        // Hủy / hoàn hàng
        'cancel_reason',
        'return_reason',
        'return_type',
    ];

    protected $casts = [
        'status' => 'integer',
    ];

    public function voucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class, 'voucher_id');
    }

    public function giftProduct(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'gift_product_id');
    }

    const STATUS_CHO_XAC_NHAN   = 0;
    const STATUS_DA_XAC_NHAN    = 1;
    const STATUS_DANG_GIAO      = 2;
    const STATUS_DA_GIAO        = 3;
    const STATUS_DA_HUY         = 4;
    const STATUS_HOAN_HANG      = 5;

    public static function statusMap(): array
    {
        return [
            self::STATUS_CHO_XAC_NHAN   => 'Chờ xác nhận',
            self::STATUS_DA_XAC_NHAN    => 'Đã xác nhận',
            self::STATUS_DANG_GIAO      => 'Đang giao',
            self::STATUS_DA_GIAO        => 'Đã giao',
            self::STATUS_DA_HUY         => 'Đã hủy',
            self::STATUS_HOAN_HANG      => 'Hoàn hàng',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(Orderdetail::class, 'order_id');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(OrderHistory::class, 'order_id')->latest();
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class, 'order_id');
    }
}
