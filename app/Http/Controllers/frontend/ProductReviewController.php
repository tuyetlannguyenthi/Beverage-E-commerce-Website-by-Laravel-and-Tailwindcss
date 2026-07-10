<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductReview;

class ProductReviewController extends Controller
{
    public function store(Request $request, int $id)
    {
        $product = Product::findOrFail($id);
        $user    = session()->get('user_site');

        // ── Kiểm tra đăng nhập ────────────────────────────────────────────────
        if (!$user) {
            return back()->with('error', 'Bạn cần đăng nhập để đánh giá sản phẩm.');
        }

        $userId = $user['id'];

        // ── Ràng buộc 1: Phải có đơn hàng ĐÃ GIAO (status=3) chứa sản phẩm ─
        $deliveredOrder = Order::where('user_id', $userId)
            ->where('status', Order::STATUS_DA_GIAO)  // 3 = Đã giao
            ->whereHas('details', fn ($q) => $q->where('product_id', $product->id))
            ->first();

        if (!$deliveredOrder) {
            return back()->with('error', 'Bạn chỉ có thể đánh giá sản phẩm đã mua và đã giao thành công.');
        }

        // ── Ràng buộc 2: Mỗi sản phẩm trong 1 đơn chỉ được đánh giá 1 lần ──
        $alreadyReviewed = ProductReview::where('user_id', $userId)
            ->where('product_id', $product->id)
            ->where('order_id', $deliveredOrder->id)
            ->exists();

        if ($alreadyReviewed) {
            return back()->with('error', 'Bạn đã đánh giá sản phẩm này trong đơn hàng này rồi.');
        }

        // ── Validate nội dung ─────────────────────────────────────────────────
        $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'content' => 'required|string|min:3|max:500',
        ], [
            'rating.required'   => 'Vui lòng chọn số sao.',
            'content.required'  => 'Vui lòng nhập nội dung đánh giá.',
            'content.min'       => 'Nội dung đánh giá tối thiểu 3 ký tự.',
            'content.max'       => 'Nội dung đánh giá tối đa 500 ký tự.',
        ]);

        // ── Lưu đánh giá ─────────────────────────────────────────────────────
        ProductReview::create([
            'product_id'  => $product->id,
            'user_id'     => $userId,
            'order_id'    => $deliveredOrder->id,
            'rating'      => (int) $request->rating,
            'content'     => trim($request->content),
            'author_name' => $user['fullname'] ?? $user['name'] ?? 'Ẩn danh',
            'status'      => 1, // mặc định hiển thị, chờ Admin kiểm duyệt nếu cần
        ]);

        return back()->with('success', 'Cảm ơn bạn đã đánh giá sản phẩm! 🎉');
    }
}
