<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subject ?? 'Khuyến mãi đặc biệt' }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            background-color: #f4f4f4;
            padding: 20px;
        }
        .container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #007bff;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #007bff;
        }
        .voucher-code {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 8px;
            margin: 20px 0;
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 2px;
        }
        .voucher-details {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .voucher-details h3 {
            color: #007bff;
            margin-top: 0;
        }
        .highlight {
            background-color: #fff3cd;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #ffc107;
            margin: 15px 0;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
            color: #6c757d;
            font-size: 14px;
        }
        .btn {
            display: inline-block;
            background-color: #007bff;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 5px;
            margin: 10px 0;
            font-weight: bold;
        }
        .btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">{{ config('app.name', 'Cửa hàng của chúng tôi') }}</div>
            <h1>🎉 Khuyến mãi đặc biệt dành cho bạn!</h1>
        </div>

        <p>Xin chào <strong>{{ $user->name }}</strong>,</p>

        <div style="white-space: pre-line;">{{ $customMessage }}</div>

        <div class="voucher-code">
            {{ $voucher->code }}
        </div>

        <div class="voucher-details">
            <h3>Chi tiết Voucher</h3>
            <p><strong>Tên voucher:</strong> {{ $voucher->name }}</p>

            @if($voucher->description)
            <p><strong>Mô tả:</strong> {{ $voucher->description }}</p>
            @endif

            <p><strong>Loại giảm giá:</strong>
                @switch($voucher->type)
                    @case('fixed')
                        Giảm {{ number_format($voucher->value) }}đ
                        @break
                    @case('percent')
                        Giảm {{ $voucher->value }}%
                        @break
                    @case('free_shipping')
                        Miễn phí vận chuyển
                        @break
                    @case('gift')
                        Quà tặng sản phẩm
                        @break
                @endswitch
            </p>

            @if($voucher->min_order_amount)
            <p><strong>Đơn hàng tối thiểu:</strong> {{ number_format($voucher->min_order_amount) }}đ</p>
            @endif

            @if($voucher->expires_at)
            <p><strong>Hết hạn:</strong> {{ \Carbon\Carbon::parse($voucher->expires_at)->format('d/m/Y H:i') }}</p>
            @endif

            @if($voucher->remaining_quantity)
            <p><strong>Số lượng còn lại:</strong> {{ $voucher->remaining_quantity }}</p>
            @endif
        </div>

        <div class="highlight">
            <strong>📋 Hướng dẫn sử dụng:</strong><br>
            1. Truy cập website của chúng tôi<br>
            2. Thêm sản phẩm vào giỏ hàng<br>
            3. Nhập mã voucher tại bước thanh toán<br>
            4. Áp dụng và hoàn tất đơn hàng
        </div>

        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ url('/') }}" class="btn">Mua sắm ngay</a>
        </div>

        <div class="footer">
            <p>Cảm ơn bạn đã tin tưởng và sử dụng dịch vụ của chúng tôi!</p>
            <p>Nếu bạn có bất kỳ câu hỏi nào, vui lòng liên hệ với chúng tôi.</p>
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. Tất cả quyền được bảo lưu.</p>
        </div>
    </div>
</body>
</html>