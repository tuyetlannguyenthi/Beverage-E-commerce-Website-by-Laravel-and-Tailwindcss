<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductCategoryController extends Controller
{
    /**
     * Display a category and its products.
     * Supports nested URLs: /danh-muc/{parentSlug}/{childSlug?}
     */
    public function index($parentSlug, $childSlug = null)
    {
        // Sorting & view parameters
        $sort = request()->get('sort', 'created_at');
        $direction = 'ASC';
        $view = request()->get('view', 'grid');

        if ($sort === 'price_buy_desc') {
            $sort = 'price_buy';
            $direction = 'DESC';
        } elseif ($sort === 'created_at') {
            $direction = 'DESC';
        }

        // Parent category
        $parent = Category::where('slug', $parentSlug)->firstOrFail();

        // Determine which category's products to list
        $category = $parent;
        if ($childSlug) {
            $category = Category::where('slug', $childSlug)
                ->where('parent_id', $parent->id)
                ->firstOrFail();
        }

        // Direct sub‑categories for navigation
        $subCategories = Category::where('parent_id', $parent->id)->get();

        // If parent category is selected, fetch products of its direct child categories as well
        $categoryIds = [$category->id];
        if (!$childSlug) {
            $childrenIds = Category::where('parent_id', $category->id)->pluck('id')->toArray();
            $categoryIds = array_merge($categoryIds, $childrenIds);
        }

        // Products for the selected category list
        $productsQuery = Product::whereIn('category_id', $categoryIds)
            ->where('status', 1);

        if ($sort === 'price_buy') {
            $productsQuery->orderBy(DB::raw('IF(price_sale > 0, price_sale, price_buy)'), $direction);
        } else {
            $productsQuery->orderBy($sort, $direction);
        }

        $products = $productsQuery->paginate(8)->appends(request()->query());

        // All top-level categories with product counts (for sidebar)
        $allCategories = Category::where('parent_id', 0)
            ->orWhereNull('parent_id')
            ->get()
            ->map(function ($cat) {
                $childIds = Category::where('parent_id', $cat->id)->pluck('id')->toArray();
                $allIds = array_merge([$cat->id], $childIds);
                $cat->product_count = Product::whereIn('category_id', $allIds)->where('status', 1)->count();
                return $cat;
            });

        $totalProducts = Product::where('status', 1)->count();

        return view('frontend.product-category', compact(
            'parent', 'subCategories', 'category', 'products', 'view',
            'allCategories', 'totalProducts'
        ));
    }
}
