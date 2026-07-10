<?php if(isset($related_products) && $related_products->count() > 0): ?>
    <div class="pd-card overflow-hidden rounded-[24px]">
        <div class="border-b border-slate-100 bg-gradient-to-r from-cyan-50/80 to-teal-50/50 px-6 py-4">
            <h3 class="text-base font-bold uppercase tracking-wide text-slate-700">Sản phẩm cùng loại</h3>
        </div>
        <div class="grid grid-cols-2 gap-4 p-4 sm:grid-cols-2 sm:gap-5 sm:p-6">
            <?php $__currentLoopData = $related_products->take(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $relSale = ($related->price_sale ?? 0) > 0;
                    $priceRange = $related->has_variants ? $related->price_range : null;
                    $relDiscount = $relSale && !$priceRange && ($related->price_buy ?? 0) > 0
                        ? round(100 - ($related->price_sale / $related->price_buy) * 100) : 0;
                ?>
                <a href="<?php echo e(route('site.product.detail', ['slug' => $related->slug])); ?>"
                    class="group overflow-hidden rounded-2xl border border-slate-100 bg-white transition hover:-translate-y-1 hover:border-cyan-200 hover:shadow-lg hover:shadow-cyan-100/40">
                    <div class="relative aspect-square bg-gradient-to-br from-slate-50 to-cyan-50/20 p-3">
                        <img src="<?php echo e(asset('images/product/' . $related->thumbnail)); ?>" alt="<?php echo e($related->name); ?>"
                            class="h-full w-full object-contain transition duration-300 group-hover:scale-105">
                        <?php if($relDiscount > 0): ?>
                            <span class="absolute left-2 top-2 rounded-lg bg-gradient-to-r from-rose-500 to-pink-500 px-2 py-0.5 text-[10px] font-bold text-white shadow-sm">-<?php echo e($relDiscount); ?>%</span>
                        <?php endif; ?>
                    </div>
                    <div class="p-3">
                        <h4 class="line-clamp-2 min-h-[2.5rem] text-xs font-semibold leading-snug text-slate-700 group-hover:text-cyan-700"><?php echo e($related->name); ?></h4>
                        <div class="mt-2 flex items-center justify-between">
                            <span class="text-sm font-black text-transparent bg-clip-text bg-gradient-to-r from-cyan-600 to-teal-600">
                                <?php if($priceRange): ?>
                                    <?php if($priceRange['min_actual'] === $priceRange['max_actual']): ?>
                                        ₫<?php echo e(number_format($priceRange['min_actual'], 0, ',', '.')); ?>

                                    <?php else: ?>
                                        ₫<?php echo e(number_format($priceRange['min_actual'], 0, ',', '.')); ?> – ₫<?php echo e(number_format($priceRange['max_actual'], 0, ',', '.')); ?>

                                    <?php endif; ?>
                                <?php else: ?>
                                    ₫<?php echo e(number_format($relSale ? $related->price_sale : $related->price_buy, 0, ',', '.')); ?>

                                <?php endif; ?>
                            </span>
                            <span class="text-[10px] text-slate-400">Đã bán <?php echo e($related->sold_qty ?? 0); ?></span>
                        </div>
                    </div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
<?php endif; ?>
<?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/frontend/product/partials/related-bottom.blade.php ENDPATH**/ ?>