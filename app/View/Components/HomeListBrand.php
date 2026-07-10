<?php

namespace App\View\Components;

use Illuminate\View\Component;
use App\Models\Brand;

class HomeListBrand extends Component
{
    public function render()
    {
        // Lấy thương hiệu trực tiếp từ database để hiển thị đầy đủ.
        $brands = Brand::where('status', 1)
                           ->orderBy('sort_order', 'ASC')
                           ->orderBy('id', 'ASC')
                           ->get();

        return view('components.home-list-brand', compact('brands'));
    }
} 