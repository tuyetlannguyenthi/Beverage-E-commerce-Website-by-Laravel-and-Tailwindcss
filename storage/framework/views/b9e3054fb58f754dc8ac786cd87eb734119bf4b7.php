<ul class="list-none space-y-2">
    <?php $__empty_1 = true; $__currentLoopData = $category_list ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <li>
            <a href="<?php echo e(route('site.product.category', ['slug' => $item->slug])); ?>" 
               class="group flex items-center gap-3 text-gray-800 hover:text-gray-900 transition-colors">
                
                
                <span class="text-[17px] md:text-lg font-semibold"><?php echo e($item->name); ?></span>
            </a>
        </li>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="text-gray-500">Không có danh mục nào</p>
    <?php endif; ?>
</ul>
<?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/components/sub-list-category.blade.php ENDPATH**/ ?>