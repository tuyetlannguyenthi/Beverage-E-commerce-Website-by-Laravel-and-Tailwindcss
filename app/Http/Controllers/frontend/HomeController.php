<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Post;

class HomeController extends Controller
{
    public function index(){
        // Get top-level categories
        $topCategories = Category::whereNull('parent_id')->get();

        // Number of products to show per category block (adjustable)
        $perBlock = 4; // change this value to show more/less products per block

        $categoryBlocks = $topCategories->map(function($cat) use ($perBlock){
            // Get IDs of direct sub-categories
            $subIds = Category::where('parent_id', $cat->id)->pluck('id');
            // Fetch latest products from sub-categories
            $products = Product::whereIn('category_id', $subIds)
                ->where('status', 1)
                ->orderBy('created_at', 'desc')
                ->take($perBlock)
                ->get();
            return ['category' => $cat, 'products' => $products];
        });

        // Fetch parent categories for the homepage category grid
        $categories = Category::where('status', 1)
            ->where(function($query) {
                $query->whereNull('parent_id')->orWhere('parent_id', 0);
            })
            ->orderBy('sort_order', 'ASC')
            ->take(6)
            ->get();

        // Fetch latest articles
        $latestPosts = Post::where('status', 1)
            ->orderBy('created_at', 'DESC')
            ->take(3)
            ->get();

        return view('frontend.home', [
            'categoryBlocks' => $categoryBlocks,
            'categories' => $categories,
            'latestPosts' => $latestPosts,
        ]);
    }
}
