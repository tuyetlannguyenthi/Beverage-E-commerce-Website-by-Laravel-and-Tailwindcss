<?php if (isset($component)) { $__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d = $component; } ?>
<?php $component = App\View\Components\LayoutSite::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('layout-site'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\LayoutSite::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;800;900&display=swap"
        rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: radial-gradient(circle at top, #ffffff, #f8fafc);
        }

        /* Glass effect */
        .glass {
            backdrop-filter: blur(20px);
            background: rgba(255, 255, 255, 0.7);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        /* Premium shadow */
        .shadow-soft {
            box-shadow: 0 20px 60px -10px rgba(0, 0, 0, 0.08);
        }

        /* Search */
        .search-container {
            transition: all 0.35s ease;
            border-bottom: 1px solid #e2e8f0;
        }

        .search-container:focus-within {
            border-color: #000;
            box-shadow: 0 25px 65px -15px rgba(2, 132, 199, 0.08);
        }
    </style>

    <!-- HERO -->
    <section class="pt-24 pb-20 text-center relative overflow-hidden">
        <!-- Background glow -->
        <div class="absolute inset-0 -z-10">
            <div
                class="absolute w-[600px] h-[600px] bg-cyan-100/40 blur-[130px] top-[-250px] left-1/2 -translate-x-1/2 opacity-60">
            </div>
        </div>

        <div class="max-w-4xl mx-auto px-6">
            <span
                class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-sky-50 text-sky-600 border border-sky-100/50 text-[10px] uppercase tracking-widest font-bold mb-6 animate-pulse">
                <i class="fa-solid fa-snowflake"></i> Premium Beverage Experience
            </span>

            <h1 class="text-5xl md:text-7xl font-extrabold text-slate-900 tracking-tight leading-tight uppercase">
                Đập tan cơn khát với <br />
                <span class="bg-gradient-to-r from-sky-500 via-cyan-500 to-blue-600 bg-clip-text text-transparent">Hương
                    Vị Mát Lạnh</span>
            </h1>
            <p class="text-sm md:text-base text-slate-500 max-w-xl mx-auto mt-6">
                Tuyển chọn những dòng nước giải khát thuần khiết nhất từ các thương hiệu hàng đầu thế giới. Giao hàng
                siêu tốc độ - mát lạnh tận tay.
            </p>
        </div>
    </section>
    <!-- SLIDER -->
    <section class="mb-24 px-4 md:px-10">
        <div class="max-w-[1500px] mx-auto rounded-[2.5rem] overflow-hidden shadow-soft">
            <?php if (isset($component)) { $__componentOriginal33c900b9240952c0b7e101533cd5a86d4882c73d = $component; } ?>
<?php $component = App\View\Components\MainSlideshow::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('main-slideshow'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\MainSlideshow::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal33c900b9240952c0b7e101533cd5a86d4882c73d)): ?>
<?php $component = $__componentOriginal33c900b9240952c0b7e101533cd5a86d4882c73d; ?>
<?php unset($__componentOriginal33c900b9240952c0b7e101533cd5a86d4882c73d); ?>
<?php endif; ?>
        </div>
    </section>
    <!-- FEATURE ICONS (below banner) -->
    <section class="mb-8">
        <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.feature-icons','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('feature-icons'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
    </section>
    
   <?php
       $subcategories = \App\Models\Category::whereNotNull('parent_id')
           ->where('parent_id', '!=', 0)
           ->where('status', 1)
           ->take(12)
           ->get();
   ?>
   
   <?php if($subcategories->count() > 0): ?>
    <section class="py-16 bg-slate-50/60">
        <div class="max-w-[1500px] mx-auto px-4">
            
            <div class="text-center mb-12">
                <span class="inline-block text-[11px] uppercase tracking-[0.25em] text-sky-600 font-bold px-3 py-1 bg-sky-100/80 rounded-full mb-3">
                    Thưởng thức sảng khoái
                </span>
                <h2 class="text-2xl md:text-3xl font-black text-slate-800 tracking-tight uppercase mb-3">
                    Danh Mục Nổi Bật
                </h2>
                <div class="w-12 h-1 bg-sky-500 mx-auto rounded-full mb-4"></div>
                <p class="text-sm text-slate-500 max-w-xl mx-auto font-medium">
                    Chọn các dòng nước uống thơm ngon giúp bạn phục hồi năng lượng tức thì.
                </p>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-5 justify-items-center">
                <?php $__currentLoopData = $subcategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('site.product.category.nested', ['parentSlug' => $category->slug])); ?>"
                        class="group flex flex-col items-center bg-white p-5 rounded-2xl border border-slate-100 shadow-sm hover:shadow-xl hover:border-sky-200 hover:-translate-y-1.5 transition-all duration-300 w-full">
                        
                        <div class="w-24 h-24 md:w-28 md:h-28 rounded-full bg-slate-50 flex items-center justify-center overflow-hidden mb-4 p-2 group-hover:scale-105 transition-transform duration-300">
                            <?php if($category->image): ?>
                                <img src="<?php echo e(asset('images/category/' . $category->image)); ?>"
                                    alt="<?php echo e($category->name); ?>"
                                    class="w-full h-full object-contain mix-blend-multiply">
                            <?php else: ?>
                                <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 002-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            <?php endif; ?>
                        </div>

                        <div class="text-center w-full flex-1 flex flex-col justify-between">
                            <h3 class="text-slate-700 font-bold text-sm md:text-base group-hover:text-sky-600 transition-colors line-clamp-2 px-1">
                                <?php echo e($category->name); ?>

                            </h3>
                            
                            <span class="mt-2 text-[11px] font-semibold text-sky-500 opacity-0 group-hover:opacity-100 group-hover:translate-y-0 translate-y-1 transition-all duration-300 flex items-center justify-center gap-1">
                                Xem ngay
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </span>
                        </div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

        </div>
    </section>
<?php endif; ?>



    <!-- SALE -->
    <section class="py-16 bg-[#f0f9ff]/30">
        <div class="container mx-auto px-4">
            <div class="ice-glass rounded-[2.5rem] p-10 md:p-14 shadow-soft relative overflow-hidden">
                <!-- Cool accent line -->
                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-sky-400 via-cyan-400 to-blue-400">
                </div>
                <?php if (isset($component)) { $__componentOriginal6a0e2f60ac6df321c67af6c999258851e4454333 = $component; } ?>
<?php $component = App\View\Components\ProductSale::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('product-sale'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\ProductSale::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6a0e2f60ac6df321c67af6c999258851e4454333)): ?>
<?php $component = $__componentOriginal6a0e2f60ac6df321c67af6c999258851e4454333; ?>
<?php unset($__componentOriginal6a0e2f60ac6df321c67af6c999258851e4454333); ?>
<?php endif; ?>
            </div>
        </div>
    </section>

    <!-- NEW PRODUCT -->
    <section class="py-24 bg-white">
        <div class="container mx-auto px-4">
            <div class="ice-glass rounded-[2.5rem] p-10 md:p-14 shadow-soft relative overflow-hidden">
                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-cyan-400 via-sky-400 to-blue-400">
                </div>
                <?php if (isset($component)) { $__componentOriginal3601045550e43d83eb6d230bf06d7c38b66c6676 = $component; } ?>
