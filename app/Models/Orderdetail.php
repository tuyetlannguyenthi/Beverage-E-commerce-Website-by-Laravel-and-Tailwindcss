<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Orderdetail extends Model
{
    use SoftDeletes;

    protected $table = 'orderdetail';
    public $timestamps = false;
    protected $fillable = ['order_id','product_id','qty','price','discount','amount','payment','is_gift','meta','variant_id'];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id');
    }
}