<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Brand extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 
        'slug', 
        'image', 
        'status',
        'banner',
        'rating',
        'response_rate',
        'total_reviews',
        'total_products',
        'total_followers',
        'joined_date',
        'is_verified',
        'description',
        'sort_order',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'rating' => 'float',
        'response_rate' => 'float',
        'joined_date' => 'datetime',
        'is_verified' => 'boolean',
    ];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function getLogoAttribute()
    {
        return $this->image;
    }

    public function getAverageRating(): float
    {
        $reviews = $this->products()
            ->with('reviews')
            ->get()
            ->flatMap->reviews;
        
        if ($reviews->isEmpty()) {
            return 0;
        }
        
        return round($reviews->avg('rating'), 2);
    }

    public function getTotalFollowers(): int
    {
        return $this->total_followers ?? 0;
    }

    public function getResponseRate(): float
    {
        return $this->response_rate ?? 100;
    }
}