<?php $component = App\View\Components\ProductNew::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('product-new'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\ProductNew::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3601045550e43d83eb6d230bf06d7c38b66c6676)): ?>
<?php $component = $__componentOriginal3601045550e43d83eb6d230bf06d7c38b66c6676; ?>
<?php unset($__componentOriginal3601045550e43d83eb6d230bf06d7c38b66c6676); ?>
<?php endif; ?>
            </div>
        </div>
    </section>

    <!-- SUGGESTION TODAY -->
    <section class="mb-12">
        <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.suggestion-today','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('suggestion-today'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
    </section>

    <!-- CATEGORY BLOCKS -->
    <?php if(isset($categoryBlocks)): ?>
        <?php $__currentLoopData = $categoryBlocks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $block): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if(count($block['products']) > 0): ?>
                <section class="py-12 bg-white">
                    <div class="container mx-auto px-4">
                        <div class="ice-glass rounded-[2.5rem] p-10 md:p-12 shadow-soft relative overflow-hidden">
                            <div class="absolute top-0 left-0 right-0 h-[3px] bg-gradient-to-r from-sky-300 to-cyan-300"></div>
                            <div class="flex justify-between items-center mb-8 flex-wrap gap-4">
                                <div>
                                    <span class="text-xs uppercase tracking-widest text-sky-500 font-bold">Danh mục nước uống</span>
                                    <h2 class="text-2xl md:text-3xl font-extrabold text-slate-800 mt-1 uppercase">
                                        <?php echo e($block['category']->name); ?></h2>
                                </div>
                                <a href="<?php echo e(route('site.product.category.nested', ['parentSlug' => $block['category']->slug])); ?>"
                                    class="group flex items-center gap-1.5 text-xs font-bold text-sky-600 hover:text-sky-700 transition-colors uppercase tracking-widest">
                                    Xem tất cả
                                    <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                                <?php $__currentLoopData = $block['products']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php echo $__env->make('frontend.components.product-card', ['product' => $product], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    </div>
                </section>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>

    <!-- LATEST BLOG POSTS -->
    <?php if(isset($latestPosts) && count($latestPosts) > 0): ?>
        <section class="py-20 bg-[#f0f9ff]/30 border-t border-sky-100/50">
            <div class="container mx-auto px-4">
                <div class="text-center mb-12">
                    <span class="text-xs uppercase tracking-[0.3em] text-sky-500 font-bold">Góc Tin Tức & Giải Nhiệt</span>
                    <h2 class="text-2xl md:text-3xl font-extrabold text-slate-800 mt-2 uppercase">Bài Viết Mới Nhất</h2>
                    <p class="text-xs text-slate-400 mt-2">Cập nhật xu hướng ẩm thực giải khát và lối sống sảng khoái lành
                        mạnh.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <?php $__currentLoopData = $latestPosts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <article
                            class="ice-cube-blog rounded-3xl overflow-hidden flex flex-col h-full border border-sky-100/20">
                            <div class="h-48 overflow-hidden relative group">
                                <img src="<?php echo e(asset('images/post/' . ($post->thumbnail ?? 'default.png'))); ?>"
                                    alt="<?php echo e($post->title); ?>"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 bg-sky-50/50">
                                <span
                                    class="absolute top-4 left-4 bg-sky-500/90 backdrop-blur-sm text-white text-[9px] font-bold uppercase tracking-wider px-3 py-1 rounded-full shadow-sm">
                                    <?php echo e($post->topic->name ?? 'Giải khát'); ?>

                                </span>
                            </div>
                            <div class="p-6 flex flex-col flex-1 bg-white/40">
                                <div
                                    class="flex items-center text-[9px] text-slate-400 font-bold uppercase tracking-wider mb-2">
                                    <i class="fa-regular fa-calendar mr-1.5 text-sky-400"></i>
                                    <?php echo e($post->created_at->format('d/m/Y')); ?>

                                </div>
                                <h3
                                    class="text-sm font-bold text-slate-800 line-clamp-2 hover:text-sky-500 transition-colors uppercase leading-snug mb-3">
                                    <a href="<?php echo e(route('site.post.detail', $post->slug)); ?>"><?php echo e($post->title); ?></a>
                                </h3>
                                <p class="text-xs text-slate-500 line-clamp-3 mb-6 leading-relaxed"><?php echo e($post->description); ?></p>
                                <div class="mt-auto pt-4 border-t border-sky-100/30">
                                    <a href="<?php echo e(route('site.post.detail', $post->slug)); ?>"
                                        class="group inline-flex items-center gap-1 text-[11px] font-bold text-sky-600 hover:text-sky-700 transition-colors uppercase tracking-widest">
                                        Đọc tiếp
                                        <svg class="w-3.5 h-3.5 transform group-hover:translate-x-1 transition-transform"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                d="M9 5l7 7-7 7" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
    <!-- BRANDS -->
    <section class="py-20 bg-[#f0f9ff]/30">
        <div class="container mx-auto px-4">
            <?php if (isset($component)) { $__componentOriginal8064c581e1c4531340154cf97977f8ab26960b0d = $component; } ?>
<?php $component = App\View\Components\HomeListBrand::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('home-list-brand'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\HomeListBrand::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8064c581e1c4531340154cf97977f8ab26960b0d)): ?>
<?php $component = $__componentOriginal8064c581e1c4531340154cf97977f8ab26960b0d; ?>
<?php unset($__componentOriginal8064c581e1c4531340154cf97977f8ab26960b0d); ?>
<?php endif; ?>
        </div>
    </section>
    <div class="pb-20"></div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d)): ?>
<?php $component = $__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d; ?>
<?php unset($__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d); ?>
<?php endif; ?><?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/frontend/home.blade.php ENDPATH**/ ?>