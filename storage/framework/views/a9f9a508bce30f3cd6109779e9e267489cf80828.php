<?php if (isset($component)) { $__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d = $component; } ?>
<?php $component = App\View\Components\LayoutSite::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('layout-site'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\LayoutSite::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <section class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-blue-100 relative overflow-hidden py-10">
        <!-- Enhanced blue decorative elements -->
        <div class="absolute top-20 left-10 w-32 h-32 bg-blue-300/30 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-10 w-40 h-40 bg-indigo-300/30 rounded-full blur-3xl"></div>
        
        <div class="container mx-auto max-w-6xl px-4 relative z-10">
            <!-- Header Section -->
            <div class="mb-8">
                <a href="<?php echo e(route('site.orders.index')); ?>" 
                   class="inline-flex items-center text-blue-600 hover:text-blue-700 transition-colors duration-200 mb-6 font-medium">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Quay lại danh sách đơn hàng
                </a>
                
                <!-- Enhanced header with more prominent blue icon and better contrast -->
                <div class="backdrop-blur-md bg-white/95 border border-blue-200/30 shadow-xl rounded-2xl p-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <!-- Larger, more prominent blue gradient icon -->
                            <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                            </div>
                            <div>
                                <h1 class="text-2xl font-bold text-slate-900">Đơn hàng #<?php echo e($order->id); ?></h1>
                                <!-- Enhanced clock icon with blue color -->
                                <div class="flex items-center text-blue-600 text-sm mt-1 font-medium">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Đặt ngày: <?php echo e($order->created_at->format('d/m/Y')); ?>

                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <?php if(($order->payment !== 'vnpay' && (int)$order->status === 0) || ($order->payment === 'vnpay' && (int)$order->status === 1)): ?>
                                <a href="<?php echo e(route('site.orders.edit', $order->id)); ?>" 
                                   class="inline-flex items-center bg-purple-600 hover:bg-purple-700 text-white font-semibold px-4 py-2 rounded-xl shadow-md transition duration-150 gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                    Chỉnh sửa đơn hàng
                                </a>
                            <?php endif; ?>

                            <!-- Enhanced status badge -->
                            <div class="flex items-center gap-2 px-4 py-2 rounded-full 
                                <?php if((int)$order->status === 0): ?>
                                    bg-gray-100 text-gray-700 border border-gray-200
                                <?php elseif((int)$order->status === 1): ?>
                                    bg-yellow-100 text-yellow-700 border border-yellow-200
                                <?php elseif((int)$order->status === 2): ?>
                                    bg-blue-100 text-blue-700 border border-blue-200
                                <?php elseif((int)$order->status === 3): ?>
                                    bg-green-100 text-green-700 border border-green-200
                                <?php elseif((int)$order->status === 4): ?>
                                    bg-red-100 text-red-700 border border-red-200
                                <?php elseif((int)$order->status === 5): ?>
                                    bg-purple-100 text-purple-700 border border-purple-200
                                <?php else: ?>
                                    bg-gray-100 text-gray-700 border border-gray-200
                                <?php endif; ?>">
                            <?php if((int)$order->status === 0): ?>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                </svg>
                                <span class="font-semibold text-sm">Chờ xác nhận</span>
                            <?php elseif((int)$order->status === 1): ?>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                                <span class="font-semibold text-sm">Đã xác nhận</span>
                            <?php elseif((int)$order->status === 2): ?>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/>
                                    <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM6.5 6a.5.5 0 000 1h7a.5.5 0 000-1h-7z"/>
                                </svg>
                                <span class="font-semibold text-sm">Đang giao</span>
                            <?php elseif((int)$order->status === 3): ?>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                                <span class="font-semibold text-sm">Đã giao</span>
                            <?php elseif((int)$order->status === 4): ?>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                                <span class="font-semibold text-sm">Đã hủy</span>
                            <?php elseif((int)$order->status === 5): ?>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd"/>
                                </svg>
                                <span class="font-semibold text-sm">Hoàn hàng</span>
                            <?php else: ?>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-1a1 1 0 011-1 1 1 0 100-2zm0 8a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                                </svg>
                                <span class="font-semibold text-sm">Không xác định</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid lg:grid-cols-3 gap-6">
                <!-- Products Section -->
                <div class="lg:col-span-2">
                    <!-- Enhanced products card with stronger blue theme -->
                    <div class="backdrop-blur-md bg-white/95 border border-blue-200/30 shadow-xl rounded-2xl overflow-hidden">
                        <div class="px-6 py-4 border-b border-blue-100/50 bg-blue-50/30">
                            <div class="flex items-center gap-3">
                                <!-- Larger, more prominent blue icon -->
                                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center shadow-md">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                    </svg>
                                </div>
                                <h2 class="text-lg font-semibold text-slate-900">Sản phẩm đã đặt</h2>
                            </div>
                        </div>
                        <div class="p-6 space-y-4">
                            <?php $__currentLoopData = $order->details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <!-- Cleaner product item design -->
                                <div class="flex items-center gap-4 p-4 bg-slate-50/80 rounded-xl border border-slate-200/50">
                                    <div class="w-16 h-16 bg-white rounded-lg flex items-center justify-center shadow-sm border border-slate-200/50">
                                        <img src="<?php echo e(asset('images/product/' . ($d->product->thumbnail ?? '20240127053617.png'))); ?>" 
                                             class="object-contain w-12 h-12 rounded-lg" />
                                    </div>
                                    <div class="flex-1">
                                        <div class="font-semibold text-slate-900 mb-1"><?php echo e($d->product->name ?? ('SP#'.$d->product_id)); ?></div>
                                        <?php if(!empty($d->variant)): ?>
                                            <div class="text-sm text-slate-600 mb-1">Dung tích: <?php echo e($d->variant); ?></div>
                                        <?php endif; ?>
                                        <div class="text-sm text-slate-600">Số lượng: <?php echo e($d->qty); ?></div>
                                    </div>
                                    <div class="text-right">
                                        <div class="font-bold text-lg text-slate-900"><?php echo e(number_format($d->price * $d->qty)); ?> đ</div>
                                        <div class="text-sm text-slate-600"><?php echo e(number_format($d->price)); ?> đ/sản phẩm</div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Order Summary -->
                    <!-- Enhanced blue themed summary card -->
                    <div class="backdrop-blur-md bg-white/95 border border-blue-200/30 shadow-xl rounded-2xl overflow-hidden">
                        <div class="px-6 py-4 border-b border-blue-100/50 bg-blue-50/30">
                            <div class="flex items-center gap-3">
                                <!-- Larger blue icon -->
                                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center shadow-md">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                                    </svg>
                                </div>
                                <h2 class="text-lg font-semibold text-slate-900">Tóm tắt đơn hàng</h2>
                            </div>
                        </div>
                        <div class="p-6 space-y-3">
                            <div class="flex justify-between items-center">
                                <span class="text-slate-600">Tạm tính:</span> 
                                <span class="font-semibold text-slate-900"><?php echo e(number_format($order->subtotal)); ?> đ</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-slate-600">Phí vận chuyển:</span> 
                                <span class="font-semibold text-slate-900"><?php echo e(number_format($order->shipping)); ?> đ</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-slate-600">Hình thức thanh toán:</span>
                                <span class="font-semibold text-slate-900"><?php echo e($order->payment === 'vnpay' ? 'VNPay' : 'Tiền mặt (COD)'); ?></span>
                            </div>
                            <div class="border-t border-slate-200 pt-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-lg font-bold text-slate-900">Tổng cộng:</span> 
                                    <!-- Blue gradient text instead of green -->
                                    <span class="text-xl font-bold text-blue-600"><?php echo e(number_format($order->total)); ?> đ</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Shipping Information -->
                    <!-- Enhanced blue themed shipping card -->
                    <div class="backdrop-blur-md bg-white/95 border border-blue-200/30 shadow-xl rounded-2xl overflow-hidden">
                        <div class="px-6 py-4 border-b border-blue-100/50 bg-blue-50/30">
                            <div class="flex items-center gap-3">
                                <!-- Larger blue icon -->
                                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center shadow-md">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </div>
                                <h2 class="text-lg font-semibold text-slate-900">Thông tin giao hàng</h2>
                            </div>
                        </div>
                        <div class="p-6 space-y-4">
                            <div class="flex items-center gap-3">
                                <!-- Enhanced contact info icons with blue theme -->
                                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <span class="font-semibold text-slate-900"><?php echo e($order->name); ?></span>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                </div>
                                <span class="text-slate-700"><?php echo e($order->phone); ?></span>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <span class="text-slate-700"><?php echo e($order->email); ?></span>
                            </div>
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mt-0.5">
                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </div>
                                <span class="text-slate-700 leading-relaxed"><?php echo e($order->address); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Show success message if redirected from successful checkout
        <?php if(session('success')): ?>
            Swal.fire({
                icon: 'success',
                title: 'Thanh toán thành công!',
                text: '<?php echo e(session("success")); ?>',
                confirmButtonText: 'Tuyệt vời!',
                confirmButtonColor: '#10b981'
            });
        <?php endif; ?>
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d)): ?>
<?php $component = $__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d; ?>
<?php unset($__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d); ?>
<?php endif; ?>
<?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/frontend/orders/show.blade.php ENDPATH**/ ?>