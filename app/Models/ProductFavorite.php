<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductFavorite extends Model
{
    protected $table = 'product_favorites';
    protected $fillable = ['product_id', 'user_id'];
}

