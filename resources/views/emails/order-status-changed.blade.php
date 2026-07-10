<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cập Nhật Trạng Thái Đơn Hàng</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f8fafc; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f8fafc; padding: 30px 0;">
        <tr>
            <td align="center">
                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px; background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.05);">
                    
                    <!-- Header -->
                    <tr>
                        <td align="center" style="background: linear-gradient(135deg, #1e3a8a, #2563eb); padding: 40px 20px; color: #ffffff;">
                            <span style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; opacity: 0.85; display: block; margin-bottom: 8px;">Cập Nhật Thông Tin Đơn Hàng</span>
                            <h1 style="margin: 0; font-size: 24px; font-weight: 700; letter-spacing: -0.5px;">Đơn Hàng #{{ $order->id }}</h1>
                            <div style="margin-top: 15px; display: inline-block; background-color: rgba(255,255,255,0.2); padding: 8px 18px; border-radius: 20px; font-size: 14px; font-weight: 700; text-transform: uppercase;">
                                {{ $statusLabel }}
                            </div>
                        </td>
                    </tr>
                    
                    <!-- Content -->
                    <tr>
                        <td style="padding: 30px 25px; color: #334155;">
                            <p style="margin: 0 0 15px 0; font-size: 15px; line-height: 1.6;">Chào <strong>{{ $order->name }}</strong>,</p>
                            <p style="margin: 0 0 25px 0; font-size: 14px; line-height: 1.6; color: #475569;">
                                Chúng tôi xin thông báo đơn hàng **#{{ $order->id }}** của bạn đã được cập nhật trạng thái mới: **{{ $statusLabel }}**.
                                @if($statusNote)
                                <br><span style="font-style: italic; color: #64748b; font-size: 13px;">Ghi chú từ cửa hàng: "{{ $statusNote }}"</span>
                                @endif
                            </p>

                            <!-- Status timeline indicator (Visual) -->
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin-bottom: 30px; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0; padding: 15px 0;">
                                <tr>
                                    <td style="font-size: 13px; color: #64748b; width: 35%;">Trạng thái mới:</td>
                                    <td align="right" style="font-size: 14px; color: #2563eb; font-weight: 700;">{{ $statusLabel }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 13px; color: #64748b; padding-top: 5px;">Thời gian cập nhật:</td>
                                    <td align="right" style="font-size: 13px; color: #334155; font-weight: 600; padding-top: 5px;">{{ now()->format('d/m/Y H:i:s') }}</td>
                                </tr>
                            </table>

                            <h3 style="margin: 0 0 12px 0; font-size: 14px; font-weight: 700; color: #0f172a; text-transform: uppercase;">Thông tin chi tiết đơn hàng:</h3>
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="border-collapse: collapse; margin-bottom: 25px;">
                                <thead>
                                    <tr style="border-bottom: 1px solid #e2e8f0;">
                                        <th align="left" style="padding: 8px 0; font-size: 12px; color: #64748b; font-weight: 600;">Sản phẩm</th>
                                        <th align="center" style="padding: 8px 0; font-size: 12px; color: #64748b; font-weight: 600; width: 10%;">SL</th>
                                        <th align="right" style="padding: 8px 0; font-size: 12px; color: #64748b; font-weight: 600; width: 25%;">Thành tiền</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $subtotal = 0; @endphp
                                    @foreach($details as $detail)
                                        @php $subtotal += $detail->amount; @endphp
                                        <tr style="border-bottom: 1px solid #f1f5f9;">
                                            <td style="padding: 10px 0; font-size: 13px; color: #334155; font-weight: 500;">
                                                {{ $detail->product->name ?? 'Sản phẩm không tồn tại' }}
                                                @if($detail->meta)
                                                    <div style="font-size: 11px; color: #64748b;">Mẫu: {{ $detail->meta }}</div>
                                                @endif
                                            </td>
                                            <td align="center" style="padding: 10px 0; font-size: 13px; color: #475569;">{{ $detail->qty }}</td>
                                            <td align="right" style="padding: 10px 0; font-size: 13px; color: #1e293b; font-weight: 600;">{{ number_format($detail->amount, 0, ',', '.') }}₫</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            <!-- Payment Breakdown -->
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f8fafc; border-radius: 8px; padding: 12px 15px; margin-bottom: 25px; font-size: 13px;">
                                <tr>
                                    <td style="color: #64748b; padding-bottom: 6px;">Tạm tính:</td>
                                    <td align="right" style="color: #334155; font-weight: 600; padding-bottom: 6px;">{{ number_format($subtotal, 0, ',', '.') }}₫</td>
                                </tr>
                                @if($order->discount_total > 0)
                                <tr>
                                    <td style="color: #64748b; padding-bottom: 6px;">Khuyến mãi Voucher:</td>
                                    <td align="right" style="color: #ef4444; font-weight: 600; padding-bottom: 6px;">-{{ number_format($order->discount_total, 0, ',', '.') }}₫</td>
                                </tr>
                                @endif
                                <tr>
                                    <td style="color: #64748b; padding-bottom: 6px;">Phí vận chuyển:</td>
                                    <td align="right" style="color: #334155; font-weight: 600; padding-bottom: 6px;">{{ number_format($order->shipping_fee ?? 0, 0, ',', '.') }}₫</td>
                                </tr>
                                <tr style="border-top: 1px solid #e2e8f0;">
                                    <td style="font-size: 14px; color: #0f172a; font-weight: 700; padding-top: 8px;">Tổng thanh toán:</td>
                                    <td align="right" style="font-size: 15px; color: #2563eb; font-weight: 700; padding-top: 8px;">
                                        @php
                                            $total = $subtotal - ($order->discount_total ?? 0) + ($order->shipping_fee ?? 0);
                                            $total = max(0, $total);
                                        @endphp
                                        {{ number_format($total, 0, ',', '.') }}₫
                                    </td>
                                </tr>
                            </table>

                            <!-- Shipping info -->
                            <div style="background-color: #f1f5f9; border-radius: 8px; padding: 15px; font-size: 13px; color: #475569;">
                                <strong style="color: #0f172a; display: block; margin-bottom: 5px;">Địa chỉ giao hàng:</strong>
                                {{ $order->name }} <br>
                                SĐT: {{ $order->phone }} <br>
                                Địa chỉ: {{ $order->address }}
                            </div>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f8fafc; padding: 25px; border-top: 1px solid #e2e8f0; text-align: center; color: #64748b; font-size: 12px;">
                            <p style="margin: 0 0 5px 0; font-weight: 700; color: #475569;">Hệ thống phân phối đồ uống LanShop</p>
                            <p style="margin: 0;">Mọi thắc mắc vui lòng liên hệ hotline 0909 999 999 để được hỗ trợ nhanh nhất.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
