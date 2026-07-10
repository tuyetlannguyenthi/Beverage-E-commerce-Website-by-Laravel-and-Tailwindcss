<div>
    <?php if(count($menus) > 0): ?>
        <li class="relative group">
            <a class="text-gray-800 hover:text-gray-600 inline-block px-4 py-3 text-[17px] font-semibold uppercase tracking-wider whitespace-nowrap" 
               href="<?php echo e(url($menu->link)); ?>">
                <?php echo e($menu->name); ?>

            </a>
            <ul class="transition-all duration-700 ease-in-out absolute invisible opacity-0 group-hover:visible group-hover:opacity-100 bg-white shadow-lg min-w-[220px] z-50">
                <?php $__currentLoopData = $menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="group">
                        <a class="text-gray-600 hover:text-gray-800 hover:bg-gray-50 block px-4 py-3 text-[17px] font-medium capitalize transition-colors duration-200" 
                           href="<?php echo e(url($item->link)); ?>">
                            <?php echo e($item->name); ?>

                        </a>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </li>
    <?php else: ?>
        <li class="relative group">
            <a class="text-gray-800 hover:text-gray-600 inline-block px-4 py-3 text-[16px] font-semibold uppercase tracking-wider whitespace-nowrap" 
               href="<?php echo e(url($menu->link)); ?>">
                <?php echo e($menu->name); ?>

            </a>
        </li>
    <?php endif; ?>
</div><?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/components/sub-main-menu.blade.php ENDPATH**/ ?>