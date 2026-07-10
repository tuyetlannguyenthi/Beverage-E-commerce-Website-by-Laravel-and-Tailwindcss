<?php if (isset($component)) { $__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d = $component; } ?>
<?php $component = App\View\Components\LayoutSite::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('layout-site'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\LayoutSite::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div class="relative bg-gradient-to-b from-white to-slate-50 pb-12">
        <?php if(!empty($heroImage)): ?>
            <div class="relative">
                <div class="h-44 md:h-56 bg-center bg-cover rounded-b-2xl overflow-hidden" style="background-image: url('<?php echo e(asset($heroImage)); ?>')">
                    <div class="absolute inset-0 bg-black/25"></div>
                    <div class="container mx-auto px-4 relative z-10 py-10">
                        <h1 class="text-3xl md:text-4xl font-extrabold text-white"><?php echo e($title); ?></h1>
                        <?php if(!empty($subtitle)): ?>
                            <p class="text-sm text-white/90 mt-2 max-w-2xl"><?php echo e($subtitle); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="container mx-auto px-4 py-8 text-center">
                <h1 class="text-3xl md:text-4xl font-extrabold"><?php echo e($title); ?></h1>
                <?php if(!empty($subtitle)): ?>
                    <p class="text-sm text-slate-500 mt-2 max-w-2xl mx-auto"><?php echo e($subtitle); ?></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="container mx-auto max-w-7xl px-4 mt-8">
            <?php if(isset($slug) && $slug === 'voucher'): ?>
                <?php
                    $vouchers = \App\Models\Voucher::where('status', 'active')
                        ->where(function($q){ $q->whereNull('expires_at')->orWhere('expires_at', '>', now()); })
                        ->orderBy('expires_at', 'asc')
                        ->take(12)
                        ->get();
                ?>

                <div class="mb-6">
                    <h3 class="text-lg font-extrabold">Mã giảm giá nổi bật</h3>
                    <p class="text-sm text-slate-500">Sưu tập mã giảm giá bạn có thể áp dụng ngay.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 mb-8">
                    <?php $__empty_1 = true; $__currentLoopData = $vouchers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="bg-white border border-slate-100 rounded-xl p-4 shadow-sm flex items-center justify-between">
                            <div>
                                <div class="text-sm font-bold text-slate-800"><?php echo e($v->code); ?></div>
                                <div class="text-xs text-slate-500 mt-1"><?php echo e($v->description ?? ($v->type == 'percent' ? $v->value . '% giảm' : number_format($v->value) . 'đ')); ?></div>
                                <div class="text-[11px] text-slate-400 mt-2">Hạn dùng: <?php echo e($v->expires_at ? $v->expires_at->format('d/m/Y') : 'Không giới hạn'); ?></div>
                            </div>
                            <div class="text-right">
                                <button class="px-3 py-2 rounded-lg bg-sky-600 text-white font-semibold">Sao chép</button>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="col-span-full text-slate-500">Hiện không có mã giảm giá nào.</div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-extrabold">Sản phẩm nổi bật</h2>
                <div>
                    <a href="<?php echo e(url()->current()); ?>?sort=created_at" class="text-sm text-slate-500 hover:text-sky-600">Mới nhất</a>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php echo $__env->make('frontend.components.product-card', ['product' => $product], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col-span-full text-center py-20 bg-white rounded-3xl border border-slate-100">Không có sản phẩm nào.</div>
                <?php endif; ?>
            </div>

            <div class="mt-8 flex justify-center">
                <?php echo e($products->links('vendor.pagination.tailwind')); ?>

            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d)): ?>
<?php $component = $__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d; ?>
<?php unset($__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d); ?>
<?php endif; ?>
<?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/frontend/feature.blade.php ENDPATH**/ ?>