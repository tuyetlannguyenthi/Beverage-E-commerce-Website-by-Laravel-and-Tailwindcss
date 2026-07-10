<?php if(isset($related_products) && $related_products->count() > 0): ?>
    <div class="pd-card overflow-hidden rounded-[24px]">
        
        <div class="border-b border-slate-100 bg-gradient-to-r from-cyan-500/10 via-teal-500/10 to-emerald-500/5 px-6 py-5">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-cyan-500 to-teal-500 shadow-md shadow-cyan-200/50">
                    <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-xl font-extrabold tracking-tight text-slate-800">Sản phẩm tương tự</h3>
                    <p class="mt-0.5 flex items-center gap-1.5 text-sm font-semibold text-cyan-600">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                        Cùng danh mục với sản phẩm này
                    </p>
                </div>
            </div>
        </div>

        
        <div class="grid grid-cols-2 gap-4 p-5 sm:grid-cols-2 sm:gap-5 sm:p-6">
            <?php $__currentLoopData = $related_products->take(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $relSale = ($related->price_sale ?? 0) > 0;
                    $priceRange = $related->has_variants ? $related->price_range : null;
                    $relDiscount = $relSale && !$priceRange && ($related->price_buy ?? 0) > 0
                        ? round(100 - ($related->price_sale / $related->price_buy) * 100) : 0;
                ?>
                <a href="<?php echo e(route('site.product.detail', ['slug' => $related->slug])); ?>"
                    class="group overflow-hidden rounded-2xl border border-slate-100 bg-white transition-all duration-300 hover:-translate-y-1 hover:border-cyan-200 hover:shadow-xl hover:shadow-cyan-100/50">
                    <div class="relative aspect-square bg-gradient-to-br from-slate-50 to-cyan-50/20 p-3">
                        <img src="<?php echo e(asset('images/product/' . $related->thumbnail)); ?>" alt="<?php echo e($related->name); ?>"
                            class="h-full w-full object-contain transition-transform duration-300 group-hover:scale-110">
                        <?php if($relDiscount > 0): ?>
                            <span class="absolute left-2 top-2 rounded-lg bg-gradient-to-r from-rose-500 to-pink-500 px-2 py-0.5 text-[10px] font-bold text-white shadow-sm">-<?php echo e($relDiscount); ?>%</span>
                        <?php endif; ?>
                    </div>
                    <div class="p-3 pb-4">
                        <h4 class="line-clamp-2 min-h-[2.5rem] text-sm font-bold leading-snug text-slate-700 transition group-hover:text-cyan-700"><?php echo e($related->name); ?></h4>
                        <?php if(!empty($related->category)): ?>
                            <p class="mt-1 text-[10px] font-semibold text-slate-400"><?php echo e($related->category->name); ?></p>
                        <?php endif; ?>
                        <div class="mt-2 flex items-center justify-between">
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
                            <span class="text-[10px] text-slate-400">Đã bán <?php echo e($related->sold_qty ?? 0); ?></span>
                        </div>
                    </div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        
        <?php if(!empty($product->category) && !empty($product->category->slug)): ?>
            <div class="border-t border-slate-100 px-6 pb-5">
                <a href="<?php echo e(route('site.product.category', ['slug' => $product->category->slug])); ?>"
                    class="flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-cyan-50 to-teal-50 py-3 text-sm font-bold text-cyan-700 ring-1 ring-cyan-100 transition hover:from-cyan-100 hover:to-teal-100">
                    <span>Xem tất cả sản phẩm cùng danh mục</span>
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>
<?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/frontend/product/partials/related-bottom.blade.php ENDPATH**/ ?>