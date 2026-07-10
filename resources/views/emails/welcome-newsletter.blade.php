<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chào Mừng Bạn Đến Với LanShop</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f8fafc; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; -webkit-font-smoothing: antialiased;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f8fafc; padding: 40px 0;">
        <tr>
            <td align="center">
                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px; background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.04);">
                    
                    <!-- Header Banner -->
                    <tr>
                        <td align="center" style="background: linear-gradient(135deg, #0f172a, #1e293b); padding: 50px 30px; color: #ffffff;">
                            <span style="font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; color: #38bdf8; display: block; margin-bottom: 10px;">Chào Mừng Thành Viên Mới</span>
                            <h1 style="margin: 0; font-size: 28px; font-weight: 800; line-height: 1.2; letter-spacing: -0.5px;">Cảm Ơn Bạn Đã Đăng Ký Nhận Tin!</h1>
                            <p style="margin: 12px 0 0 0; font-size: 15px; color: #94a3b8; line-height: 1.5;">Bạn sẽ luôn là người đầu tiên nhận được thông tin khuyến mãi và mã giảm giá độc quyền từ LanShop.</p>
                        </td>
                    </tr>
                    
                    <!-- Main Content -->
                    <tr>
                        <td style="padding: 40px 35px; color: #334155;">
                            <p style="margin: 0 0 20px 0; font-size: 16px; line-height: 1.6;">Chào bạn,</p>
                            <p style="margin: 0 0 25px 0; font-size: 15px; line-height: 1.6; color: #475569;">Để chào mừng bạn tham gia cùng cộng đồng mua sắm thông minh của LanShop, chúng tôi xin gửi tặng bạn một món quà nhỏ: **Mã giảm giá trị giá {{ number_format($voucher->value, 0, ',', '.') }}₫** cho đơn hàng đầu tiên của bạn!</p>
                            
                            <!-- Voucher Box -->
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background: linear-gradient(135deg, #f0fdf4, #dcfce7); border: 2px dashed #4ade80; border-radius: 12px; margin-bottom: 30px;">
                                <tr>
                                    <td align="center" style="padding: 25px 20px;">
                                        <span style="font-size: 12px; font-weight: 700; text-transform: uppercase; color: #166534; display: block; margin-bottom: 5px; letter-spacing: 1px;">MÃ GIẢM GIÁ CỦA BẠN</span>
                                        <div style="font-size: 32px; font-weight: 800; color: #15803d; letter-spacing: 2px; margin: 10px 0;">{{ $voucher->code }}</div>
                                        <span style="font-size: 14px; font-weight: 600; color: #166534; display: block; margin-bottom: 12px;">Giảm {{ number_format($voucher->value, 0, ',', '.') }}₫ (Đơn tối thiểu {{ number_format($voucher->minimum_order_amount, 0, ',', '.') }}₫)</span>
                                        <p style="margin: 0; font-size: 12px; color: #166534; opacity: 0.85;">Hạn sử dụng: Đến hết ngày {{ \Carbon\Carbon::parse($voucher->expires_at)->format('d/m/Y') }}</p>
                                    </td>
                                </tr>
                            </table>
                            
                            <!-- Steps to Use -->
                            <h3 style="margin: 0 0 15px 0; font-size: 15px; font-weight: 700; color: #0f172a; text-transform: uppercase; letter-spacing: 0.5px;">Cách sử dụng mã giảm giá:</h3>
                            <ol style="margin: 0 0 35px 0; padding-left: 20px; font-size: 14px; line-height: 1.7; color: #475569;">
                                <li style="margin-bottom: 8px;">Truy cập website mua sắm của LanShop và chọn những sản phẩm đồ uống yêu thích.</li>
                                <li style="margin-bottom: 8px;">Vào phần Giỏ hàng hoặc trang Thanh toán.</li>
                                <li style="margin-bottom: 8px;">Nhập mã <strong style="color: #15803d; font-family: monospace; font-size: 15px;">{{ $voucher->code }}</strong> vào ô "Mã giảm giá" và nhấn áp dụng.</li>
                                <li>Hoàn tất đơn hàng và thưởng thức sản phẩm!</li>
                            </ol>
                            
                            <!-- Call to Action Button -->
                            <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td align="center">
                                        <a href="{{ url('/') }}" target="_blank" style="background-color: #0f172a; color: #ffffff; font-size: 15px; font-weight: 700; text-decoration: none; padding: 14px 35px; border-radius: 8px; display: inline-block; box-shadow: 0 4px 12px rgba(15,23,42,0.15); transition: background 0.2s;">Mua Sắm Ngay</a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    
                    <!-- Footer Info -->
                    <tr>
                        <td style="background-color: #f1f5f9; padding: 30px; border-top: 1px solid #e2e8f0; text-align: center; color: #64748b; font-size: 12px; line-height: 1.6;">
                            <p style="margin: 0 0 8px 0; font-weight: 700; color: #475569; font-size: 13px;">Hệ thống phân phối nước uống LanShop</p>
                            <p style="margin: 0 0 15px 0;">Địa chỉ: TP. Hồ Chí Minh | Điện thoại: 0909 999 999</p>
                            <p style="margin: 0; font-size: 11px; opacity: 0.7;">Đây là email tự động từ hệ thống. Vui lòng không trả lời email này.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
