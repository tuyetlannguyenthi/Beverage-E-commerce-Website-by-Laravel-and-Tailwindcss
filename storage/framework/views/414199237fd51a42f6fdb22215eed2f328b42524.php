<?php
    $selectedCap = $selectedCapacity ?? request('capacity');
    $capVariant = $selectedCap && $product->variants ? $product->variants->firstWhere('volume', $selectedCap) : null;
    
    $hasVariants = $product->has_variants;
    $priceRange = $product->price_range;

    $priceBuy = $capVariant ? $capVariant->price_buy : $product->price_buy;
    $priceSale = $capVariant ? $capVariant->price_sale : $product->price_sale;

    $hasSale = $capVariant ? ($priceSale && $priceSale > 0 && $priceSale < $priceBuy) : $priceRange['has_sale'];
    $discountPercent = 0;
    if ($capVariant) {
        $discountPercent = $hasSale ? round(($priceBuy - $priceSale) / $priceBuy * 100) : 0;
    } else if ($hasVariants && $priceRange['min_buy'] > 0 && $priceRange['min_sale'] > 0) {
        $discountPercent = round(($priceRange['min_buy'] - $priceRange['min_sale']) / $priceRange['min_buy'] * 100);
    } else {
        $discountPercent = $hasSale ? round(($priceBuy - $priceSale) / $priceBuy * 100) : 0;
    }
    
    $displayPrice = $hasSale ? $priceSale : $priceBuy;
    $isNew = $product->created_at && $product->created_at->gt(now()->subDays(14));
?>

<div class="group bg-white rounded-[32px] border border-slate-100 p-4 shadow-[0_10px_30px_-5px_rgba(0,0,0,0.05)] hover:shadow-[0_20px_40px_-5px_rgba(0,0,0,0.1)] hover:-translate-y-1.5 transition-all duration-300 flex flex-col h-full">
    
    <div class="aspect-[4/3] bg-gradient-to-br from-slate-50 to-slate-100 relative overflow-hidden flex items-center justify-center p-6 mb-4 rounded-2xl">
        <a href="<?php echo e(route('site.product.detail', ['slug' => $product->slug])); ?>" class="block w-full h-full">
            <img class="w-full h-full object-contain p-6 group-hover:scale-110 transition-transform duration-500"
                 src="<?php echo e(asset('images/product/' . $product->thumbnail)); ?>"
                 alt="<?php echo e($product->name); ?>" loading="lazy">
        </a>

        
        <?php if($hasSale): ?>
        <div class="absolute top-4 left-4 z-10">
            <div class="bg-gradient-to-r from-red-500 to-pink-600 text-white px-3 py-1 rounded-full text-sm font-bold shadow-lg">
                -<?php echo e($discountPercent); ?>%
            </div>
        </div>
        <?php endif; ?>

        
        <?php if($isNew): ?>
        <div class="absolute top-4 right-4 z-10">
            <span class="bg-gradient-to-r from-emerald-500 to-teal-600 text-white text-[10px] font-black px-3 py-1 rounded-full shadow-md uppercase tracking-wider">
                MỚI
            </span>
        </div>
        <?php endif; ?>
    </div>

    
    <div class="flex flex-col flex-1 px-1">
        
        <h3 class="text-slate-900 text-base md:text-lg font-bold text-center line-clamp-2 min-h-[48px] mb-4 group-hover:text-blue-600 transition-colors duration-300">
            <a href="<?php echo e(route('site.product.detail', ['slug' => $product->slug])); ?>">
                <?php echo e($product->name); ?>

            </a>
        </h3>

        
        <div class="text-center mb-5 flex flex-col items-center justify-center">
            <?php if($hasVariants && !$selectedCap): ?>
                <div class="text-lg md:text-xl font-extrabold text-slate-900">
                    <?php echo e(number_format($priceRange['min_actual'])); ?> - <?php echo e(number_format($priceRange['max_actual'])); ?> <span class="text-base font-normal text-slate-500">đ</span>
                </div>
                <?php if($priceRange['has_sale']): ?>
                <div class="text-sm text-slate-400 line-through mt-1">
                    <?php echo e(number_format($priceRange['min_buy'])); ?> - <?php echo e(number_format($priceRange['max_buy'])); ?> đ
                </div>
                <?php else: ?>
                <div class="text-sm text-transparent mt-1 select-none">
                    0 đ
                </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="text-2xl font-extrabold text-slate-900">
                    <?php echo e(number_format($displayPrice)); ?> <span class="text-base font-normal text-slate-500">đ</span>
                </div>
                <?php if($hasSale): ?>
                <div class="text-sm text-slate-400 line-through mt-1">
                    <?php echo e(number_format($priceBuy)); ?> đ
                </div>
                <?php else: ?>
                <div class="text-sm text-transparent mt-1 select-none">
                    0 đ
                </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        
        <?php if($hasVariants && !$selectedCap): ?>
            <a href="<?php echo e(route('site.product.detail', ['slug' => $product->slug])); ?>"
               class="w-full mb-3 inline-flex items-center justify-center gap-3 rounded-2xl bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-6 py-3.5 font-bold shadow-lg transition-all duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
                Chọn phân loại
            </a>
        <?php else: ?>
            <form method="POST" action="<?php echo e(route('site.addcart', ['id' => $product->id])); ?>" class="w-full mb-3 add-to-cart-form">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="qty" value="1">
                <?php if($selectedCap): ?>
                    <input type="hidden" name="variant" value="<?php echo e($selectedCap); ?>">
                <?php endif; ?>
                <button type="submit" 
                        class="w-full inline-flex items-center justify-center gap-3 rounded-2xl bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-6 py-3.5 font-bold shadow-lg transition-all duration-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"></path>
                    </svg>
                    Thêm vào giỏ hàng
                </button>
            </form>
        <?php endif; ?>

        
        <div class="flex gap-2 w-full">
            <a href="<?php echo e(route('site.product.detail', ['slug' => $product->slug])); ?>"
               class="flex-1 inline-flex items-center justify-center gap-2 rounded-xl bg-slate-50 text-slate-700 px-4 py-3 text-sm font-bold border border-slate-200 hover:bg-white hover:text-blue-600 hover:border-blue-500 transition-all duration-300 shadow-sm">
                <svg class="w-4 h-4 text-[#64748B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
                Xem chi tiết
            </a>
            
            <button type="button"
                    class="bg-[#F8FAFC] hover:bg-[#F1F5F9] text-[#64748B] hover:text-[#EF4444] p-3.5 rounded-2xl border border-slate-100 flex items-center justify-center transition-colors duration-200"
                    title="Yêu thích">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                </svg>
            </button>
        </div>
    </div>
</div>
<?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/frontend/components/product-card.blade.php ENDPATH**/ ?>