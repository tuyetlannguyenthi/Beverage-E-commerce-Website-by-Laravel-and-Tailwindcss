<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductReview;

class ProductReviewController extends Controller
{
    public function store(Request $request, int $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'content' => 'nullable|string|max:2000',
            'author_name' => 'nullable|string|max:255',
        ]);

        $product = Product::findOrFail($id);
        $user = session()->get('user_site');

        ProductReview::create([
            'product_id' => $product->id,
            'user_id' => $user['id'] ?? null,
            'rating' => (int)$request->rating,
            'content' => $request->content,
            'author_name' => $request->author_name ?? ($user['name'] ?? 'Ẩn danh')
        ]);

        return back()->with('success', 'Cảm ơn bạn đã đánh giá!');
    }
}

