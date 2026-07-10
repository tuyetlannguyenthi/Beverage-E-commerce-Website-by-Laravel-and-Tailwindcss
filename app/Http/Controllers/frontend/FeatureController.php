<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class FeatureController extends Controller
{
    // Show a feature/collection page based on slug
    public function show($slug)
    {
        // Provide tailored pages for known slugs with hero + curated products
        $title = ucfirst($slug);
        $heroImage = null;
        $subtitle = null;
        $products = collect();

        switch ($slug) {
            case 'deal':
            case 'processing':
                $title = 'Deal Hot & Xử Lý Nhanh';
                $subtitle = 'Chọn lọc các sản phẩm đang giảm giá và xử lý nhanh bởi cửa hàng.';
                $heroImage = 'images/feature/deal-hero.png';
                $products = Product::where('price_sale', '>', 0)
                    ->where('status', 1)
                    ->orderByRaw('price_sale / price_buy ASC, created_at DESC')
                    ->paginate(24);
                break;
            case 'home':
                $title = 'Shopee Home - Tuyển Chọn';
                $subtitle = 'Sản phẩm ưu tiên cho gia đình và không gian sống.';
                $heroImage = 'images/feature/home-hero.jpg';
                // Some installations may not have an `is_featured` column.
                // Fallback: show recent active products (and prioritize sale items).
                $products = Product::where('status', 1)
                    ->orderByRaw('CASE WHEN price_sale > 0 THEN 0 ELSE 1 END, created_at DESC')
                    ->paginate(24);
                break;
            case 'vip':
                $title = 'Khách Hàng Thân Thiết';
                $subtitle = 'Ưu đãi độc quyền cho khách hàng thân thiết.';
                $heroImage = 'images/feature/vip-hero.jpg';
                // No `is_premium` column in some schemas — show sale items or high-value products.
                $products = Product::where('status', 1)
                    ->where(function($q){
                        $q->where('price_sale', '>', 0)->orWhere('price_buy', '>', 100000);
                    })
                    ->orderBy('created_at', 'desc')
                    ->paginate(24);
                break;
            case 'voucher':
                $title = 'Mã Giảm Giá & Voucher';
                $subtitle = 'Tổng hợp mã giảm giá và chương trình khuyến mãi.';
                $heroImage = 'images/feature/voucher-hero.png';
                // show discounted products as candidate for vouchers
                $products = Product::where('price_sale', '>', 0)
                    ->where('status', 1)
                    ->orderBy('created_at', 'desc')
                    ->paginate(24);
                break;
            case 'new':
                $title = 'Sản phẩm Mới';
                $products = Product::where('status', 1)
                    ->orderBy('created_at', 'desc')
                    ->paginate(24);
                break;
            default:
                // fallback: try to find category by slug and list
                $category = Category::where('slug', $slug)->first();
                if ($category) {
                    $title = $category->name;
                    $subtitle = $category->description ?? null;
                    $products = Product::where('category_id', $category->id)
                        ->where('status', 1)
                        ->orderBy('created_at', 'desc')
                        ->paginate(24);
                } else {
                    abort(404);
                }
        }

        return view('frontend.feature', compact('title', 'subtitle', 'heroImage', 'products', 'slug'));
    }
}
