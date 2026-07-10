<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php
        $titles = [
            'site.home' => 'Trang chủ',
            'site.product' => 'Sản phẩm',
            'site.cart' => 'Giỏ hàng',
            'site.checkout' => 'Thanh toán',
            'site.contact' => 'Liên hệ',
        ];

        $pageTitle = $titles[Route::currentRouteName()]
                        ?? 'Website nước giải khát';
    ?>

    <title><?php echo e($pageTitle); ?></title>

    <link rel="icon" type="image/png"
          href="<?php echo e(asset('images/logo.png')); ?>">

    <?php echo e($header ?? ''); ?>

</head>

<body>
    <header>
        <?php echo $__env->make('frontend.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </header>

    <main>
        <?php echo e($slot); ?>

    </main>

    <footer>
        <?php echo $__env->make('frontend.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </footer>

    <?php echo e($footer ?? ''); ?>

</body>
</html><?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/components/layout-site.blade.php ENDPATH**/ ?>