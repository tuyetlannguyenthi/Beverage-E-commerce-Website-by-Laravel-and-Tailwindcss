<?php if(isset($related_products) && $related_products->count() > 0): ?>
    <div class="pd-card overflow-hidden rounded-[24px]">
        <div class="border-b border-slate-100 bg-gradient-to-r from-cyan-50/80 to-teal-50/50 px-5 py-4">
            <h3 class="text-sm font-bold uppercase tracking-wide text-slate-700">Sản phẩm tương tự</h3>
            <p class="mt-0.5 text-xs text-slate-400">Cùng danh mục với sản phẩm này</p>
        </div>
        <div class="divide-y divide-slate-50 p-3">
            <?php $__currentLoopData = $related_products->take(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $relSale = ($related->price_sale ?? 0) > 0;
                    $priceRange = $related->has_variants ? $related->price_range : null;
                    $relDiscount = $relSale && !$priceRange && ($related->price_buy ?? 0) > 0
                        ? round(100 - ($related->price_sale / $related->price_buy) * 100) : 0;
                ?>
                <a href="<?php echo e(route('site.product.detail', ['slug' => $related->slug])); ?>"
                    class="group flex gap-3 rounded-xl p-2 transition hover:bg-cyan-50/50">
                    <div class="relative h-[72px] w-[72px] flex-shrink-0 overflow-hidden rounded-xl bg-gradient-to-br from-slate-50 to-cyan-50/30 ring-1 ring-slate-100">
                        <img src="<?php echo e(asset('images/product/' . $related->thumbnail)); ?>"
                            alt="<?php echo e($related->name); ?>" class="h-full w-full object-contain p-1.5 transition group-hover:scale-105">
                        <?php if($relDiscount > 0): ?>
                            <span class="absolute left-1 top-1 rounded-md bg-rose-500 px-1 py-0.5 text-[9px] font-bold text-white">-<?php echo e($relDiscount); ?>%</span>
                        <?php endif; ?>
                    </div>
                    <div class="min-w-0 flex-1 py-0.5">
                        <p class="line-clamp-2 text-xs font-semibold leading-snug text-slate-700 group-hover:text-cyan-700"><?php echo e($related->name); ?></p>
                        <p class="mt-1.5 text-sm font-black text-transparent bg-clip-text bg-gradient-to-r from-cyan-600 to-teal-600">
                            <?php if($priceRange): ?>
                                <?php if($priceRange['min_actual'] === $priceRange['max_actual']): ?>
                                    ₫<?php echo e(number_format($priceRange['min_actual'], 0, ',', '.')); ?>

                                <?php else: ?>
                                    ₫<?php echo e(number_format($priceRange['min_actual'], 0, ',', '.')); ?> – ₫<?php echo e(number_format($priceRange['max_actual'], 0, ',', '.')); ?>

                                <?php endif; ?>
                            <?php else: ?>
                                ₫<?php echo e(number_format($relSale ? $related->price_sale : $related->price_buy, 0, ',', '.')); ?>

                            <?php endif; ?>
                        </p>
                        <?php if(isset($related->sold_qty)): ?>
                            <p class="mt-0.5 text-[10px] text-slate-400">Đã bán <?php echo e(number_format($related->sold_qty)); ?></p>
                        <?php endif; ?>
                    </div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
<?php endif; ?>
<?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/frontend/product/partials/related-sidebar.blade.php ENDPATH**/ ?>