<?php if (isset($component)) { $__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d = $component; } ?>
<?php $component = App\View\Components\LayoutSite::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('layout-site'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\LayoutSite::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --shop-accent: #ee4d2d;
            --shop-accent-hover: #d73211;
            --shop-dark: #0f172a;
            --shop-glass: rgba(255,255,255,0.75);
        }
        body { font-family: 'Inter', sans-serif; }

        /* === HERO BANNER === */
        .shop-hero {
            position: relative;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%);
            min-height: 320px;
            overflow: hidden;
        }
        .shop-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 30% 20%, rgba(238,77,45,0.15) 0%, transparent 50%),
                        radial-gradient(circle at 70% 80%, rgba(59,130,246,0.1) 0%, transparent 50%);
            z-index: 1;
        }
        .shop-hero-banner {
            position: absolute;
            inset: 0;
            z-index: 0;
        }
        .shop-hero-banner img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.3;
            filter: blur(1px);
        }
        .shop-hero-content {
            position: relative;
            z-index: 2;
        }

        /* === AVATAR === */
        .shop-avatar-ring {
            background: conic-gradient(from 0deg, #ee4d2d, #f59e0b, #10b981, #3b82f6, #8b5cf6, #ee4d2d);
            padding: 3px;
            border-radius: 50%;
            animation: ring-spin 8s linear infinite;
        }
        @keyframes ring-spin {
            to { filter: hue-rotate(360deg); }
        }
        .shop-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            border: 3px solid white;
            object-fit: cover;
            background: #f1f5f9;
        }

        /* === VERIFIED BADGE === */
        .verified-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            box-shadow: 0 2px 8px rgba(59,130,246,0.3);
        }

        /* === STATS === */
        .stat-card {
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 16px;
            padding: 16px 20px;
            text-align: center;
            transition: all 0.3s ease;
        }
        .stat-card:hover {
            background: rgba(255,255,255,0.15);
            transform: translateY(-2px);
        }
        .stat-value {
            font-size: 24px;
            font-weight: 800;
            color: white;
            line-height: 1;
        }
        .stat-label {
            font-size: 11px;
            color: rgba(255,255,255,0.6);
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-top: 6px;
            font-weight: 600;
        }

        /* === ACTION BUTTONS === */
        .btn-follow {
            background: var(--shop-accent);
            color: white;
            border: none;
            padding: 10px 28px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            cursor: pointer;
            transition: all 0.35s ease;
            position: relative;
            overflow: hidden;
        }
        .btn-follow::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(120deg, transparent, rgba(255,255,255,0.3), transparent);
            transform: translateX(-100%);
            transition: transform 0.6s ease;
        }
        .btn-follow:hover::after {
            transform: translateX(100%);
        }
        .btn-follow:hover {
            background: var(--shop-accent-hover);
            box-shadow: 0 4px 20px rgba(238,77,45,0.4);
            transform: translateY(-1px);
        }
        .btn-follow.followed {
            background: #64748b;
        }

        .btn-chat {
            background: rgba(255,255,255,0.12);
            color: white;
            border: 1px solid rgba(255,255,255,0.25);
            padding: 10px 28px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.3s ease;
            backdrop-filter: blur(8px);
        }
        .btn-chat:hover {
            background: rgba(255,255,255,0.2);
            border-color: rgba(255,255,255,0.4);
        }

        /* === NAV TABS === */
        .shop-nav {
    position: sticky;
    top: 0;
    z-index: 9999;
    width: 100%;
    background: rgba(255,255,255,0.98);
    backdrop-filter: blur(16px);
    border-bottom: 1px solid #e2e8f0;
    box-shadow: 0 2px 10px rgba(0,0,0,.05);
    transition: all .3s ease;
}
        .shop-nav.scrolled {
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        }
        .nav-tab {
            padding: 14px 20px;
            font-size: 13px;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            border-bottom: 2px solid transparent;
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .nav-tab:hover {
            color: #0f172a;
        }
        .nav-tab.active {
            color: var(--shop-accent);
            border-bottom-color: var(--shop-accent);
        }

        /* === PRODUCT CARD === */
        .product-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid #f1f5f9;
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }
        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
            border-color: transparent;
        }
        .product-card .card-img {
            position: relative;
            overflow: hidden;
            aspect-ratio: 1/1;
            background: #f8fafc;
        }
        .product-card .card-img img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transition: transform 0.5s ease;
            padding: 8px;
        }
        .product-card:hover .card-img img {
            transform: scale(1.08);
        }
        .product-card .card-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.5), transparent 50%);
            opacity: 0;
            transition: opacity 0.3s ease;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            padding-bottom: 16px;
            gap: 8px;
        }
        .product-card:hover .card-overlay {
            opacity: 1;
        }
        .card-action-btn {
            padding: 8px 16px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .btn-add-cart {
            background: var(--shop-accent);
            color: white;
        }
        .btn-add-cart:hover {
            background: var(--shop-accent-hover);
            transform: scale(1.05);
        }
        .btn-view-detail {
            background: white;
            color: #0f172a;
        }
        .btn-view-detail:hover {
            background: #f8fafc;
            transform: scale(1.05);
        }

        .sale-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: var(--shop-accent);
            color: white;
            font-size: 11px;
            font-weight: 800;
            padding: 4px 10px;
            border-radius: 20px;
            z-index: 5;
        }
        .bestseller-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            background: linear-gradient(135deg, #f59e0b, #ef4444);
            color: white;
            font-size: 10px;
            font-weight: 800;
            padding: 4px 10px;
            border-radius: 20px;
            z-index: 5;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        /* === SIDEBAR === */
        .sidebar-card {
            background: white;
            border-radius: 16px;
            padding: 24px;
            border: 1px solid #f1f5f9;
        }
        .sidebar-title {
            font-size: 14px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #0f172a;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .sidebar-title::before {
            content: '';
            width: 3px;
            height: 16px;
            background: var(--shop-accent);
            border-radius: 4px;
        }
        .cat-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 500;
            color: #475569;
            transition: all 0.25s ease;
            text-decoration: none;
        }
        .cat-link:hover {
            background: #f8fafc;
            color: #0f172a;
            padding-left: 18px;
        }
        .cat-link.active {
            background: #0f172a;
            color: white;
            font-weight: 700;
        }
        .cat-count {
            font-size: 11px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 20px;
            background: #f1f5f9;
            color: #64748b;
        }
        .cat-link.active .cat-count {
            background: rgba(255,255,255,0.2);
            color: white;
        }

        /* === TOAST === */
        .toast-notification {
            position: fixed;
            top: 100px;
            right: 24px;
            z-index: 9999;
            padding: 14px 24px;
            border-radius: 14px;
            font-size: 13px;
            font-weight: 600;
            color: white;
            background: #0f172a;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            transform: translateX(120%);
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .toast-notification.show {
            transform: translateX(0);
        }

        /* === SECTION HEADING === */
        .section-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
        }
        .section-heading h2 {
            font-size: 20px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #0f172a;
        }
        .section-heading .line {
            flex: 1;
            height: 1px;
            background: linear-gradient(to right, #e2e8f0, transparent);
        }

        /* === ANIMATIONS === */
        .fade-up {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .fade-up.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* === SEARCH === */
        .shop-search {
            position: relative;
        }
        .shop-search input {
            width: 100%;
            padding: 10px 16px 10px 40px;
            border: 1px solid #e2e8f0;
            border-radius: 50px;
            font-size: 13px;
            background: #f8fafc;
            transition: all 0.3s ease;
            outline: none;
        }
        .shop-search input:focus {
            border-color: #0f172a;
            background: white;
            box-shadow: 0 0 0 3px rgba(15,23,42,0.06);
        }
        .shop-search .search-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 13px;
        }

        /* === RELATED SHOP === */
        .related-shop-card {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            border-radius: 12px;
            transition: all 0.25s ease;
            text-decoration: none;
            color: inherit;
        }
        .related-shop-card:hover {
            background: #f8fafc;
            transform: translateX(4px);
        }

        /* === SORT PILL === */
        .sort-pill {
            padding: 8px 16px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.25s ease;
            border: 1px solid #e2e8f0;
            color: #64748b;
            background: white;
        }
        .sort-pill:hover {
            border-color: #0f172a;
            color: #0f172a;
        }
        .sort-pill.active {
            background: #0f172a;
            color: white;
            border-color: #0f172a;
        }

        /* === EMPTY STATE === */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }
        .empty-state .empty-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            background: #f1f5f9;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            color: #cbd5e1;
        }

        /* === PRICE === */
        .price-main {
            font-size: 16px;
            font-weight: 800;
            color: var(--shop-accent);
        }
        .price-old {
            font-size: 12px;
            color: #94a3b8;
            text-decoration: line-through;
        }

        /* === STAR RATING === */
        .stars {
            display: inline-flex;
            gap: 1px;
        }
        .stars .star {
            color: #fbbf24;
            font-size: 11px;
        }
        .stars .star.empty {
            color: #e2e8f0;
        }
    </style>

    
    <div id="shop-toast" class="toast-notification">
        <i class="fa-solid fa-check-circle"></i>
        <span id="toast-message">Thao tác thành công!</span>
    </div>

    
    <section class="shop-hero">
        <?php if($shop->banner): ?>
        <div class="shop-hero-banner">
            <img src="<?php echo e(asset('images/brand/' . $shop->banner)); ?>" alt="<?php echo e($shop->name); ?> banner">
        </div>
        <?php endif; ?>

        <div class="shop-hero-content">
            <div class="container mx-auto max-w-7xl px-6 pt-12 pb-16">
                <div class="flex flex-col md:flex-row items-start md:items-center gap-8">
                    
                    <div class="shop-avatar-ring flex-shrink-0">
                        <img class="shop-avatar"
                             src="<?php echo e(asset('images/brand/' . $shop->image)); ?>"
                             onerror="this.src='https://ui-avatars.com/api/?name=<?php echo e(urlencode($shop->name)); ?>&background=0f172a&color=fff&size=200'"
                             alt="<?php echo e($shop->name); ?>">
                    </div>

                    
                    <div class="flex-grow">
                        <div class="flex flex-wrap items-center gap-3 mb-2">
                            <h1 class="text-3xl md:text-4xl font-black text-white tracking-tight">
                                <?php echo e($shop->name); ?>

                            </h1>
                            <?php if($shop->is_verified): ?>
                                <span class="verified-badge">
                                    <i class="fa-solid fa-circle-check"></i> Verified
                                </span>
                            <?php endif; ?>
                        </div>

                        <p class="text-white/50 text-sm mb-1">
                            <i class="fa-regular fa-calendar mr-1"></i>
                            Tham gia từ: <?php echo e($shop->joined_date?->format('d/m/Y') ?? ($shop->created_at?->format('d/m/Y') ?? 'N/A')); ?>

                        </p>

                        <?php if($shop->description): ?>
                            <p class="text-white/60 text-sm leading-relaxed max-w-xl mt-3">
                                <?php echo e(Str::limit($shop->description, 160)); ?>

                            </p>
                        <?php endif; ?>

                        
                        <div class="flex flex-wrap gap-3 mt-5">
                            <button class="btn-follow follow-btn" data-shop-id="<?php echo e($shop->id); ?>" type="button" id="follow-btn">
                                <i class="fa-solid fa-heart mr-2"></i> Theo dõi
                            </button>
                            <button class="btn-chat" onclick="alert('Tính năng chat sẽ được phát triển')">
                                <i class="fa-regular fa-comment-dots mr-2"></i> Liên hệ Shop
                            </button>
                        </div>
                    </div>
                </div>

                
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4 mt-10">
                    <div class="stat-card">
                        <div class="stat-value" data-count="<?php echo e($stats['total_products']); ?>"><?php echo e($stats['total_products']); ?></div>
                        <div class="stat-label">Sản phẩm</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value">
                            <span class="text-yellow-400 mr-1">★</span><?php echo e(number_format($stats['average_rating'], 1)); ?>

                        </div>
                        <div class="stat-label">Đánh giá</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value"><?php echo e($stats['total_reviews']); ?></div>
                        <div class="stat-label">Lượt đánh giá</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value"><?php echo e(number_format($stats['response_rate'], 0)); ?>%</div>
                        <div class="stat-label">Tỷ lệ phản hồi</div>
                    </div>
                    <div class="stat-card hidden sm:block">
                        <div class="stat-value" data-count="<?php echo e($stats['total_followers']); ?>"><?php echo e(number_format($stats['total_followers'])); ?></div>
                        <div class="stat-label">Người theo dõi</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
   <nav id="shop-nav"
     class="shop-nav sticky top-0 z-50 bg-white border-b border-gray-200 shadow-sm">
    <div class="container mx-auto max-w-7xl px-6 py-3 flex items-center justify-between flex-wrap gap-4">

        
        <div class="flex items-center overflow-x-auto whitespace-nowrap">
            <a href="<?php echo e(route('site.shop.profile', ['slug' => $shop->slug])); ?>"
               class="nav-tab <?php echo e(!isset($categoryId) && ($activeTab ?? 'all') === 'all' ? 'active' : ''); ?>">
                <i class="fa-solid fa-grid-2"></i>
                Tất cả
            </a>

            <a href="<?php echo e(route('site.shop.profile', ['slug' => $shop->slug])); ?>?tab=best&sort=best_seller"
               class="nav-tab <?php echo e(($activeTab ?? '') === 'best' ? 'active' : ''); ?>">
                <i class="fa-solid fa-fire"></i>
                Bán chạy
            </a>

            <a href="<?php echo e(route('site.shop.profile', ['slug' => $shop->slug])); ?>?sort=created_at&tab=new"
               class="nav-tab <?php echo e(($activeTab ?? '') === 'new' ? 'active' : ''); ?>">
                <i class="fa-solid fa-sparkles"></i>
                Mới nhất
            </a>
        </div>

        
        <form action="<?php echo e(route('site.shop.profile', ['slug' => $shop->slug])); ?>"
              method="GET"
              class="shop-search w-full sm:w-auto sm:min-w-[280px]">
            <i class="fa-solid fa-magnifying-glass search-icon"></i>

            <input type="text"
                   name="q"
                   value="<?php echo e($searchQuery ?? ''); ?>"
                   placeholder="Tìm trong shop..."
                   class="w-full">
        </form>

    </div>
