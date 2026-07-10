<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderHistory extends Model
{
    protected $table = 'order_histories';
    protected $fillable = [
        'order_id',
        'status',       // Cột cũ - giữ để tương thích ngược
        'old_status',   // Trạng thái trước khi thay đổi
        'new_status',   // Trạng thái mới sau khi thay đổi
        'note',
        'created_by',
        'actor',        // Người thao tác: 'customer' hoặc 'admin'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
