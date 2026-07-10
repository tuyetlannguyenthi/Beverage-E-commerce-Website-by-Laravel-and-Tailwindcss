<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductFeatureController extends Controller
{
    // Simple listing for admin to toggle featured/premium flags
    public function index(Request $request)
    {
        $products = Product::orderBy('id', 'desc')->paginate(50);
        return view('admin.product_features.index', compact('products'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $product->is_featured = $request->has('is_featured') ? (bool)$request->input('is_featured') : false;
        $product->is_premium = $request->has('is_premium') ? (bool)$request->input('is_premium') : false;
        $product->save();
        return redirect()->back()->with('success', 'Cập nhật thành công');
    }
}
