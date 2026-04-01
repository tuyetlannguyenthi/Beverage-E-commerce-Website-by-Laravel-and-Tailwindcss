<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller 
{
   public function getAllProducts()
{
        $products = Product::with([
            'category:id,name,slug',
            'brand:id,name,slug',
            'variants:id,product_id,name,price_buy,price_sale,qty',
            'images:id,product_id,image,sort_order',
            'reviews:id,product_id,rating,author_name,content,created_at'
        ])
        ->where('status', 1)
        ->get()
        ->map(function ($product) {
            // Tính toán rating trung bình và số lượng đánh giá
            $avgRating = $product->reviews->avg('rating') ?? 0;
            $reviewsCount = $product->reviews->count();
            
            // Lấy hình ảnh chính (thumbnail) và các hình ảnh khác
            $mainImage = $product->thumbnail;
            $additionalImages = $product->images->sortBy('sort_order')->pluck('image')->toArray();
            
            // Tạo mảng hình ảnh đầy đủ với đường dẫn ngrok
            $allImages = array_merge([$mainImage], $additionalImages);
            $allImages = array_map(function($image) {
                return 'https://fa79f89d2e96.ngrok-free.app/images/product/' . $image;
            }, $allImages);
            
            return [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'description' => $product->description,
                'content' => $product->content,
                'thumbnail' => 'https://fa79f89d2e96.ngrok-free.app/images/product/' . $product->thumbnail,
                'images' => $allImages,
                'price_buy' => $product->price_buy,
                'price_sale' => $product->price_sale,
                'qty' => $product->qty,
                'status' => $product->status,
                'category' => [
                    'id' => $product->category->id ?? null,
                    'name' => $product->category->name ?? null,
                    'slug' => $product->category->slug ?? null,
                ],
                'brand' => [
                    'id' => $product->brand->id ?? null,
                    'name' => $product->brand->name ?? null,
                    'slug' => $product->brand->slug ?? null,
                ],
                'variants' => $product->variants->map(function ($variant) {
                    return [
                        'id' => $variant->id,
                        'name' => $variant->name,
                        'price_buy' => $variant->price_buy,
                        'price_sale' => $variant->price_sale,
                        'qty' => $variant->qty,
                    ];
                }),
                'reviews' => [
                    'average_rating' => round($avgRating, 1),
                    'total_reviews' => $reviewsCount,
                    'reviews_list' => $product->reviews->take(5)->map(function ($review) {
                        return [
                            'id' => $review->id,
                            'rating' => $review->rating,
                            'author_name' => $review->author_name,
                            'content' => $review->content,
                            'created_at' => $review->created_at ? $review->created_at->format('Y-m-d H:i:s') : null,
                        ];
                    })
                ],
                'created_at' => $product->created_at ? $product->created_at->format('Y-m-d H:i:s') : null,
                'updated_at' => $product->updated_at ? $product->updated_at->format('Y-m-d H:i:s') : null,
            ];
        });

    return response()->json([
        'status' => 'success',
            'total' => $products->count(),
        'data' => $products
    ]);
}

public function getProductBySlug($slug)
{
        $product = Product::with([
            'category:id,name,slug',
            'brand:id,name,slug',
            'variants:id,product_id,name,price_buy,price_sale,qty',
            'images:id,product_id,image,sort_order',
            'reviews:id,product_id,rating,author_name,content,created_at'
        ])
        ->where('slug', $slug)
        ->where('status', 1)
        ->first();

        if (!$product) {
            return response()->json([
                'status' => 'error',
                'message' => 'Sản phẩm không tồn tại'
            ], 404);
        }

        // Tính toán rating trung bình và số lượng đánh giá
        $avgRating = $product->reviews->avg('rating') ?? 0;
        $reviewsCount = $product->reviews->count();
        
        // Lấy hình ảnh chính (thumbnail) và các hình ảnh khác
        $mainImage = $product->thumbnail;
        $additionalImages = $product->images->sortBy('sort_order')->pluck('image')->toArray();
        
        // Tạo mảng hình ảnh đầy đủ với đường dẫn ngrok
        $allImages = array_merge([$mainImage], $additionalImages);
        $allImages = array_map(function($image) {
            return 'https://fa79f89d2e96.ngrok-free.app/images/product/' . $image;
        }, $allImages);

        $productData = [
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'description' => $product->description,
            'content' => $product->content,
            'thumbnail' => 'https://fa79f89d2e96.ngrok-free.app/images/product/' . $product->thumbnail,
            'images' => $allImages,
            'price_buy' => $product->price_buy,
            'price_sale' => $product->price_sale,
            'qty' => $product->qty,
            'status' => $product->status,
            'category' => [
                'id' => $product->category->id ?? null,
                'name' => $product->category->name ?? null,
                'slug' => $product->category->slug ?? null,
            ],
            'brand' => [
                'id' => $product->brand->id ?? null,
                'name' => $product->brand->name ?? null,
                'slug' => $product->brand->slug ?? null,
            ],
            'variants' => $product->variants->map(function ($variant) {
                return [
                    'id' => $variant->id,
                    'name' => $variant->name,
                    'price_buy' => $variant->price_buy,
                    'price_sale' => $variant->price_sale,
                    'qty' => $variant->qty,
                ];
            }),
            'reviews' => [
                'average_rating' => round($avgRating, 1),
                'total_reviews' => $reviewsCount,
                'reviews_list' => $product->reviews->map(function ($review) {
                    return [
                        'id' => $review->id,
                        'rating' => $review->rating,
                        'author_name' => $review->author_name,
                        'content' => $review->content,
                        'created_at' => $review->created_at ? $review->created_at->format('Y-m-d H:i:s') : null,
                    ];
                })
            ],
            'created_at' => $product->created_at ? $product->created_at->format('Y-m-d H:i:s') : null,
            'updated_at' => $product->updated_at ? $product->updated_at->format('Y-m-d H:i:s') : null,
        ];

    return response()->json([
        'status' => 'success',
            'data' => $productData
        ]);
    }

    public function searchProducts(Request $request)
    {
        $query = $request->get('q', '');
        $category = $request->get('category');
        $brand = $request->get('brand');
        $minPrice = $request->get('min_price');
        $maxPrice = $request->get('max_price');
        $sortBy = $request->get('sort_by', 'relevance'); // relevance, price_asc, price_desc, name_asc, name_desc
        $limit = $request->get('limit', 20);

        // Bỏ validation bắt buộc - cho phép lấy tất cả sản phẩm khi không có tham số
        // if (empty($query) && empty($category) && empty($brand) && empty($minPrice) && empty($maxPrice)) {
        //     return response()->json([
        //         'status' => 'error',
        //         'message' => 'Vui lòng nhập từ khóa tìm kiếm hoặc chọn bộ lọc'
        //     ], 400);
        // }

        $products = Product::with([
            'category:id,name,slug',
            'brand:id,name,slug',
            'variants:id,product_id,name,price_buy,price_sale,qty',
            'images:id,product_id,image,sort_order',
            'reviews:id,product_id,rating,author_name,content,created_at'
        ])
        ->where('status', 1);

        // Tìm kiếm theo từ khóa với nhiều tiêu chí
        if (!empty($query)) {
            $searchTerms = explode(' ', trim($query));
            $searchTerms = array_filter($searchTerms, function($term) {
                return strlen($term) >= 2; // Bỏ qua các từ quá ngắn
            });

            $products->where(function($q) use ($searchTerms) {
                foreach ($searchTerms as $term) {
                    $term = '%' . $term . '%';
                    $q->where(function($subQ) use ($term) {
                        $subQ->where('name', 'LIKE', $term)
                              ->orWhere('description', 'LIKE', $term)
                              ->orWhere('content', 'LIKE', $term)
                              ->orWhereHas('category', function($catQ) use ($term) {
                                  $catQ->where('name', 'LIKE', $term);
                              })
                              ->orWhereHas('brand', function($brandQ) use ($term) {
                                  $brandQ->where('name', 'LIKE', $term);
                              })
                              ->orWhereHas('variants', function($varQ) use ($term) {
                                  $varQ->where('name', 'LIKE', $term);
                              });
                    });
                }
            });
        }

        // Lọc theo category
        if (!empty($category)) {
            if (is_numeric($category)) {
                $products->where('category_id', $category);
            } else {
                $products->whereHas('category', function($q) use ($category) {
                    $q->where('slug', $category)->orWhere('name', 'LIKE', '%' . $category . '%');
                });
            }
        }

        // Lọc theo brand
        if (!empty($brand)) {
            if (is_numeric($brand)) {
                $products->where('brand_id', $brand);
            } else {
                $products->whereHas('brand', function($q) use ($brand) {
                    $q->where('slug', $brand)->orWhere('name', 'LIKE', '%' . $brand . '%');
                });
            }
        }

        // Lọc theo giá
        if (!empty($minPrice)) {
            $products->where(function($q) use ($minPrice) {
                $q->where('price_sale', '>=', $minPrice)
                  ->orWhere('price_buy', '>=', $minPrice);
            });
        }

        if (!empty($maxPrice)) {
            $products->where(function($q) use ($maxPrice) {
                $q->where('price_sale', '<=', $maxPrice)
                  ->orWhere('price_buy', '<=', $maxPrice);
            });
        }

        // Sắp xếp kết quả
        switch ($sortBy) {
            case 'price_asc':
                $products->orderBy('price_sale', 'asc')->orderBy('price_buy', 'asc');
                break;
            case 'price_desc':
                $products->orderBy('price_sale', 'desc')->orderBy('price_buy', 'desc');
                break;
            case 'name_asc':
                $products->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $products->orderBy('name', 'desc');
                break;
            case 'relevance':
            default:
                // Sắp xếp theo độ liên quan (nếu có từ khóa tìm kiếm)
                if (!empty($query)) {
                    $products->orderByRaw("
                        CASE 
                            WHEN name LIKE ? THEN 1
                            WHEN description LIKE ? THEN 2
                            WHEN content LIKE ? THEN 3
                            ELSE 4
                        END
                    ", ['%' . $query . '%', '%' . $query . '%', '%' . $query . '%']);
                }
                // Mặc định sắp xếp theo thời gian tạo mới nhất
                $products->orderBy('created_at', 'desc');
                break;
        }

        $products = $products->limit($limit)->get();

        // Tính điểm liên quan và xử lý dữ liệu
        $searchResults = $products->map(function ($product) use ($query) {
            // Tính toán rating trung bình và số lượng đánh giá
            $avgRating = $product->reviews->avg('rating') ?? 0;
            $reviewsCount = $product->reviews->count();
            
            // Tính điểm liên quan
            $relevanceScore = 0;
            if (!empty($query)) {
                $searchTerms = explode(' ', strtolower(trim($query)));
                $productText = strtolower($product->name . ' ' . $product->description . ' ' . $product->content);
                
                foreach ($searchTerms as $term) {
                    if (strlen($term) >= 2) {
                        // Điểm cao nhất cho tên sản phẩm
                        if (stripos($product->name, $term) !== false) {
                            $relevanceScore += 10;
                        }
                        // Điểm cho description
                        if (stripos($product->description, $term) !== false) {
                            $relevanceScore += 5;
                        }
                        // Điểm cho content
                        if (stripos($product->content, $term) !== false) {
                            $relevanceScore += 3;
                        }
                        // Điểm cho category
                        if ($product->category && stripos($product->category->name, $term) !== false) {
                            $relevanceScore += 4;
                        }
                        // Điểm cho brand
                        if ($product->brand && stripos($product->brand->name, $term) !== false) {
                            $relevanceScore += 4;
                        }
                        // Điểm cho variants
                        foreach ($product->variants as $variant) {
                            if (stripos($variant->name, $term) !== false) {
                                $relevanceScore += 2;
                                break;
                            }
                        }
                    }
                }
            }
            
            // Lấy hình ảnh chính (thumbnail) và các hình ảnh khác
            $mainImage = $product->thumbnail;
            $additionalImages = $product->images->sortBy('sort_order')->pluck('image')->toArray();
            
            // Tạo mảng hình ảnh đầy đủ với đường dẫn ngrok
            $allImages = array_merge([$mainImage], $additionalImages);
            $allImages = array_map(function($image) {
                return 'https://fa79f89d2e96.ngrok-free.app/images/product/' . $image;
            }, $allImages);
            
            return [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'description' => $product->description,
                'content' => $product->content,
                'thumbnail' => 'https://fa79f89d2e96.ngrok-free.app/images/product/' . $product->thumbnail,
                'images' => $allImages,
                'price_buy' => $product->price_buy,
                'price_sale' => $product->price_sale,
                'qty' => $product->qty,
                'status' => $product->status,
                'relevance_score' => $relevanceScore,
                'category' => [
                    'id' => $product->category->id ?? null,
                    'name' => $product->category->name ?? null,
                    'slug' => $product->category->slug ?? null,
                ],
                'brand' => [
                    'id' => $product->brand->id ?? null,
                    'name' => $product->brand->name ?? null,
                    'slug' => $product->brand->slug ?? null,
                ],
                'variants' => $product->variants->map(function ($variant) {
                    return [
                        'id' => $variant->id,
                        'name' => $variant->name,
                        'price_buy' => $variant->price_buy,
                        'price_sale' => $variant->price_sale,
                        'qty' => $variant->qty,
                    ];
                }),
                'reviews' => [
                    'average_rating' => round($avgRating, 1),
                    'total_reviews' => $reviewsCount,
                    'reviews_list' => $product->reviews->take(3)->map(function ($review) {
                        return [
                            'id' => $review->id,
                            'rating' => $review->rating,
                            'author_name' => $review->author_name,
                            'content' => $review->content,
                            'created_at' => $review->created_at ? $review->created_at->format('Y-m-d H:i:s') : null,
                        ];
                    })
                ],
                'created_at' => $product->created_at ? $product->created_at->format('Y-m-d H:i:s') : null
            ];
        });

        // Sắp xếp lại theo điểm liên quan nếu có từ khóa tìm kiếm
        if (!empty($query) && $sortBy === 'relevance') {
            $searchResults = $searchResults->sortByDesc('relevance_score');
        }

        return response()->json([
            'status' => 'success',
            'query' => $query,
            'filters' => [
                'category' => $category,
                'brand' => $brand,
                'min_price' => $minPrice,
                'max_price' => $maxPrice,
                'sort_by' => $sortBy
            ],
            'total' => $searchResults->count(),
            'data' => $searchResults->values()
        ]);
    }
}
