<div class="brand-section">
    <div class="flex items-center justify-between mb-8">
        <h2 class="text-2xl font-black text-slate-900 tracking-tight">Thương hiệu đối tác</h2>
        <a href="<?php echo e(route('site.product.brands')); ?>" class="text-sm font-bold uppercase tracking-widest text-slate-400 hover:text-black transition-colors">
            Xem tất cả <i class="fa-solid fa-arrow-right ml-1"></i>
        </a>
    </div>
    
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6">
        <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branditem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('site.product.brand', ['slug' => $branditem->slug ?: $branditem->id])); ?>" 
               class="group relative aspect-[3/2] flex items-center justify-center p-6 bg-white rounded-2xl border border-slate-100 hover:border-black hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                <?php if($branditem->image): ?>
                    <img src="<?php echo e(asset('images/brand/' . $branditem->image)); ?>" 
                         alt="<?php echo e($branditem->name); ?>" 
                         class="max-h-full max-w-full object-contain grayscale group-hover:grayscale-0 transition-all duration-500">
                <?php else: ?>
                    <span class="text-sm font-bold text-slate-400 group-hover:text-black transition-colors"><?php echo e($branditem->name); ?></span>
                <?php endif; ?>
                
                <div class="absolute bottom-2 left-1/2 -translate-x-1/2 opacity-0 group-hover:opacity-100 transition-opacity">
                    <span class="text-[10px] font-bold uppercase tracking-tighter text-slate-900"><?php echo e($branditem->name); ?></span>
                </div>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
<?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/components/home-list-brand.blade.php ENDPATH**/ ?>