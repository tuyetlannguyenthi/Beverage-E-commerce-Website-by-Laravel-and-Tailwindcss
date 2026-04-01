<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Banner extends Model
{
    use SoftDeletes;

    protected $table = 'banner'; // hoặc 'banners' nếu tên bảng là số nhiều
    protected $fillable = [
        'name', 
        'link', 
        'image', 
        'position', 
        'status', 
        'description', 
        'sort_order', 
        'created_by', 
        'updated_by'
    ];
}
