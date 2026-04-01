<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class ProductController extends Controller 
{
    public function index(Request $request)
    {
        $q          = trim((string)$request->get('q', ''));
        $minPrice   = $request->get('min_price');
        $maxPrice   = $request->get('max_price');
        $capacity   = $request->get('capacity');
        $sort       = $request->get('sort', 'relevance');
        $view       = $request->get('view', 'grid');

        $products = Product::query()
            ->where('status', 1)
            ->with(['variants:id,product_id,name,price_buy,price_sale', 'images'])
            ->select('products.*');

        // Search by keyword
        if ($q !== '') {
            $products->where(function($w) use ($q) {
                $w->where('products.name', 'like', "%$q%")
                  ->orWhere('products.slug', 'like', "%$q%")
                  ->orWhere('products.content', 'like', "%$q%")
                  ->orWhereHas('variants', function($v) use ($q) {
                      $v->where('name', 'like', "%$q%");
                  });
            });
        }

        // Lọc theo giá (xét theo giá sale nếu có, không thì theo giá gốc)
        if ($minPrice !== null) {
            $products->where(function($w) use ($minPrice) {
                $w->where('price_sale', '>=', $minPrice)
                  ->orWhere(function($w2) use ($minPrice) {
                      $w2->whereNull('price_sale')->orWhere('price_sale', 0);
                  })
                  ->orWhere('price_buy', '>=', $minPrice);
            });
        }
        if ($maxPrice !== null) {
            $products->where(function($w) use ($maxPrice) {
                $w->where('price_sale', '<=', $maxPrice)
                  ->orWhere(function($w2) use ($maxPrice) {
                      $w2->whereNull('price_sale')->orWhere('price_sale', 0);
                  })
                  ->orWhere('price_buy', '<=', $maxPrice);
            });
        }

        // Lọc theo dung tích (variant name)
        if (!empty($capacity)) {
            $products->whereHas('variants', function($qv) use ($capacity) {
                $qv->where('name', $capacity)->where('status', 1);
            });
        }

        // Subquery tính số lượng bán theo product_id để dùng cho sort và topSelling
        $salesSub = DB::table('orderdetail as od')
            ->select('od.product_id', DB::raw('SUM(od.qty) as sold_qty'))
            ->groupBy('od.product_id');

        // Biểu thức % giảm giá để sắp xếp
        $discountExprSql = 'CASE WHEN price_sale IS NULL OR price_sale = 0 OR price_sale >= price_buy THEN 0 ELSE (price_buy - price_sale) / price_buy END';

        // Sắp xếp
        switch ($sort) {
            case 'price_asc':
                $products->orderBy(DB::raw('IFNULL(NULLIF(price_sale,0), price_buy)'), 'asc');
                break;
            case 'price_desc':
                $products->orderBy(DB::raw('IFNULL(NULLIF(price_sale,0), price_buy)'), 'desc');
                break;
            case 'bestseller':
                $products
                    ->leftJoinSub($salesSub, 'sales', 'sales.product_id', '=', 'products.id')
                    ->addSelect(DB::raw('COALESCE(sales.sold_qty,0) as sold_qty'))
                    ->orderBy('sold_qty', 'desc');
                break;
            case 'newest':
                $products->orderBy('products.created_at', 'desc');
                break;
            case 'discount':
                $products->addSelect(DB::raw("($discountExprSql) as discount_percent"))
                         ->orderBy('discount_percent', 'desc');
                break;
            default: // relevance
                $products->orderBy('products.created_at', 'desc');
        }

        // Kết quả: nếu bán chạy thì giới hạn 3 sản phẩm, ngược lại phân trang
        if ($sort === 'bestseller') {
            $results = $products->limit(3)->get();
        } else {
            $results = $products->paginate(12)->appends($request->query());
        }

        // Lấy top 3 bán chạy (để dùng ở nơi khác nếu cần)
        $topSelling = Product::where('status', 1)
            ->leftJoinSub($salesSub, 'sales', 'sales.product_id', '=', 'products.id')
            ->select('products.*', DB::raw('COALESCE(sales.sold_qty,0) as sold_qty'))
            ->orderBy('sold_qty', 'desc')
            ->limit(3)
            ->get();

        // Các dung tích khả dụng (distinct từ variants)
        $capacities = ProductVariant::where('status', 1)
            ->select('name')
            ->distinct()
            ->orderByRaw("FIELD(name, '10ml','30ml','50ml','100ml') ASC")
            ->pluck('name');

        return view('frontend.product', [
            'products' => $results,
            'topSelling' => $topSelling,
            'capacities' => $capacities,
            'view' => $view,
            'q' => $q,
        ]);
    }

    public function detail($slug)
    {
        $product = Product::where('slug', $slug)
                         ->where('status', 1)
                         ->with(['images', 'variants', 'reviews'])
                         ->firstOrFail();

        $related_products = Product::where('status', 1)
                                 ->where('id', '!=', $product->id)
                                 ->where('category_id', $product->category_id)
                                 ->limit(4)
                                 ->get();

        $avgRating = $product->average_rating;
        $reviewsCount = $product->reviews_count;

        return view('frontend.product-detail', compact('product', 'related_products', 'avgRating', 'reviewsCount'));
    }

    public function search(Request $request)
    {
        $q          = trim((string)$request->get('q', ''));
        $minPrice   = $request->get('min_price');
        $maxPrice   = $request->get('max_price');
        $capacity   = $request->get('capacity'); // ví dụ: 10ml, 50ml, 100ml
        $discount   = $request->boolean('discount'); // chỉ sản phẩm có giảm giá
        $sort       = $request->get('sort', 'relevance'); // relevance|price_asc|price_desc|bestseller|newest|discount
        $view       = $request->get('view', 'grid');

        $products = Product::query()
            ->where('status', 1)
            ->with(['variants:id,product_id,name,price_buy,price_sale', 'images'])
            ->select('products.*');

        if ($q !== '') {
            $products->where(function($w) use ($q) {
                $w->where('products.name', 'like', "%$q%")
                  ->orWhere('products.slug', 'like', "%$q%")
                  ->orWhere('products.content', 'like', "%$q%")
                  ->orWhereHas('variants', function($v) use ($q) {
                      $v->where('name', 'like', "%$q%");
                  });
            });
        }

        // Lọc theo giá (xét theo giá sale nếu có, không thì theo giá gốc)
        if ($minPrice !== null) {
            $products->where(function($w) use ($minPrice) {
                $w->where('price_sale', '>=', $minPrice)
                  ->orWhere(function($w2) use ($minPrice) {
                      $w2->whereNull('price_sale')->orWhere('price_sale', 0);
                  })
                  ->orWhere('price_buy', '>=', $minPrice);
            });
        }
        if ($maxPrice !== null) {
            $products->where(function($w) use ($maxPrice) {
                $w->where('price_sale', '<=', $maxPrice)
                  ->orWhere(function($w2) use ($maxPrice) {
                      $w2->whereNull('price_sale')->orWhere('price_sale', 0);
                  })
                  ->orWhere('price_buy', '<=', $maxPrice);
            });
        }

        // Lọc chỉ sản phẩm có giảm giá
        if ($discount) {
            $products->whereNotNull('price_sale')->where('price_sale', '>', 0);
        }

        // Lọc theo dung tích (variant name)
        if (!empty($capacity)) {
            $products->whereHas('variants', function($qv) use ($capacity) {
                $qv->where('name', $capacity)->where('status', 1);
            });
        }

        // Subquery tính số lượng bán theo product_id để dùng cho sort và topSelling
        $salesSub = DB::table('orderdetail as od')
            ->select('od.product_id', DB::raw('SUM(od.qty) as sold_qty'))
            ->groupBy('od.product_id');

        // Biểu thức % giảm giá để sắp xếp
        $discountExprSql = 'CASE WHEN price_sale IS NULL OR price_sale = 0 OR price_sale >= price_buy THEN 0 ELSE (price_buy - price_sale) / price_buy END';

        // Sắp xếp
        switch ($sort) {
            case 'price_asc':
                $products->orderBy(DB::raw('IFNULL(NULLIF(price_sale,0), price_buy)'), 'asc');
                break;
            case 'price_desc':
                $products->orderBy(DB::raw('IFNULL(NULLIF(price_sale,0), price_buy)'), 'desc');
                break;
            case 'bestseller':
                $products
                    ->leftJoinSub($salesSub, 'sales', 'sales.product_id', '=', 'products.id')
                    ->addSelect(DB::raw('COALESCE(sales.sold_qty,0) as sold_qty'))
                    ->orderBy('sold_qty', 'desc');
                break;
            case 'newest':
                $products->orderBy('products.created_at', 'desc');
                break;
            case 'discount':
                $products->addSelect(DB::raw("($discountExprSql) as discount_percent"))
                         ->orderBy('discount_percent', 'desc');
                break;
            default: // relevance
                $products->orderBy('products.created_at', 'desc');
        }

        // Kết quả: nếu bán chạy thì giới hạn 3 sản phẩm, ngược lại phân trang
        if ($sort === 'bestseller') {
            $results = $products->limit(3)->get();
        } else {
            $results = $products->paginate(12)->appends($request->query());
        }

        // Lấy top 3 bán chạy (để dùng ở nơi khác nếu cần)
        $topSelling = Product::where('status', 1)
            ->leftJoinSub($salesSub, 'sales', 'sales.product_id', '=', 'products.id')
            ->select('products.*', DB::raw('COALESCE(sales.sold_qty,0) as sold_qty'))
            ->orderBy('sold_qty', 'desc')
            ->limit(3)
            ->get();

        // Các dung tích khả dụng (distinct từ variants)
        $capacities = ProductVariant::where('status', 1)
            ->select('name')
            ->distinct()
            ->orderByRaw("FIELD(name, '10ml','30ml','50ml','100ml') ASC")
            ->pluck('name');

        return view('frontend.search', [
            'products' => $results,
            'topSelling' => $topSelling,
            'capacities' => $capacities,
            'view' => $view,
            'q' => $q,
        ]);

        $product = Product::where('slug', $slug)->firstOrFail();
    }
}
