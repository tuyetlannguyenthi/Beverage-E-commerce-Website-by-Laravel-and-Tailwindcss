<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Http\Request;

class ProductReviewController extends Controller
{
    /**
     * Danh sách tất cả đánh giá (kể cả bị ẩn) – dành cho Admin kiểm duyệt.
     */
    public function index(Request $request)
    {
        $query = ProductReview::with(['product:id,name,slug', 'user:id,fullname,email'])
            ->latest();

        // Bộ lọc status
        if ($request->filled('status') && in_array($request->status, ['0', '1'])) {
            $query->where('status', (int) $request->status);
        }

        // Bộ lọc số sao
        if ($request->filled('rating') && in_array($request->rating, range(1, 5))) {
            $query->where('rating', (int) $request->rating);
        }

        // Bộ lọc sản phẩm
        if ($request->filled('product_id')) {
            $query->where('product_id', (int) $request->product_id);
        }

        // Tìm kiếm nội dung
        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function ($builder) use ($q) {
                $builder->where('content', 'like', "%{$q}%")
                    ->orWhere('author_name', 'like', "%{$q}%");
            });
        }

        $reviews  = $query->paginate(20)->withQueryString();
        $products = Product::select('id', 'name')->orderBy('name')->get();

        return view('backend.review.index', compact('reviews', 'products'));
    }

    /**
     * Admin trả lời đánh giá.
     * Chỉ cập nhật admin_reply, KHÔNG thể sửa rating hay content của khách.
     */
    public function reply(Request $request, int $id)
    {
        $request->validate([
            'admin_reply' => 'required|string|min:3|max:1000',
        ], [
            'admin_reply.required' => 'Vui lòng nhập nội dung phản hồi.',
            'admin_reply.min'      => 'Phản hồi tối thiểu 3 ký tự.',
            'admin_reply.max'      => 'Phản hồi tối đa 1000 ký tự.',
        ]);

        $review = ProductReview::findOrFail($id);
        $review->update(['admin_reply' => trim($request->admin_reply)]);

        return back()->with('success', 'Đã lưu phản hồi thành công.');
    }

    /**
     * Ẩn / Hiện đánh giá (toggle status 0 ↔ 1).
     * Rating trung bình sẽ tự động cập nhật khi review bị ẩn.
     */
    public function toggleStatus(int $id)
    {
        $review        = ProductReview::findOrFail($id);
        $review->status = $review->status === 1 ? 0 : 1;
        $review->save();

        $action = $review->status === 1 ? 'Hiển thị' : 'Ẩn';

        return back()->with('success', "{$action} đánh giá thành công. Rating trung bình sản phẩm đã cập nhật.");
    }

    /**
     * Xóa vĩnh viễn đánh giá.
     * Admin CÓ THỂ xóa nhưng KHÔNG ĐƯỢC sửa nội dung / số sao của khách.
     */
    public function destroy(int $id)
    {
        $review = ProductReview::findOrFail($id);
        $review->delete();

        return back()->with('success', 'Đã xóa đánh giá thành công.');
    }
}
