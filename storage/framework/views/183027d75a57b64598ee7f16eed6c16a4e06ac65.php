<?php if(isset($related_products) && $related_products->count() > 0): ?>
    <div class="pd-card overflow-hidden rounded-[24px]">
        
        <div class="border-b border-slate-100 bg-gradient-to-r from-cyan-500/10 via-teal-500/10 to-emerald-500/5 px-5 py-4">
            <div class="flex items-center gap-2.5">
                <div class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-cyan-500 to-teal-500 shadow-sm">
                    <svg class="h-4 w-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-extrabold tracking-tight text-slate-800">Sản phẩm tương tự</h3>
                    <p class="mt-0.5 flex items-center gap-1 text-[11px] font-semibold text-cyan-600">
                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                        Cùng danh mục với sản phẩm này
                    </p>
                </div>
            </div>
        </div>

        <div class="divide-y divide-slate-50/80 p-3">
            <?php $__currentLoopData = $related_products->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $relSale = ($related->price_sale ?? 0) > 0;
                    $priceRange = $related->has_variants ? $related->price_range : null;
                    $relDiscount = $relSale && !$priceRange && ($related->price_buy ?? 0) > 0
                        ? round(100 - ($related->price_sale / $related->price_buy) * 100) : 0;
                ?>
                <a href="<?php echo e(route('site.product.detail', ['slug' => $related->slug])); ?>"
                    class="group flex gap-3.5 rounded-xl p-2.5 transition-all duration-200 hover:bg-gradient-to-r hover:from-cyan-50/70 hover:to-teal-50/40">
                    <div class="relative h-[80px] w-[80px] flex-shrink-0 overflow-hidden rounded-xl bg-gradient-to-br from-slate-50 to-cyan-50/40 ring-1 ring-slate-100 transition group-hover:ring-cyan-200">
                        <img src="<?php echo e(asset('images/product/' . $related->thumbnail)); ?>"
                            alt="<?php echo e($related->name); ?>" class="h-full w-full object-contain p-2 transition-transform duration-300 group-hover:scale-110">
                        <?php if($relDiscount > 0): ?>
                            <span class="absolute left-1 top-1 rounded-md bg-gradient-to-r from-rose-500 to-pink-500 px-1.5 py-0.5 text-[9px] font-bold text-white shadow-sm">-<?php echo e($relDiscount); ?>%</span>
                        <?php endif; ?>
                    </div>
                    <div class="min-w-0 flex-1 py-1">
                        <p class="line-clamp-2 text-[13px] font-bold leading-snug text-slate-700 transition group-hover:text-cyan-700"><?php echo e($related->name); ?></p>
                        <?php if(!empty($related->category)): ?>
                            <p class="mt-1 text-[10px] font-semibold text-slate-400"><?php echo e($related->category->name); ?></p>
                        <?php endif; ?>
                        <div class="mt-1.5 flex items-center gap-2">
                            <span class="text-sm font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-cyan-600 to-teal-600">
                                <?php if($priceRange): ?>
                                    <?php if($priceRange['min_actual'] === $priceRange['max_actual']): ?>
                                        ₫<?php echo e(number_format($priceRange['min_actual'], 0, ',', '.')); ?>

                                    <?php else: ?>
                                        ₫<?php echo e(number_format($priceRange['min_actual'], 0, ',', '.')); ?>+
                                    <?php endif; ?>
                                <?php else: ?>
                                    ₫<?php echo e(number_format($relSale ? $related->price_sale : $related->price_buy, 0, ',', '.')); ?>

                                <?php endif; ?>
                            </span>
                            <?php if(isset($related->sold_qty) && $related->sold_qty > 0): ?>
                                <span class="text-[10px] text-slate-400">· Đã bán <?php echo e(number_format($related->sold_qty)); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <svg class="h-4 w-4 text-slate-300 transition group-hover:translate-x-0.5 group-hover:text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        
        <?php if($related_products->count() >= 5): ?>
            <div class="border-t border-slate-100 px-4 py-3">
                <?php if(!empty($product->category) && !empty($product->category->slug)): ?>
                    <a href="<?php echo e(route('site.product.category', ['slug' => $product->category->slug])); ?>"
                        class="flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-cyan-50 to-teal-50 py-2.5 text-sm font-bold text-cyan-700 transition hover:from-cyan-100 hover:to-teal-100 hover:text-cyan-800">
                        <span>Xem tất cả danh mục này</span>
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>
<?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/frontend/product/partials/related-sidebar.blade.php ENDPATH**/ ?>