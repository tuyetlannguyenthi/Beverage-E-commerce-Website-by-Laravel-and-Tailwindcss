<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\User;

class CheckoutController extends Controller
{
    public function index(Request $request, $id = null)
    {
        // 🔐 1. Kiểm tra đăng nhập
        $user = session('user_site');
        if (!$user || !isset($user['id'])) {
            return redirect()->route('site.login')
                ->with('error', 'Bạn cần đăng nhập để thanh toán.');
        }

        // Lấy user từ DB
        $userData = User::find($user['id']);
        if (!$userData) {
            return redirect()->route('site.login')
                ->with('error', 'Không tìm thấy thông tin người dùng.');
        }

        // 🛒 2. Lấy cart từ session
        $cart = session()->get('cart', []);

        // 📦 3. Trường hợp mua ngay (1 sản phẩm)
        if ($id) {
            $product = Product::find($id);

            if (!$product) {
                return redirect()->route('site.home')
                    ->with('error', 'Sản phẩm không tồn tại.');
            }

            $quantity = $request->input('quantity', 1);

            $price = ($product->price_sale > 0)
                ? $product->price_sale
                : $product->price_buy;

            $subtotal = $price * $quantity;

            $shippingFee = $subtotal > 0 ? 30000 : 0;
            $total = $subtotal + $shippingFee;

            return view('frontend.checkout', compact(
                'product',
                'quantity',
                'cart',
                'subtotal',
                'shippingFee',
                'total',
                'userData'
            ));
        }

        // 🧠 4. Trường hợp checkout từ giỏ hàng

        if (empty($cart)) {
            return redirect()->route('site.cart')
                ->with('error', 'Giỏ hàng của bạn trống.');
        }

        // 👉 Nhận danh sách sản phẩm đã chọn từ frontend
        $selectedIds = $request->input('selectedItems', []);

        // ❗ Nếu không có selectedItems → fallback (tránh crash)
        if (empty($selectedIds)) {
            return redirect()->route('site.cart')
                ->with('error', 'Vui lòng chọn sản phẩm để thanh toán.');
        }

        // 🔥 Lọc sản phẩm được chọn
        $selectedItems = array_filter($cart, function ($item) use ($selectedIds) {
            return in_array($item['id'], $selectedIds);
        });

        if (empty($selectedItems)) {
            return redirect()->route('site.cart')
                ->with('error', 'Không có sản phẩm hợp lệ.');
        }

        // 💰 5. Tính tiền đúng chuẩn
        $subtotal = array_sum(array_map(function ($item) {
            return $item['price'] * $item['qty'];
        }, $selectedItems));

        // 🚚 6. Shipping (có thể nâng cấp free ship)
        $shippingFee = $subtotal > 0 ? 30000 : 0;

        // Tổng cộng
        $total = $subtotal + $shippingFee;

        // 🧾 7. Truyền dữ liệu sang view
        return view('frontend.checkout', [
            'cart' => $selectedItems, // ❗ chỉ truyền item đã chọn
            'subtotal' => $subtotal,
            'shippingFee' => $shippingFee,
            'total' => $total,
            'userData' => $userData
        ]);
    }
}