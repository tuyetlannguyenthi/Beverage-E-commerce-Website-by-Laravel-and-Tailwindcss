<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @php
        $titles = [
            'site.home' => 'Trang chủ',
            'site.product' => 'Sản phẩm',
            'site.cart' => 'Giỏ hàng',
            'site.checkout' => 'Thanh toán',
            'site.contact' => 'Liên hệ',
        ];

        $pageTitle = $titles[Route::currentRouteName()]
                        ?? 'Website nước giải khát';
    @endphp

    <title>{{ $pageTitle }}</title>

    <link rel="icon" type="image/png"
          href="{{ asset('images/logo.png') }}">

    {{ $header ?? '' }}
</head>

<body>
    <header>
        @include('frontend.header')
    </header>

    <main>
        {{ $slot }}
    </main>

    <footer>
        @include('frontend.footer')
    </footer>

    {{ $footer ?? '' }}
</body>
</html>