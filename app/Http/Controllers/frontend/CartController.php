<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\Orderdetail;
use App\Models\ProductVariant;
use App\Models\User;

class CartController extends Controller
{
    function index()
    {
        $cart= session()->get('cart', []);
        return view('frontend.cart', compact('cart'));
    }
    
    public function addcart(Request $request, $id)
    {
        $product = Product::find($id);
        $cart = session()->get('cart', []);
        
        // Lấy số lượng từ request
        $qty = (int)$request->input('quantity', 1); // Mặc định là 1 nếu không có
        $qty = max(1, $qty);

        // Variant (dung tích)
        $variantName = trim((string)$request->input('variant', ''));
        $variant = null;
        
        if ($variantName !== '') {
            $variant = ProductVariant::where('product_id', $id)
                ->where('name', $variantName)
                ->where('status', 1)
                ->first();
        }
        // Nếu chưa chọn thì mặc định 50ml, nếu không có 50ml thì lấy variant đầu tiên (nếu có)
        if (!$variant) {
            $preferred = ProductVariant::where('product_id', $id)->where('name', '50ml')->where('status', 1)->first();
            if ($preferred) {
                $variant = $preferred;
            } else {
                $variant = ProductVariant::where('product_id', $id)->where('status', 1)->orderBy('price_sale')->orderBy('price_buy')->first();
            }
            if ($variant) {
                $variantName = $variant->name;
            }
        }

        // Giá theo variant hoặc theo sản phẩm
        if ($variant) {
            $priceBuy = $variant->price_buy ?? $product->price_buy;
            $priceSale = $variant->price_sale ?? $product->price_sale;
        } else {
            $priceBuy = $product->price_buy;
            $priceSale = $product->price_sale;
        }
        $unitPrice = ($priceSale && $priceSale > 0) ? $priceSale : $priceBuy;

        // Khóa giỏ hàng: id hoặc id:variant để tách các dung tích khác nhau
        $key = $variantName !== '' ? ($id . ':' . $variantName) : (string)$id;

        // Kiểm tra xem sản phẩm đã có trong giỏ hàng chưa
        if (isset($cart[$key])) {
            $cart[$key]['qty'] += $qty; // Tăng số lượng
        } else {
            $cart[$key] = [
                'product_id' => (int)$id,
                'name' => $product->name,
                'slug' => $product->slug, // Thêm slug để tạo link
                'variant' => $variantName !== '' ? $variantName : null,
                'price' => $unitPrice,
                'qty' => $qty,
                'thumbnail' => $product->thumbnail,
            ];
        }

        session()->put('cart', $cart);
        
        // Check if this is an AJAX request
        if ($request->ajax() || $request->wantsJson()) {
            $cartCount = array_sum(array_column($cart, 'qty'));
            return response()->json([
                'success' => true,
                'message' => 'Thêm sản phẩm vào giỏ hàng thành công',
                'cart_count' => $cartCount
            ]);
        }
        
        return redirect()->back()->with('success', 'Thêm sản phẩm vào giỏ hàng thành công');
    }

