<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use SoftDeletes;
    protected $table = 'order';
    protected $fillable = ['status','payment'];

    const STATUS_DANG_XAC_NHAN = 1;
    const STATUS_DANG_GIAO     = 2;
    const STATUS_GIAO_THANH_CONG = 3;

    public static function statusMap(): array
    {
        return [
            self::STATUS_DANG_XAC_NHAN   => 'Đang xác nhận',
            self::STATUS_DANG_GIAO       => 'Đang giao',
            self::STATUS_GIAO_THANH_CONG => 'Giao thành công',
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
}
