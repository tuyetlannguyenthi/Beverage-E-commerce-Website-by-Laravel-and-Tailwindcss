<?php if (isset($component)) { $__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d = $component; } ?>
<?php $component = App\View\Components\LayoutSite::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('layout-site'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\LayoutSite::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div class="container mx-auto max-w-7xl px-4 py-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <aside class="lg:col-span-3 lg:sticky lg:top-24 h-fit">
                <div class="bg-white rounded-[24px] border border-slate-100 p-6 shadow-[0_10px_30px_-5px_rgba(0,0,0,0.03)]">
                    <h2 class="text-xs uppercase tracking-[0.2em] text-slate-400 font-black mb-5 flex items-center gap-2">
                        <i class="fa-solid fa-folder-open text-blue-500"></i>
                        <span>Danh mục sản phẩm</span>
                    </h2>
                    <?php if (isset($component)) { $__componentOriginal3fe597dfcb8c7bb80a1abc333ee5669043710fc4 = $component; } ?>
<?php $component = App\View\Components\HomeListCategory::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('home-list-category'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\HomeListCategory::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3fe597dfcb8c7bb80a1abc333ee5669043710fc4)): ?>
<?php $component = $__componentOriginal3fe597dfcb8c7bb80a1abc333ee5669043710fc4; ?>
<?php unset($__componentOriginal3fe597dfcb8c7bb80a1abc333ee5669043710fc4); ?>
<?php endif; ?>
                </div>
            </aside>

            <main class="lg:col-span-9">
                <!-- Premium Category Hero Banner -->
                <div class="relative rounded-[32px] overflow-hidden mb-10 bg-slate-950 text-white min-h-[180px] flex items-center justify-center p-8 shadow-xl">
                    <div class="absolute inset-0 overflow-hidden">
                        <div class="absolute w-[300px] h-[300px] bg-blue-600/35 rounded-full blur-[80px] top-[-50px] right-[-50px]"></div>
                        <div class="absolute w-[200px] h-[200px] bg-indigo-600/35 rounded-full blur-[60px] bottom-[-50px] left-[-50px]"></div>
                    </div>
                    
                    <div class="relative z-10 text-center space-y-2.5">
                        <span class="text-[10px] font-black uppercase tracking-[0.4em] text-blue-400 block">Catalog Collection</span>
                        <h1 class="font-black text-3xl md:text-4xl uppercase tracking-tight"><?php echo e($category->name); ?></h1>
                        <p class="text-xs text-slate-400 max-w-xl mx-auto font-semibold leading-relaxed mt-1">
                            Khám phá danh sách các loại nước uống chất lượng cao, tươi mát thuộc danh mục <?php echo e($category->name); ?>.
                        </p>
                    </div>
                </div>

                
                <?php if(count($subCategories) > 0): ?>
                    <div class="flex flex-wrap justify-center gap-2.5 mb-8">
                        
                        <a href="<?php echo e(route('site.product.category.nested', ['parentSlug' => $parent->slug])); ?>" 
                           class="px-5 py-2.5 rounded-full text-[10px] font-black uppercase tracking-widest border transition-all duration-300 <?php echo e($category->id === $parent->id ? 'bg-blue-600 border-blue-600 text-white shadow-md shadow-blue-200' : 'bg-white border-slate-200 text-slate-700 hover:border-blue-600 hover:text-blue-600'); ?>">
                            Tất cả
                        </a>
                        <?php $__currentLoopData = $subCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(route('site.product.category.nested', ['parentSlug' => $parent->slug, 'childSlug' => $sub->slug])); ?>" 
                               class="px-5 py-2.5 rounded-full text-[10px] font-black uppercase tracking-widest border transition-all duration-300 <?php echo e($category->id === $sub->id ? 'bg-blue-600 border-blue-600 text-white shadow-md shadow-blue-200' : 'bg-white border-slate-200 text-slate-700 hover:border-blue-600 hover:text-blue-600'); ?>">
                                <?php echo e($sub->name); ?>

                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8 border-b pb-5 border-slate-100">
                    <div class="flex items-center gap-3 flex-wrap">
                        <span class="text-xs font-black uppercase tracking-wider text-slate-400">Sắp xếp:</span>
                        <a href="?sort=created_at&view=<?php echo e(request('view', 'grid')); ?>"
                           class="px-4 py-2 rounded-lg text-xs font-bold transition-all duration-200 <?php echo e(request('sort', 'created_at') == 'created_at' ? 'bg-slate-900 text-white shadow-md' : 'bg-white border border-slate-200 text-slate-700 hover:border-slate-400'); ?>">
                            Mới nhất
                        </a>
                        <a href="?sort=price_buy&view=<?php echo e(request('view', 'grid')); ?>"
                           class="px-4 py-2 rounded-lg text-xs font-bold transition-all duration-200 <?php echo e(request('sort') == 'price_buy' ? 'bg-slate-900 text-white shadow-md' : 'bg-white border border-slate-200 text-slate-700 hover:border-slate-400'); ?>">
                            Giá thấp
                        </a>
                        <a href="?sort=price_buy_desc&view=<?php echo e(request('view', 'grid')); ?>"
                           class="px-4 py-2 rounded-lg text-xs font-bold transition-all duration-200 <?php echo e(request('sort') == 'price_buy_desc' ? 'bg-slate-900 text-white shadow-md' : 'bg-white border border-slate-200 text-slate-700 hover:border-slate-400'); ?>">
                            Giá cao
                        </a>
                    </div>

                    <div class="flex justify-end gap-2">
                        <a href="?view=grid&sort=<?php echo e(request('sort', 'created_at')); ?>"
                           class="w-9 h-9 rounded-xl flex items-center justify-center transition-all <?php echo e(request('view', 'grid') == 'grid' ? 'bg-slate-950 text-white shadow-md' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50'); ?>"
                           title="Xem dạng lưới">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                        </a>
                        <a href="?view=list&sort=<?php echo e(request('sort', 'created_at')); ?>"
                           class="w-9 h-9 rounded-xl flex items-center justify-center transition-all <?php echo e(request('view') == 'list' ? 'bg-slate-950 text-white shadow-md' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50'); ?>"
                           title="Xem dạng danh sách">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"/></svg>
                        </a>
                    </div>
                </div>

                <?php if(request('view', 'grid') == 'grid'): ?>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php echo $__env->make('frontend.components.product-card', ['product' => $product], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="col-span-full py-24 text-center bg-white rounded-3xl border border-slate-100 shadow-sm text-slate-400 font-medium">
                                <i class="fa-solid fa-box-open text-4xl mb-3 block text-slate-350"></i>
                                Không có sản phẩm nào trong danh mục này.
                            </div>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="space-y-4">
                        <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $hasSale = $product->price_sale && $product->price_sale > 0 && $product->price_sale < $product->price_buy;
                                $discountPercent = $hasSale ? round(($product->price_buy - $product->price_sale) / $product->price_buy * 100) : 0;
                                $displayPrice = $hasSale ? $product->price_sale : $product->price_buy;
                            ?>
                            <div class="bg-white rounded-[28px] border border-slate-100 p-4.5 flex flex-col md:flex-row items-center gap-5 shadow-[0_10px_30px_-5px_rgba(0,0,0,0.03)] hover:shadow-[0_15px_35px_-5px_rgba(0,0,0,0.07)] hover:-translate-y-0.5 transition-all duration-300">
                                <a href="<?php echo e(route('site.product.detail', ['slug' => $product->slug])); ?>" 
                                   class="shrink-0 w-full md:w-32 md:h-32 rounded-2xl overflow-hidden bg-slate-50 flex items-center justify-center p-3 relative aspect-square">
                                    <img class="h-full w-full object-contain hover:scale-105 transition-transform duration-500" src="<?php echo e(asset('images/product/' . $product->thumbnail)); ?>" alt="<?php echo e($product->name); ?>" loading="lazy">
                                    
                                    <?php if($hasSale): ?>
                                        <div class="absolute top-2 left-2 z-10">
                                            <span class="inline-block bg-[#E11D48] text-white text-[9px] font-bold px-2 py-1 rounded-full shadow-sm">
                                                -<?php echo e($discountPercent); ?>%
                                            </span>
                                        </div>
                                    <?php endif; ?>
                                </a>
                                <div class="flex-1 min-w-0 w-full text-center md:text-left flex flex-col md:flex-row md:items-center justify-between gap-4">
                                    <div>
                                        <h3 class="text-slate-900 text-base md:text-lg font-bold line-clamp-2 hover:text-blue-600 transition-colors duration-200">
                                            <a href="<?php echo e(route('site.product.detail', ['slug' => $product->slug])); ?>"><?php echo e($product->name); ?></a>
                                        </h3>
                                        <div class="mt-2 flex items-center justify-center md:justify-start gap-2.5">
                                            <span class="text-xl font-extrabold text-slate-950"><?php echo e(number_format($displayPrice)); ?> đ</span>
                                            <?php if($hasSale): ?>
                                                <span class="text-xs text-slate-400 line-through"><?php echo e(number_format($product->price_buy)); ?> đ</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    
                                    <div class="flex flex-col sm:flex-row gap-2 w-full md:w-auto">
                                        <form method="POST" action="<?php echo e(route('site.addcart', ['id' => $product->id])); ?>" class="add-to-cart-form w-full sm:w-auto">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="qty" value="1">
                                            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 text-xs font-black uppercase tracking-widest transition-colors shadow-md shadow-blue-100">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"></path>
                                                </svg>
                                                Thêm giỏ hàng
                                            </button>
                                        </form>
                                        
                                        <a href="<?php echo e(route('site.product.detail', ['slug' => $product->slug])); ?>"
                                           class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-50 text-slate-800 px-5 py-3 text-xs font-black uppercase tracking-widest border border-slate-100 hover:bg-slate-100 transition-colors">
                                            Chi tiết
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="py-24 text-center bg-white rounded-3xl border border-slate-100 shadow-sm text-slate-400 font-medium">
                                <i class="fa-solid fa-box-open text-4xl mb-3 block text-slate-350"></i>
                                Không có sản phẩm nào trong danh mục này.
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php if($products->hasPages()): ?>
                <div class="mt-12 flex justify-center">
                    <div class="bg-white rounded-2xl shadow-sm px-6 py-4 border border-slate-100 flex items-center justify-center">
                        <?php echo e($products->links('vendor.pagination.tailwind')); ?>

                    </div>
                </div>
                <?php endif; ?>
            </main>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d)): ?>
<?php $component = $__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d; ?>
<?php unset($__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d); ?>
<?php endif; ?>

<!-- SweetAlert2 CDN & Add to Cart Ajax Handling (for list view) -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const addToCartForms = document.querySelectorAll('.add-to-cart-form');
    
    addToCartForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            Swal.fire({
                title: 'Đang thêm vào giỏ hàng...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            fetch(this.action, {
                method: 'POST',
                body: new FormData(this),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Thành công!',
                        text: data.message || 'Sản phẩm đã được thêm vào giỏ hàng',
                        timer: 2000,
                        showConfirmButton: false
                    });
                    
                    if (data.cart_count) {
                        const cartBadge = document.querySelector('.cart-count');
                        const cartContainer = document.getElementById('cart-badge-container');
                        if (cartBadge) {
                            cartBadge.textContent = data.cart_count;
                        }
                        if (cartContainer) {
                            cartContainer.classList.remove('hidden');
                        }
                    }
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Lỗi!',
                        text: data.message || 'Có lỗi xảy ra, vui lòng thử lại'
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Lỗi!',
                    text: 'Có lỗi xảy ra, vui lòng thử lại'
                });
            });
        });
    });
});
</script>
<?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/frontend/product-category.blade.php ENDPATH**/ ?>