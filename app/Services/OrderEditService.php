<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Orderdetail;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\OrderHistory;
use Illuminate\Support\Facades\DB;
use Exception;

class OrderEditService
{
    /**
     * Cập nhật đơn hàng của khách hàng trong một database transaction.
     *
     * @param Order $order Đơn hàng cần sửa
     * @param array $data Dữ liệu cập nhật từ request
     * @param int $userId ID người dùng đang thao tác
     * @return Order
     * @throws Exception
     */
    public function updateOrder(Order $order, array $data, int $userId): Order
    {
        // 1. Kiểm tra đơn hàng thuộc chính chủ và ở trạng thái pending (status = 1)
        if ($order->user_id !== $userId) {
            throw new Exception('Bạn không có quyền chỉnh sửa đơn hàng này.');
        }

        $isVnpay = ($order->payment === 'vnpay');

        // COD: chỉ sửa khi status = 0 (Chờ xác nhận)
        // VNPay: chỉ sửa khi status = 1 (Đang xác nhận)
        $canEdit = (!$isVnpay && $order->status === 0) || ($isVnpay && $order->status === 1);
        if (!$canEdit) {
            throw new Exception('Đơn hàng không thể chỉnh sửa ở trạng thái hiện tại.');
        }

        // VNPay: tuyệt đối không cho phép thay đổi sản phẩm (BR-02)
        if ($isVnpay) {
            $hasItemChanges = !empty($data['deleted_items']) || !empty($data['items']) || !empty($data['new_items']);
            if ($hasItemChanges) {
                throw new Exception('Đơn hàng VNPay chỉ được phép cập nhật thông tin giao hàng, không thể thay đổi sản phẩm.');
            }
        }

        return DB::transaction(function () use ($order, $data, $userId) {
            $oldStatus = $order->status;
            $orderId = $order->id;

            // Load existing details for verification and mapping
            $existingDetails = $order->details()->get()->keyBy('id');

            // --- A. BƯỚC KIỂM TRA TỒN KHO & ĐIỀU KIỆN ---
            // Ta lưu lại các đối tượng cần update/khấu trừ để thực thi sau khi đã pass kiểm tra toàn bộ
            $deletions = [];
            $updates = [];
            $additions = [];

            // 1. Xử lý các sản phẩm bị xóa (không cần check tồn kho vì sẽ hoàn lại kho)
            $deletedDetailIds = $data['deleted_items'] ?? [];
            foreach ($deletedDetailIds as $detailId) {
                if (!$existingDetails->has($detailId)) {
                    throw new Exception("Sản phẩm cần xóa không tồn tại trong đơn hàng.");
                }
                $deletions[] = $existingDetails->get($detailId);
            }

            // 2. Xử lý cập nhật số lượng sản phẩm cũ
            $updatedItems = $data['items'] ?? [];
            foreach ($updatedItems as $item) {
                $detailId = $item['detail_id'];
                $newQty = (int)$item['qty'];

                if ($newQty < 1) {
                    throw new Exception("Số lượng sản phẩm phải lớn hơn 0.");
                }

                if (!$existingDetails->has($detailId)) {
                    throw new Exception("Sản phẩm cần cập nhật không tồn tại trong đơn hàng.");
                }

                /** @var Orderdetail $detail */
                $detail = $existingDetails->get($detailId);
                $oldQty = $detail->qty;

                // Nếu số lượng tăng lên, kiểm tra xem tồn kho có đáp ứng được phần chênh lệch không
                if ($newQty > $oldQty) {
                    $diff = $newQty - $oldQty;
                    $product = Product::find($detail->product_id);
                    if (!$product || $product->status !== 1) {
                        throw new Exception("Sản phẩm '{$product->name}' đã ngừng hoạt động hoặc bị xóa.");
                    }

                    // Tìm variant nếu có
                    $variantId = null;
                    if ($detail->meta) {
                        $variant = ProductVariant::where('product_id', $detail->product_id)
                            ->where('name', $detail->meta)
                            ->where('status', 1)
                            ->first();
                        if (!$variant) {
                            throw new Exception("Biến thể '{$detail->meta}' của sản phẩm '{$product->name}' không tồn tại hoặc đã ngừng hoạt động.");
                        }
                        if ($variant->qty < $diff) {
                            throw new Exception("Sản phẩm '{$product->name}' ({$detail->meta}) không đủ tồn kho (Cần thêm {$diff}, hiện còn {$variant->qty}).");
                        }
                        $variantId = $variant->id;
                    } else {
                        if ($product->qty < $diff) {
                            throw new Exception("Sản phẩm '{$product->name}' không đủ tồn kho (Cần thêm {$diff}, hiện còn {$product->qty}).");
                        }
                    }

                    $updates[] = [
                        'detail' => $detail,
                        'new_qty' => $newQty,
                        'diff' => $diff,
                        'type' => 'decrease_stock', // Khấu trừ thêm tồn kho
                        'variant_id' => $variantId,
                        'product' => $product
                    ];
                } 
                // Nếu số lượng giảm đi
                elseif ($newQty < $oldQty) {
                    $diff = $oldQty - $newQty;
                    $product = Product::find($detail->product_id);
                    $variantId = null;
                    if ($detail->meta) {
                        $variant = ProductVariant::where('product_id', $detail->product_id)
                            ->where('name', $detail->meta)
                            ->first();
                        if ($variant) {
                            $variantId = $variant->id;
                        }
                    }

                    $updates[] = [
                        'detail' => $detail,
                        'new_qty' => $newQty,
                        'diff' => $diff,
                        'type' => 'increase_stock', // Hoàn trả tồn kho
                        'variant_id' => $variantId,
                        'product' => $product
                    ];
                }
            }

            // 3. Xử lý thêm sản phẩm mới
            $newItems = $data['new_items'] ?? [];
            foreach ($newItems as $newItem) {
                $productId = (int)$newItem['product_id'];
                $qty = (int)$newItem['qty'];
                $variantName = isset($newItem['variant']) ? trim((string)$newItem['variant']) : '';

                if ($qty < 1) {
                    throw new Exception("Số lượng thêm mới phải lớn hơn 0.");
                }

                $product = Product::where('id', $productId)->where('status', 1)->first();
                if (!$product) {
                    throw new Exception("Sản phẩm mới cần thêm không tồn tại hoặc đã ngừng hoạt động.");
                }

                $variantId = null;
                $price = $product->price_sale > 0 ? $product->price_sale : $product->price_buy;

                if ($variantName !== '') {
                    $variant = ProductVariant::where('product_id', $productId)
                        ->where('name', $variantName)
                        ->where('status', 1)
                        ->first();
                    if (!$variant) {
                        throw new Exception("Dung tích '{$variantName}' không khả dụng cho sản phẩm '{$product->name}'.");
                    }
                    if ($variant->qty < $qty) {
                        throw new Exception("Sản phẩm '{$product->name}' ({$variantName}) không đủ tồn kho (Cần {$qty}, hiện còn {$variant->qty}).");
                    }
                    $variantId = $variant->id;
                    $price = $variant->price_sale > 0 ? $variant->price_sale : $variant->price_buy;
                } else {
                    if ($product->qty < $qty) {
                        throw new Exception("Sản phẩm '{$product->name}' không đủ tồn kho (Cần {$qty}, hiện còn {$product->qty}).");
                    }
                }

                $additions[] = [
                    'product_id' => $productId,
                    'qty' => $qty,
                    'variant' => $variantName !== '' ? $variantName : null,
                    'variant_id' => $variantId,
                    'price' => $price,
                    'product' => $product
                ];
            }

            // --- B. BƯỚC THỰC THI THAY ĐỔI CƠ SỞ DỮ LIỆU ---

            // 1. Thực thi Xóa
            foreach ($deletions as $detail) {
                $product = Product::find($detail->product_id);
                $variantId = null;
                if ($detail->meta) {
                    $variant = ProductVariant::where('product_id', $detail->product_id)
                        ->where('name', $detail->meta)
                        ->first();
                    if ($variant) {
                        $variantId = $variant->id;
                    }
                }

                if ($product) {
                    $product->incrementStock(
                        $detail->qty, 
                        $variantId, 
                        "Khách hàng xóa sản phẩm khỏi đơn hàng #{$orderId}", 
                        $orderId
                    );
                }

                $detail->delete();
            }

            // 2. Thực thi Cập nhật số lượng
            foreach ($updates as $up) {
                /** @var Orderdetail $detail */
                $detail = $up['detail'];
                $newQty = $up['new_qty'];
                $diff = $up['diff'];
                /** @var Product $product */
                $product = $up['product'];
                $variantId = $up['variant_id'];

                if ($up['type'] === 'decrease_stock') {
                    $product->decrementStock(
                        $diff, 
                        $variantId, 
                        "Khách hàng tăng số lượng sản phẩm trong đơn hàng #{$orderId}", 
                        $orderId
                    );
                } else {
                    $product->incrementStock(
                        $diff, 
                        $variantId, 
                        "Khách hàng giảm số lượng sản phẩm trong đơn hàng #{$orderId}", 
                        $orderId
                    );
                }

                $detail->qty = $newQty;
                $detail->amount = $newQty * $detail->price - $detail->discount;
                $detail->save();
            }

            // 3. Thực thi Thêm mới
            foreach ($additions as $add) {
                /** @var Product $product */
                $product = $add['product'];
                $variantId = $add['variant_id'];
                $qty = $add['qty'];

                $product->decrementStock(
                    $qty, 
                    $variantId, 
                    "Khách hàng thêm sản phẩm vào đơn hàng #{$orderId}", 
                    $orderId
                );

                $detail = new Orderdetail();
                $detail->order_id = $orderId;
                $detail->product_id = $add['product_id'];
                $detail->qty = $qty;
                $detail->price = $add['price'];
                $detail->discount = 0;
                $detail->amount = $qty * $add['price'];
                $detail->payment = $order->payment ?? 'cod';
                $detail->meta = $add['variant'];
                $detail->save();
            }

            // --- C. CẬP NHẬT THÔNG TIN GIAO HÀNG & TÀI CHÍNH ---

            // Cập nhật thông tin giao hàng
            $order->name = $data['name'];
            $order->email = $data['email'];
            $order->phone = $data['phone'];
            $order->address = $data['address'];
            $order->note = $data['note'] ?? null;
            $order->updated_by = $userId;
            $order->updated_at = now();

            // Tính toán lại tài chính của đơn hàng
            // Lưu ý: subtotal và total được tính tự động từ details, nhưng ta cần đảm bảo
            // các order details không bị trống.
            $activeDetailsCount = Orderdetail::where('order_id', $orderId)->count();
            if ($activeDetailsCount === 0) {
                throw new Exception("Đơn hàng phải chứa ít nhất một sản phẩm.");
            }

            $order->save();

            // Ghi log lịch sử thay đổi trạng thái/cập nhật đơn hàng
            OrderHistory::create([
                'order_id' => $orderId,
                'status' => $oldStatus, // Giữ tương thích ngược
                'old_status' => $oldStatus,
                'new_status' => $oldStatus, // Trạng thái không đổi (vẫn pending)
                'note' => 'Khách hàng chỉnh sửa thông tin giao hàng và sản phẩm',
                'created_by' => $userId,
                'actor' => 'customer'
            ]);

            return $order;
        });
    }
}
