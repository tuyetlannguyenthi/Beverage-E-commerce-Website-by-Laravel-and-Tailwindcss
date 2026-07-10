<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Brand;


class ProductController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q', ''));
        $minPrice = $request->get('min_price');
        $maxPrice = $request->get('max_price');
        $capacity = $request->get('capacity');
        $sort = $request->get('sort', 'relevance');
        $view = $request->get('view', 'grid');

        $products = Product::query()
            ->where('products.status', 1)
            ->with(['variants:id,product_id,name,volume,price_buy,price_sale', 'images'])
            ->select('products.*');

        // Search by keyword (name, slug, content, brand name, category name, or variant details)
        if ($q !== '') {
            $products->where(function ($w) use ($q) {
                $w->where('products.name', 'like', "%$q%")
                    ->orWhere('products.slug', 'like', "%$q%")
                    ->orWhere('products.content', 'like', "%$q%")
                    ->orWhereHas('brand', function ($b) use ($q) {
                        $b->where('name', 'like', "%$q%");
                    })
                    ->orWhereHas('category', function ($c) use ($q) {
                        $c->where('name', 'like', "%$q%");
                    })
                    ->orWhereHas('variants', function ($v) use ($q) {
                        $v->where('name', 'like', "%$q%")
                          ->orWhere('volume', 'like', "%$q%");
                    });
            });
        }

        // Lọc theo giá (áp dụng chính xác trên giá bán cuối cùng: price_sale nếu > 0, ngược lại price_buy)
        if ($minPrice !== null && $minPrice !== '') {
            $products->where(DB::raw('IF(price_sale > 0, price_sale, price_buy)'), '>=', $minPrice);
        }
        if ($maxPrice !== null && $maxPrice !== '') {
            $products->where(DB::raw('IF(price_sale > 0, price_sale, price_buy)'), '<=', $maxPrice);
        }

        // Lọc theo dung tích (volume variant)
        if (!empty($capacity)) {
            $products->whereHas('variants', function ($qv) use ($capacity) {
                $qv->where('volume', $capacity)->where('status', 1);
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
                $products->orderBy(DB::raw('IF(price_sale > 0, price_sale, price_buy)'), 'asc');
                break;
            case 'price_desc':
                $products->orderBy(DB::raw('IF(price_sale > 0, price_sale, price_buy)'), 'desc');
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

        // Kết quả phân trang (luôn phân trang 8 sản phẩm/trang)
        $results = $products->paginate(8)->appends($request->query());

        // Lấy top 3 bán chạy (để dùng ở nơi khác nếu cần)
        $topSelling = Product::where('status', 1)
            ->leftJoinSub($salesSub, 'sales', 'sales.product_id', '=', 'products.id')
            ->select('products.*', DB::raw('COALESCE(sales.sold_qty,0) as sold_qty'))
            ->orderBy('sold_qty', 'desc')
            ->limit(3)
            ->get();

        // Các dung tích khả dụng (distinct từ variants)
        $capacities = ProductVariant::where('status', 1)
            ->whereNotNull('volume')
            ->where('volume', '!=', '')
            ->select('volume')
            ->distinct()
            ->orderByRaw("CAST(volume AS UNSIGNED) ASC, volume ASC")
            ->pluck('volume');

        // Tính khoảng giá khả dụng dựa trên giá bán cuối cùng thực tế
        $minPriceVal = Product::where('status', 1)->min(DB::raw('IF(price_sale > 0, price_sale, price_buy)')) ?? 0;
        $maxPriceVal = Product::where('status', 1)->max(DB::raw('IF(price_sale > 0, price_sale, price_buy)')) ?? 0;
        $priceRanges = ['min' => $minPriceVal, 'max' => $maxPriceVal];

        return view('frontend.product', [
            'products' => $results,
            'topSelling' => $topSelling,
            'capacities' => $capacities,
            'priceRanges' => $priceRanges,
            'view' => $view,
            'q' => $q,
        ]);
    }

    public function detail($slug)
    {
        $product = Product::where('slug', $slug)
            ->where('status', 1)
            ->with(['images', 'variants', 'reviews', 'brand', 'category'])
            ->firstOrFail();

        $salesSub = DB::table('orderdetail as od')
            ->select('od.product_id', DB::raw('SUM(od.qty) as sold_qty'))
            ->groupBy('od.product_id');

        $related_products = Product::where('status', 1)
            ->where('id', '!=', $product->id)
            ->where('category_id', $product->category_id)
            ->leftJoinSub($salesSub, 'sales', 'sales.product_id', '=', 'products.id')
            ->select('products.*', DB::raw('COALESCE(sales.sold_qty, 0) as sold_qty'))
            ->limit(4)
            ->get();

        $reviews = $product->reviews;
        $reviewsCount = $reviews->count();
        $avgRating = $reviewsCount ? round($reviews->avg('rating'), 1) : 0.0;
        $ratingTotals = [
            5 => $reviews->where('rating', 5)->count(),
            4 => $reviews->where('rating', 4)->count(),
            3 => $reviews->where('rating', 3)->count(),
            2 => $reviews->where('rating', 2)->count(),
            1 => $reviews->where('rating', 1)->count(),
        ];
        $commentsCount = $reviews->where('content', '!=', '')->count();
        $reviewImagesCount = $reviews->where('image', '!=', '')->count();
        $soldCount = DB::table('orderdetail')->where('product_id', $product->id)->sum('qty');

        $appliedVoucher = session('applied_voucher', []);
        $freeShipping = !empty($appliedVoucher['free_shipping']);

        $shippingLocations = [
            ['label' => 'Quận 1, TP. HCM', 'distance' => 3],
            ['label' => 'Quận 3, TP. HCM', 'distance' => 4],
            ['label' => 'Bình Thạnh, TP. HCM', 'distance' => 6],
            ['label' => 'Thủ Đức, TP. HCM', 'distance' => 12],
        ];

        return view('frontend.product-detail', compact(
            'product',
            'related_products',
            'avgRating',
            'reviewsCount',
            'ratingTotals',
            'commentsCount',
            'reviewImagesCount',
            'soldCount',
            'freeShipping',
            'appliedVoucher',
            'shippingLocations'
        ));
    }

    public function search(Request $request)
    {
        // 1. Sanitize search input to prevent XSS (TC-06)
        $q = trim((string) $request->get('q', ''));
        $q = strip_tags($q); // Safe against HTML/JS injection; SQL injection is prevented by Laravel's PDO parameter bindings.

        $minPrice = $request->get('min_price');
        $maxPrice = $request->get('max_price');
        $packaging = $request->get('packaging'); // Lon, Chai, Hộp, Bình
        $capacityRange = $request->get('capacity_range'); // under_330, 500, 1l_1.5l, large
        $ratingFilter = $request->get('rating'); // 1, 2, 3, 4, 5 stars
        $radius = $request->get('radius'); // 5 or 10 km
        $sort = $request->get('sort', 'relevance');
        $view = $request->get('view', 'grid');

        // User Geolocation from cookies
        $userLat = $request->cookie('user_lat');
        $userLng = $request->cookie('user_lng');

        // ==========================================
        // A. PRODUCTS QUERY & RELEVANCE SCORING
        // ==========================================
        $productsQuery = Product::query()
            ->where('products.status', 1)
            ->with(['variants', 'images', 'brand', 'category'])
            ->select('products.*');

        // Apply keyword constraint
        if ($q !== '') {
            $productsQuery->where(function ($w) use ($q) {
                $w->where('products.name', 'like', "%$q%")
                    ->orWhere('products.slug', 'like', "%$q%")
                    ->orWhere('products.content', 'like', "%$q%")
                    ->orWhere('products.description', 'like', "%$q%")
                    ->orWhereHas('brand', function ($b) use ($q) {
                        $b->where('name', 'like', "%$q%");
                    })
                    ->orWhereHas('category', function ($c) use ($q) {
                        $c->where('name', 'like', "%$q%");
                    })
                    ->orWhereHas('variants', function ($v) use ($q) {
                        $v->where('name', 'like', "%$q%")
                          ->orWhere('volume', 'like', "%$q%")
                          ->orWhere('type', 'like', "%$q%");
                    });
            });
        }

        // Filter: Price (applies to final price: price_sale if > 0 else price_buy)
        if ($minPrice !== null && $minPrice !== '') {
            $productsQuery->where(DB::raw('IF(price_sale > 0, price_sale, price_buy)'), '>=', $minPrice);
        }
        if ($maxPrice !== null && $maxPrice !== '') {
            $productsQuery->where(DB::raw('IF(price_sale > 0, price_sale, price_buy)'), '<=', $maxPrice);
        }

        // Filter: Packaging ( Lon, Chai, Hộp, Bình )
        if (!empty($packaging)) {
            $productsQuery->whereHas('variants', function ($qv) use ($packaging) {
                $qv->where('type', 'like', "%$packaging%")->where('status', 1);
            });
        }

        // Fetch products
        $allProducts = $productsQuery->get();

        // Calculate relevance
        $allProducts = $allProducts->map(function ($product) use ($q) {
            $product->relevance_score = $q !== '' ? $this->getProductRelevanceScore($product, $q) : 0;
            $product->distance = null;
            return $product;
        });

        // Filter: Capacity Range (under_330, 500, 1l_1.5l, large)
        if (!empty($capacityRange)) {
            $allProducts = $allProducts->filter(function ($product) use ($capacityRange) {
                foreach ($product->variants as $variant) {
                    $ml = $this->parseVolumeToMl($variant->volume);
                    if ($capacityRange === 'under_330' && $ml < 330) return true;
                    if ($capacityRange === '500' && $ml >= 330 && $ml <= 500) return true;
                    if ($capacityRange === '1l_1.5l' && $ml > 500 && $ml <= 1500) return true;
                    if ($capacityRange === 'large' && $ml > 1500) return true;
                }
                return false;
            });
        }

        // Filter: Rating stars
        if ($ratingFilter) {
            $allProducts = $allProducts->filter(function ($product) use ($ratingFilter) {
                return $product->average_rating >= (float) $ratingFilter;
            });
        }

        // Filter: Distance Radius (5km or 10km)
        if ($radius && ($radius == 5 || $radius == 10) && $userLat && $userLng) {
            $allProducts = $allProducts->filter(function ($product) use ($radius) {
                return $product->distance !== null && $product->distance <= $radius;
            });
        }

        // Sort products
        if ($sort === 'price_asc') {
            $allProducts = $allProducts->sortBy(function($p) { return $p->price_sale > 0 ? $p->price_sale : $p->price_buy; });
        } elseif ($sort === 'price_desc') {
            $allProducts = $allProducts->sortByDesc(function($p) { return $p->price_sale > 0 ? $p->price_sale : $p->price_buy; });
        } elseif ($sort === 'newest') {
            $allProducts = $allProducts->sortByDesc('created_at');
        } elseif ($q !== '') {
            $allProducts = $allProducts->sortByDesc('relevance_score');
        } else {
            $allProducts = $allProducts->sortByDesc('created_at');
        }

        $productsCount = $allProducts->count();

        // Paginate products
        $pageProducts = $request->get('page_products', 1);
        $perPageProducts = 8;
        $paginatedProducts = new \Illuminate\Pagination\LengthAwarePaginator(
            $allProducts->forPage($pageProducts, $perPageProducts)->values(),
            $productsCount,
            $perPageProducts,
            $pageProducts,
            ['path' => url()->current(), 'pageName' => 'page_products']
        );
        $productsResults = $paginatedProducts->appends($request->query());


        // ==========================================
        // B. POSTS & STATIC PAGES (COMBINED)
        // ==========================================
        $postsQuery = Post::query()->where('status', 1)->with('topic');
        if ($q !== '') {
            $postsQuery->where(function ($w) use ($q) {
                $w->where('title', 'like', "%$q%")
                    ->orWhere('slug', 'like', "%$q%")
                    ->orWhere('description', 'like', "%$q%")
                    ->orWhere('content', 'like', "%$q%");
            });
        }
        $posts = $postsQuery->get()->map(function($post) use ($q) {
            return [
                'type' => 'post',
                'title' => $post->title,
                'slug' => $post->slug,
                'thumbnail' => $post->thumbnail,
                'description' => $post->description,
                'topic_name' => $post->topic->name ?? 'Tin tức',
                'created_at' => $post->created_at,
                'relevance_score' => $q !== '' ? $this->getPostRelevanceScore($post, $q) : 0
            ];
        });

        // Static policy pages
        $staticPages = [
            [
                'type' => 'page',
                'title' => 'Chính sách Đổi trả',
                'slug' => 'returns',
                'route' => 'pages.returns',
                'thumbnail' => 'policy_return.jpg',
                'description' => 'Chính sách đặt cọc và hoàn trả vỏ bình 20L, quy trình đổi trả hàng lỗi, hoàn tiền trong vòng 30 ngày.',
                'content' => 'đặt cọc hoàn trả vỏ bình đổi trả hàng lỗi hỏng hoàn tiền 30 ngày cọc vỏ bình',
                'topic_name' => 'Chính sách'
            ],
            [
                'type' => 'page',
                'title' => 'Chính sách Bảo mật',
                'slug' => 'security',
                'route' => 'pages.security',
                'thumbnail' => 'policy_security.jpg',
                'description' => 'Quy định bảo mật thông tin cá nhân, mã hóa SSL 256-bit, tuân thủ PCI DSS và GDPR.',
                'content' => 'bảo mật thông tin cá nhân mã hóa ssl pci dss gdpr cookies',
                'topic_name' => 'Chính sách'
            ],
            [
                'type' => 'page',
                'title' => 'Hướng dẫn Mua hàng',
                'slug' => 'shopping-guide',
                'route' => 'pages.shopping-guide',
                'thumbnail' => 'shopping_guide.jpg',
                'description' => 'Hướng dẫn quy trình 6 bước đặt mua nước giải khát, chọn phương thức thanh toán, giao nhận.',
                'content' => 'hướng dẫn mua hàng thanh toán vận chuyển giao hàng cọc vỏ bình coupon voucher',
                'topic_name' => 'Chính sách'
            ]
        ];

        $matchingPages = collect();
        foreach ($staticPages as $page) {
            $score = $q !== '' ? $this->getStaticPageRelevanceScore($page, $q) : 0;
            if ($q === '' || $score > 0) {
                $page['relevance_score'] = $score;
                $page['created_at'] = now();
                $matchingPages->push($page);
            }
        }

        // Combine
        $combinedArticles = $posts->concat($matchingPages);

        if ($q !== '') {
            $combinedArticles = $combinedArticles->sortByDesc('relevance_score');
        } else {
            $combinedArticles = $combinedArticles->sortByDesc('created_at');
        }

        $articlesCount = $combinedArticles->count();

        // Paginate combined
        $pageArticles = $request->get('page_articles', 1);
        $perPageArticles = 6;
        $paginatedArticles = new \Illuminate\Pagination\LengthAwarePaginator(
            $combinedArticles->forPage($pageArticles, $perPageArticles)->values(),
            $articlesCount,
            $perPageArticles,
            $pageArticles,
            ['path' => url()->current(), 'pageName' => 'page_articles']
        );
        $articlesResults = $paginatedArticles->appends($request->query());


        // ==========================================
        // D. RECOMENDED PRODUCTS (If No Results found)
        // ==========================================
        $recommendProducts = collect();
        if ($productsCount == 0 && $articlesCount == 0) {
            $salesSub = DB::table('orderdetail as od')
                ->select('od.product_id', DB::raw('SUM(od.qty) as sold_qty'))
                ->groupBy('od.product_id');

            $recommendProducts = Product::where('status', 1)
                ->leftJoinSub($salesSub, 'sales', 'sales.product_id', '=', 'products.id')
                ->select('products.*', DB::raw('COALESCE(sales.sold_qty,0) as sold_qty'))
                ->orderBy('sold_qty', 'desc')
                ->limit(4)
                ->get();
        }

        // Capacities for checkbox listing (distinct from DB variants)
        $capacities = ProductVariant::where('status', 1)
            ->whereNotNull('volume')
            ->where('volume', '!=', '')
            ->select('volume')
            ->distinct()
            ->orderByRaw("CAST(volume AS UNSIGNED) ASC, volume ASC")
            ->pluck('volume');

        // Price ranges
        $minPriceVal = Product::where('status', 1)->min(DB::raw('IF(price_sale > 0, price_sale, price_buy)')) ?? 0;
        $maxPriceVal = Product::where('status', 1)->max(DB::raw('IF(price_sale > 0, price_sale, price_buy)')) ?? 0;
        $priceRanges = ['min' => $minPriceVal, 'max' => $maxPriceVal];

        return view('frontend.search', [
            'products' => $productsResults,
            'articles' => $articlesResults,
            'productsCount' => $productsCount,
            'articlesCount' => $articlesCount,
            'capacities' => $capacities,
            'priceRanges' => $priceRanges,
            'view' => $view,
            'q' => $q,
            'recommendProducts' => $recommendProducts,
            'userLat' => $userLat,
            'userLng' => $userLng,
            'shops' => collect(),
        ]);
    }

    public function suggest(Request $request)
    {
        $q = trim((string) $request->get('q', ''));
        $q = strip_tags($q);

        $lat = $request->get('lat');
        $lng = $request->get('lng');

        if (strlen($q) < 2) {
            return response()->json([
                'keywords' => [],
                'products' => [],
            ]);
        }

        // 1. Keyword suggestions
        $keywords = [];

        // Matching products
        $matchingProducts = Product::where('status', 1)
            ->where('name', 'like', "%$q%")
            ->limit(5)
            ->pluck('name')
            ->toArray();
        $keywords = array_merge($keywords, $matchingProducts);

        // Matching brands
        $matchingBrands = Brand::where('status', 1)
            ->where('name', 'like', "%$q%")
            ->limit(3)
            ->pluck('name')
            ->toArray();
        $keywords = array_merge($keywords, $matchingBrands);

        // Unique keywords, limit to 5
        $keywords = array_unique($keywords);
        $keywords = array_slice($keywords, 0, 5);

        // 2. Direct product suggestions: Max 3 products
        $products = Product::where('status', 1)
            ->where('name', 'like', "%$q%")
            ->with(['category', 'allVariants'])
            ->limit(3)
            ->get()
            ->map(function ($product) {
                $displaySale = $product->price_sale ?? 0;
                $displayBuy  = $product->price_buy ?? 0;
                $price = $displaySale > 0 ? $displaySale : $displayBuy;
                
                $hasVariants = $product->has_variants;
                $formattedPrice = number_format($price, 0, ',', '.') . 'đ';
                if ($hasVariants) {
                    $formattedPrice = 'Từ ' . $formattedPrice;
                }

                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'thumbnail' => $product->thumbnail,
                    'price' => $price,
                    'formatted_price' => $formattedPrice,
                    'category' => $product->category->name ?? ''
                ];
            });

        return response()->json([
            'keywords' => $keywords,
            'products' => $products,
        ]);
    }

    private function getDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // km
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat/2) * sin($dLat/2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon/2) * sin($dLon/2);
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        return $earthRadius * $c;
    }

    private function removeAccents($str)
    {
        $accents = [
            'a' => ['á', 'à', 'ả', 'ã', 'ạ', 'ă', 'ắ', 'ằ', 'ẳ', 'ẵ', 'ặ', 'â', 'ấ', 'ầ', 'ẩ', 'ẫ', 'ậ'],
            'A' => ['Á', 'À', 'Ả', 'Ã', 'Ạ', 'Ă', 'Ắ', 'Ằ', 'Ẳ', 'Ẵ', 'Ặ', 'Â', 'Ấ', 'Ầ', 'Ẩ', 'Ẫ', 'Ậ'],
            'd' => ['đ'],
            'D' => ['Đ'],
            'e' => ['é', 'è', 'ẻ', 'ẽ', 'ẹ', 'ê', 'ế', 'ề', 'ể', 'ễ', 'ệ'],
            'E' => ['É', 'È', 'Ẻ', 'Ẽ', 'Ẹ', 'Ê', 'Ế', 'Ề', 'Ể', 'Ễ', 'Ệ'],
            'i' => ['í', 'ì', 'ỉ', 'ĩ', 'ị'],
            'I' => ['Í', 'Ì', 'Ỉ', 'Ĩ', 'Ị'],
            'o' => ['ó', 'ò', 'ỏ', 'õ', 'ọ', 'ô', 'ố', 'ồ', 'ổ', 'ỗ', 'ộ', 'ơ', 'ớ', 'ờ', 'ở', 'ỡ', 'ợ'],
            'O' => ['Ó', 'Ò', 'Ỏ', 'Õ', 'Ọ', 'Ô', 'Ố', 'Ồ', 'Ổ', 'Ỗ', 'Ộ', 'Ơ', 'Ớ', 'Ờ', 'Ở', 'Ỡ', 'Ợ'],
            'u' => ['ú', 'ù', 'ủ', 'ũ', 'ụ', 'ư', 'ứ', 'ừ', 'ử', 'ữ', 'ự'],
            'U' => ['Ú', 'Ù', 'Ủ', 'Ũ', 'Ụ', 'Ư', 'Ứ', 'Ừ', 'Ử', 'Ữ', 'Ự'],
            'y' => ['ý', 'ỳ', 'ỷ', 'ỹ', 'ỵ'],
            'Y' => ['Ý', 'Ỳ', 'Ỷ', 'Ỹ', 'Ỵ'],
        ];
        foreach ($accents as $nonAccent => $accentList) {
            $str = str_replace($accentList, $nonAccent, $str);
        }
        return $str;
    }

    private function getProductRelevanceScore($product, $q)
    {
        $score = 0;
        $name = mb_strtolower($this->removeAccents($product->name));
        $qLower = mb_strtolower($this->removeAccents($q));
        
        // Exact match
        if ($name === $qLower) {
            $score += 100;
        } elseif (strpos($name, $qLower) === 0) { // starts with
            $score += 50;
        } elseif (strpos($name, $qLower) !== false) { // contains
            $score += 25;
        }
        
        // Brand / Category
        if ($product->brand) {
            $brandName = mb_strtolower($this->removeAccents($product->brand->name));
            if (strpos($brandName, $qLower) !== false) {
                $score += 15;
            }
        }
        if ($product->category) {
            $categoryName = mb_strtolower($this->removeAccents($product->category->name));
            if (strpos($categoryName, $qLower) !== false) {
                $score += 15;
            }
        }
        
        // Variants
        foreach ($product->variants as $variant) {
            $variantName = mb_strtolower($this->removeAccents($variant->name));
            if (strpos($variantName, $qLower) !== false) {
                $score += 10;
            }
        }
        
        // Description / Content
        if ($product->description) {
            $desc = mb_strtolower($this->removeAccents($product->description));
            if (strpos($desc, $qLower) !== false) {
                $score += 5;
            }
        }
        if ($product->content) {
            $content = mb_strtolower($this->removeAccents($product->content));
            if (strpos($content, $qLower) !== false) {
                $score += 2;
            }
        }
        
        return $score;
    }

    private function getPostRelevanceScore($post, $q)
    {
        $score = 0;
        $title = mb_strtolower($this->removeAccents($post->title));
        $qLower = mb_strtolower($this->removeAccents($q));
        
        if ($title === $qLower) {
            $score += 100;
        } elseif (strpos($title, $qLower) === 0) {
            $score += 50;
        } elseif (strpos($title, $qLower) !== false) {
            $score += 25;
        }
        
        if ($post->topic) {
            $topicName = mb_strtolower($this->removeAccents($post->topic->name));
            if (strpos($topicName, $qLower) !== false) {
                $score += 15;
            }
        }
        if ($post->description) {
            $desc = mb_strtolower($this->removeAccents($post->description));
            if (strpos($desc, $qLower) !== false) {
                $score += 5;
            }
        }
        if ($post->content) {
            $content = mb_strtolower($this->removeAccents($post->content));
            if (strpos($content, $qLower) !== false) {
                $score += 2;
            }
        }
        
        return $score;
    }

    private function getStaticPageRelevanceScore($page, $q)
    {
        $score = 0;
        $title = mb_strtolower($this->removeAccents($page['title']));
        $qLower = mb_strtolower($this->removeAccents($q));
        
        if ($title === $qLower) {
            $score += 100;
        } elseif (strpos($title, $qLower) === 0) {
            $score += 50;
        } elseif (strpos($title, $qLower) !== false) {
            $score += 25;
        }
        
        if (!empty($page['description'])) {
            $desc = mb_strtolower($this->removeAccents($page['description']));
            if (strpos($desc, $qLower) !== false) {
                $score += 5;
            }
        }
        if (!empty($page['content'])) {
            $content = mb_strtolower($this->removeAccents($page['content']));
            if (strpos($content, $qLower) !== false) {
                $score += 2;
            }
        }
        
        return $score;
    }

    private function parseVolumeToMl($volumeStr)
    {
        $volumeStr = strtolower(str_replace(' ', '', (string) $volumeStr));
        if (strpos($volumeStr, 'ml') !== false) {
            return (int) $volumeStr;
        }
        if (strpos($volumeStr, 'l') !== false) {
            return (float) $volumeStr * 1000;
        }
        return (int) $volumeStr;
    }
    public function sale()
    {
        // 1. Truy vấn sản phẩm chuyên nghiệp:
        // - status = 1: Chỉ lấy sản phẩm đang kinh doanh
        // - price_sale < price_buy: Thực sự có giảm giá
        // - price_sale > 0: Loại bỏ các sản phẩm chưa cập nhật giá hoặc giá bằng 0
        $products = Product::where('status', 1)
            ->whereColumn('price_sale', '<', 'price_buy')
            ->where('price_sale', '>', 0)
            ->orderBy('created_at', 'desc') // Sản phẩm mới giảm giá đưa lên đầu
            ->paginate(9); // Mỗi trang 10 sản phẩm để layout 5 cột nhìn đẹp (2 hàng)

        // 2. Trả về view với dữ liệu
        // Đảm bảo tên file là product-sale (dấu gạch nối) theo đúng cấu trúc bạn đang dùng
        return view('frontend.product-sale', compact('products'));
    }
}