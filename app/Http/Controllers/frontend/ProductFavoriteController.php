<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductFavorite;

class ProductFavoriteController extends Controller
{
    public function toggle(Request $request, int $id)
    {
        $user = session()->get('user_site');
        if (!$user) {
            return redirect()->route('site.login')->with('error', 'Vui lòng đăng nhập để sử dụng yêu thích.');
        }

        $favorite = ProductFavorite::where('product_id', $id)->where('user_id', $user['id'])->first();
        if ($favorite) {
            $favorite->delete();
            return back()->with('success', 'Đã bỏ yêu thích.');
        }

        ProductFavorite::create([
            'product_id' => $id,
            'user_id' => $user['id'],
        ]);

        return back()->with('success', 'Đã thêm vào yêu thích.');
    }
}

