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
        $hasSale = ($product->price_sale ?? 0) > 0;
        $salePercent = $hasSale && ($product->price_buy ?? 0) > 0
            ? max(0, min(100, round(100 - ($product->price_sale / $product->price_buy) * 100)))
            : 0;
        $images = $product->images->count() ? $product->images : collect([(object) ['image' => $product->thumbnail]]);
        $thumbs = $images->take(5);
        $variants = $product->variants;
    ?>

    <style>
        .pd-page {
            background:
                radial-gradient(ellipse 80% 50% at 50% -20%, rgba(56, 189, 248, 0.18), transparent),
                radial-gradient(ellipse 60% 40% at 100% 50%, rgba(20, 184, 166, 0.1), transparent),
                radial-gradient(ellipse 50% 30% at 0% 80%, rgba(14, 165, 233, 0.08), transparent),
                linear-gradient(180deg, #f0fdfa 0%, #f8fafc 40%, #ffffff 100%);
        }
        .pd-card {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 4px 24px -4px rgba(14, 116, 144, 0.08), 0 1px 3px rgba(0, 0, 0, 0.04);
        }
        .pd-gallery-main {
            background: linear-gradient(145deg, #ecfeff 0%, #f0fdfa 50%, #ffffff 100%);
        }
        .pd-price-box {
            background: linear-gradient(135deg, rgba(236, 254, 255, 0.9) 0%, rgba(240, 253, 250, 0.95) 100%);
            border: 1px solid rgba(45, 212, 191, 0.25);
        }
        .pd-section-title {
            position: relative;
            padding-left: 1rem;
        }
        .pd-section-title::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 1.25rem;
            border-radius: 9999px;
            background: linear-gradient(180deg, #06b6d4, #14b8a6);
        }
        .pd-thumb-active {
            border-color: #14b8a6 !important;
            box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.2);
        }
        .pd-stat-pill {
            background: linear-gradient(135deg, rgba(255,255,255,0.95), rgba(240,253,250,0.9));
            border: 1px solid rgba(148, 163, 184, 0.15);
        }
        @keyframes pd-float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
        }
        .pd-float-badge { animation: pd-float 3s ease-in-out infinite; }
    </style>

    <div class="pd-page min-h-screen pb-20 font-sans">
        <div class="container mx-auto max-w-[1280px] px-4 sm:px-6 pt-5 sm:pt-8">

            
            <nav class="mb-6 flex flex-wrap items-center gap-1.5 text-[13px] text-slate-500">
                <a href="<?php echo e(route('site.home')); ?>" class="inline-flex items-center gap-1.5 rounded-full bg-white/70 px-3 py-1.5 font-medium text-slate-600 shadow-sm ring-1 ring-slate-100 transition hover:text-cyan-600 hover:ring-cyan-200">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    LanShop
                </a>
                <svg class="h-3 w-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <?php if(!empty($product->category) && !empty($product->category->slug)): ?>
                    <a href="<?php echo e(route('site.product.category', ['slug' => $product->category->slug])); ?>"
                        class="rounded-full px-3 py-1.5 font-medium transition hover:text-cyan-600"><?php echo e($product->category->name); ?></a>
                    <svg class="h-3 w-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <?php endif; ?>
                <span class="max-w-[220px] truncate rounded-full bg-cyan-50 px-3 py-1.5 font-medium text-cyan-800 sm:max-w-md"><?php echo e($product->name); ?></span>
            </nav>

            
            <div class="pd-card overflow-hidden rounded-[28px]">
                <div class="grid gap-0 lg:grid-cols-12">

                    
                    <div class="border-b border-slate-100/80 p-6 sm:p-8 lg:col-span-5 lg:border-b-0 lg:border-r">
                        <div class="relative">
                            <?php if($hasSale && !$product->has_variants): ?>
                                <div class="pd-float-badge absolute left-4 top-4 z-10 rounded-2xl bg-gradient-to-r from-rose-500 to-pink-500 px-3 py-1.5 text-xs font-black text-white shadow-lg shadow-rose-200">
                                    -<?php echo e($salePercent); ?>%
                                </div>
                            <?php endif; ?>
                            <div class="pd-gallery-main relative aspect-square overflow-hidden rounded-2xl ring-1 ring-cyan-100/60">
                                <img id="mainImage" src="<?php echo e(asset('images/product/' . $thumbs->first()->image)); ?>"
                                    alt="<?php echo e($product->name); ?>"
                                    class="h-full w-full cursor-zoom-in object-contain p-4 transition-transform duration-500 hover:scale-[1.03]">
                            </div>
                        </div>

                        <?php if($thumbs->count() > 1): ?>
                            <div class="mt-4 flex gap-2.5 overflow-x-auto pb-1 scrollbar-none">
                                <?php $__currentLoopData = $thumbs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <button type="button"
                                        class="pd-gallery-thumb aspect-square w-[72px] flex-shrink-0 overflow-hidden rounded-xl border-2 bg-white p-1 transition-all duration-200 hover:border-cyan-400 <?php echo e($index === 0 ? 'pd-thumb-active border-teal-500' : 'border-slate-100'); ?>"
                                        onmouseenter="changeImage(this, '<?php echo e(asset('images/product/' . $img->image)); ?>')">
                                        <img src="<?php echo e(asset('images/product/' . $img->image)); ?>"
                                            class="h-full w-full object-contain" alt="thumbnail">
                                    </button>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php endif; ?>

                        <div class="mt-6 flex items-center justify-center gap-6 border-t border-slate-100 pt-5 text-[13px] text-slate-500">
                            <div class="flex items-center gap-2 transition hover:text-cyan-600">
                                <svg class="h-4 w-4 text-cyan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
                                <span>Chia sẻ</span>
                                <span class="flex gap-1.5">
                                    <i class="fab fa-facebook text-blue-600"></i>
                                    <i class="fab fa-facebook-messenger text-blue-500"></i>
                                </span>
                            </div>
                            <div class="h-4 w-px bg-slate-200"></div>
                            <div class="flex items-center gap-1.5 transition hover:text-rose-500">
                                <svg class="h-4 w-4 fill-rose-400 text-rose-400" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/></svg>
                                <span>Yêu thích (<?php echo e($reviewsCount); ?>)</span>
                            </div>
                        </div>
                    </div>

                    
                    <div class="flex flex-col p-6 sm:p-8 lg:col-span-7">
                        
                        <div class="mb-3 flex flex-wrap items-center gap-2">
                            <?php if(!empty($product->brand)): ?>
                                <span class="rounded-full bg-gradient-to-r from-cyan-500 to-teal-500 px-3 py-0.5 text-[11px] font-bold uppercase tracking-wider text-white shadow-sm">
                                    <?php echo e(\Illuminate\Support\Str::ucfirst($product->brand->name)); ?>

                                </span>
                            <?php endif; ?>
                            <?php if(!empty($product->category)): ?>
                                <span class="rounded-full bg-slate-100 px-3 py-0.5 text-[11px] font-semibold text-slate-600">
                                    <?php echo e($product->category->name); ?>

                                </span>
                            <?php endif; ?>
                            <span class="rounded-full bg-amber-50 px-3 py-0.5 text-[11px] font-semibold text-amber-700 ring-1 ring-amber-100">
                                ★ <?php echo e($avgRating); ?> / 5
                            </span>
                        </div>

                        <h1 class="text-xl font-extrabold leading-snug tracking-tight text-slate-900 sm:text-2xl lg:text-[1.65rem]">
                            <?php echo e($product->name); ?>

                        </h1>

                        
                        <div class="mt-4 flex flex-wrap gap-2.5">
                            <div class="pd-stat-pill flex items-center gap-2 rounded-xl px-3 py-2 text-sm">
                                <div class="flex text-amber-400">
                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                        <svg class="h-3.5 w-3.5 fill-current <?php echo e($i <= ceil($avgRating) ? 'text-amber-400' : 'text-slate-200'); ?>" viewBox="0 0 14 14"><polygon points="7 -0.1 8.8 4.7 14 4.7 9.8 7.8 11.4 12.6 7 9.5 2.6 12.6 4.2 7.8 0 4.7 5.2 4.7 7 -0.1"/></svg>
                                    <?php endfor; ?>
                                </div>
                                <span class="font-bold text-slate-800"><?php echo e($avgRating); ?></span>
                                <span class="text-slate-400">·</span>
                                <span class="text-slate-600"><?php echo e($reviewsCount); ?> đánh giá</span>
                            </div>
                            <div class="pd-stat-pill rounded-xl px-3 py-2 text-sm">
                                <span class="font-bold text-cyan-700"><?php echo e(number_format($soldCount)); ?></span>
                                <span class="text-slate-500"> đã bán</span>
                            </div>
                            <div class="pd-stat-pill rounded-xl px-3 py-2 text-sm">
                                <span class="font-bold text-teal-700"><?php echo e($product->qty ?? 0); ?></span>
                                <span class="text-slate-500"> còn lại</span>
                            </div>
                        </div>

                        
                        <div id="priceDisplay" class="pd-price-box mt-6 flex flex-wrap items-baseline gap-3 rounded-2xl px-6 py-5">
                            <?php if($product->has_variants): ?>
                                <?php $priceRange = $product->price_range; ?>
                                <span class="text-3xl font-black tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-cyan-600 to-teal-600 sm:text-4xl">
                                    <?php if($priceRange['min_actual'] === $priceRange['max_actual']): ?>
                                        ₫<?php echo e(number_format($priceRange['min_actual'], 0, ',', '.')); ?>

                                    <?php else: ?>
                                        ₫<?php echo e(number_format($priceRange['min_actual'], 0, ',', '.')); ?> – ₫<?php echo e(number_format($priceRange['max_actual'], 0, ',', '.')); ?>

                                    <?php endif; ?>
                                </span>
                            <?php else: ?>
                                <?php if($hasSale): ?>
                                    <span class="text-base font-medium text-slate-400 line-through">₫<?php echo e(number_format($product->price_buy, 0, ',', '.')); ?></span>
                                    <span class="text-3xl font-black tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-cyan-600 to-teal-600 sm:text-4xl">₫<?php echo e(number_format($product->price_sale, 0, ',', '.')); ?></span>
                                    <span class="rounded-lg bg-gradient-to-r from-rose-500 to-pink-500 px-2.5 py-1 text-xs font-bold text-white shadow-sm">Tiết kiệm <?php echo e($salePercent); ?>%</span>
                                <?php else: ?>
                                    <span class="text-3xl font-black tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-cyan-600 to-teal-600 sm:text-4xl">₫<?php echo e(number_format($product->price_buy, 0, ',', '.')); ?></span>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>

                        
                        <div class="mt-6 space-y-5 rounded-2xl bg-slate-50/70 p-5 ring-1 ring-slate-100">

                            
                            <?php if($variants->count() > 0): ?>
                                <?php
                                    $uniqueTypes = $variants->pluck('type')->filter()->unique()->values();
                                    $uniqueVolumes = $variants->pluck('volume')->filter()->unique()->values();
                                ?>
                                <div class="space-y-4" id="variantSelectorContainer">
                                    <input type="hidden" name="variant_id" id="variantIdInput" value="">

                                    <?php if($uniqueTypes->count() > 0): ?>
                                        <div class="flex flex-col gap-2 sm:flex-row sm:items-start">
                                            <span class="w-[100px] flex-shrink-0 pt-2 text-sm font-semibold text-slate-500">Phân loại</span>
                                            <div class="flex flex-wrap gap-2" id="typeGroup">
                                                <?php $__currentLoopData = $uniqueTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <button type="button"
                                                        class="variant-type-btn min-w-[68px] rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition-all duration-200 hover:border-teal-500 hover:text-teal-600 focus:outline-none"
                                                        onclick="selectType('<?php echo e($type); ?>', this)"><?php echo e($type); ?></button>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <?php if($uniqueVolumes->count() > 0): ?>
                                        <div class="flex flex-col gap-2 sm:flex-row sm:items-start">
                                            <span class="w-[100px] flex-shrink-0 pt-2 text-sm font-semibold text-slate-500">Dung tích</span>
                                            <div class="flex flex-wrap gap-2" id="volumeGroup">
                                                <?php $__currentLoopData = $uniqueVolumes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $volume): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <button type="button"
                                                        class="variant-volume-btn min-w-[68px] rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition-all duration-200 hover:border-teal-500 hover:text-teal-600 focus:outline-none"
                                                        onclick="selectVolume('<?php echo e($volume); ?>', this)"><?php echo e($volume); ?></button>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <div id="variantWarningMessage" class="flex items-center gap-2 text-xs font-medium text-amber-600">
                                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                        Vui lòng chọn phân loại và dung tích trước khi mua hàng
                                    </div>
                                </div>
                            <?php endif; ?>

                            
                            <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                                <span class="w-[100px] flex-shrink-0 text-sm font-semibold text-slate-500">Số lượng</span>
                                <div class="flex items-center gap-3">
                                    <div class="flex items-center overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                                        <button type="button" onclick="decreaseQuantity()"
                                            class="flex h-10 w-10 items-center justify-center text-slate-600 transition hover:bg-cyan-50 hover:text-cyan-700">
                                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4"/></svg>
                                        </button>
                                        <input type="text" id="quantity" name="quantity" value="1"
                                            class="w-12 border-none bg-transparent text-center text-base font-bold text-slate-800 focus:ring-0">
                                        <button type="button" onclick="increaseQuantity()"
                                            class="flex h-10 w-10 items-center justify-center text-slate-600 transition hover:bg-cyan-50 hover:text-cyan-700">
                                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                                        </button>
                                    </div>
                                    <span id="stockDisplay" class="rounded-full bg-teal-50 px-3 py-1 text-xs font-semibold text-teal-700 ring-1 ring-teal-100"><?php echo e($product->qty ?? 0); ?> sản phẩm có sẵn</span>
                                </div>
                            </div>

                            
                            <div class="rounded-xl border border-cyan-100/80 bg-gradient-to-r from-cyan-50/50 to-teal-50/30 p-4">
                                <div class="flex items-start gap-3">
                                    <div class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-lg bg-white shadow-sm ring-1 ring-cyan-100">
                                        <img src="<?php echo e(asset('images/van-chuyen.png')); ?>" class="h-5 w-5" alt="shipping">
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm font-bold text-slate-800">
                                            <?php echo e($freeShipping ? 'Miễn phí vận chuyển' : 'Phí vận chuyển theo km'); ?>

                                        </p>
                                        <p class="mt-0.5 text-xs text-slate-500">
                                            <?php if($freeShipping): ?>
                                                Voucher <span class="font-bold text-teal-600"><?php echo e($appliedVoucher['code'] ?? ''); ?></span> đang áp dụng.
                                            <?php else: ?>
                                                Phí cơ bản ₫1.000/km · không có voucher freeship
                                            <?php endif; ?>
                                        </p>
                                        <div class="mt-3 flex flex-wrap items-center gap-2">
                                            <span class="text-xs font-semibold text-slate-600">Giao đến:</span>
                                            <select id="shippingLocation"
                                                class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs text-slate-700 shadow-sm focus:outline-none focus:ring-2 focus:ring-cyan-400">
                                                <?php $__currentLoopData = $shippingLocations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $location): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($location['distance']); ?>"><?php echo e($location['label']); ?> · <?php echo e($location['distance']); ?> km</option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                        </div>
                                        <p id="shippingCostText" class="mt-2 text-xs font-medium text-cyan-700">
                                            <?php if($freeShipping): ?>
                                                Miễn phí vận chuyển do voucher.
                                            <?php else: ?>
                                                Phí vận chuyển: ₫<?php echo e(number_format(1000 * $shippingLocations[0]['distance'], 0, ',', '.')); ?> cho <?php echo e($shippingLocations[0]['distance']); ?> km
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        
                        <?php
                            $sessionUser = session('user_site');
                            $isAdmin = $sessionUser && (
                                (is_array($sessionUser) && ($sessionUser['roles'] ?? '') === 'admin') ||
                                (is_object($sessionUser) && ($sessionUser->roles ?? '') === 'admin')
                            );
                        ?>

                        <?php if($isAdmin): ?>
                            
                            <div class="mt-6 rounded-2xl border-2 border-amber-200 bg-gradient-to-r from-amber-50 to-orange-50 p-5">
                                <div class="flex items-start gap-3">
                                    <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-xl bg-amber-100">
                                        <svg class="h-5 w-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-amber-800">Tài khoản Admin không thể mua hàng</p>
                                        <p class="mt-1 text-xs text-amber-600">Bạn đang đăng nhập với vai trò Quản trị viên. Để mua hàng, vui lòng sử dụng tài khoản khách hàng.</p>
                                        <a href="<?php echo e(route('admin.dashboard')); ?>" class="mt-2 inline-flex items-center gap-1.5 rounded-lg bg-amber-100 px-3 py-1.5 text-xs font-bold text-amber-800 hover:bg-amber-200 transition">
                                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                            Về trang quản trị
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="mt-6 grid gap-3 sm:grid-cols-2">
                                <button type="button"
                                    onclick="addToCartWithAlert('<?php echo e($product->id); ?>', '<?php echo e(addslashes($product->name)); ?>')"
                                    class="flex h-14 items-center justify-center gap-2 rounded-2xl border-2 border-cyan-500 bg-white text-[15px] font-bold text-cyan-700 shadow-md shadow-cyan-100/50 transition-all duration-300 hover:bg-cyan-50 active:scale-[0.98] focus:outline-none">
                                    <svg class="h-5 w-5 fill-current" viewBox="0 0 20 20"><path d="M15.5 13H5.8L4.2 3.8h-3v-1.5h4l1.6 9.2h9.7v1.5zm-8.8 4a1.8 1.8 0 1 1-3.6 0 1.8 1.8 0 0 1 3.6 0zm7.6 0a1.8 1.8 0 1 1-3.6 0 1.8 1.8 0 0 1 3.6 0zM17 5v2.5h-1V5h-2.5V4H16V1.5h1V4h2.5v1H17z" fill-rule="evenodd" clip-rule="evenodd"/></svg>
                                    Thêm vào giỏ
                                </button>
                                <button type="button" onclick="buyNow('<?php echo e($product->id); ?>')"
                                    class="flex h-14 items-center justify-center rounded-2xl bg-gradient-to-r from-cyan-500 via-teal-500 to-emerald-500 text-[15px] font-bold text-white shadow-lg shadow-cyan-300/30 transition-all duration-300 hover:from-cyan-600 hover:via-teal-600 hover:to-emerald-600 active:scale-[0.98] focus:outline-none">
                                    Mua ngay
                                </button>
                            </div>
                        <?php endif; ?>


                        
                        <div class="mt-5 grid grid-cols-3 gap-2 border-t border-slate-100 pt-5">
                            <div class="flex flex-col items-center gap-1.5 text-center">
                                <div class="flex h-9 w-9 items-center justify-center rounded-full bg-cyan-50 text-cyan-600">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                </div>
                                <span class="text-[11px] font-semibold text-slate-600">Chính hãng</span>
                            </div>
                            <div class="flex flex-col items-center gap-1.5 text-center">
                                <div class="flex h-9 w-9 items-center justify-center rounded-full bg-teal-50 text-teal-600">
                                    <img src="<?php echo e(asset('images/hoan-tien.jpg')); ?>" class="h-5 w-5 rounded-full object-cover" alt="guarantee">
                                </div>
                                <span class="text-[11px] font-semibold text-slate-600">3 ngày đổi trả</span>
                            </div>
                            <div class="flex flex-col items-center gap-1.5 text-center">
                                <div class="flex h-9 w-9 items-center justify-center rounded-full bg-sky-50 text-sky-600">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                </div>
                                <span class="text-[11px] font-semibold text-slate-600">Giao nhanh</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="mt-8 grid gap-6 lg:grid-cols-12">

                
                <div class="space-y-6 lg:col-span-8">

                    
                    <div class="pd-card rounded-[24px] p-6 sm:p-8">
                        <h2 class="pd-section-title mb-6 text-base font-bold uppercase tracking-wide text-slate-800">
                            Thông tin sản phẩm
                        </h2>
                        <div class="overflow-hidden rounded-2xl ring-1 ring-slate-100">
                            <dl class="divide-y divide-slate-50">
                                <div class="grid grid-cols-3 gap-4 bg-white px-5 py-3.5 sm:grid-cols-4">
                                    <dt class="col-span-1 text-sm font-medium text-slate-400">Danh mục</dt>
                                    <dd class="col-span-2 flex flex-wrap items-center gap-1 text-sm font-semibold sm:col-span-3">
                                        <a href="<?php echo e(route('site.product.index')); ?>" class="text-cyan-600 hover:underline">LanShop</a>
                                        <span class="text-slate-300">›</span>
                                        <?php if(!empty($product->category) && !empty($product->category->slug)): ?>
                                            <a href="<?php echo e(route('site.product.category', ['slug' => $product->category->slug])); ?>" class="text-cyan-600 hover:underline"><?php echo e($product->category->name); ?></a>
                                        <?php else: ?>
                                            <span class="text-slate-700"><?php echo e($product->category->name ?? 'Đồ Uống'); ?></span>
                                        <?php endif; ?>
                                    </dd>
                                </div>
                                <div class="grid grid-cols-3 gap-4 bg-slate-50/50 px-5 py-3.5 sm:grid-cols-4">
                                    <dt class="col-span-1 text-sm font-medium text-slate-400">Thương hiệu</dt>
                                    <dd class="col-span-2 text-sm font-semibold sm:col-span-3">
                                        <?php if(!empty($product->brand) && !empty($product->brand->slug)): ?>
                                            <a href="<?php echo e(route('site.product.brand', ['slug' => $product->brand->slug])); ?>" class="text-cyan-600 hover:underline"><?php echo e(\Illuminate\Support\Str::ucfirst($product->brand->name)); ?></a>
                                        <?php else: ?>
                                            <span class="text-slate-700">LanShop</span>
                                        <?php endif; ?>
                                    </dd>
                                </div>
                                <div class="grid grid-cols-3 gap-4 bg-white px-5 py-3.5 sm:grid-cols-4">
                                    <dt class="col-span-1 text-sm font-medium text-slate-400">Hạn sử dụng</dt>
                                    <dd class="col-span-2 text-sm font-semibold text-slate-800 sm:col-span-3">12 tháng</dd>
                                </div>
                                <div class="grid grid-cols-3 gap-4 bg-slate-50/50 px-5 py-3.5 sm:grid-cols-4">
                                    <dt class="col-span-1 text-sm font-medium text-slate-400">Kho hàng</dt>
                                    <dd class="col-span-2 text-sm font-semibold text-slate-800 sm:col-span-3"><?php echo e($product->qty ?? 0); ?> sản phẩm</dd>
                                </div>
                                <div class="grid grid-cols-3 gap-4 bg-white px-5 py-3.5 sm:grid-cols-4">
                                    <dt class="col-span-1 text-sm font-medium text-slate-400">Gửi từ</dt>
                                    <dd class="col-span-2 text-sm font-semibold text-slate-800 sm:col-span-3">Quận 1, TP. Hồ Chí Minh</dd>
                                </div>
                            </dl>
                        </div>
                    </div>

                    
                    <?php
                        $parsedContent = $product->parsed_content;
                        $hasSummary = trim(strip_tags($product->description ?? '')) !== '';
                        $hasDetail = trim(strip_tags($product->content ?? '')) !== '';
                    ?>

                    <div class="pd-card rounded-[24px] p-6 sm:p-8">
                        <h2 class="pd-section-title mb-2 text-base font-bold uppercase tracking-wide text-slate-800">
                            Mô tả sản phẩm
                        </h2>
                        <p class="mb-6 text-sm text-slate-500">Thông tin chi tiết, thành phần và hướng dẫn sử dụng từ nhà sản xuất.</p>

                        <?php if($hasSummary): ?>
                            <div class="mb-8 overflow-hidden rounded-2xl border border-cyan-100/80 bg-gradient-to-br from-cyan-50/60 to-teal-50/40 p-5 sm:p-6">
                                <h3 class="flex items-center gap-2 text-sm font-bold text-cyan-800">
                                    <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Tóm tắt nổi bật
                                </h3>
                                <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.product-rich-content','data' => ['html' => $product->description,'variant' => 'summary','class' => 'mt-3 font-medium text-slate-700']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('product-rich-content'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['html' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product->description),'variant' => 'summary','class' => 'mt-3 font-medium text-slate-700']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <?php if(!empty($parsedContent)): ?>
                            
                            <div class="border-b border-slate-100">
                                <nav class="-mb-px flex flex-wrap gap-2 sm:gap-4" aria-label="Tabs" id="productDescTabs">
                                    <?php $isFirst = true; ?>
                                    <?php $__currentLoopData = $parsedContent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php if($key !== 'keywords'): ?>
                                            <button type="button"
                                                data-tab-target="<?php echo e($key); ?>"
                                                class="tab-btn flex items-center gap-1.5 border-b-2 px-3 py-2.5 text-xs sm:text-sm font-bold transition-all duration-200 focus:outline-none
                                                <?php echo e($isFirst ? 'border-cyan-500 text-cyan-600 bg-cyan-50/20 rounded-t-xl' : 'border-transparent text-slate-400 hover:text-slate-600 hover:border-slate-300'); ?>">
                                                <span><?php echo e($section['icon']); ?></span>
                                                <span><?php echo e($section['title']); ?></span>
                                            </button>
                                            <?php $isFirst = false; ?>
                                        <?php endif; ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </nav>
                            </div>

                            <div class="mt-6" id="productDescTabContents">
                                <?php $isFirst = true; ?>
                                <?php $__currentLoopData = $parsedContent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if($key !== 'keywords'): ?>
                                        <div data-tab-content="<?php echo e($key); ?>" class="tab-pane <?php echo e($isFirst ? '' : 'hidden'); ?> animate-fadeIn">
                                            <?php if($key === 'details'): ?>
                                                <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white">
                                                    <table class="min-w-full divide-y divide-slate-100">
                                                        <tbody class="divide-y divide-slate-50 bg-white">
                                                            <?php $__currentLoopData = explode("\n", $section['body']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <?php if(trim($item) !== ''): ?>
                                                                    <?php
                                                                        $parts = explode(':', $item, 2);
                                                                        $label = trim(str_replace(['•', '*'], '', $parts[0] ?? ''));
                                                                        $val = trim($parts[1] ?? '');
                                                                    ?>
                                                                    <?php if($val !== ''): ?>
                                                                        <tr class="transition hover:bg-slate-50/50">
                                                                            <td class="w-[180px] whitespace-nowrap px-4 py-3.5 text-sm font-bold text-slate-400"><?php echo e($label); ?></td>
                                                                            <td class="px-4 py-3.5 text-sm font-bold text-slate-700"><?php echo e($val); ?></td>
                                                                        </tr>
                                                                    <?php else: ?>
                                                                        <tr class="transition hover:bg-slate-50/50">
                                                                            <td colspan="2" class="px-4 py-3 text-sm text-slate-600"><?php echo e(trim($item)); ?></td>
                                                                        </tr>
                                                                    <?php endif; ?>
                                                                <?php endif; ?>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            <?php else: ?>
                                                <div class="rounded-2xl border border-slate-100/80 bg-slate-50/30 p-5 text-sm font-medium leading-relaxed text-slate-600 whitespace-pre-wrap"><?php echo e($section['body']); ?></div>
                                            <?php endif; ?>
                                        </div>
                                        <?php $isFirst = false; ?>
                                    <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>

                            <?php if(!empty($parsedContent['keywords'])): ?>
                                <div class="mt-8 border-t border-slate-100 pt-6">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-xs font-extrabold uppercase tracking-wide text-slate-400">Từ khóa:</span>
                                        <?php $__currentLoopData = explode(',', $parsedContent['keywords']['body']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php if(trim($tag) !== ''): ?>
                                                <a href="<?php echo e(route('site.product.index', ['q' => trim($tag)])); ?>"
                                                    class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600 ring-1 ring-slate-200/50 transition hover:bg-cyan-50 hover:text-cyan-700 hover:ring-cyan-200">
                                                    #<?php echo e(trim($tag)); ?>

                                                </a>
                                            <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                        <?php elseif($hasDetail): ?>
                            
                            <div class="rounded-2xl border border-slate-100 bg-white p-5 sm:p-6">
                                <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.product-rich-content','data' => ['html' => $product->content]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('product-rich-content'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['html' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product->content)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                            </div>

                            
                            <?php
                                $content = strip_tags($product->content ?? '');
                                $keywordsMatch = [];
                                preg_match('/🔍\s*TỪ\s*KHÓA\s*LIÊN\s*QUAN\s*(.+?)(?=\n|$)/ui', $content, $keywordsMatch);
                                $extractedKeywords = [];
                                if (!empty($keywordsMatch[1])) {
                                    $keywordString = trim($keywordsMatch[1]);
                                    $extractedKeywords = array_filter(array_map('trim', explode(',', $keywordString)), function($k) { return !empty($k); });
                                }
                            ?>

                            <?php if(!empty($extractedKeywords)): ?>
                                <div class="mt-8 border-t border-slate-100 pt-6">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="inline-flex items-center gap-1.5 text-xs font-extrabold uppercase tracking-wide text-slate-400">
                                            <span>🔍</span>
                                            <span>Từ khóa liên quan:</span>
                                        </span>
                                        <?php $__currentLoopData = $extractedKeywords; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $keyword): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <a href="<?php echo e(route('site.search', ['q' => $keyword])); ?>"
                                                class="inline-flex items-center rounded-full bg-gradient-to-r from-cyan-50 to-teal-50 px-3.5 py-1.5 text-xs font-semibold text-slate-700 ring-1 ring-cyan-200/60 transition duration-200 hover:from-cyan-100 hover:to-teal-100 hover:text-cyan-700 hover:ring-cyan-300 hover:shadow-sm">
                                                <?php echo e($keyword); ?>

                                            </a>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php else: ?>
                            <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/50 px-6 py-10 text-center">
                                <p class="text-sm italic text-slate-400">Chưa có mô tả chi tiết cho sản phẩm này.</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <link rel="stylesheet" href="<?php echo e(asset('css/product-rich-content.css')); ?>">
                    <script src="https://cdn.jsdelivr.net/npm/dompurify@3.1.6/dist/purify.min.js"></script>
                    <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            document.querySelectorAll('[data-rich-text]').forEach(function (el) {
                                el.innerHTML = DOMPurify.sanitize(el.dataset.rawHtml || '', {
                                    ADD_TAGS: ['figure', 'figcaption'],
                                    ADD_ATTR: ['target', 'rel', 'style', 'class', 'width', 'height', 'align']
                                });
                                delete el.dataset.rawHtml;
                            });

                            const tabButtons = document.querySelectorAll('#productDescTabs .tab-btn');
                            const tabPanes = document.querySelectorAll('#productDescTabContents .tab-pane');
                            tabButtons.forEach(btn => {
                                btn.addEventListener('click', () => {
                                    const target = btn.dataset.tabTarget;
                                    tabButtons.forEach(b => {
                                        b.classList.remove('border-cyan-500', 'text-cyan-600', 'bg-cyan-50/20', 'rounded-t-xl');
                                        b.classList.add('border-transparent', 'text-slate-400');
                                    });
                                    btn.classList.remove('border-transparent', 'text-slate-400');
                                    btn.classList.add('border-cyan-500', 'text-cyan-600', 'bg-cyan-50/20', 'rounded-t-xl');
                                    tabPanes.forEach(pane => pane.classList.add('hidden'));
                                    const activePane = document.querySelector(`#productDescTabContents [data-tab-content="${target}"]`);
                                    if (activePane) activePane.classList.remove('hidden');
                                });
                            });
                        });
                    </script>

                    <style>
                        @keyframes fadeIn {
                            from { opacity: 0; transform: translateY(4px); }
                            to { opacity: 1; transform: translateY(0); }
                        }
                        .animate-fadeIn { animation: fadeIn 0.25s ease-out forwards; }
                    </style>


                    <?php echo $__env->make('frontend.product.partials.comments', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>

                
                <aside class="hidden lg:col-span-4 lg:block">
                    <div class="sticky top-24">
                        <?php echo $__env->make('frontend.product.partials.related-sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    </div>
                </aside>
            </div>

            
            <div class="mt-8 lg:hidden">
                <?php echo $__env->make('frontend.product.partials.related-bottom', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        <?php if(session('success')): ?>
            Swal.fire({
                icon: 'success',
                title: 'Thành công',
                text: "<?php echo e(session('success')); ?>",
                timer: 2000,
                showConfirmButton: false,
                confirmButtonColor: '#14b8a6'
            });
        <?php endif; ?>

        <?php if($errors->any()): ?>
            Swal.fire({
                icon: 'error',
                title: 'Có lỗi xảy ra',
                html: '<?php echo implode("<br>", $errors->all()); ?>',
                confirmButtonColor: '#14b8a6'
            });
        <?php endif; ?>

        function changeImage(element, src) {
            document.getElementById('mainImage').src = src;
            document.querySelectorAll('.pd-gallery-thumb').forEach(el => {
                el.classList.remove('pd-thumb-active', 'border-teal-500');
                el.classList.add('border-slate-100');
            });
            element.classList.remove('border-slate-100');
            element.classList.add('pd-thumb-active', 'border-teal-500');
        }

        function increaseQuantity() {
            const input = document.getElementById('quantity');
            input.value = parseInt(input.value) + 1;
        }

        function decreaseQuantity() {
            const input = document.getElementById('quantity');
            if (input.value > 1) {
                input.value = parseInt(input.value) - 1;
            }
        }

        document.getElementById('quantity').addEventListener('blur', function () {
            if (isNaN(this.value) || this.value < 1) this.value = 1;
        });

        async function buyNow(productId) {
            const variantSelector = document.getElementById('variantSelectorContainer');
            const variantIdInput = document.getElementById('variantIdInput');

            if (variantSelector && variantIdInput && !variantIdInput.value) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Vui lòng chọn phân loại sản phẩm',
                    text: 'Bạn cần chọn phân loại và dung tích sản phẩm trước khi mua ngay',
                    confirmButtonColor: '#14b8a6'
                });
                return;
            }

            const selectedVariantId = variantIdInput ? variantIdInput.value : '';
            const quantity = document.getElementById('quantity').value;

            Swal.fire({
                toast: true,
                position: 'center',
                showConfirmButton: false,
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading() }
            });

            const formData = new FormData();
            formData.append('_token', '<?php echo e(csrf_token()); ?>');
            formData.append('qty', quantity);
            formData.append('quantity', quantity);
            if (selectedVariantId) {
                formData.append('variant_id', selectedVariantId);
            }

            try {
                const response = await fetch(`/addcart/${productId}`, {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });

                const ct = (response.headers.get('content-type') || '').toLowerCase();
                let success = response.ok;
                let data = null;

                if (ct.includes('application/json')) {
                    try {
                        data = await response.json();
                        success = !!(data && (data.success === true || data.status === 'ok'));
                    } catch (_) { }
                }

                if (success) {
                    window.location.href = "<?php echo e(route('site.checkout.cart')); ?>";
                } else {
                    throw new Error('Failed');
                }
            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Có lỗi xảy ra',
                    text: 'Không thể thêm sản phẩm!',
                    confirmButtonColor: '#14b8a6'
                });
            }
        }

        async function addToCartWithAlert(productId, productName) {
            const variantSelector = document.getElementById('variantSelectorContainer');
            const variantIdInput = document.getElementById('variantIdInput');

            if (variantSelector && variantIdInput && !variantIdInput.value) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Vui lòng chọn phân loại sản phẩm',
                    text: 'Bạn cần chọn phân loại và dung tích sản phẩm trước khi thêm vào giỏ hàng',
                    confirmButtonColor: '#14b8a6'
                });
                return;
            }

            const selectedVariantId = variantIdInput ? variantIdInput.value : '';
            const quantity = document.getElementById('quantity').value;

            Swal.fire({
                toast: true,
                position: 'center',
                showConfirmButton: false,
                timer: 1500,
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading() }
            });

            const formData = new FormData();
            formData.append('_token', '<?php echo e(csrf_token()); ?>');
            formData.append('qty', quantity);
            formData.append('quantity', quantity);
            if (selectedVariantId) {
                formData.append('variant_id', selectedVariantId);
            }

            try {
                const response = await fetch(`/addcart/${productId}`, {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });

                const ct = (response.headers.get('content-type') || '').toLowerCase();
                let success = response.ok;
                let data = null;

                if (ct.includes('application/json')) {
                    try {
                        data = await response.json();
                        success = !!(data && (data.success === true || data.status === 'ok'));
                    } catch (_) { }
                }

                if (success) {
                    if (data && data.cart_count !== undefined) {
                        document.querySelectorAll('.cart-count').forEach(badge => {
                            badge.textContent = data.cart_count;
                        });
                        const cartBadgeContainer = document.getElementById('cart-badge-container');
                        if (cartBadgeContainer) {
                            cartBadgeContainer.classList.toggle('hidden', data.cart_count == 0);
                        }
                    }

                    Swal.fire({
                        html: `
                            <div class="flex flex-col items-center justify-center p-4">
                                <div class="mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-gradient-to-r from-cyan-500 to-teal-500 text-white">
                                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                                <div class="text-[18px] font-medium text-slate-800">Sản phẩm đã được thêm vào giỏ hàng</div>
                            </div>
                        `,
                        showConfirmButton: false,
                        timer: 2000,
                        width: 400
                    });
                } else {
                    throw new Error('Failed');
                }
            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Có lỗi xảy ra',
                    text: 'Không thể thêm sản phẩm!',
                    confirmButtonColor: '#14b8a6'
                });
            }
        }

        function filterReviews(button) {
            const filter = button.dataset.filter;
            document.querySelectorAll('.filter-button').forEach(btn => {
                btn.classList.remove('border-teal-500', 'bg-teal-50', 'text-teal-700');
                btn.classList.add('border-slate-200', 'bg-white', 'text-slate-600');
            });
            button.classList.remove('border-slate-200', 'bg-white', 'text-slate-600');
            button.classList.add('border-teal-500', 'bg-teal-50', 'text-teal-700');

            document.querySelectorAll('.review-item').forEach(item => {
                const rating = item.dataset.rating;
                const hasContent = item.dataset.content === '1';
                const hasMedia = item.dataset.media === '1';
                let visible = false;

                if (filter === 'all') visible = true;
                else if (filter === 'comments') visible = hasContent;
                else if (filter === 'media') visible = hasMedia;
                else visible = rating === filter;

                item.classList.toggle('hidden', !visible);
            });
        }

        const shippingRatePerKm = 1000;
        const freeShipping = <?php echo e($freeShipping ? 'true' : 'false'); ?>;
        const shippingLocation = document.getElementById('shippingLocation');
        const shippingCostText = document.getElementById('shippingCostText');

        function updateShippingCost() {
            if (!shippingCostText || !shippingLocation) return;
            const distance = parseInt(shippingLocation.value, 10) || 0;
            if (freeShipping) {
                shippingCostText.textContent = 'Miễn phí vận chuyển do voucher.';
                return;
            }
            const cost = distance * shippingRatePerKm;
            shippingCostText.textContent = `Phí vận chuyển: ₫${new Intl.NumberFormat('vi-VN').format(cost)} cho ${distance} km`;
        }

        if (shippingLocation && shippingCostText) {
            shippingLocation.addEventListener('change', updateShippingCost);
            updateShippingCost();
        }
    </script>
    <script>
        window.productVariants = <?php echo json_encode($variants, 15, 512) ?>;
        window.productPriceRange = <?php echo json_encode($product->price_range, 15, 512) ?>;
        window.productTotalStock = <?php echo e($product->qty ?? 0); ?>;
    </script>
    <script src="<?php echo e(asset('js/product-variant-handler.js')); ?>"></script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d)): ?>
<?php $component = $__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d; ?>
<?php unset($__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d); ?>
<?php endif; ?>
<?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/frontend/product-detail.blade.php ENDPATH**/ ?>