<?php if (isset($component)) { $__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d = $component; } ?>
<?php $component = App\View\Components\LayoutSite::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('layout-site'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\LayoutSite::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>

<?php
$about = [
    'title' => 'Giới thiệu',
    'intro' => 'LanShop – Niềm vui giải khát tươi mát trong từng ngụm nước. Bắt đầu từ 2020, LanShop mang đến trải nghiệm nước giải khát chất lượng, an toàn và thơm ngon cho mọi khách hàng.',
    'description' => 'Qua hơn 4 năm hoạt động, LanShop đã phát triển nhờ đam mê mang đến những sản phẩm nước giải khát đa dạng: từ nước ngọt truyền thống đến nước trái cây tươi nguyên chất. Chúng tôi hợp tác trực tiếp với nhà cung cấp uy tín, đảm bảo quy trình kiểm soát chất lượng nghiêm ngặt, để mỗi đơn hàng đến tay khách hàng luôn tươi ngon và an toàn.',
    'image' => asset('images/banner/gt.png'),
];

$reasons = [
    ['emoji' => '🛡️', 'title' => 'Chính hãng 100%', 'desc' => 'Cam kết nguồn gốc minh bạch, hóa đơn – tem kiểm định rõ ràng.'],
    ['emoji' => '🚚', 'title' => 'Giao nhanh – an toàn', 'desc' => 'Đóng gói chống sốc, theo dõi vận chuyển chủ động đến khi nhận hàng.'],
    ['emoji' => '🎧', 'title' => 'Tư vấn tận tâm', 'desc' => 'Đội ngũ giàu kinh nghiệm đồng hành chọn loại phù hợp cho từng sự kiện.'],
    ['emoji' => '🏷️', 'title' => 'Giá hợp lý', 'desc' => 'Đa dạng phân khúc – ưu đãi tốt, quà tặng theo mùa.'],
];

$stats = [
    ['value' => '7+', 'label' => 'Năm đồng hành'],
    ['value' => '10K+', 'label' => 'Khách hàng tin dùng'],
    ['value' => '800+', 'label' => 'Loại nước giải khát'],
];
?>


<section class="bg-gradient-to-b from-white to-gray-50">
    <div class="container mx-auto max-w-7xl px-4 py-12 md:py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-center">
            <div>
                <h1 class="text-3xl md:text-5xl font-extrabold text-gray-900 tracking-tight mb-4"><?php echo e($about['title']); ?></h1>
                <p class="text-lg text-gray-700 leading-relaxed mb-4"><?php echo e($about['intro']); ?></p>
                <p class="text-gray-600 leading-relaxed"><?php echo e($about['description']); ?></p>
            </div>
            <div class="relative rounded-2xl overflow-hidden shadow-lg ring-1 ring-gray-200">
                <img src="<?php echo e($about['image']); ?>" alt="LanShop – nước giải khát" class="w-full h-[320px] md:h-[420px] object-cover select-none">
            </div>
        </div>
    </div>
</section>


<section class="bg-white">
    <div class="container mx-auto max-w-7xl px-4 py-10 md:py-14">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-900 text-center mb-8">Tại sao nên chọn chúng tôi?</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php $__currentLoopData = $reasons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="rounded-2xl bg-gray-50 p-6 hover:-translate-y-1 hover:shadow-lg transition-all duration-300">
                    <div class="h-11 w-11 grid place-items-center rounded-xl bg-green-100 text-2xl mb-4">
                        <?php echo e($item['emoji']); ?>

                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-1"><?php echo e($item['title']); ?></h3>
                    <p class="text-gray-600 text-sm leading-relaxed"><?php echo e($item['desc']); ?></p>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>


<section class="bg-gray-50">
    <div class="container mx-auto max-w-7xl px-4 py-10">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <?php $__currentLoopData = $stats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="rounded-2xl bg-white ring-1 ring-gray-100 p-6 text-center">
                    <div class="text-3xl md:text-4xl font-extrabold text-gray-900"><?php echo e($s['value']); ?></div>
                    <div class="mt-1 text-gray-600"><?php echo e($s['label']); ?></div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>


<section class="bg-white">
    <div class="container mx-auto max-w-7xl px-4 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-2 rounded-2xl ring-1 ring-gray-200 p-6 md:p-8">
                <h3 class="text-xl font-bold text-gray-900 mb-4">Cam kết của LanShop</h3>
                <ul class="space-y-3 text-gray-700">
                    <li class="flex items-start gap-3">
                        <span class="text-emerald-600 mt-1">✔️</span>
                        <span>Hàng chính hãng 100%, đổi trả khi phát hiện sai khác nguồn gốc.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-emerald-600 mt-1">✔️</span>
                        <span>Tư vấn theo nhu cầu: party, du lịch, lễ hội.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-emerald-600 mt-1">✔️</span>
                        <span>Bảo hành và hướng dẫn bảo quản chi tiết.</span>
                    </li>
                </ul>
            </div>

            
            <div class="rounded-2xl bg-blue-100 text-gray-800 p-6 md:p-8">
                <h3 class="text-xl font-bold mb-2">Liên hệ</h3>
                <p class="text-gray-700 mb-5">Cần tư vấn nhanh? Đội ngũ LanShop luôn sẵn sàng hỗ trợ.</p>
                <div class="space-y-3 text-sm">
                    <div class="flex items-center gap-3">
                        <span class="text-xl">🏠</span>
                        <span>Phường Tân Biên, Biên Hòa, Đồng Nai</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-xl">📞</span>
                        <a href="tel:0384557648" class="hover:underline">0384557648</a>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-xl">📧</span>
                        <a href="mailto:nguyenthituyetlan@LanShop.vn" class="hover:underline">nguyenthituyetlan@LanShop.vn</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d)): ?>
<?php $component = $__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d; ?>
<?php unset($__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d); ?>
<?php endif; ?>
<?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/frontend/introduce.blade.php ENDPATH**/ ?>