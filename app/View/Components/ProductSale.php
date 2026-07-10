<?php

namespace App\View\Components;
use App\Models\Product;
use Illuminate\View\Component;

class ProductSale extends Component
{
    public function render()
    {
        // Lấy sản phẩm đang sale từ database, hiển thị theo số lượng DB (số item không cố định)
        $products = Product::where('status', 1)
            ->where('price_sale', '>', 0)
            ->orderBy('created_at', 'DESC')
            ->get();

        return view('components.product-sale', compact('products'));
    }
}