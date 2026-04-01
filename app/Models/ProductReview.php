<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductReview extends Model
{
    protected $table = 'product_reviews';
    protected $fillable = ['product_id', 'user_id', 'rating', 'author_name', 'content'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
