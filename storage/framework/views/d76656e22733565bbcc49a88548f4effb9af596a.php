<?php if($paginator->hasPages()): ?>
<nav class="flex items-center justify-center mt-8">
    <ul class="flex items-center gap-2">

        
        <?php if($paginator->onFirstPage()): ?>
            <li>
                <span class="w-10 h-10 flex items-center justify-center rounded-lg bg-gray-100 text-gray-400 cursor-not-allowed">
                    ‹
                </span>
            </li>
        <?php else: ?>
            <li>
                <a href="<?php echo e($paginator->previousPageUrl()); ?>"
                   class="w-10 h-10 flex items-center justify-center rounded-lg bg-white border border-gray-200 hover:bg-orange-500 hover:text-white transition">
                    ‹
                </a>
            </li>
        <?php endif; ?>

        
        <?php $__currentLoopData = $elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

            
            <?php if(is_string($element)): ?>
                <li>
                    <span class="w-10 h-10 flex items-center justify-center text-gray-400">
                        <?php echo e($element); ?>

                    </span>
                </li>
            <?php endif; ?>

            
            <?php if(is_array($element)): ?>
                <?php $__currentLoopData = $element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($page == $paginator->currentPage()): ?>
                        <li>
                            <span class="w-10 h-10 flex items-center justify-center rounded-lg bg-orange-500 text-white font-bold shadow-md">
                                <?php echo e($page); ?>

                            </span>
                        </li>
                    <?php else: ?>
                        <li>
                            <a href="<?php echo e($url); ?>"
                               class="w-10 h-10 flex items-center justify-center rounded-lg bg-white border border-gray-200 hover:bg-orange-500 hover:text-white transition">
                                <?php echo e($page); ?>

                            </a>
                        </li>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        
        <?php if($paginator->hasMorePages()): ?>
            <li>
                <a href="<?php echo e($paginator->nextPageUrl()); ?>"
                   class="w-10 h-10 flex items-center justify-center rounded-lg bg-white border border-gray-200 hover:bg-orange-500 hover:text-white transition">
                    ›
                </a>
            </li>
        <?php else: ?>
            <li>
                <span class="w-10 h-10 flex items-center justify-center rounded-lg bg-gray-100 text-gray-400 cursor-not-allowed">
                    ›
                </span>
            </li>
        <?php endif; ?>

    </ul>
</nav>
<?php endif; ?>














 
  
 
 
 <?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/vendor/pagination/tailwind.blade.php ENDPATH**/ ?>