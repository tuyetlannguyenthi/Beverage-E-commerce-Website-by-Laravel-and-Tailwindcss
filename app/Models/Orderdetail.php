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
protected $fillable = ['order_id','product_id','qty','price','discount','amount','payment'];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}