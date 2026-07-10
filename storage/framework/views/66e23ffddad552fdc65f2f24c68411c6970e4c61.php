<nav class="flex justify-between  items-center bg-white shadow-sm">
    <ul class="flex items-center space-x-6">
        <?php $__currentLoopData = $menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menuitem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                \Log::info('Menu item:', ['item' => $menuitem->toArray()]);
            ?>
            <?php if (isset($component)) { $__componentOriginalfc2b15b234bb6333554d18dc3f5b2d49f05e6ffa = $component; } ?>
<?php $component = App\View\Components\SubMainMenu::resolve(['menuitem' => $menuitem] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('sub-main-menu'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\SubMainMenu::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalfc2b15b234bb6333554d18dc3f5b2d49f05e6ffa)): ?>
<?php $component = $__componentOriginalfc2b15b234bb6333554d18dc3f5b2d49f05e6ffa; ?>
<?php unset($__componentOriginalfc2b15b234bb6333554d18dc3f5b2d49f05e6ffa); ?>
<?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
    
    <!-- Mobile menu button -->
    <div class="md:hidden visible text-gray-800 p-4 hover:text-gray-600 cursor-pointer">
        <i class="fa-solid fa-bars-staggered text-xl"></i>
    </div>
</nav>

<?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/components/main-menu.blade.php ENDPATH**/ ?>