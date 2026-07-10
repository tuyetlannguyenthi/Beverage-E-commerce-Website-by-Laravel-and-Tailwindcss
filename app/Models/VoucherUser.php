<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VoucherUser extends Model
{
    use HasFactory;

    protected $table = 'voucher_user';

    protected $fillable = [
        'voucher_id',
        'user_id',
        'saved_by',
        'saved_at',
        'used_count',
    ];

    public function voucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
