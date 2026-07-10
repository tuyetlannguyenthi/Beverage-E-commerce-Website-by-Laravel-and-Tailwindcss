<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class ProductReview extends Model
{
    protected $table = 'product_reviews';
    protected $fillable = [
        'product_id',
        'user_id',
        'order_id',
        'rating',
        'author_name',
        'content',
        'status',
        'admin_reply',
    ];

    protected $casts = [
        'rating' => 'integer',
        'status' => 'integer',
    ];

    // ─── Relationships ────────────────────────────────────────────────────────

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    /**
     * Chỉ lấy review đang hiển thị (status = 1).
     * Được dùng khi tính điểm trung bình và hiển thị ngoài trang chủ.
     */
    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('status', 1);
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────

    public function isVisible(): bool
    {
        return $this->status === 1;
    }

    public function starLabel(): string
    {
        return str_repeat('★', $this->rating) . str_repeat('☆', 5 - $this->rating);
    }
}
