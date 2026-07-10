<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xác Nhận Đơn Hàng</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f6f9; font-family: 'Segoe UI', Helvetica, Arial, sans-serif;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f4f6f9; padding: 20px 0;">
        <tr>
            <td align="center">
                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px; background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
                    <!-- Header -->
                    <tr>
                        <td align="center" style="background: linear-gradient(135deg, #1e3a8a, #3b82f6); padding: 40px 20px; color: #ffffff;">
                            <h1 style="margin: 0; font-size: 28px; font-weight: 700; letter-spacing: -0.5px;">Cảm Ơn Đã Đặt Hàng!</h1>
                            <p style="margin: 10px 0 0 0; font-size: 16px; opacity: 0.9;">Đơn hàng của bạn đang được xử lý.</p>
                        </td>
                    </tr>
                    
                    <!-- Content -->
                    <tr>
                        <td style="padding: 30px 20px;">
                            <h2 style="margin: 0 0 15px 0; font-size: 18px; color: #1e293b; border-bottom: 2px solid #f1f5f9; padding-bottom: 10px;">
                                Chi Tiết Đơn Hàng #<?php echo e($order->id); ?>

                            </h2>
                            
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin-bottom: 25px;">
                                <tr>
                                    <td style="padding: 5px 0; font-size: 14px; color: #64748b;">Thời gian đặt hàng:</td>
                                    <td align="right" style="padding: 5px 0; font-size: 14px; color: #1e293b; font-weight: 600;"><?php echo e($order->created_at->format('d/m/Y H:i:s')); ?></td>
                                </tr>
                                <tr>
                                    <td style="padding: 5px 0; font-size: 14px; color: #64748b;">Phương thức thanh toán:</td>
                                    <td align="right" style="padding: 5px 0; font-size: 14px; color: #1e293b; font-weight: 600; text-transform: uppercase;"><?php echo e($order->payment); ?></td>
                                </tr>
                                <tr>
                                    <td style="padding: 5px 0; font-size: 14px; color: #64748b;">Trạng thái:</td>
                                    <td align="right" style="padding: 5px 0; font-size: 14px; color: #10b981; font-weight: 600;">
                                        <?php echo e(App\Models\Order::statusMap()[$order->status] ?? 'Chờ xác nhận'); ?>

                                    </td>
                                </tr>
                            </table>

                            <h3 style="margin: 0 0 10px 0; font-size: 15px; color: #1e293b;">Sản phẩm đã mua</h3>
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="border-collapse: collapse; margin-bottom: 25px;">
                                <thead>
                                    <tr style="border-bottom: 1px solid #e2e8f0;">
                                        <th align="left" style="padding: 10px 0; font-size: 13px; color: #64748b; font-weight: 600;">Sản phẩm</th>
                                        <th align="center" style="padding: 10px 0; font-size: 13px; color: #64748b; font-weight: 600;">SL</th>
                                        <th align="right" style="padding: 10px 0; font-size: 13px; color: #64748b; font-weight: 600;">Giá</th>
                                        <th align="right" style="padding: 10px 0; font-size: 13px; color: #64748b; font-weight: 600;">Thành tiền</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $subtotal = 0; ?>
                                    <?php $__currentLoopData = $details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php $subtotal += $detail->amount; ?>
                                        <tr style="border-bottom: 1px solid #f1f5f9;">
                                            <td style="padding: 12px 0; font-size: 14px; color: #334155; font-weight: 500;">
                                                <?php echo e($detail->product->name ?? 'Sản phẩm không tồn tại'); ?>

                                            </td>
                                            <td align="center" style="padding: 12px 0; font-size: 14px; color: #475569;"><?php echo e($detail->qty); ?></td>
                                            <td align="right" style="padding: 12px 0; font-size: 14px; color: #475569;"><?php echo e(number_format($detail->price)); ?>đ</td>
                                            <td align="right" style="padding: 12px 0; font-size: 14px; color: #1e293b; font-weight: 600;"><?php echo e(number_format($detail->amount)); ?>đ</td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>

                            <!-- Summary -->
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f8fafc; border-radius: 8px; padding: 15px; margin-bottom: 25px;">
                                <tr>
                                    <td style="font-size: 14px; color: #64748b; padding-bottom: 8px;">Tạm tính:</td>
                                    <td align="right" style="font-size: 14px; color: #1e293b; font-weight: 600; padding-bottom: 8px;"><?php echo e(number_format($subtotal)); ?>đ</td>
                                </tr>
                                <?php if($order->discount_total > 0): ?>
                                <tr>
                                    <td style="font-size: 14px; color: #64748b; padding-bottom: 8px;">Giảm giá Voucher (Mã: <?php echo e($order->voucher_code); ?>):</td>
                                    <td align="right" style="font-size: 14px; color: #ef4444; font-weight: 600; padding-bottom: 8px;">-<?php echo e(number_format($order->discount_total)); ?>đ</td>
                                </tr>
                                <?php endif; ?>
                                <tr>
                                    <td style="font-size: 14px; color: #64748b; padding-bottom: 8px;">Phí vận chuyển:</td>
                                    <td align="right" style="font-size: 14px; color: #1e293b; font-weight: 600; padding-bottom: 8px;"><?php echo e(number_format($order->shipping_fee ?? 0)); ?>đ</td>
                                </tr>
                                <tr style="border-top: 1px solid #e2e8f0;">
                                    <td style="font-size: 16px; color: #1e293b; font-weight: 700; padding-top: 8px;">Tổng thanh toán:</td>
                                    <td align="right" style="font-size: 18px; color: #2563eb; font-weight: 700; padding-top: 8px;">
                                        <?php
                                            $total = $subtotal - ($order->discount_total ?? 0) + ($order->shipping_fee ?? 0);
                                            $total = max(0, $total);
                                        ?>
                                        <?php echo e(number_format($total)); ?>đ
                                    </td>
                                </tr>
                            </table>

                            <!-- Delivery Address -->
                            <h3 style="margin: 0 0 10px 0; font-size: 15px; color: #1e293b;">Thông tin giao hàng</h3>
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f1f5f9; border-radius: 8px; padding: 15px; font-size: 14px; color: #334155; line-height: 1.6;">
                                <tr>
                                    <td style="font-weight: 600; width: 100px;">Người nhận:</td>
                                    <td><?php echo e($order->name); ?></td>
                                </tr>
                                <tr>
                                    <td style="font-weight: 600;">Số điện thoại:</td>
                                    <td><?php echo e($order->phone); ?></td>
                                </tr>
                                <tr>
                                    <td style="font-weight: 600;">Địa chỉ:</td>
                                    <td><?php echo e($order->address); ?></td>
                                </tr>
                                <?php if($order->note): ?>
                                <tr>
                                    <td style="font-weight: 600;">Ghi chú:</td>
                                    <td><?php echo e($order->note); ?></td>
                                </tr>
                                <?php endif; ?>
                            </table>
                        </td>
                    </tr>
                    
                    <!-- Footer -->
                    <tr>
                        <td align="center" style="background-color: #f8fafc; padding: 25px 20px; border-top: 1px solid #e2e8f0; font-size: 12px; color: #94a3b8;">
                            <p style="margin: 0 0 5px 0;">Cửa hàng Beverage E-commerce</p>
                            <p style="margin: 0;">Nếu bạn có bất kỳ thắc mắc nào, vui lòng liên hệ bộ phận hỗ trợ khách hàng của chúng tôi.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
<?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/emails/order-confirmation.blade.php ENDPATH**/ ?>