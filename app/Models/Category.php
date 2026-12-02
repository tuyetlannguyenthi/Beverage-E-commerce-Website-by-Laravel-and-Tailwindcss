<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Category extends Model
{
    use SoftDeletes;

    protected $table = 'categories';
    
    protected $fillable = ['name', 'slug', 'parent_id', 'status', 'sort_order', 'description', 'thumbnail', 'image', 'created_by', 'updated_by'];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'category_id');
    }
}
