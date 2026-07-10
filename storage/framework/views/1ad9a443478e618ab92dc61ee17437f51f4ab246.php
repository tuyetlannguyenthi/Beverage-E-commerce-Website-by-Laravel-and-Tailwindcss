<section class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-blue-50 py-6">
    <div class="container mx-auto max-w-7xl px-4">
        <!-- Enhanced Search Header -->
        <div class="text-center mb-8">
            <p class="text-slate-900 text-xl font-bold tracking-wide uppercase">GIẢI NHIỆT CỰC ĐÃ CHO MÙA HÈ RỰC CHÁY</p>
        </div>

        <form id="filter-form" method="GET" action="<?php echo e(route('site.product.index')); ?>" class="mb-8">
            
            <input type="hidden" name="sort" id="filter-sort" value="<?php echo e(request('sort', 'relevance')); ?>">
            
            <!-- Main Search Bar -->
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-6 border border-slate-100">
                <div class="flex flex-col md:flex-row gap-4">
                    <div class="flex-1 relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <input name="q" value="<?php echo e(request('q','')); ?>" placeholder="Tìm kiếm theo tên sản phẩm, thương hiệu..." 
                               class="w-full pl-12 pr-4 py-4 rounded-xl bg-slate-50 text-slate-900 border border-slate-200 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all duration-300" />
                    </div>
                    <button type="submit" class="px-8 py-4 rounded-xl bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5">
                        <span class="flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            Tìm kiếm
                        </span>
                    </button>
                </div>
            </div>

            <!-- Advanced Filters -->
            <div class="bg-white rounded-2xl shadow-lg p-6 border border-slate-100">
                <h3 class="text-lg font-semibold text-slate-800 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.707A1 1 0 013 7V4z"></path>
                    </svg>
                    Bộ lọc tìm kiếm
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <!-- Price Range Filter -->
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-slate-700 block">Khoảng giá (VNĐ)</label>
                        <div class="flex items-center gap-3">
                            <div class="relative flex-1">
                                <input type="number" step="1000" min="0" name="min_price" value="<?php echo e(request('min_price')); ?>" 
                                       placeholder="Từ" onchange="this.form.submit()"
                                       class="w-full px-4 py-3 rounded-lg border border-slate-200 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300" />
                            </div>
                            <span class="text-slate-400 font-semibold">→</span>
                            <div class="relative flex-1">
                                <input type="number" step="1000" min="0" name="max_price" value="<?php echo e(request('max_price')); ?>" 
                                       placeholder="Đến" onchange="this.form.submit()"
                                       class="w-full px-4 py-3 rounded-lg border border-slate-200 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300" />
                            </div>
                        </div>
                    </div>

                    <!-- Capacity Filter -->
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-slate-700 block">Dung tích</label>
                        <div class="relative">
                            <select name="capacity" onchange="this.form.submit()" class="w-full px-4 py-3 rounded-lg border border-slate-200 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 appearance-none cursor-pointer">
                                <option value="">Tất cả dung tích</option>
                                <?php $__currentLoopData = $capacities ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cap): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($cap); ?>" <?php echo e(request('capacity')===$cap?'selected':''); ?>><?php echo e($cap); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Sort Options -->
                    <div class="md:col-span-2 space-y-2">
                        <label class="text-sm font-medium text-slate-700 block">Sắp xếp theo</label>
                        <div class="flex flex-wrap gap-3">
                            <?php 
                                $currentSort = request('sort','relevance'); 
                            ?>
                            
                            <button type="button" 
                                    onclick="document.getElementById('filter-sort').value = '<?php echo e($currentSort==='bestseller' ? 'relevance' : 'bestseller'); ?>'; this.form.submit();"
                                    class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium transition-all duration-300 <?php echo e($currentSort==='bestseller' ? 'bg-[#2563EB] text-white shadow-lg' : 'bg-slate-100 hover:bg-slate-200 text-slate-700 hover:text-slate-800'); ?>">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                </svg>
                                Bán chạy
                            </button>
                            
                            <button type="button"
                                    onclick="document.getElementById('filter-sort').value = '<?php echo e($currentSort==='discount' ? 'relevance' : 'discount'); ?>'; this.form.submit();"
                                    class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium transition-all duration-300 <?php echo e($currentSort==='discount' ? 'bg-gradient-to-r from-rose-500 to-pink-600 text-white shadow-lg' : 'bg-slate-100 hover:bg-slate-200 text-slate-700 hover:text-slate-800'); ?>">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                </svg>
                                Giảm giá
                            </button>
                            
                            <button type="button"
                                    onclick="document.getElementById('filter-sort').value = '<?php echo e($currentSort==='newest' ? 'relevance' : 'newest'); ?>'; this.form.submit();"
                                    class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium transition-all duration-300 <?php echo e($currentSort==='newest' ? 'bg-[#0D9488] text-white shadow-lg' : 'bg-slate-100 hover:bg-slate-200 text-slate-700 hover:text-slate-800'); ?>">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Mới nhất
                            </button>
                            
                            <div class="relative">
                                <select onchange="document.getElementById('filter-sort').value = this.value; this.form.submit();" 
                                        class="appearance-none px-4 pr-8 py-2 rounded-lg text-sm font-medium border-0 transition-all duration-300 bg-slate-100 hover:bg-slate-200 text-slate-700 cursor-pointer">
                                    <option value="relevance" <?php echo e($currentSort==='relevance' ? 'selected' : ''); ?>>Mặc định</option>
                                    <option value="price_asc" <?php echo e($currentSort==='price_asc' ? 'selected' : ''); ?>>Giá tăng dần</option>
                                    <option value="price_desc" <?php echo e($currentSort==='price_desc' ? 'selected' : ''); ?>>Giá giảm dần</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <!-- Products Grid Header -->
        <div class="mb-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-slate-800">
                    <?php if(request('q')): ?>
                        Kết quả tìm kiếm cho "<?php echo e(request('q')); ?>"
                    <?php elseif(request('capacity')): ?>
                        Sản phẩm dung tích <?php echo e(request('capacity')); ?>

                    <?php elseif(request('sort') === 'discount'): ?>
                        Sản phẩm đang giảm giá
                    <?php elseif(request('sort') === 'newest'): ?>
                        Sản phẩm mới nhất
                    <?php elseif(request('sort') === 'bestseller'): ?>
                        Sản phẩm bán chạy nhất
                    <?php else: ?>
                        Tất cả sản phẩm
                    <?php endif; ?>
                </h2>
                <div class="text-sm text-slate-600 font-medium">
                    Hiển thị <?php echo e($products->count()); ?> / <?php echo e($products->total()); ?> sản phẩm
                </div>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php echo $__env->make('frontend.components.product-card', ['product' => $product], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <!-- Empty State -->
                <div class="col-span-4">
                    <div class="text-center py-16 bg-white rounded-3xl shadow-sm border border-slate-100">
                        <div class="mx-auto w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mb-6">
                            <svg class="w-12 h-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-800 mb-2">Không tìm thấy sản phẩm</h3>
                        <p class="text-slate-500 mb-6">Thử thay đổi bộ lọc hoặc từ khóa tìm kiếm khác</p>
                        <a href="<?php echo e(route('site.product.index')); ?>" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl font-semibold transition-colors duration-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                            Xem tất cả sản phẩm
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Enhanced Pagination -->
        <?php if($products->hasPages()): ?>
        <div class="mt-12 flex justify-center">
            <div class="bg-white rounded-2xl shadow-md px-6 py-4 border border-slate-100 flex items-center justify-center">
                <?php echo e($products->links('vendor.pagination.tailwind')); ?>

            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- SweetAlert2 CDN & Add to Cart Ajax Handling -->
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
</script><?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/components/all-product.blade.php ENDPATH**/ ?>