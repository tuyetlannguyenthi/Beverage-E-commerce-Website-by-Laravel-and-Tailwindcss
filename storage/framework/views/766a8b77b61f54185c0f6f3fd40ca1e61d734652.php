<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps([
    'html' => '',
    'variant' => 'default',
    'emptyText' => 'Chưa có nội dung.',
]) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps([
    'html' => '',
    'variant' => 'default',
    'emptyText' => 'Chưa có nội dung.',
]); ?>
<?php foreach (array_filter(([
    'html' => '',
    'variant' => 'default',
    'emptyText' => 'Chưa có nội dung.',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>

<?php
    // Strip out keywords section so it doesn't show in content
    $cleanHtml = preg_replace('/<p[^>]*>🔍\s*TỪ\s*KHÓA\s*LIÊN\s*QUAN\s*.+?<\/p>/ui', '', $html ?? '');
    $hasContent = trim(strip_tags($cleanHtml)) !== '';
    $class = 'product-rich-content product-rich-content--' . $variant;
?>

<?php if($hasContent): ?>
    <div <?php echo e($attributes->merge(['class' => $class])); ?>>
        <?php echo $cleanHtml; ?>

    </div>
<?php else: ?>
    <p <?php echo e($attributes->merge(['class' => 'text-muted fst-italic small mb-0'])); ?>><?php echo e($emptyText); ?></p>
<?php endif; ?>
<?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/components/product-rich-content.blade.php ENDPATH**/ ?>