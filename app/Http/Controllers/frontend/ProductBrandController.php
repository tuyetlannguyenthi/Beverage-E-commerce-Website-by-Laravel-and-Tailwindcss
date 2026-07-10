<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Product;

class ProductBrandController extends Controller
{
    public function list()
    {
        $brands = Brand::where('status', 1)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->paginate(12);

        return view('frontend.product-brands', [
            'brands' => $brands,
        ]);
    }

    public function index($slug)
    {
        // Lấy giá trị sort, direction, view từ request
        $sort = request()->get('sort', 'created_at');
        $direction = request()->get('direction', $sort === 'price_buy_desc' ? 'DESC' : 'ASC');
        $view = request()->get('view', 'grid');

        if ($sort === 'price_buy_desc') {
            $sort = 'price_buy';
        }

        // Tìm brand theo slug hoặc id
        $brand = Brand::where('status', 1)
            ->where(function ($query) use ($slug) {
                $query->where('slug', $slug)
                    ->orWhere('id', $slug);
            })
            ->first();

        if (!$brand) {
            $fallbackSlug = str_replace('-', ' ', $slug);
            $brand = Brand::where('status', 1)
                ->where(function ($query) use ($slug, $fallbackSlug) {
                    $query->where('slug', 'like', "$slug%")
                        ->orWhere('slug', 'like', "%$slug")
                        ->orWhere('name', 'like', "%$fallbackSlug%");
                })
                ->orderByRaw('LENGTH(slug) ASC')
                ->first();

            if ($brand) {
                return redirect()->route('site.product.brand', ['slug' => $brand->slug]);
            }
        }

        $brand = $brand ?? Brand::where('slug', $slug)
            ->orWhere('id', $slug)
            ->firstOrFail();

        // Lấy danh sách sản phẩm của brand này
        $productsQuery = Product::where('brand_id', $brand->id)
            ->where('status', 1);

        if ($sort === 'price_buy') {
            $productsQuery->orderBy(\Illuminate\Support\Facades\DB::raw('IF(price_sale > 0, price_sale, price_buy)'), $direction);
        } else {
            $productsQuery->orderBy($sort, $direction);
        }

        $products = $productsQuery->paginate(12)->appends(request()->query());

        return view('frontend.product-brand', [
            'brand' => $brand,
            'products' => $products,
            'view' => $view,
        ]);
    }
}
