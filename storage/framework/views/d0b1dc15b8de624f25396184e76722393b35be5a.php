<?php if (isset($component)) { $__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d = $component; } ?>
<?php $component = App\View\Components\LayoutSite::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('layout-site'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\LayoutSite::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <section class="min-h-screen relative overflow-hidden">
        <!-- Enhanced gradient background with decorative elements -->
        <div class="absolute inset-0 bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100"></div>
        <div class="absolute inset-0 bg-gradient-to-br from-purple-50/30 via-transparent to-pink-50/20"></div>
        
        <!-- Decorative background circles -->
        <div class="absolute top-20 left-10 w-72 h-72 bg-blue-200/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-purple-200/15 rounded-full blur-3xl"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-80 h-80 bg-indigo-200/10 rounded-full blur-3xl"></div>

        <div class="relative z-10 container mx-auto max-w-6xl px-4 py-12">
            <!-- Enhanced header section with better visibility -->
            <div class="mb-12">
            <a href="/" class="inline-flex items-center text-slate-600 hover:text-slate-900 mb-6 font-medium transition-all duration-200 group">
                    <div class="w-8 h-8 rounded-full bg-white/90 backdrop-blur-sm border border-slate-200 flex items-center justify-center mr-3 group-hover:bg-blue-50 transition-all shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                    </div>
                    Quay lại trang chủ
                </a>
                
                <!-- Improved header container with better contrast -->
                <div class="bg-white/90 backdrop-blur-sm border border-white/40 rounded-3xl p-8 shadow-2xl">
                    <h1 class="text-4xl font-black text-slate-900 mb-3 leading-tight">
                        Đơn hàng của bạn
                    </h1>
                    <p class="text-slate-600 font-medium text-lg">Theo dõi và quản lý các đơn hàng của bạn một cách dễ dàng</p>
                </div>
            </div>

            <!-- Enhanced orders list -->
            <div class="space-y-8">
                <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <!-- Improved order card with better button visibility -->
                    <div class="group bg-white/95 backdrop-blur-sm border border-white/50 rounded-3xl shadow-2xl hover:shadow-3xl p-8 transition-all duration-300 hover:scale-[1.02]">
                        <!-- Order header - with box icon -->
                        <div class="flex items-center gap-4 mb-8">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center shadow">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="7" width="18" height="13" rx="2"/>
                                    <path d="M16 3V5a2 2 0 0 0-2-2H10a2 2 0 0 0-2 2v2M3 11h18"/>
                                </svg>
                            </div>
                            <div class="flex-1">
                                
                                <!-- increased spacing and padding around order number -->
                                <div class="text-2xl font-black text-slate-900 mb-2">Đơn hàng #<?php echo e($order->id); ?></div>
                                
                                <div class="flex items-center justify-between">
                                    <div class="text-sm text-gray-500">
                                        Đặt hàng: <?php echo e($order->created_at->format('d/m/Y H:i')); ?>

                                        <span class="mx-2">•</span>
                                        Thanh toán: <span class="font-medium text-slate-700"><?php echo e($order->payment === 'vnpay' ? 'VNPay' : 'COD'); ?></span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <!-- DEBUG -->
                                        <span class="text-xs text-red-500">[<?php echo e(gettype($order->status)); ?>: <?php echo e(var_export($order->status, true)); ?>]</span>
                                        <?php if((int)$order->status === 0): ?>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                <i class="fa-solid fa-clock mr-1"></i>Chờ xác nhận
                                            </span>
                                        <?php elseif((int)$order->status === 1): ?>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                <i class="fa-solid fa-check-circle mr-1"></i>Đã xác nhận
                                            </span>
                                        <?php elseif((int)$order->status === 2): ?>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                <i class="fa-solid fa-truck mr-1"></i>Đang giao
                                            </span>
                                        <?php elseif((int)$order->status === 3): ?>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                <i class="fa-solid fa-house-check mr-1"></i>Đã giao
                                            </span>
                                        <?php elseif((int)$order->status === 4): ?>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                <i class="fa-solid fa-times-circle mr-1"></i>Đã hủy
                                            </span>
                                        <?php elseif((int)$order->status === 5): ?>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                                <i class="fa-solid fa-undo mr-1"></i>Hoàn hàng
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                <i class="fa-solid fa-question mr-1"></i>Không xác định
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Status badge moved to center section for better visibility -->
                        <div class="flex justify-center mb-6">
                            <div class="px-6 py-3 rounded-2xl text-base font-bold flex items-center gap-3 shadow-lg
                                <?php if($order->payment === 'vnpay' && (int)$order->status === 1): ?>
            bg-gradient-to-r from-yellow-100 to-orange-100 text-yellow-800 border-2 border-yellow-200 /* Đang xác nhận cho VNPay */
        <?php elseif((int)$order->status === 0): ?>
            bg-gradient-to-r from-gray-100 to-slate-100 text-gray-800 border-2 border-gray-200
        <?php elseif((int)$order->status === 1): ?>
            bg-gradient-to-r from-yellow-100 to-orange-100 text-yellow-800 border-2 border-yellow-200 /* Đã xác nhận */
        <?php elseif((int)$order->status === 2): ?>
            bg-gradient-to-r from-blue-100 to-cyan-100 text-blue-800 border-2 border-blue-200
        <?php elseif((int)$order->status === 3): ?>
            bg-gradient-to-r from-green-100 to-emerald-100 text-green-800 border-2 border-green-200
        <?php elseif((int)$order->status === 4): ?>
            bg-gradient-to-r from-red-100 to-rose-100 text-red-800 border-2 border-red-200
        <?php elseif((int)$order->status === 5): ?>
            bg-gradient-to-r from-purple-100 to-fuchsia-100 text-purple-800 border-2 border-purple-200
        <?php else: ?>
            bg-gradient-to-r from-gray-100 to-slate-100 text-gray-800 border-2 border-gray-200
        <?php endif; ?>
                            ">
                                <?php if((int)$order->status === 0): ?>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Chờ xác nhận
                                <?php elseif((int)$order->status === 1): ?>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <?php if($order->payment === 'vnpay'): ?> Đang xác nhận <?php else: ?> Đã xác nhận <?php endif; ?>
                                <?php elseif((int)$order->status === 2): ?>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/>
                                        <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM6.5 6a.5.5 0 000 1h7a.5.5 0 000-1h-7z"/>
                                    </svg>
                                    Đang giao
                                <?php elseif((int)$order->status === 3): ?>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                    </svg>
                                    Đã giao
                                <?php elseif((int)$order->status === 4): ?>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                    Đã hủy
                                <?php elseif((int)$order->status === 5): ?>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                    </svg>
                                    Hoàn hàng
                                <?php else: ?>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-1a1 1 0 011-1 1 1 0 100-2zm0 8a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                                    </svg>
                                    Không xác định
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- Enhanced order details grid -->
                        <div class="grid md:grid-cols-2 gap-4 mb-6">
                            <div class="bg-slate-50/80 border border-slate-200/60 rounded-2xl p-4">
                                <div class="flex items-center gap-3 mb-2">
                                    <!-- increased icon size from w-4 h-4 to w-6 h-6 -->
                                    <div class="w-8 h-8 rounded-xl bg-blue-100 flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                        </svg>
                                    </div>
                                    <div class="text-xl font-bold text-slate-700">Sản phẩm</div>
                                    
                                </div>
                                <!-- reduced text size from text-2xl to text-xl -->
                                <div class="text-xl font-black text-slate-900"><?php echo e($order->details_count); ?> sản phẩm</div>
                            </div>
                            
                            <div class="bg-gradient-to-br from-blue-50/80 to-indigo-50/80 border border-blue-200/60 rounded-2xl p-4">
                                <div class="flex items-center gap-3 mb-2">
                                    <!-- increased icon size from w-4 h-4 to w-6 h-6 and container from w-8 h-8 to w-10 h-10 -->
                                    <div class="w-8 h-8 rounded-xl bg-blue-100 flex items-center justify-center">
  <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" fill="none"/>
    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v8m-2-4h4" />
  </svg>
</div>

                                    <div class="text-XL font-bold text-slate-700">Tổng tiền</div>
                                </div>
                                <!-- reduced text size from text-2xl to text-xl -->
                                <div class="text-xl font-black bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">
                                    <?php echo e(number_format($order->total)); ?> đ
                                </div>
                            </div>
                        </div>
                        
                        <!-- Buttons: Chỉnh sửa + Xem chi tiết -->
                        <div class="flex justify-end gap-3">
                            
                            <?php if(($order->payment !== 'vnpay' && (int)$order->status === 0) || ($order->payment === 'vnpay' && (int)$order->status === 1)): ?>
                                <a href="<?php echo e(route('site.orders.edit', $order->id)); ?>"
                                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-purple-600 to-violet-600 hover:from-purple-700 hover:to-violet-700 text-white font-semibold shadow-lg hover:shadow-xl transition-all duration-200 transform hover:scale-105">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                    Chỉnh sửa
                                </a>
                            <?php endif; ?>
                            <a href="<?php echo e(route('site.orders.show', $order->id)); ?>"
                               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold shadow-lg hover:shadow-xl transition-all duration-200 transform hover:scale-105">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                Xem chi tiết
                            </a>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <!-- Enhanced empty state -->
                    <div class="backdrop-blur-sm bg-white/80 border border-white/30 shadow-2xl rounded-3xl p-16 text-center">
                        <div class="w-24 h-24 rounded-3xl bg-gradient-to-br from-blue-100 to-indigo-100 flex items-center justify-center mx-auto mb-6 shadow-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                        </div>
                        <div class="mb-4">
                            <h3 class="text-2xl font-black text-slate-900 mb-2">Chưa có đơn hàng nào</h3>
                            <p class="text-slate-600 font-medium text-lg">Bạn chưa có đơn hàng nào. Hãy khám phá các sản phẩm tuyệt vời của chúng tôi!</p>
                        </div>
                        <a href="/" class="inline-flex items-center gap-3 px-8 py-4 rounded-2xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold shadow-xl hover:shadow-2xl transition-all duration-200 transform hover:scale-105">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                            Bắt đầu mua sắm
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d)): ?>
<?php $component = $__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d; ?>
<?php unset($__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d); ?>
<?php endif; ?>
<?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/frontend/orders/index.blade.php ENDPATH**/ ?>