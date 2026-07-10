<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Shop extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'image',
        'banner',
        'rating',
        'response_rate',
        'total_products',
        'total_followers',
        'joined_date',
        'is_verified',
        'status',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'rating' => 'decimal:2',
        'response_rate' => 'decimal:2',
        'total_products' => 'integer',
        'total_followers' => 'integer',
        'is_verified' => 'boolean',
        'status' => 'integer',
        'joined_date' => 'datetime'
    ];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class)->where('products.status', 1);
    }
}
