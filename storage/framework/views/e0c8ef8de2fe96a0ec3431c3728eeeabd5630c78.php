<div class="py-24 bg-white">
    <div class="container mx-auto px-4">
        <div class="ice-glass rounded-[2.5rem] p-10 md:p-14 shadow-soft relative overflow-hidden">
            <!-- Accent line -->
            <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-sky-400 via-cyan-400 to-blue-400">
            </div>

            <!-- Header -->
            <div class="flex items-center justify-between mb-8 flex-wrap gap-4">
                <div>
                    <span class="text-xs uppercase tracking-widest text-sky-500 font-bold">Gợi Ý Cho Bạn</span>
                    <h2 class="text-2xl md:text-3xl font-extrabold text-slate-800 mt-1 uppercase">Gợi Ý Hôm Nay</h2>
                </div>
                <a href="<?php echo e(route('site.product.index')); ?>"
                    class="group flex items-center gap-1.5 text-xs font-bold text-sky-600 hover:text-sky-700 transition-colors uppercase tracking-widest">
                    Xem tất cả
                    <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>

            <?php
                $suggestions = \App\Models\Product::where('status', 1)
                    ->orderByRaw('CASE WHEN price_sale > 0 THEN 0 ELSE 1 END, created_at DESC')
                    ->take(12)
                    ->get();
            ?>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                <?php $__currentLoopData = $suggestions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="group relative bg-white rounded-xl overflow-hidden border border-slate-100 shadow-sm hover:shadow-lg transition-shadow h-full">
                        <!-- Product Image Section -->
                        <a href="<?php echo e(route('site.product.detail', ['slug' => $product->slug])); ?>" class="relative aspect-[4/3] bg-slate-50 flex items-center justify-center p-3 block overflow-hidden">
                            <img src="<?php echo e(asset('images/product/' . $product->thumbnail)); ?>" alt="<?php echo e($product->name); ?>" class="object-contain max-h-28 group-hover:scale-110 transition-transform duration-400">
                            <?php if($product->price_sale && $product->price_sale > 0): ?>
                                <?php $disc = round((($product->price_buy - $product->price_sale) / $product->price_buy) * 100); ?>
                                <div class="absolute top-3 left-3 bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded">-<?php echo e($disc); ?>%</div>
                            <?php endif; ?>
                        </a>
                        
                        <!-- Hover Overlay -->
                        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center gap-3 rounded-xl">
                            <a href="<?php echo e(route('site.product.detail', ['slug' => $product->slug])); ?>" class="flex items-center gap-2 bg-white text-slate-800 px-4 py-2 rounded-lg font-semibold text-sm hover:bg-slate-100 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                Xem chi tiết
                            </a>
                            <a href="<?php echo e(route('site.product.index', ['q' => $product->name])); ?>" class="flex items-center gap-2 bg-sky-500 text-white px-4 py-2 rounded-lg font-semibold text-sm hover:bg-sky-600 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                                Tương tự
                            </a>
                        </div>

                        <!-- Product Info -->
                        <div class="p-3">
                            <div class="text-xs font-semibold text-slate-700 line-clamp-2"><?php echo e($product->name); ?></div>
                            <div class="mt-2 text-lg font-extrabold text-slate-900"><?php echo e(number_format($product->price_sale ?: $product->price_buy)); ?> đ</div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
</div>
<?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/components/suggestion-today.blade.php ENDPATH**/ ?>