<div class="container mx-auto max-w-7xl px-4 py-10">
    <div class="flex items-center justify-between mb-10">
        <div class="flex flex-col">
            <h2 class="text-3xl font-extrabold tracking-tight text-slate-900">
                Sản phẩm Mới
            </h2>
            <div class="h-1 w-20 bg-gradient-to-r from-blue-600 to-blue-400 mt-2 rounded-full"></div>
        </div>

        <a href="<?php echo e(route('site.product.index', ['sort' => 'newest'])); ?>" 
           class="group flex items-center gap-2 px-6 py-3 bg-white border border-slate-200 rounded-2xl shadow-sm hover:shadow-md hover:border-blue-500 transition-all duration-300 transform hover:-translate-y-0.5">
            <span class="text-sm font-bold text-slate-700 group-hover:text-blue-600">Khám phá tất cả</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-slate-400 group-hover:text-blue-600 group-hover:translate-x-1 transition-all" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
            </svg>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php 
                // Logic tính giá tương tự trang All Product để đồng bộ
                $displaySale = $product->price_sale ?? 0;
                $displayBuy = $product->price_buy ?? 0;
                $currentPrice = $displaySale > 0 ? $displaySale : $displayBuy;
                $discountPercent = $displaySale > 0 && $displayBuy > 0 ? round((($displayBuy - $displaySale) / $displayBuy) * 100) : 0;
            ?>

            <div class="group relative bg-white rounded-3xl shadow-lg border border-slate-100 overflow-hidden hover:shadow-2xl hover:-translate-y-3 transition-all duration-500 transform">
                
                <?php if($discountPercent > 0): ?>
                    <div class="absolute top-4 left-4 z-10">
                        <div class="bg-gradient-to-r from-red-500 to-pink-600 text-white px-3 py-1 rounded-full text-sm font-bold shadow-lg">
                            -<?php echo e($discountPercent); ?>%
                        </div>
                    </div>
                <?php endif; ?>

                <div class="absolute top-4 right-4 z-10">
                    <span class="bg-gradient-to-r from-emerald-500 to-teal-600 text-white px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest shadow-md">
                        Mới
                    </span>
                </div>

                <a href="<?php echo e(route('site.product.detail', ['slug' => $product->slug])); ?>" class="block">
                    <div class="aspect-[4/3] bg-gradient-to-br from-slate-50 to-slate-100 relative overflow-hidden flex items-center justify-center">
                        <img class="w-full h-full object-contain p-6 group-hover:scale-110 transition-transform duration-500" 
                             src="<?php echo e(asset('images/product/' . $product->thumbnail)); ?>" 
                             alt="<?php echo e($product->name); ?>" loading="lazy">
                        
                        <div class="absolute inset-0 bg-gradient-to-t from-black/10 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        
                        <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <div class="bg-white/90 backdrop-blur-sm text-slate-800 px-4 py-2 rounded-full font-semibold shadow-lg transform scale-90 group-hover:scale-100 transition-transform duration-300">
                                <i class="fa-regular fa-eye mr-2"></i> Xem chi tiết
                            </div>
                        </div>
                    </div>
                </a>

                <div class="p-6">
                    <h3 class="text-slate-900 text-lg font-bold mb-3 text-center line-clamp-2 min-h-[56px] group-hover:text-blue-600 transition-colors duration-300">
                        <?php echo e($product->name); ?>

                    </h3>

                    <div class="text-center mb-5">
                        <div class="text-2xl font-bold text-slate-900 mb-1">
                            <?php echo e(number_format($currentPrice)); ?> <span class="text-sm font-normal">đ</span>
                        </div>
                        <?php if($displaySale > 0): ?>
                            <div class="text-slate-500 line-through text-sm"><?php echo e(number_format($displayBuy)); ?> đ</div>
                        <?php endif; ?>
                    </div>

                    <div class="mt-4 flex flex-col gap-3">
    <form method="POST" action="<?php echo e(route('site.addcart', ['id' => $product->id])); ?>" class="w-full add-to-cart-form">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="qty" value="1">
        <button type="submit" class="w-full inline-flex items-center justify-center gap-3 rounded-2xl bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-6 py-3.5 font-bold shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 active:scale-95">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13h10M9 21a1 1 0 100-2 1 1 0 000 2zM20 21a1 1 0 100-2 1 1 0 000 2z"></path>
            </svg>
            Thêm vào giỏ hàng
        </button>
    </form>

    <div class="flex gap-2">
        <a href="<?php echo e(route('site.product.detail', ['slug' => $product->slug])); ?>"
           class="flex-[3] inline-flex items-center justify-center gap-2 rounded-xl bg-slate-50 text-slate-700 px-4 py-3 text-sm font-bold border border-slate-200 hover:bg-white hover:text-blue-600 hover:border-blue-500 transition-all duration-300 shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
            </svg>
            Xem chi tiết
        </a>

        <button type="button" 
                class="flex-1 inline-flex items-center justify-center rounded-xl bg-slate-50 text-slate-400 border border-slate-200 hover:bg-red-50 hover:text-red-500 hover:border-red-200 transition-all duration-300 shadow-sm group/heart"
                title="Thêm vào yêu thích">
            <svg class="w-5 h-5 group-hover/heart:fill-red-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
            </svg>
        </button>
    </div>
</div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div><?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/components/product-new.blade.php ENDPATH**/ ?>