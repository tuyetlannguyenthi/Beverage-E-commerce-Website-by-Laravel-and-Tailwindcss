<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\ProductVariant;

class OrderController extends Controller
{
    function index(){
        $user = session()->get('user_site');
        if(!$user){
            return redirect()->route('site.login');
        }
        $orders = Order::where('user_id', $user['id'] ?? 0)
            ->orderBy('created_at','desc')
            ->with('details')
            ->withCount('details')
            ->get();

        // compute totals
        foreach ($orders as $order) {
            $order->subtotal = $order->details->sum(fn($d) => $d->price * $d->qty);
            $order->shipping = 30000;
            $order->total = $order->subtotal + $order->shipping;
        }
        return view('frontend.orders.index', compact('orders'));
    }
    function detail($id) {
        $user = session()->get('user_site');
        if(!$user){
            return redirect()->route('site.login');
        }
        $order = Order::where('id', $id)
            ->where('user_id', $user['id'] ?? 0)
            ->with(['details.product'])
            ->firstOrFail();
        $order->subtotal = $order->details->sum(fn($d) => $d->price * $d->qty);
        $order->shipping = 30000;
        $order->total = $order->subtotal + $order->shipping;
        return view('frontend.orders.show', compact('order'));
    }

    public function edit($id)
    {
        $user = session()->get('user_site');
        if (!$user) {
            return redirect()->route('site.login');
        }

        $order = Order::where('id', $id)
            ->where('user_id', $user['id'] ?? 0)
            ->with(['details.product'])
            ->firstOrFail();

        $isVnpay = ($order->payment === 'vnpay');
        $isCod   = !$isVnpay;

        // Kiểm tra điều kiện chỉnh sửa theo đặc tả:
        // COD chỉ sửa khi status = 0 (Chờ xác nhận)
        // VNPay chỉ sửa khi status = 1 (Đang xác nhận)
        $canEdit = ($isCod && $order->status === 0) || ($isVnpay && $order->status === 1);
        if (!$canEdit) {
            return redirect()->route('site.orders.show', $id)
                ->with('error', 'Đơn hàng đã được tiếp nhận xử lý, không thể chỉnh sửa.');
        }

        $order->subtotal = $order->details->sum(fn($d) => $d->price * $d->qty);
        $order->shipping = 30000;
        $order->total = $order->subtotal + $order->shipping;

        // Map existing details to pass to frontend state
        $existingItems = $order->details->map(function ($d) {
            // Lấy stock tồn kho thực tế của sản phẩm/biến thể
            $stock = 0;
            if ($d->meta) {
                $variant = ProductVariant::where('product_id', $d->product_id)
                    ->where('name', $d->meta)
                    ->first();
                $stock = $variant ? $variant->qty : 0;
            } else {
                $product = Product::find($d->product_id);
                $stock = $product ? $product->qty : 0;
            }

            return [
                'detail_id' => $d->id,
                'product_id' => $d->product_id,
                'name' => $d->product->name ?? ('SP#' . $d->product_id),
                'variant' => $d->meta,
                'price' => (float)$d->price,
                'qty' => (int)$d->qty,
                'thumbnail' => $d->product->thumbnail ?? 'default.png',
                'stock' => (int)$stock
            ];
        });

        return view('frontend.orders.edit', compact('order', 'existingItems', 'isVnpay'));
    }

    public function update($id, \App\Http\Requests\UpdateOrderRequest $request, \App\Services\OrderEditService $orderEditService)
    {
        $user = session()->get('user_site');
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Bạn cần đăng nhập để thực hiện hành động này.'], 401);
        }

        try {
            $order = Order::where('id', $id)
                ->where('user_id', $user['id'] ?? 0)
                ->firstOrFail();

            $orderEditService->updateOrder($order, $request->validated(), (int)$user['id']);

            return response()->json([
                'success' => true,
                'message' => 'Cập nhật đơn hàng thành công!',
                'redirect_url' => route('site.orders.show', $id)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    public function searchProducts(Request $request)
    {
        $query = trim((string)$request->input('q', ''));
        if ($query === '') {
            return response()->json([]);
        }

        // Tìm các sản phẩm có trạng thái = 1, tên trùng khớp, không bị xóa
        $products = Product::where('status', 1)
            ->where('name', 'LIKE', '%' . $query . '%')
            ->with(['variants' => function ($v) {
                $v->where('status', 1);
            }])
            ->limit(10)
            ->get();

        $results = $products->map(function ($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'thumbnail' => $product->thumbnail ?? 'default.png',
                'price' => (float)($product->price_sale > 0 ? $product->price_sale : $product->price_buy),
                'stock' => (int)$product->qty,
                'variants' => $product->variants->map(function ($v) {
                    return [
                        'id' => $v->id,
                        'name' => $v->name,
                        'price' => (float)($v->price_sale > 0 ? $v->price_sale : $v->price_buy),
                        'stock' => (int)$v->qty
                    ];
                })
            ];
        });

        return response()->json($results);
    }
}
