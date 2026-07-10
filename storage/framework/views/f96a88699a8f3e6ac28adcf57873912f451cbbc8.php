<?php $__currentLoopData = $categorys; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $categoryitem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php
        $categoryid = $categoryitem->id;
    ?>
    <div class="mb-6">
        <div class="rounded-2xl bg-white ring-1 ring-gray-200 p-5">
            <h3 class="text-lg md:text-xl font-bold text-gray-900 tracking-wide mb-4"><?php echo e(mb_convert_case($categoryitem->name, MB_CASE_TITLE, 'UTF-8')); ?></h3>
            <div class="pl-1">
                <?php if (isset($component)) { $__componentOriginal63e00914a23a323d62ae316380e28aa78b83dec8 = $component; } ?>
<?php $component = App\View\Components\SubListCategory::resolve(['categoryid' => $categoryid] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('sub-list-category'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\SubListCategory::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal63e00914a23a323d62ae316380e28aa78b83dec8)): ?>
<?php $component = $__componentOriginal63e00914a23a323d62ae316380e28aa78b83dec8; ?>
<?php unset($__componentOriginal63e00914a23a323d62ae316380e28aa78b83dec8); ?>
<?php endif; ?>
            </div>
        </div>
    </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> <?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/components/home-list-category.blade.php ENDPATH**/ ?>