</nav>
    
    <?php if(!isset($categoryId) && empty($searchQuery) && $bestSellers->count() > 0 && ($activeTab ?? 'all') === 'all'): ?>
    <section class="py-10 bg-gradient-to-b from-[#fef9f6] to-white">
        <div class="container mx-auto max-w-7xl px-6">
            <div class="section-heading fade-up">
                <h2><i class="fa-solid fa-fire-flame-curved text-orange-500 mr-2"></i> Bán chạy nhất</h2>
                <div class="line"></div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 fade-up">
                <?php $__currentLoopData = $bestSellers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="product-card">
                    <div class="card-img">
                        <span class="bestseller-badge"><i class="fa-solid fa-fire mr-1"></i>Hot</span>
                        <?php if($product->price_sale && $product->price_sale < $product->price_buy): ?>
                            <?php $salePercent = round(100 - ($product->price_sale / $product->price_buy) * 100); ?>
                            <span class="sale-badge">-<?php echo e($salePercent); ?>%</span>
                        <?php endif; ?>
                        <a href="<?php echo e(route('site.product.detail', ['slug' => $product->slug])); ?>">
                            <img src="<?php echo e(asset('images/product/' . $product->thumbnail)); ?>"
                                 alt="<?php echo e($product->name); ?>" loading="lazy">
                        </a>
                        <div class="card-overlay">
                            <form method="POST" action="<?php echo e(route('site.addcart', ['id' => $product->id])); ?>">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="qty" value="1">
                                <button type="submit" class="card-action-btn btn-add-cart">
                                    <i class="fa-solid fa-cart-plus"></i>
                                </button>
                            </form>
                            <a href="<?php echo e(route('site.product.detail', ['slug' => $product->slug])); ?>" class="card-action-btn btn-view-detail">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                        </div>
                    </div>
                    <div class="p-3">
                        <h3 class="text-xs font-semibold text-gray-800 line-clamp-2 min-h-[32px] leading-tight">
                            <?php echo e($product->name); ?>

                        </h3>
                        <div class="mt-2">
                            <?php if($product->price_sale && $product->price_sale < $product->price_buy): ?>
                                <div class="price-main"><?php echo e(number_format($product->price_sale)); ?>đ</div>
                                <div class="price-old"><?php echo e(number_format($product->price_buy)); ?>đ</div>
                            <?php else: ?>
                                <div class="price-main"><?php echo e(number_format($product->price_buy)); ?>đ</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    
    <section class="py-8 bg-[#f8fafc]">
        <div class="container mx-auto max-w-7xl px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

                
                <aside class="lg:col-span-3 space-y-6">
                    
                    <div class="sidebar-card fade-up">
                        <div class="sidebar-title">Danh mục Shop</div>
                        <div class="space-y-1">
                            <a href="<?php echo e(route('site.shop.profile', ['slug' => $shop->slug])); ?>"
                               class="cat-link <?php echo e(!isset($categoryId) ? 'active' : ''); ?>">
                                <span><i class="fa-solid fa-grid-2 mr-2 text-xs"></i> Tất cả</span>
                                <span class="cat-count"><?php echo e($stats['total_products']); ?></span>
                            </a>
                            <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php
                                    $catProductCount = $shop->products()
                                        ->where('products.category_id', $category->id)
                                        ->where('products.status', 1)
                                        ->count();
                                ?>
                                <a href="<?php echo e(route('site.shop.filter-category', ['slug' => $shop->slug, 'categoryId' => $category->id])); ?>"
                                   class="cat-link <?php echo e((isset($categoryId) && $categoryId == $category->id) ? 'active' : ''); ?>">
                                    <span><i class="fa-solid fa-tag mr-2 text-xs"></i> <?php echo e($category->name); ?></span>
                                    <span class="cat-count"><?php echo e($catProductCount); ?></span>
                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <p class="text-sm text-gray-400 px-3 py-2">Chưa có danh mục</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    
                    <?php if($relatedShops->count() > 0): ?>
                    <div class="sidebar-card fade-up">
                        <div class="sidebar-title">Shop khác</div>
                        <div class="space-y-1">
                            <?php $__currentLoopData = $relatedShops; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $relatedShop): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(route('site.shop.profile', ['slug' => $relatedShop->slug])); ?>"
                               class="related-shop-card">
                                <img src="<?php echo e(asset('images/brand/' . $relatedShop->image)); ?>"
                                     onerror="this.src='https://ui-avatars.com/api/?name=<?php echo e(urlencode($relatedShop->name)); ?>&background=0f172a&color=fff&size=80'"
                                     alt="<?php echo e($relatedShop->name); ?>"
                                     class="w-10 h-10 rounded-full object-cover border border-gray-100 flex-shrink-0">
                                <div class="flex-grow min-w-0">
                                    <p class="font-bold text-xs text-gray-900 truncate"><?php echo e($relatedShop->name); ?></p>
                                    <p class="text-[10px] text-gray-400"><?php echo e($relatedShop->products()->where('products.status', 1)->count()); ?> sản phẩm</p>
                                </div>
                            </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </aside>

                
                <main class="lg:col-span-9">
                    
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6 fade-up">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Sắp xếp:</span>
                            <?php
                                $currentSort = request('sort', 'created_at');
                                $baseUrl = isset($categoryId)
                                    ? route('site.shop.filter-category', ['slug' => $shop->slug, 'categoryId' => $categoryId])
                                    : route('site.shop.profile', ['slug' => $shop->slug]);
                                $queryParams = request()->except(['sort', 'page']);
                            ?>
                            <a href="<?php echo e($baseUrl); ?>?<?php echo e(http_build_query(array_merge($queryParams, ['sort' => 'created_at']))); ?>"
                               class="sort-pill <?php echo e($currentSort == 'created_at' ? 'active' : ''); ?>">Mới nhất</a>
                            <a href="<?php echo e($baseUrl); ?>?<?php echo e(http_build_query(array_merge($queryParams, ['sort' => 'price_buy']))); ?>"
                               class="sort-pill <?php echo e($currentSort == 'price_buy' ? 'active' : ''); ?>">Giá thấp</a>
                            <a href="<?php echo e($baseUrl); ?>?<?php echo e(http_build_query(array_merge($queryParams, ['sort' => 'price_buy_desc']))); ?>"
                               class="sort-pill <?php echo e($currentSort == 'price_buy_desc' ? 'active' : ''); ?>">Giá cao</a>
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="?<?php echo e(http_build_query(array_merge(request()->except('view'), ['view' => 'grid']))); ?>"
                               class="sort-pill <?php echo e(request('view', 'grid') == 'grid' ? 'active' : ''); ?>">
                                <i class="fa-solid fa-grid-2"></i>
                            </a>
                            <a href="?<?php echo e(http_build_query(array_merge(request()->except('view'), ['view' => 'list']))); ?>"
                               class="sort-pill <?php echo e(request('view') == 'list' ? 'active' : ''); ?>">
                                <i class="fa-solid fa-list"></i>
                            </a>
                        </div>
                    </div>

                    
                    <?php if(!empty($searchQuery)): ?>
                    <div class="mb-6 px-4 py-3 bg-white rounded-xl border border-gray-100 flex items-center justify-between">
                        <p class="text-sm text-gray-600">
                            Kết quả tìm kiếm cho "<span class="font-bold text-gray-900"><?php echo e($searchQuery); ?></span>"
                            — <?php echo e($products->total()); ?> sản phẩm
                        </p>
                        <a href="<?php echo e(route('site.shop.profile', ['slug' => $shop->slug])); ?>" class="text-xs font-bold text-red-500 hover:underline">
                            <i class="fa-solid fa-xmark mr-1"></i>Xóa bộ lọc
                        </a>
                    </div>
                    <?php endif; ?>

                    
                    <?php if(request('view', 'grid') == 'grid'): ?>
                        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5">
                            <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="product-card fade-up" style="transition-delay: <?php echo e($index * 50); ?>ms">
                                    <div class="card-img">
                                        <?php if($product->price_sale && $product->price_sale < $product->price_buy): ?>
                                            <?php $salePercent = round(100 - ($product->price_sale / $product->price_buy) * 100); ?>
                                            <span class="sale-badge">-<?php echo e($salePercent); ?>%</span>
                                        <?php endif; ?>
                                        <a href="<?php echo e(route('site.product.detail', ['slug' => $product->slug])); ?>">
                                            <img src="<?php echo e(asset('images/product/' . $product->thumbnail)); ?>"
                                                 alt="<?php echo e($product->name); ?>" loading="lazy">
                                        </a>
                                        <div class="card-overlay">
                                            <form method="POST" action="<?php echo e(route('site.addcart', ['id' => $product->id])); ?>">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="qty" value="1">
                                                <button type="submit" class="card-action-btn btn-add-cart">
                                                    <i class="fa-solid fa-cart-plus"></i> Thêm
                                                </button>
                                            </form>
                                            <a href="<?php echo e(route('site.product.detail', ['slug' => $product->slug])); ?>" class="card-action-btn btn-view-detail">
                                                Chi tiết
                                            </a>
                                        </div>
                                    </div>
                                    <div class="p-4">
                                        <a href="<?php echo e(route('site.product.detail', ['slug' => $product->slug])); ?>" class="block">
                                            <h3 class="text-sm font-semibold text-gray-800 line-clamp-2 min-h-[40px] leading-snug hover:text-[var(--shop-accent)] transition-colors">
                                                <?php echo e($product->name); ?>

                                            </h3>
                                        </a>
                                        
                                        <?php if($product->reviews_count > 0): ?>
                                        <div class="flex items-center gap-2 mt-2">
                                            <div class="stars">
                                                <?php for($i = 1; $i <= 5; $i++): ?>
                                                    <i class="fa-solid fa-star star <?php echo e($i <= round($product->average_rating) ? '' : 'empty'); ?>"></i>
                                                <?php endfor; ?>
                                            </div>
                                            <span class="text-[10px] text-gray-400">(<?php echo e($product->reviews_count); ?>)</span>
                                        </div>
                                        <?php endif; ?>
                                        
                                        <div class="mt-2">
                                            <?php if($product->price_sale && $product->price_sale < $product->price_buy): ?>
                                                <div class="price-main"><?php echo e(number_format($product->price_sale)); ?>đ</div>
                                                <div class="price-old"><?php echo e(number_format($product->price_buy)); ?>đ</div>
                                            <?php else: ?>
                                                <div class="price-main"><?php echo e(number_format($product->price_buy)); ?>đ</div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="col-span-full empty-state">
                                    <div class="empty-icon"><i class="fa-solid fa-box-open"></i></div>
                                    <h3 class="text-lg font-bold text-gray-500 mb-2">Chưa có sản phẩm</h3>
                                    <p class="text-sm text-gray-400">Shop hiện chưa có sản phẩm nào trong danh mục này.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        
                        <div class="space-y-4">
                            <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="product-card fade-up flex flex-row items-center gap-5 p-4" style="transition-delay: <?php echo e($index * 50); ?>ms; border-radius: 16px;">
                                    <a href="<?php echo e(route('site.product.detail', ['slug' => $product->slug])); ?>"
                                       class="flex-shrink-0 w-28 h-28 md:w-36 md:h-36 rounded-xl overflow-hidden bg-gray-50 grid place-items-center">
                                        <img src="<?php echo e(asset('images/product/' . $product->thumbnail)); ?>"
                                             alt="<?php echo e($product->name); ?>" class="h-full w-full object-contain p-2" loading="lazy">
                                    </a>
                                    <div class="flex-1 min-w-0">
                                        <a href="<?php echo e(route('site.product.detail', ['slug' => $product->slug])); ?>">
                                            <h3 class="text-base font-semibold text-gray-800 line-clamp-2 hover:text-[var(--shop-accent)] transition-colors">
                                                <?php echo e($product->name); ?>

                                            </h3>
                                        </a>
                                        <?php if($product->reviews_count > 0): ?>
                                        <div class="flex items-center gap-2 mt-2">
                                            <div class="stars">
                                                <?php for($i = 1; $i <= 5; $i++): ?>
                                                    <i class="fa-solid fa-star star <?php echo e($i <= round($product->average_rating) ? '' : 'empty'); ?>"></i>
                                                <?php endfor; ?>
                                            </div>
                                            <span class="text-xs text-gray-400">(<?php echo e($product->reviews_count); ?>)</span>
                                        </div>
                                        <?php endif; ?>
                                        <div class="mt-3 flex items-center justify-between">
                                            <div>
                                                <?php if($product->price_sale && $product->price_sale < $product->price_buy): ?>
                                                    <span class="price-main text-lg"><?php echo e(number_format($product->price_sale)); ?>đ</span>
                                                    <span class="price-old ml-2"><?php echo e(number_format($product->price_buy)); ?>đ</span>
                                                <?php else: ?>
                                                    <span class="price-main text-lg"><?php echo e(number_format($product->price_buy)); ?>đ</span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="flex gap-2">
                                                <form method="POST" action="<?php echo e(route('site.addcart', ['id' => $product->id])); ?>">
                                                    <?php echo csrf_field(); ?>
                                                    <input type="hidden" name="qty" value="1">
                                                    <button type="submit" class="card-action-btn btn-add-cart text-xs">
                                                        <i class="fa-solid fa-cart-plus"></i> Thêm
                                                    </button>
                                                </form>
                                                <a href="<?php echo e(route('site.product.detail', ['slug' => $product->slug])); ?>"
                                                   class="card-action-btn btn-view-detail text-xs border border-gray-200">
                                                    Chi tiết <i class="fa-solid fa-arrow-right"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="empty-state">
                                    <div class="empty-icon"><i class="fa-solid fa-box-open"></i></div>
                                    <h3 class="text-lg font-bold text-gray-500 mb-2">Chưa có sản phẩm</h3>
                                    <p class="text-sm text-gray-400">Shop hiện chưa có sản phẩm nào.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    
                    <div class="mt-12 flex justify-center">
                        <div class="bg-white rounded-2xl shadow-sm px-6 py-4 border border-slate-100 flex items-center justify-center">
                            <?php echo e($products->links('vendor.pagination.tailwind')); ?>

                        </div>
                    </div>
                </main>

            </div>
        </div>
    </section>

    
    <script>
    document.addEventListener('DOMContentLoaded', function() {

        // === Toast notification ===
        function showToast(message, type = 'success') {
            const toast = document.getElementById('shop-toast');
            const msgEl = document.getElementById('toast-message');
            msgEl.textContent = message;
            toast.style.background = type === 'error' ? '#dc2626' : '#0f172a';
            toast.classList.add('show');
            setTimeout(() => toast.classList.remove('show'), 3000);
        }

        // === Follow Shop ===
        const followBtn = document.getElementById('follow-btn');
        if (followBtn) {
            followBtn.addEventListener('click', function() {
                const shopId = this.dataset.shopId;

                fetch(`/shop/${shopId}/follow`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                        'Content-Type': 'application/json',
                    },
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        showToast(data.message);
                        this.classList.add('followed');
                        this.innerHTML = '<i class="fa-solid fa-check mr-2"></i> Đã theo dõi';
                        this.disabled = true;
                    } else {
                        showToast(data.message, 'error');
                    }
                })
                .catch(() => showToast('Vui lòng đăng nhập để theo dõi', 'error'));
            });
        }

        // === Sticky nav shadow ===
        const shopNav = document.getElementById('shop-nav');
        if (shopNav) {
            window.addEventListener('scroll', () => {
                shopNav.classList.toggle('scrolled', window.scrollY > 400);
            });
        }

        // === Fade-up animation on scroll ===
        const fadeEls = document.querySelectorAll('.fade-up');
        if (fadeEls.length) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

            fadeEls.forEach(el => observer.observe(el));
        }

        // === Counter animation for stats ===
        const statValues = document.querySelectorAll('.stat-value[data-count]');
        statValues.forEach(el => {
            const target = parseInt(el.dataset.count) || 0;
            if (target === 0) return;
            let current = 0;
            const duration = 1500;
            const step = Math.max(1, Math.floor(target / (duration / 16)));
            const timer = setInterval(() => {
                current += step;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                el.textContent = new Intl.NumberFormat('vi-VN').format(current);
            }, 16);
        });
    });
    </script>

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d)): ?>
<?php $component = $__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d; ?>
<?php unset($__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d); ?>
<?php endif; ?>
<?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/frontend/shop-profile.blade.php ENDPATH**/ ?>