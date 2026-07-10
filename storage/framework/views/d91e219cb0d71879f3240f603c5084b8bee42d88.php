<div class="bg-[#f5f5f5] py-6">
    <div class="container mx-auto max-w-7xl px-4">

        <!-- HEADER -->
        <div class="flex items-center justify-between mb-4">

            <div class="flex items-center gap-3">
                <h2 class="text-2xl font-black text-orange-500 tracking-wide flex items-center gap-2">
                    ⚡ FLASH SALE
                </h2>

                <!-- COUNTDOWN -->
                <div id="countdown" class="flex gap-1">
                    <span class="bg-black text-white px-2 py-1 text-sm font-bold rounded">00</span>
                    <span class="bg-black text-white px-2 py-1 text-sm font-bold rounded">00</span>
                    <span class="bg-black text-white px-2 py-1 text-sm font-bold rounded">00</span>
                </div>
            </div>

            <a href="<?php echo e(route('site.product.sale')); ?>"
                class="text-red-500 text-sm flex items-center gap-1 z-30 relative">
                Xem tất cả <span class="text-lg">›</span>
            </a>
        </div>

        <!-- SLIDER -->
        <div class="relative">

            <div id="flashList" class="flex gap-4 overflow-x-auto scroll-smooth pb-2 scrollbar-hide">

                
                <?php if(isset($products) && count($products) > 0): ?>

                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $discountPercent = ($product->price_buy > 0 && $product->price_sale > 0)
                                ? max(0, min(100, round(100 - ($product->price_sale / $product->price_buy) * 100)))
                                : 0;
                        ?>

                        <div class="w-[200px] flex-shrink-0">

                            <div class="relative bg-white">

                                <a href="<?php echo e(route('site.product.detail', $product->slug)); ?>">
                                    <img src="<?php echo e(asset('images/product/' . $product->thumbnail)); ?>"
                                        class="w-full h-[180px] object-cover">
                                </a>

                                <span class="absolute top-2 left-0 bg-red-600 text-white text-[11px] px-2 py-[2px]">
                                    Yêu thích
                                </span>

                                <?php if($discountPercent > 0): ?>
                                    <span class="absolute top-2 right-0 bg-yellow-300 text-red-600 text-xs font-bold px-2 py-[2px]">
                                        -<?php echo e($discountPercent); ?>%
                                    </span>
                                <?php endif; ?>
                            </div>

                            <div class="mt-2">
                                <h3 class="text-sm line-clamp-2 h-[38px]">
                                    <?php echo e($product->name); ?>

                                </h3>

                                <div class="text-red-500 font-semibold text-lg mt-1">
                                    <?php echo e(number_format($product->price_sale)); ?> đ
                                </div>

                                <div class="mt-2">
                                    <div
                                        class="bg-gradient-to-r from-orange-500 to-orange-300 text-white text-xs text-center py-1 rounded-full">
                                        ĐANG BÁN CHẠY
                                    </div>
                                </div>
                            </div>

                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <?php else: ?>
                    
                    <div class="text-center w-full text-gray-500 py-10">
                        Không có sản phẩm Flash Sale
                    </div>
                <?php endif; ?>

            </div>

            <!-- BUTTON RIGHT -->
            <button onclick="scrollFlash(1)"
                class="absolute right-0 top-1/2 -translate-y-1/2 bg-white shadow w-9 h-9 rounded-full flex items-center justify-center">
                ›
            </button>

        </div>

    </div>
</div>

<style>
    .scrollbar-hide::-webkit-scrollbar {
        display: none;
    }

    .scrollbar-hide {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
</style>

<script>
    function scrollFlash(direction) {
        const container = document.getElementById('flashList');
        if (!container) return;

        container.scrollBy({
            left: direction * 300,
            behavior: 'smooth'
        });
    }

    // COUNTDOWN
    let time = 1175;
    setInterval(() => {
        if (time <= 0) return;

        time--;

        let h = String(Math.floor(time / 3600)).padStart(2, '0');
        let m = String(Math.floor((time % 3600) / 60)).padStart(2, '0');
        let s = String(time % 60).padStart(2, '0');

        document.getElementById('countdown').innerHTML = `
        <span class="bg-black text-white px-2 py-1 text-sm font-bold rounded">${h}</span>
        <span class="bg-black text-white px-2 py-1 text-sm font-bold rounded">${m}</span>
        <span class="bg-black text-white px-2 py-1 text-sm font-bold rounded">${s}</span>
    `;
    }, 1000);
</script><?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/components/product-sale.blade.php ENDPATH**/ ?>