    function updatecart(Request $request)
    {
        $cart = session()->get('cart', []);
        $qty = $request->input('qty', []);

        foreach ($qty as $key => $n) {
            if (isset($cart[$key])) {
                $cart[$key]['qty'] = max(1, (int)$n); // Cập nhật số lượng
            }
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Cập nhật giỏ hàng thành công');
    }

    function delcart($id = null)
    {
        $cart = session()->get('cart', []);
        
        if ($id !== null && array_key_exists($id, $cart)) {
            unset($cart[$id]); // Xóa sản phẩm khỏi giỏ hàng
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Xóa sản phẩm thành công');
    }

    // Thêm chức năng xóa nhiều sản phẩm
    public function deleteMultiple(Request $request)
    {
        $cart = session()->get('cart', []);
        $selectedItems = $request->input('selected_items', []);
        
        if (!empty($selectedItems)) {
            foreach ($selectedItems as $key) {
                if (isset($cart[$key])) {
                    unset($cart[$key]);
                }
            }
            session()->put('cart', $cart);
            return redirect()->back()->with('success', 'Đã xóa ' . count($selectedItems) . ' sản phẩm khỏi giỏ hàng thành công!');
        }
        
        return redirect()->back()->with('error', 'Vui lòng chọn sản phẩm cần xóa!');
    }

    // Thêm chức năng xóa tất cả sản phẩm
    public function clearCart()
    {
        session()->forget('cart');
        return redirect()->back()->with('success', 'Đã xóa tất cả sản phẩm khỏi giỏ hàng thành công!');
    }

    public function checkout(Request $request)
    {
        // Lấy thông tin người dùng từ session
        $user = session()->get('user_site', []);
        
        // Kiểm tra xem người dùng đã đăng nhập chưa
        if (!$user) {
            return redirect()->route('site.login')->with('error', 'Bạn cần đăng nhập để thanh toán.');
        }

        $cart = session()->get('cart', []);

        $order = new Order();
        $order->user_id = $user['id']; // Gán user_id từ session
        $order->name = $request->input('delivery_name');
        $order->email = $request->input('delivery_email');
        $order->phone = $request->input('delivery_phone');
        $order->address = $request->input('delivery_address');
        $order->created_by = $user['id'];
        $order->created_at = now();
        $order->status = 1;
        $order->payment = $request->input('payment_method', 'cod');

        if ($order->save()) {
            foreach ($cart as $key => $item) {
                $productId = (int)explode(':', (string)$key)[0];
                $orderDetail = new Orderdetail();
                $orderDetail->order_id = $order->id;
                $orderDetail->product_id = $productId;
                $orderDetail->qty = $item['qty'];
                $orderDetail->price = $item['price'];
                $orderDetail->discount = 0;
                $orderDetail->amount = $item['qty'] * $item['price'] - $orderDetail->discount;
                $orderDetail->payment = $order->payment ?? 'cod';
                $orderDetail->save();
            }

            session()->forget('cart');
        }

        return redirect()->route('site.orders.show', ['id' => $order->id])->with('success', 'Đơn hàng #' . $order->id . ' đã được đặt thành công! Cảm ơn bạn đã mua sắm.');
    }

    public function showCheckoutPage()
    {
        // Lấy user từ session và nạp lại từ DB để đảm bảo có phone/address mới nhất
        $sessionUser = session()->get('user_site');
        if (!$sessionUser) {
            return redirect()->route('site.login')->with('error', 'Bạn cần đăng nhập để thanh toán.');
        }
        $userId = is_object($sessionUser) ? $sessionUser->id : ($sessionUser['id'] ?? null);
        $userData = $userId ? User::find($userId) : null;

        // Lấy giỏ hàng
        $cart = session()->get('cart', []);

        // Tính tổng tiền đơn giản cho view (view sẽ tự hiển thị chi tiết)
        $total = array_sum(array_map(function($item){
            return ($item['price'] ?? 0) * ($item['qty'] ?? 1);
        }, $cart));

        return view('frontend.checkout', compact('cart', 'total', 'userData'));
    }

    public function thanks()
    {
        return view('frontend.thanks');
    }

    // Store delivery data prior to redirecting to VNPay
    // VNPay return callback to finalize order and persist to DB
    public function vnpayPrefill(Request $request)
    {
        $delivery = $request->only(['delivery_name','delivery_email','delivery_phone','delivery_address']);
        session()->put('vnpay_delivery', $delivery);
        return response()->json(['ok' => true]);
    }

    // VNPay return callback to finalize order and persist to DB
    public function vnpayReturn(Request $request)
    {
        $user = session()->get('user_site', []);
        if (!$user) {
            return redirect()->route('site.login')->with('error', 'Bạn cần đăng nhập để tiếp tục.');
        }

        $responseCode = $request->input('vnp_ResponseCode');
        if ($responseCode !== '00') {
            return redirect()->route('site.cart')->with('error', 'Thanh toán VNPay thất bại hoặc đã hủy.');
        }

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('site.cart')->with('error', 'Giỏ hàng trống hoặc đã được xử lý.');
        }

        $delivery = session()->pull('vnpay_delivery', []);

        $order = new Order();
        $order->user_id = $user['id'];
        $order->name = $delivery['delivery_name'] ?? ($user['fullname'] ?? ($user['name'] ?? ''));
        $order->email = $delivery['delivery_email'] ?? ($user['email'] ?? '');
        $order->phone = $delivery['delivery_phone'] ?? ($user['phone'] ?? '');
        $order->address = $delivery['delivery_address'] ?? ($user['address'] ?? '');
        $order->created_by = $user['id'];
        $order->created_at = now();
        $order->status = 1;
        $order->payment = 'vnpay';

        if ($order->save()) {
            foreach ($cart as $key => $item) {
                $productId = (int)explode(':', (string)$key)[0];
                $detail = new Orderdetail();
                $detail->order_id = $order->id;
                $detail->product_id = $productId;
                $detail->qty = $item['qty'];
                $detail->price = $item['price'];
                $detail->discount = 0;
                $detail->amount = $item['qty'] * $item['price'];
                $detail->payment = 'vnpay';
                $detail->save();
            }

            session()->forget('cart');
        }

        return redirect()->route('site.orders.show', ['id' => $order->id])
            ->with('success', 'Thanh toán VNPay thành công! Đơn hàng #' . $order->id . ' đã được tạo.');
    }
} 