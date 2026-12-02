<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\Orderdetail;
use App\Models\ProductVariant;
use App\Models\User;
use App\Models\Voucher;
use App\Models\VoucherUser;
use App\Models\VoucherRedemption;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        
        // Get suggested vouchers based on categories in the cart
        $categoryIds = [];
        foreach ($cart as $item) {
            $product = Product::find($item['product_id']);
            if ($product && $product->category_id) {
                $categoryIds[] = $product->category_id;
            }
        }
        $categoryIds = array_unique($categoryIds);

        $suggestedVouchers = Voucher::where('status', 'active')
            ->where(function($query) use ($categoryIds) {
                $query->whereIn('target_category_id', $categoryIds)
                      ->orWhereNull('target_category_id');
            })
            ->where('remaining_quantity', '>', 0)
            ->where(function($query) {
                $query->whereNull('expires_at')
                      ->orWhere('expires_at', '>', now());
            })
            ->get();

        return view('frontend.cart', compact('cart', 'suggestedVouchers'));
    }
    
    /**
     * Kiểm tra xem người dùng hiện tại có phải admin không.
     * Admin không được phép mua hàng qua giao diện người dùng.
     */
    private function isAdminUser(): bool
    {
        $user = session()->get('user_site');
        if (!$user) return false;
        $role = is_array($user) ? ($user['roles'] ?? '') : ($user->roles ?? '');
        return $role === 'admin';
    }

    public function addcart(Request $request, $id)
    {
        // Tài khoản Admin không được phép mua hàng trực tiếp
        if ($this->isAdminUser()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tài khoản Admin không được phép mua hàng. Vui lòng dùng tài khoản khách hàng.'
                ], 403);
            }
            return redirect()->back()->with('error', 'Tài khoản Admin không được phép mua hàng. Vui lòng đăng nhập bằng tài khoản khách hàng.');
        }

        $product = Product::find($id);
        if (!$product) {
            return response()->json(['success' => false, 'message' => 'Sản phẩm không tồn tại'], 404);
        }
        $cart = session()->get('cart', []);
        
        // Lấy số lượng từ request
        $qty = (int)$request->input('quantity', 1);
        $qty = max(1, $qty);

        // Variant check (by variant_id first, then fallback to variant name)
        $variant = null;
        $variantId = $request->input('variant_id');
        if ($variantId) {
            $variant = ProductVariant::where('product_id', $id)
                ->where('id', $variantId)
                ->where('status', 1)
                ->first();
        } else {
            $variantName = trim((string)$request->input('variant', ''));
            if ($variantName !== '') {
                $variant = ProductVariant::where('product_id', $id)
                    ->where('name', $variantName)
                    ->where('status', 1)
                    ->first();
            }
        }

        // If no variant specified/found but product has variants, fallback to first active variant
        if (!$variant && $product->has_variants) {
            $variant = ProductVariant::where('product_id', $id)
                ->where('status', 1)
                ->orderBy('price_sale')
                ->orderBy('price_buy')
                ->first();
        }

        // Price, thumbnail and name
        if ($variant) {
            $priceBuy = $variant->price_buy ?? $product->price_buy;
            $priceSale = $variant->price_sale ?? $product->price_sale;
            $thumbnail = $variant->thumbnail ?: $product->thumbnail;
            $variantName = $variant->name;
            $variantId = $variant->id;
        } else {
            $priceBuy = $product->price_buy;
            $priceSale = $product->price_sale;
            $thumbnail = $product->thumbnail;
            $variantName = null;
            $variantId = null;
        }
        $unitPrice = ($priceSale && $priceSale > 0) ? $priceSale : $priceBuy;

        // Cart Key: product_id:variant_id
        $key = $variantId ? ($id . ':' . $variantId) : (string)$id;

        // Check if product with this variant is already in cart
        if (isset($cart[$key])) {
            $cart[$key]['qty'] += $qty;
        } else {
            $cart[$key] = [
                'product_id' => (int)$id,
                'name' => $product->name,
                'slug' => $product->slug,
                'variant_id' => $variantId,
                'variant' => $variantName,
                'price' => $unitPrice,
                'qty' => $qty,
                'thumbnail' => $thumbnail,
            ];
        }

        session()->put('cart', $cart);
        
        // Check if this is an AJAX request
        if ($request->ajax() || $request->wantsJson()) {
            $cartCount = count($cart);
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

        // Tài khoản Admin không được phép thanh toán
        if ($this->isAdminUser()) {
            return redirect()->route('site.cart')->with('error', 'Tài khoản Admin không được phép mua hàng. Vui lòng dùng tài khoản khách hàng.');
        }

        $cart = session()->get('cart', []);
        $selectedKeys = session()->get('checkout_selected', []);
        
        if (empty($selectedKeys)) {
            return redirect()->route('site.cart')->with('error', 'Vui lòng chọn sản phẩm để thanh toán.');
        }

        // Chỉ lấy những item được chọn
        $checkoutItems = array_intersect_key($cart, array_flip($selectedKeys));

        if (empty($checkoutItems)) {
            return redirect()->route('site.cart')->with('error', 'Không tìm thấy sản phẩm hợp lệ để thanh toán.');
        }

        $validator = \Validator::make($request->all(), [
            'delivery_name' => 'required|string|max:100',
            'delivery_email' => ['required', new \App\Rules\ValidEmail(false)],
            'delivery_phone' => ['required', new \App\Rules\ValidPhone(false)],
            'delivery_address' => 'required|string|max:255',
        ], [
            'delivery_name.required' => 'Vui lòng nhập họ tên.',
            'delivery_email.required' => 'Vui lòng nhập email.',
            'delivery_phone.required' => 'Vui lòng nhập số điện thoại.',
            'delivery_address.required' => 'Vui lòng nhập địa chỉ.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->with('error', $validator->errors()->first())->withInput();
        }

        $order = new Order();
        $order->user_id = $user['id']; 
        $order->name = $request->input('delivery_name');
        $order->email = $request->input('delivery_email');
        $order->phone = $request->input('delivery_phone');
        $order->address = $request->input('delivery_address');
        $order->created_by = $user['id'];
        $order->created_at = now();
        $order->payment = $request->input('payment_method', 'cod');
        $order->status = ($order->payment === 'cod') ? 0 : 1;

        if ($order->save()) {
            foreach ($checkoutItems as $key => $item) {
                $productId = (int)explode(':', (string)$key)[0];
                $variantId = $item['variant_id'] ?? null;

                // --- Price Snapshot (variant-first priority) ---
                $product = Product::find($productId);
                $variant = $variantId ? ProductVariant::find($variantId) : null;

                if ($variant) {
                    $snapshotCost  = $variant->price_cost  ?? ($product->price_cost ?? 0);
                    $snapshotBuy   = $variant->price_buy   ?? ($product->price_buy ?? 0);
                    $snapshotSale  = ($variant->price_sale > 0) ? $variant->price_sale : null;
                } else {
                    $snapshotCost  = $product->price_cost ?? 0;
                    $snapshotBuy   = $product->price_buy  ?? 0;
                    $snapshotSale  = ($product->price_sale > 0) ? $product->price_sale : null;
                }
                $snapshotFinal = $snapshotSale ? $snapshotSale : $snapshotBuy;
                // --- End Price Snapshot ---

                $orderDetail = new Orderdetail();
                $orderDetail->order_id              = $order->id;
                $orderDetail->product_id            = $productId;
                $orderDetail->variant_id            = $variantId;
                $orderDetail->qty                   = $item['qty'];
                $orderDetail->price                 = $item['price'];
                $orderDetail->discount              = 0;
                $orderDetail->amount                = $item['qty'] * $item['price'] - $orderDetail->discount;
                $orderDetail->payment               = $order->payment ?? 'cod';
                // Snapshot frozen prices
                $orderDetail->cost_at_purchase      = $snapshotCost;
                $orderDetail->price_at_purchase     = $snapshotBuy;
                $orderDetail->sale_price_at_purchase = $snapshotSale;
                $orderDetail->final_price           = $snapshotFinal;
                $orderDetail->save();

                // Subtract inventory automatically
                if ($product) {
                    $product->decrementStock($item['qty'], $variantId, "Bán hàng (Đơn hàng #{$order->id})");
                }

                // Xóa item đã mua khỏi giỏ hàng
                if (isset($cart[$key])) {
                    unset($cart[$key]);
                }
            }

            session()->put('cart', $cart);
            session()->forget('checkout_selected');

            try {
                \Illuminate\Support\Facades\Mail::to($order->email)->send(new \App\Mail\OrderConfirmationMail($order));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error("Failed to send order confirmation email: " . $e->getMessage());
            }

            app(\App\Services\N8nWebhookService::class)->dispatch('order-created', [
                'order' => [
                    'id' => $order->id,
                    'name' => $order->name,
                    'email' => $order->email,
                    'phone' => $order->phone,
                    'address' => $order->address,
                    'payment' => $order->payment,
                    'status' => $order->status,
                    'status_label' => \App\Models\Order::statusMap()[$order->status] ?? 'Unknown',
                    'shipping_fee' => $order->shipping_fee,
                ],
            ]);
        }

        return redirect()->route('site.orders.show', ['id' => $order->id])->with('success', 'Đơn hàng #' . $order->id . ' đã được đặt thành công!');
    }

    public function checkoutPre(Request $request)
    {
        // Tài khoản Admin không được phép thanh toán
        if ($this->isAdminUser()) {
            return redirect()->route('site.cart')->with('error', 'Tài khoản Admin không được phép mua hàng. Vui lòng dùng tài khoản khách hàng.');
        }

        $selectedItems = $request->input('selected_items', []);
        $quantities = $request->input('qty', []);
        
        if (empty($selectedItems)) {
            return redirect()->back()->with('error', 'Vui lòng chọn ít nhất một sản phẩm để thanh toán.');
        }

        $cart = session()->get('cart', []);
        
        // Cập nhật số lượng mới nhất
        foreach ($quantities as $key => $qty) {
            if (isset($cart[$key])) {
                $cart[$key]['qty'] = max(1, (int)$qty);
            }
        }
        session()->put('cart', $cart);
        
        // Lưu selection
        session()->put('checkout_selected', $selectedItems);
        
        return redirect()->route('site.checkout.cart');
    }

    public function showCheckoutPage()
    {
        $sessionUser = session()->get('user_site');
        if (!$sessionUser) {
            return redirect()->route('site.login')->with('error', 'Bạn cần đăng nhập để thanh toán.');
        }
        $userId = is_object($sessionUser) ? $sessionUser->id : ($sessionUser['id'] ?? null);
        $userData = $userId ? User::find($userId) : null;

        $cart = session()->get('cart', []);
        $selectedKeys = session()->get('checkout_selected', []);

        if (empty($selectedKeys)) {
            return redirect()->route('site.cart')->with('error', 'Vui lòng chọn sản phẩm để thanh toán.');
        }

        // Lọc giỏ hàng chỉ lấy items được chọn
        $checkoutCart = array_intersect_key($cart, array_flip($selectedKeys));

        if (empty($checkoutCart)) {
            return redirect()->route('site.cart')->with('error', 'Giỏ hàng của bạn không có sản phẩm được chọn.');
        }

        $subtotal = array_sum(array_map(function($item){
            return ($item['price'] ?? 0) * ($item['qty'] ?? 1);
        }, $checkoutCart));

        $shipping = ($subtotal > 0 && $subtotal < 500000) ? 50000 : 0;
        $total = $subtotal + $shipping;

        return view('frontend.checkout', [
            'cart' => $checkoutCart,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total' => $total,
            'userData' => $userData
        ]);
    }

    public function thanks()
    {
        return view('frontend.thanks');
    }

    // Store delivery data prior to redirecting to VNPay
    // VNPay return callback to finalize order and persist to DB
    public function vnpayPrefill(Request $request)
    {
        // Tài khoản Admin không được phép thanh toán
        if ($this->isAdminUser()) {
            return response()->json(['ok' => false, 'error' => 'Tài khoản Admin không được phép mua hàng.'], 403);
        }

        $validator = \Validator::make($request->all(), [
            'delivery_name' => 'required|string|max:100',
            'delivery_email' => ['required', new \App\Rules\ValidEmail(false)],
            'delivery_phone' => ['required', new \App\Rules\ValidPhone(false)],
            'delivery_address' => 'required|string|max:255',
        ], [
            'delivery_name.required' => 'Vui lòng nhập họ tên.',
            'delivery_email.required' => 'Vui lòng nhập email.',
            'delivery_phone.required' => 'Vui lòng nhập số điện thoại.',
            'delivery_address.required' => 'Vui lòng nhập địa chỉ.',
        ]);

        if ($validator->fails()) {
            return response()->json(['ok' => false, 'error' => $validator->errors()->first()], 422);
        }

        $delivery = $request->only(['delivery_name','delivery_email','delivery_phone','delivery_address']);
        session()->put('vnpay_delivery', $delivery);
        
        // Save selected keys for return callback
        $selectedKeys = session()->get('checkout_selected', []);
        session()->put('vnpay_selected_keys', $selectedKeys);
        
        return response()->json(['ok' => true]);
    }

    public function createVnpayPayment(Request $request)
    {
        $vnp_Url = env('VNP_URL', "https://sandbox.vnpayment.vn/paymentv2/vpcpay.html");
        $vnp_Returnurl = route('site.vnpay.return');
        $vnp_TmnCode = env('VNP_TMN_CODE', "C8A8OQSJ"); 
        $vnp_HashSecret = env('VNP_HASH_SECRET', "AAUNWC7FG4HD46C3H0NHL41KD3IICNCA"); 

        $vnp_TxnRef = $request->input('txnRef', 'ORDER_' . time());
        $vnp_OrderInfo = $request->input('orderInfo', 'Thanh toan don hang');
        $vnp_OrderType = 'billpayment';
        $vnp_Amount = $request->input('amount') * 100;
        $vnp_Locale = 'vn';
        $vnp_BankCode = '';
        $vnp_IpAddr = $request->ip();

        $inputData = array(
            "vnp_Version" => "2.1.0",
            "vnp_TmnCode" => $vnp_TmnCode,
            "vnp_Amount" => $vnp_Amount,
            "vnp_Command" => "pay",
            "vnp_CreateDate" => date('YmdHis'),
            "vnp_CurrCode" => "VND",
            "vnp_IpAddr" => $vnp_IpAddr,
            "vnp_Locale" => $vnp_Locale,
            "vnp_OrderInfo" => $vnp_OrderInfo,
            "vnp_OrderType" => $vnp_OrderType,
            "vnp_ReturnUrl" => $vnp_Returnurl,
            "vnp_TxnRef" => $vnp_TxnRef,
        );

        if (isset($vnp_BankCode) && $vnp_BankCode != "") {
            $inputData['vnp_BankCode'] = $vnp_BankCode;
        }
        
        ksort($inputData);
        $query = "";
        $i = 0;
        $hashdata = "";
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $query .= '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $query .= urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
            $hashdata .= urlencode($key) . '=' . urlencode($value) . '&';
        }

        $vnp_Url = $vnp_Url . "?" . $query;
        if (isset($vnp_HashSecret)) {
            $vnpSecureHash =   hash_hmac('sha512', rtrim($hashdata, '&'), $vnp_HashSecret);
            $vnp_Url .= '&vnp_SecureHash=' . $vnpSecureHash;
        }

        return response()->json($vnp_Url);
    }

    public function vnpayReturn(Request $request)
    {
        $user = session()->get('user_site', []);
        if (!$user) {
            return redirect()->route('site.login')->with('error', 'Bạn cần đăng nhập để tiếp tục.');
        }

        $vnp_HashSecret = env('VNP_HASH_SECRET', "AAUNWC7FG4HD46C3H0NHL41KD3IICNCA");
        $vnp_SecureHash = $request->input('vnp_SecureHash');
        $inputData = array();
        foreach ($request->all() as $key => $value) {
            if (substr($key, 0, 4) == "vnp_") {
                $inputData[$key] = $value;
            }
        }
        
        unset($inputData['vnp_SecureHash']);
        ksort($inputData);
        $i = 0;
        $hashData = "";
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashData = $hashData . '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashData = $hashData . urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
        }

        $secureHash = hash_hmac('sha512', $hashData, $vnp_HashSecret);
        if ($secureHash !== $vnp_SecureHash) {
            return redirect()->route('site.cart')->with('error', 'Chữ ký không hợp lệ! Vui lòng thử lại.');
        }

        $responseCode = $request->input('vnp_ResponseCode');
        if ($responseCode !== '00') {
            return redirect()->route('site.cart')->with('error', 'Thanh toán VNPay thất bại hoặc đã hủy.');
        }

        $cart = session()->get('cart', []);
        $selectedKeys = session()->pull('vnpay_selected_keys', []);
        
        if (empty($selectedKeys)) {
            return redirect()->route('site.cart')->with('error', 'Không tìm thấy thông tin sản phẩm thanh toán.');
        }

        // Filter cart to only items that were selected
        $checkoutItems = array_intersect_key($cart, array_flip($selectedKeys));

        if (empty($checkoutItems)) {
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
            foreach ($checkoutItems as $key => $item) {
                $productId = (int)explode(':', (string)$key)[0];
                $variantId = $item['variant_id'] ?? null;

                // --- Price Snapshot (variant-first priority) ---
                $product = Product::find($productId);
                $variant = $variantId ? ProductVariant::find($variantId) : null;

                if ($variant) {
                    $snapshotCost  = $variant->price_cost  ?? ($product->price_cost ?? 0);
                    $snapshotBuy   = $variant->price_buy   ?? ($product->price_buy ?? 0);
                    $snapshotSale  = ($variant->price_sale > 0) ? $variant->price_sale : null;
                } else {
                    $snapshotCost  = $product->price_cost ?? 0;
                    $snapshotBuy   = $product->price_buy  ?? 0;
                    $snapshotSale  = ($product->price_sale > 0) ? $product->price_sale : null;
                }
                $snapshotFinal = $snapshotSale ? $snapshotSale : $snapshotBuy;
                // --- End Price Snapshot ---

                $detail = new Orderdetail();
                $detail->order_id               = $order->id;
                $detail->product_id             = $productId;
                $detail->variant_id             = $variantId;
                $detail->qty                    = $item['qty'];
                $detail->price                  = $item['price'];
                $detail->discount               = 0;
                $detail->amount                 = $item['qty'] * $item['price'];
                $detail->payment                = 'vnpay';
                // Snapshot frozen prices
                $detail->cost_at_purchase       = $snapshotCost;
                $detail->price_at_purchase      = $snapshotBuy;
                $detail->sale_price_at_purchase = $snapshotSale;
                $detail->final_price            = $snapshotFinal;
                $detail->save();

                // Subtract inventory automatically
                if ($product) {
                    $product->decrementStock($item['qty'], $variantId, "Thanh toán VNPay (Đơn hàng #{$order->id})");
                }

                // Remove purchased items from main cart
                if (isset($cart[$key])) {
                    unset($cart[$key]);
                }
            }

            session()->put('cart', $cart);
            session()->forget('checkout_selected');

            try {
                \Illuminate\Support\Facades\Mail::to($order->email)->send(new \App\Mail\OrderConfirmationMail($order));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error("Failed to send order confirmation email: " . $e->getMessage());
            }

            app(\App\Services\N8nWebhookService::class)->dispatch('order-created', [
                'order' => [
                    'id' => $order->id,
                    'name' => $order->name,
                    'email' => $order->email,
                    'phone' => $order->phone,
                    'address' => $order->address,
                    'payment' => $order->payment,
                    'status' => $order->status,
                    'status_label' => \App\Models\Order::statusMap()[$order->status] ?? 'Unknown',
                    'shipping_fee' => $order->shipping_fee,
                ],
            ]);
        }

        return redirect()->route('site.orders.show', ['id' => $order->id])
            ->with('success', 'Thanh toán VNPay thành công! Đơn hàng #' . $order->id . ' đã được tạo.');
    }

    public function checkVoucher(Request $request)
    {
        $code = trim($request->input('code', ''));
        $cart = session()->get('cart', []);
        $user = session()->get('user_site');

        if (!$code) {
            return response()->json(['success' => false, 'message' => 'Vui lòng nhập mã voucher']);
        }

        $voucher = Voucher::where('code', $code)->first();
        if (!$voucher) {
            return response()->json(['success' => false, 'message' => 'Mã voucher không tồn tại']);
        }

        if (!$voucher->isActive()) {
            return response()->json(['success' => false, 'message' => 'Voucher đã hết hạn hoặc không còn hoạt động']);
        }

        // Check customer type
        if ($voucher->customer_type !== 'all' && (!$user || $user['membership_level'] !== $voucher->customer_type)) {
            return response()->json(['success' => false, 'message' => 'Voucher không áp dụng cho loại khách hàng này']);
        }

        // Check minimum order amount
        $cartTotal = $this->calculateCartTotal($cart);
        if ($cartTotal < $voucher->min_order_amount) {
            return response()->json(['success' => false, 'message' => 'Đơn hàng chưa đạt giá trị tối thiểu ' . number_format($voucher->min_order_amount) . 'đ']);
        }

        // Check category restrictions
        if ($voucher->category_id && !$this->cartHasCategory($cart, $voucher->category_id)) {
            return response()->json(['success' => false, 'message' => 'Voucher chỉ áp dụng cho sản phẩm trong danh mục được chỉ định']);
        }

        // Check remaining uses
        if ($voucher->remaining_quantity <= 0) {
            return response()->json(['success' => false, 'message' => 'Voucher đã hết lượt sử dụng']);
        }

        // Check per-user limit
        if ($user && $voucher->per_user_limit > 0) {
            $userRedemptions = VoucherRedemption::where('voucher_id', $voucher->id)
                ->where('user_id', $user['id'])
                ->count();
            if ($userRedemptions >= $voucher->per_user_limit) {
                return response()->json(['success' => false, 'message' => 'Bạn đã sử dụng voucher này quá số lần cho phép']);
            }
        }

        $discount = $this->calculateVoucherDiscount($voucher, $cartTotal);
        return response()->json([
            'success' => true,
            'message' => 'Voucher hợp lệ',
            'voucher' => [
                'id' => $voucher->id,
                'code' => $voucher->code,
                'type' => $voucher->type,
                'value' => $voucher->value,
                'discount' => $discount,
                'free_shipping' => $voucher->type === 'free_shipping'
            ]
        ]);
    }

    public function applyVoucher(Request $request)
    {
        $code = trim($request->input('code', ''));
        $cart = session()->get('cart', []);
        $user = session()->get('user_site');

        if (!$code) {
            return response()->json(['success' => false, 'message' => 'Vui lòng nhập mã voucher']);
        }

        $voucher = Voucher::where('code', $code)->first();
        if (!$voucher || !$voucher->isActive()) {
            return response()->json(['success' => false, 'message' => 'Voucher không hợp lệ']);
        }

        // Store voucher in session
        session()->put('applied_voucher', [
            'id' => $voucher->id,
            'code' => $voucher->code,
            'type' => $voucher->type,
            'value' => $voucher->value,
            'min_order_amount' => $voucher->min_order_amount,
            'category_id' => $voucher->category_id,
            'free_shipping' => $voucher->type === 'free_shipping'
        ]);

        return response()->json(['success' => true, 'message' => 'Đã áp dụng voucher thành công']);
    }

    public function saveVoucher(Request $request)
    {
        $code = trim($request->input('code', ''));
        $user = session()->get('user_site');

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Vui lòng đăng nhập để lưu voucher']);
        }

        if (!$code) {
            return response()->json(['success' => false, 'message' => 'Vui lòng nhập mã voucher']);
        }

        $voucher = Voucher::where('code', $code)->first();
        if (!$voucher || !$voucher->isActive()) {
            return response()->json(['success' => false, 'message' => 'Voucher không hợp lệ']);
        }

        // Check if already saved
        $existing = VoucherUser::where('user_id', $user['id'])
            ->where('voucher_id', $voucher->id)
            ->first();

        if ($existing) {
            return response()->json(['success' => false, 'message' => 'Voucher đã được lưu trong ví của bạn']);
        }

        VoucherUser::create([
            'user_id' => $user['id'],
            'voucher_id' => $voucher->id,
            'saved_at' => now()
        ]);

        return response()->json(['success' => true, 'message' => 'Đã lưu voucher vào ví thành công']);
    }

    public function removeVoucher(Request $request)
    {
        session()->forget('applied_voucher');
        return response()->json(['success' => true, 'message' => 'Đã gỡ voucher thành công']);
    }

    private function calculateCartTotal($cart)
    {
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['qty'];
        }
        return $total;
    }

    private function cartHasCategory($cart, $categoryId)
    {
        foreach ($cart as $item) {
            $product = Product::find($item['id']);
            if ($product && $product->category_id == $categoryId) {
                return true;
            }
        }
        return false;
    }

    private function calculateVoucherDiscount($voucher, $cartTotal)
    {
        switch ($voucher->type) {
            case 'fixed':
                return min($voucher->value, $cartTotal);
            case 'percent':
                return min($cartTotal * ($voucher->value / 100), $cartTotal);
            case 'free_shipping':
                return 0; // No discount, just free shipping
            case 'gift':
                return 0; // No discount, gift product will be added
            default:
                return 0;
        }
    }
} 