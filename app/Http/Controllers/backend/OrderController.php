<?php

namespace App\Http\Controllers\backend;
use App\Models\Order;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Order::query()
            ->with(['user'])
            ->select("id", "user_id", "name", "email", "phone", "address", "status", "created_at");

        // Apply filters only if they are present (Logic: AND)
        $query->when($request->input('query'), function ($q, $searchTerm) {
            return $q->where('name', 'LIKE', "%{$searchTerm}%");
        });

        $query->when($request->input('start_date'), function ($q, $startDate) {
            return $q->whereDate('created_at', '>=', $startDate);
        });

        $query->when($request->input('end_date'), function ($q, $endDate) {
            return $q->whereDate('created_at', '<=', $endDate);
        });

        $orders = $query->orderBy('created_at', 'DESC')->paginate(10);
        
        return view('backend.order.index', compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $products = \App\Models\Product::with('variants')->where('status', 1)->get();
        $users = \App\Models\User::where('status', 1)->get();
        return view('backend.order.create', compact('products', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => ['required', new \App\Rules\ValidPhone(false)],
            'email' => ['nullable', new \App\Rules\ValidEmail(false)],
            'address' => 'required|string',
            'status' => 'required|integer',
            'order_items' => 'required|string'
        ]);

        $orderItems = json_decode($request->order_items, true);
        if (empty($orderItems)) {
            return redirect()->back()->with('message', ['type' => 'danger', 'msg' => 'Đơn hàng phải có ít nhất một sản phẩm!']);
        }

        $order = new Order();
        $order->user_id = Auth::id() ?? 1; // Or link to the selected user if applicable
        $order->name = $request->name;
        $order->phone = $request->phone;
        $order->email = $request->email;
        $order->address = $request->address;
        $order->note = $request->note;
        $order->status = $request->status;
        $order->payment = $request->payment_method ?? 'cod';
        $order->shipping_fee = $request->shipping_fee ?? 0;
        $order->created_at = now();
        $order->updated_at = now();
        $order->updated_by = Auth::id() ?? 1;
        $order->created_by = Auth::id() ?? 1;

        if ($order->save()) {
            foreach ($orderItems as $item) {
                $detail = new \App\Models\Orderdetail();
                $detail->order_id = $order->id;

                $productId = null;
                $variantId = null;

                // Handle product/variant ID
                if (strpos($item['id'], 'p-') === 0) {
                    $productId = (int) str_replace('p-', '', $item['id']);
                } else {
                    // It's a variant ID
                    $variant = \App\Models\ProductVariant::find($item['id']);
                    if ($variant) {
                        $productId = $variant->product_id;
                        $variantId = $variant->id;
                    }
                }
                $detail->product_id = $productId;
                $detail->variant_id = $variantId;

                // --- Price Snapshot (variant-first priority) ---
                $product = $productId ? \App\Models\Product::find($productId) : null;
                $variantModel = $variantId ? \App\Models\ProductVariant::find($variantId) : null;

                if ($variantModel) {
                    $snapshotCost  = $variantModel->price_cost ?? ($product->price_cost ?? 0);
                    $snapshotBuy   = $variantModel->price_buy  ?? ($product->price_buy  ?? 0);
                    $snapshotSale  = ($variantModel->price_sale > 0) ? $variantModel->price_sale : null;
                } else {
                    $snapshotCost  = $product->price_cost ?? 0;
                    $snapshotBuy   = $product->price_buy  ?? 0;
                    $snapshotSale  = ($product->price_sale > 0) ? $product->price_sale : null;
                }
                $snapshotFinal = $snapshotSale ? $snapshotSale : $snapshotBuy;
                // --- End Price Snapshot ---

                $detail->qty                    = $item['qty'];
                $detail->price                  = $item['price'];
                $detail->discount               = 0;
                $detail->amount                 = $item['price'] * $item['qty'];
                $detail->meta                   = $item['variant'] ?? null;
                // Snapshot frozen prices
                $detail->cost_at_purchase       = $snapshotCost;
                $detail->price_at_purchase      = $snapshotBuy;
                $detail->sale_price_at_purchase = $snapshotSale;
                $detail->final_price            = $snapshotFinal;
                $detail->save();
            }
            // Log initial status
            \App\Models\OrderHistory::create([
                'order_id' => $order->id,
                'status' => $order->status,
                'note' => 'Khách hàng đặt đơn',
                'created_by' => Auth::id() ?? 1
            ]);
            return redirect()->route('admin.order.index')->with('message', ['type' => 'success', 'msg' => 'Tạo đơn hàng thành công!']);
        }
        return redirect()->back()->with('message', ['type' => 'danger', 'msg' => 'Tạo đơn hàng thất bại!']);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(string $id)
    {
        $orders = Order::with(['user', 'details.product', 'histories.user', 'voucher'])->where('id', $id)->first();
        if ($orders == null) {
            return redirect()->back()->with('error', 'Không tồn tại mẫu tin');
        }
        return view('backend.order.show', compact('orders'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(string $id)
    {
        $order = Order::with(['details.product'])->find($id);
        if (!$order) {
            return redirect()->route('admin.order.index')
                ->with('message', ['type' => 'danger', 'msg' => 'Mẫu tin không tồn tại!']);
        }
        $products = \App\Models\Product::with('variants')->where('status', 1)->get();
        return view('backend.order.edit', compact('order', 'products'));
    }
    

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'phone'       => ['required', new \App\Rules\ValidPhone(false)],
            'email'       => ['nullable', new \App\Rules\ValidEmail(false)],
            'address'     => 'required|string',
        ]);

        $order = Order::find($id);
        if (!$order) {
            return redirect()->route('admin.order.index')
                ->with('message', ['type' => 'danger', 'msg' => 'Mẫu tin không tồn tại!']);
        }

        // Ngăn chặn chỉnh sửa đơn đã ở trạng thái cuối (Hủy / Hoàn hàng)
        if (in_array((int)$order->status, [Order::STATUS_DA_HUY, Order::STATUS_HOAN_HANG])) {
            return redirect()->route('admin.order.index')
                ->with('message', ['type' => 'warning', 'msg' => 'Đơn hàng đã Hủy / Hoàn hàng, không thể chỉnh sửa!']);
        }

        // Update main order
        $order->name     = $request->input('name');
        $order->email    = $request->input('email');
        $order->phone    = $request->input('phone');
        $order->address  = $request->input('address');
        $order->note     = $request->input('note');
        $order->payment  = $request->payment_method ?? 'cod';
        $order->shipping_fee = $request->shipping_fee ?? 0;
        $order->updated_by   = Auth::id() ?? 1;
        $order->updated_at   = now();
        $order->save();

        return redirect()->route('admin.order.index')
            ->with('message', ['type' => 'success', 'msg' => 'Cập nhật đơn hàng thành công!']);
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(string $id)
    {
        $orders = Order::withTrashed()->where('id', $id)->first();
        if ($orders != null) {
            //Xóa hình
            if ($orders->image && File::exists(public_path("images/order/" . $orders->image))) {
                File::delete(public_path("images/order/" . $orders->image));
            }
            $orders->forceDelete();
            return redirect()->route('admin.order.trash')->with('success', 'Xóa thành công');
        }
        return redirect()->route('admin.order.trash')->with('error', 'Mẫu tin không tồn tại');
    }

    public function trash() {
        $orders = Order::onlyTrashed()
            ->orderBy('created_at', 'DESC')
            ->paginate(8);
        return view('backend.order.trash', compact('orders'));
    }

    public function changeStatus(Request $request, string $id)
    {
        $order = Order::with('details')->find($id);
        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Đơn hàng không tồn tại'], 404);
        }

        $newStatus = (int)$request->status;
        $oldStatus = (int)$order->status;

        // Validation for final states
        if (in_array($oldStatus, [Order::STATUS_DA_HUY, Order::STATUS_HOAN_HANG])) {
            return response()->json(['success' => false, 'message' => 'Không thể thay đổi trạng thái của đơn hàng đã Hủy hoặc Hoàn hàng'], 400);
        }

        // Logic check: No skipping steps (except for Cancel)
        if ($newStatus != Order::STATUS_DA_HUY) {
            if ($newStatus == Order::STATUS_DA_XAC_NHAN && $oldStatus != Order::STATUS_CHO_XAC_NHAN) {
                return response()->json(['success' => false, 'message' => 'Trạng thái không hợp lệ theo quy trình'], 400);
            }
            if ($newStatus == Order::STATUS_DANG_GIAO && $oldStatus != Order::STATUS_DA_XAC_NHAN) {
                return response()->json(['success' => false, 'message' => 'Chỉ có thể chuyển sang Đang giao từ trạng thái Đã xác nhận'], 400);
            }
            if ($newStatus == Order::STATUS_DA_GIAO && $oldStatus != Order::STATUS_DANG_GIAO) {
                return response()->json(['success' => false, 'message' => 'Chỉ có thể chuyển sang Đã giao từ trạng thái Đang giao'], 400);
            }
            if ($newStatus == Order::STATUS_HOAN_HANG && $oldStatus != Order::STATUS_DA_GIAO) {
                return response()->json(['success' => false, 'message' => 'Chỉ có thể Hoàn hàng từ trạng thái Đã giao'], 400);
            }
        }

        // Action: Deduct Stock
        if ($newStatus == Order::STATUS_DA_XAC_NHAN && $oldStatus == Order::STATUS_CHO_XAC_NHAN) {
            foreach ($order->details as $detail) {
                $product = \App\Models\Product::find($detail->product_id);
                if ($product) {
                    // Check if enough stock (optional but recommended)
                    if ($product->qty < $detail->qty) {
                        return response()->json(['success' => false, 'message' => 'Sản phẩm ' . $product->name . ' không đủ tồn kho'], 400);
                    }
                    $product->decrementStock($detail->qty, null, 'Xác nhận đơn hàng #' . $order->id);
                }
            }
        }

        // Action: Restore Stock on Cancel
        if ($newStatus == Order::STATUS_DA_HUY) {
            if ($oldStatus >= Order::STATUS_DA_XAC_NHAN && $oldStatus <= Order::STATUS_DA_GIAO) {
                // If it was already confirmed, restore stock
                foreach ($order->details as $detail) {
                    $product = \App\Models\Product::find($detail->product_id);
                    if ($product) {
                        $product->incrementStock($detail->qty, null, 'Hủy đơn hàng #' . $order->id);
                    }
                }
            }
            $order->cancel_reason = $request->reason ?? 'Hủy bởi Admin';
        }

        // Action: Return Goods
        if ($newStatus == Order::STATUS_HOAN_HANG) {
            $returnType = $request->return_type ?? 'normal'; // 'normal' or 'damaged'
            $order->return_reason = $request->reason ?? 'Khách hàng trả hàng';
            $order->return_type = $returnType;

            foreach ($order->details as $detail) {
                $product = \App\Models\Product::find($detail->product_id);
                if ($product) {
                    if ($returnType == 'damaged') {
                        $product->addDefective($detail->qty, null, 'Hoàn hàng (Hàng lỗi) từ đơn #' . $order->id);
                    } else {
                        $product->incrementStock($detail->qty, null, 'Hoàn hàng (Về kho) từ đơn #' . $order->id);
                    }
                }
            }
        }

        $order->status = $newStatus;
        $order->updated_by = Auth::id() ?? 1;
        $order->updated_at = now();
        
        if ($order->save()) {
            // Log the change
            \App\Models\OrderHistory::create([
                'order_id' => $order->id,
                'status' => $newStatus,
                'note' => $request->reason ?? 'Admin cập nhật trạng thái',
                'created_by' => Auth::id() ?? 1
            ]);

            $statusLabel = Order::statusMap()[$newStatus] ?? 'Không xác định';
            $statusNote = $request->reason ?? '';

            // Gửi email thông báo trạng thái mới cho khách hàng
            if ($order->email) {
                try {
                    \Illuminate\Support\Facades\Mail::to($order->email)->send(new \App\Mail\OrderStatusChangedMail($order, $statusLabel, $statusNote));
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error("Failed to send order status changed email: " . $e->getMessage());
                }
            }

            app(\App\Services\N8nWebhookService::class)->dispatch('order-status-changed', [
                'order' => [
                    'id' => $order->id,
                    'name' => $order->name,
                    'email' => $order->email,
                    'old_status' => $oldStatus,
                    'new_status' => $newStatus,
                    'status_label' => $statusLabel,
                    'note' => $statusNote,
                ],
            ]);

            return response()->json(['success' => true, 'message' => 'Cập nhật trạng thái thành công']);
        }
        return response()->json(['success' => false, 'message' => 'Cập nhật thất bại'], 500);
    }

    public function status(string $id)
    {
        // This method is for simple toggles in the list view, but given the complex rules,
        // it might be better to just redirect to the show page or limit its action.
        $order = Order::find($id);
        if($order == null) {
            return redirect()->route('admin.order.index')
                ->with('message', ['type' => 'danger', 'msg' => 'Mẫu tin không tồn tại!']);
        }

        // For simplicity in list view, only allow 0 -> 1
        if ($order->status == Order::STATUS_CHO_XAC_NHAN) {
            // Re-using changeStatus logic by simulating a request might be better, 
            // but let's just do a basic version here or redirect.
            return redirect()->route('admin.order.show', $id)->with('info', 'Vui lòng xác nhận trạng thái trong chi tiết đơn hàng');
        }

        return redirect()->route('admin.order.index')
            ->with('message', ['type' => 'warning', 'msg' => 'Không thể thay đổi trạng thái nhanh cho đơn hàng này!']);
    }
    public function delete(string $id) {
        $orders = Order::find($id);
        if($orders == null) {
            return redirect()->route('admin.order.index')->with('message', ['type' => 'danger', 'msg' => 'Mẫu tin không tồn tại!']);
        }
        $orders->delete();
        return redirect()->route('admin.order.index')->with('message', ['type' => 'success', 'msg' => 'Xóa vào thùng rác thành công!']);
    }

    public function restore(string $id)
    {
        $orders = Order::withTrashed()->where('id', $id);
        if ($orders->first() != null) {
            $orders->restore();
            return redirect()->route('admin.order.trash')->with('success', 'Khôi phục thành công');
        }
        return redirect()->route('admin.order.trash')->with('error', 'Mẫu tin không tồn tại');
    }
}
