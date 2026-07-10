<?php

namespace App\Services\Chatbot;

use App\Models\Order;

class OrderTrackingService
{
    public function track(string $message, ?int $userId): array
    {
        $orderId = $this->extractOrderId($message);

        if (!$orderId) {
            return [
                'context' => "=== TRA CỨU ĐƠN HÀNG ===\nKhách hỏi về đơn hàng nhưng chưa cung cấp mã đơn rõ ràng. Hãy hướng dẫn khách cung cấp mã đơn (ví dụ: #123 hoặc #HD123).",
                'found' => false,
            ];
        }

        if (!$userId) {
            return [
                'context' => "=== TRA CỨU ĐƠN HÀNG ===\nMã đơn được nhắc: #{$orderId}. Khách CHƯA đăng nhập. Yêu cầu khách đăng nhập tài khoản để tra cứu đơn hàng cá nhân.",
                'found' => false,
                'requires_login' => true,
                'order_id' => $orderId,
            ];
        }

        $order = Order::where('id', $orderId)
            ->where('user_id', $userId)
            ->with(['details.product'])
            ->first();

        if (!$order) {
            return [
                'context' => "=== TRA CỨU ĐƠN HÀNG ===\nKhông tìm thấy đơn #{$orderId} thuộc tài khoản khách hiện tại. Có thể mã đơn sai hoặc đơn thuộc tài khoản khác.",
                'found' => false,
                'order_id' => $orderId,
            ];
        }

        $statusLabel = Order::statusMap()[$order->status] ?? 'Không xác định';
        $items = $order->details->map(function ($d) {
            $name = $d->product->name ?? ('SP#' . $d->product_id);
            $variant = $d->meta ? " ({$d->meta})" : '';
            return "- {$name}{$variant} x{$d->qty}";
        })->implode("\n");

        $payment = $order->payment === 'vnpay' ? 'VNPay (đã thanh toán online)' : 'COD (thu khi giao)';
        $shippingFee = number_format((float) ($order->shipping_fee ?? 0), 0, ',', '.');

        $context = implode("\n", [
            '=== TRA CỨU ĐƠN HÀNG (SQL REALTIME) ===',
            "Mã đơn: #{$order->id}",
            "Trạng thái: {$statusLabel}",
            "Người nhận: {$order->name}",
            "SĐT: {$order->phone}",
            "Địa chỉ giao: {$order->address}",
            "Thanh toán: {$payment}",
            "Phí ship: ₫{$shippingFee}",
            "Ngày đặt: {$order->created_at}",
            'Sản phẩm:',
            $items ?: '- (Không có chi tiết)',
        ]);

        return [
            'context' => $context,
            'found' => true,
            'order_id' => $order->id,
            'status' => $statusLabel,
        ];
    }

    private function extractOrderId(string $message): ?int
    {
        if (preg_match('/#?\s*hd\s*(\d+)/iu', $message, $m)) {
            return (int) $m[1];
        }

        if (preg_match('/(?:đơn|don|mã|ma)\s*(?:hàng|hang)?\s*#?\s*(\d+)/iu', $message, $m)) {
            return (int) $m[1];
        }

        if (preg_match('/#\s*(\d{2,})/u', $message, $m)) {
            return (int) $m[1];
        }

        return null;
    }
}
