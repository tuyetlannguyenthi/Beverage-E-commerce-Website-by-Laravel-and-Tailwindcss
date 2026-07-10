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
        if (!function_exists('highlightQuery')) {
            function highlightQuery($text, $query) {
                if (empty($query)) return e($text);
                $escapedText = e($text);
                $escapedQuery = e($query);
                try {
                    $pattern = preg_quote($escapedQuery, '/');
                    return preg_replace('/(' . $pattern . ')/iu', '<mark class="bg-yellow-100 text-slate-900 font-semibold px-0.5 rounded">$1</mark>', $escapedText);
                } catch (\Exception $e) {
                    return $escapedText;
                }
            }
        }
    ?>
     <?php $__env->slot('title', null, []); ?> Kết quả tìm kiếm<?php echo e($q ? ' cho "' . $q . '"' : ''); ?> - Beverage Shop <?php $__env->endSlot(); ?>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { font-family: 'Inter', sans-serif; background: radial-gradient(circle at top, #ffffff, #f8fafc); }
        .glass {
            backdrop-filter: blur(20px);
            background: rgba(255, 255, 255, 0.7);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
        .shadow-soft { box-shadow: 0 20px 60px -10px rgba(0, 0, 0, 0.08); }
        .product-hover {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .product-hover:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.08);
        }
        
        .search-container { transition: all 0.35s ease; border-bottom: 1px solid #e2e8f0; }
        .search-container:focus-within { border-color: #000; transform: translateY(-2px); }
        .btn-luxury { position: relative; overflow: hidden; transition: all 0.35s ease; }
        .btn-luxury:hover { background: #000; color: #fff; letter-spacing: 0.12em; }
    </style>

    <!-- Alpine.js Tab + Search State -->
    <div x-data="{ 
        activeTab: '<?php echo e(request('tab', 'all')); ?>',
        setTab(tab) {
            this.activeTab = tab;
            const url = new URL(window.location.href);
            url.searchParams.set('tab', tab);
            window.history.pushState({}, '', url.toString());
            document.querySelectorAll('a').forEach(a => {
                if (a.href && (a.href.includes('page_products') || a.href.includes('page_shops') || a.href.includes('page_articles'))) {
                    try {
                        let linkUrl = new URL(a.href);
                        linkUrl.searchParams.set('tab', tab);
                        a.href = linkUrl.toString();
                    } catch(e) {}
                }
            });
        }
    }" x-init="setTab(activeTab)" class="min-h-screen bg-slate-50 pb-24">

        <!-- HERO BANNER - Light Glassmorphism (sync with homepage) -->
        <section class="pt-28 pb-36 text-center relative overflow-hidden bg-white">
            <!-- Background glow matching homepage -->
            <div class="absolute inset-0 -z-10">
                <div class="absolute w-[600px] h-[600px] bg-blue-100 blur-[120px] top-[-200px] left-1/2 -translate-x-1/2 opacity-40"></div>
                <div class="absolute w-[400px] h-[400px] bg-indigo-100 blur-[100px] bottom-0 right-0 opacity-30"></div>
            </div>

            <div class="max-w-4xl mx-auto px-6">
                <span class="text-xs tracking-[0.4em] text-slate-400 uppercase font-semibold block mb-4">
                    Universal Search Results
                </span>
                <h1 class="text-4xl md:text-5xl font-black text-slate-900 tracking-tight leading-tight mb-4">
                    KẾT QUẢ TÌM KIẾM TOÀN DIỆN
                </h1>
                <?php if($q): ?>
                    <p class="text-slate-500 text-base mb-8">
                        Tìm thấy <span class="font-black text-slate-900"><?php echo e($productsCount + $articlesCount); ?></span> kết quả cho từ khóa 
                        <span class="font-black text-blue-600">"<?php echo e($q); ?>"</span>
                    </p>
                <?php else: ?>
                    <p class="text-slate-400 text-base mb-8">Nhập từ khóa để tìm kiếm đại lý, sản phẩm, tin tức & chính sách</p>
                <?php endif; ?>

                <!-- Search bar with Alpine.js popover - matches homepage exactly -->
                <div x-data="searchDropdown()" x-init="init()" class="relative max-w-2xl mx-auto mt-2 z-[200]">
                    <form action="<?php echo e(route('site.search')); ?>" method="GET"
                          @submit="saveSearchHistory(q)"
                          class="glass rounded-2xl px-6 py-4 shadow-soft relative z-[210]">
                        <input type="hidden" name="tab" :value="$el.closest('[x-data]').querySelector('[x-data]') ? 'all' : 'all'">
                        <div class="search-container flex items-center">
                            <svg class="w-5 h-5 text-slate-500 mr-3" fill="none" stroke="currentColor">
                                <path stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <input name="q" x-model="q" @focus="open = true" @click.away="open = false"
                                   @input.debounce.300ms="fetchSuggestions()"
                                   value="<?php echo e($q); ?>"
                                   placeholder="Tìm kiếm nước uống, thương hiệu, đại lý..." autocomplete="off"
                                   class="flex-1 bg-transparent text-lg text-slate-900 focus:outline-none placeholder:text-slate-400" />
                            <button type="submit"
                                class="btn-luxury ml-4 px-5 py-2 rounded-full text-sm font-bold uppercase border border-black hover:bg-black hover:text-white transition-all">
                                Tìm kiếm
                            </button>
                        </div>
                    </form>

                    <!-- POPOVER DROPDOWN -->
                    <div x-show="open" x-transition.opacity
                         class="absolute top-[105%] left-0 right-0 bg-white/95 backdrop-blur-md rounded-2xl shadow-2xl border border-slate-100 p-6 z-[200] text-left mt-2 max-h-[450px] overflow-y-auto">
                        <div x-show="q.trim().length < 2">
                            <div class="mb-6" x-show="history.length > 0">
                                <div class="flex justify-between items-center mb-3">
                                    <h4 class="text-[10px] uppercase tracking-widest font-black text-slate-400">Lịch sử tìm kiếm</h4>
                                    <button type="button" @click="clearAllHistory()" class="text-[10px] text-red-500 hover:underline font-bold uppercase tracking-wider">Xóa tất cả</button>
                                </div>
                                <div class="space-y-1">
                                    <template x-for="(item, index) in history" :key="index">
                                        <div class="flex justify-between items-center group/item hover:bg-slate-50 px-3 py-2 rounded-xl transition-colors">
                                            <button type="button" @click="searchFor(item)" class="flex-1 text-left text-sm text-slate-700 font-semibold hover:text-black" x-text="item"></button>
                                            <button type="button" @click="deleteHistoryItem(item)" class="text-slate-400 hover:text-red-500 p-1 opacity-0 group-hover/item:opacity-100 transition-opacity">
                                                <i class="fa-solid fa-xmark text-xs"></i>
                                            </button>
                                        </div>
                                    </template>
                                </div>
                            </div>
                            <div>
                                <h4 class="text-[10px] uppercase tracking-widest font-black text-slate-400 mb-3">Tìm kiếm thịnh hành</h4>
                                <div class="flex flex-wrap gap-2">
                                    <template x-for="word in trending" :key="word">
                                        <button type="button" @click="searchFor(word)" class="px-4 py-2 bg-slate-50 hover:bg-slate-900 hover:text-white rounded-xl text-xs font-bold text-slate-700 transition-all uppercase tracking-wider" x-text="word"></button>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <div x-show="q.trim().length >= 2">
                            <div x-show="loading" class="py-6 text-center text-slate-400">
                                <i class="fa-solid fa-spinner animate-spin text-lg"></i>
                                <p class="text-[10px] mt-2 font-bold uppercase tracking-wider">Đang tìm gợi ý...</p>
                            </div>
                            <div x-show="!loading">
                                <div x-show="!suggestions.keywords.length && !suggestions.products.length" class="text-center py-6 text-slate-400 text-sm">
                                    Không tìm thấy gợi ý cho "<span x-text="q" class="font-bold text-slate-800"></span>"
                                </div>
                                <div class="space-y-6" x-show="suggestions.keywords.length || suggestions.products.length">
                                    <div x-show="suggestions.keywords.length > 0">
                                        <h4 class="text-[10px] uppercase tracking-widest font-black text-slate-400 mb-2">Từ khóa liên quan</h4>
                                        <div class="space-y-0.5">
                                            <template x-for="kw in suggestions.keywords" :key="kw">
                                                <button type="button" @click="searchFor(kw)" class="w-full text-left py-2 px-3 hover:bg-slate-50 text-xs text-slate-700 rounded-lg font-bold flex items-center gap-2 transition-colors">
                                                    <i class="fa-solid fa-magnifying-glass text-slate-400 text-xs"></i>
                                                    <span x-html="highlight(kw)"></span>
                                                </button>
                                            </template>
                                        </div>
                                    </div>
                                    <div x-show="suggestions.products.length > 0">
                                        <h4 class="text-[10px] uppercase tracking-widest font-black text-slate-400 mb-2">Sản phẩm gợi ý</h4>
                                        <div class="space-y-1.5">
                                            <template x-for="prod in suggestions.products" :key="prod.id">
                                                <a :href="'/chi-tiet-san-pham/' + prod.slug" class="flex items-center gap-3 p-2 hover:bg-slate-50 rounded-xl transition-colors border border-transparent hover:border-slate-100">
                                                    <img :src="'/images/product/' + prod.thumbnail" class="w-9 h-9 object-cover rounded-lg bg-slate-50">
                                                    <div class="flex-1 min-w-0">
                                                        <h5 class="text-xs font-bold text-slate-900 truncate uppercase" x-html="highlight(prod.name)"></h5>
                                                        <p class="text-[9px] text-slate-400 font-bold uppercase tracking-wider" x-text="prod.category"></p>
                                                    </div>
                                                    <span class="text-xs font-black text-slate-950" x-text="formatPrice(prod.price) + 'đ'"></span>
                                                </a>
                                            </template>
                                        </div>
                                    </div>
                                    <div x-show="suggestions.shops.length > 0">
                                        <h4 class="text-[10px] uppercase tracking-widest font-black text-slate-400 mb-2">Gian hàng / Đại lý</h4>
                                        <div class="space-y-1.5">
                                            <template x-for="shop in suggestions.shops" :key="shop.id">
                                                <a :href="'/shop/' + shop.slug" class="flex items-center gap-3 p-2 hover:bg-slate-50 rounded-xl transition-colors border border-transparent hover:border-slate-100">
                                                    <div class="w-8 h-8 bg-slate-950 rounded-full flex items-center justify-center text-white text-[10px] font-black" x-text="shop.name.charAt(0)"></div>
                                                    <div class="flex-grow min-w-0">
                                                        <h5 class="text-xs font-bold text-slate-900 truncate uppercase" x-html="highlight(shop.name)"></h5>
                                                        <p class="text-[9px] text-slate-400 truncate" x-html="highlight(shop.address)"></p>
                                                    </div>
                                                    <span class="text-[9px] bg-blue-50 text-blue-600 font-extrabold px-2 py-0.5 rounded-full" x-text="shop.distance ? shop.distance.toFixed(1) + ' km' : ''"></span>
                                                </a>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Trending quick links -->
                <div class="mt-6 flex justify-center gap-6 text-xs uppercase tracking-widest text-slate-500 font-bold">
                    <a href="<?php echo e(route('site.search')); ?>?q=nước ép" class="hover:text-black transition-colors">Juice</a>
                    <a href="<?php echo e(route('site.search')); ?>?q=coca" class="hover:text-black transition-colors">Coca-Cola</a>
                    <a href="<?php echo e(route('site.search')); ?>?q=trà" class="hover:text-black transition-colors">Tea</a>
                    <a href="<?php echo e(route('site.search')); ?>?q=soda" class="hover:text-black transition-colors">Soda</a>
                </div>
            </div>
        </section>

        <!-- MAIN CONTAINER -->
        <div class="container mx-auto max-w-7xl px-4 pt-2 relative z-20">
            
            <!-- TABS NAVIGATION -->
            <div class="glass-card rounded-2xl shadow-xl border border-white/40 p-2 mb-10 max-w-3xl mx-auto">
                <div class="flex flex-wrap md:flex-nowrap justify-between items-center text-xs md:text-sm font-bold text-slate-600">
                    <button @click="setTab('all')" 
                            :class="activeTab === 'all' ? 'bg-slate-950 text-white shadow-lg' : 'hover:bg-slate-100 hover:text-slate-950'" 
                            class="flex-1 py-3.5 px-4 rounded-xl transition-all duration-300 flex items-center justify-center gap-2">
                        <i class="fa-solid fa-list-ul text-xs"></i>
                        <span>Tất cả</span>
                    </button>
                    
                    <button @click="setTab('products')" 
                            :class="activeTab === 'products' ? 'bg-slate-950 text-white shadow-lg' : 'hover:bg-slate-100 hover:text-slate-950'" 
                            class="flex-1 py-3.5 px-4 rounded-xl transition-all duration-300 flex items-center justify-center gap-2">
                        <i class="fa-solid fa-bottle-water text-xs"></i>
                        <span>Sản phẩm</span>
                        <span :class="activeTab === 'products' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700'" class="text-[9px] px-2 py-0.5 rounded-full font-extrabold"><?php echo e($productsCount); ?></span>
                    </button>

                    <button @click="setTab('articles')" 
                            :class="activeTab === 'articles' ? 'bg-slate-950 text-white shadow-lg' : 'hover:bg-slate-100 hover:text-slate-950'" 
                            class="flex-1 py-3.5 px-4 rounded-xl transition-all duration-300 flex items-center justify-center gap-2">
                        <i class="fa-solid fa-newspaper text-xs"></i>
                        <span>Tin tức / Chính sách</span>
                        <span :class="activeTab === 'articles' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700'" class="text-[9px] px-2 py-0.5 rounded-full font-extrabold"><?php echo e($articlesCount); ?></span>
                    </button>
                </div>
            </div>

            <!-- NO RESULTS STATE -->
            <?php if($productsCount == 0 && $articlesCount == 0): ?>
                <div class="bg-white rounded-3xl shadow-xl p-16 text-center max-w-3xl mx-auto border border-gray-100 mb-16">
                    <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6 text-slate-400">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <h2 class="text-xl md:text-2xl font-bold text-slate-800 mb-3">Rất tiếc, chúng tôi không tìm thấy kết quả nào phù hợp với từ khóa <span class="text-red-500">"<?php echo e($q); ?>"</span>.</h2>
                    <p class="text-slate-500 mb-8 max-w-md mx-auto text-sm">Vui lòng kiểm tra lại chính tả hoặc thử tìm kiếm với các danh mục phổ biến khác như nước ép, soda, trà...</p>
                    
                    <div class="border-t border-slate-100 pt-8 max-w-lg mx-auto">
                        <h3 class="text-[10px] uppercase tracking-widest font-black text-slate-400 mb-4">Gợi ý tìm kiếm phổ biến</h3>
                        <div class="flex flex-wrap justify-center gap-3">
                            <a href="<?php echo e(route('site.search')); ?>?q=nước ép" class="px-5 py-2.5 rounded-full bg-slate-50 hover:bg-slate-900 hover:text-white transition-all text-xs font-bold text-slate-600 uppercase tracking-wider">Nước ép</a>
                            <a href="<?php echo e(route('site.search')); ?>?q=trà" class="px-5 py-2.5 rounded-full bg-slate-50 hover:bg-slate-900 hover:text-white transition-all text-xs font-bold text-slate-600 uppercase tracking-wider">Trà</a>
                            <a href="<?php echo e(route('site.search')); ?>?q=soda" class="px-5 py-2.5 rounded-full bg-slate-50 hover:bg-slate-900 hover:text-white transition-all text-xs font-bold text-slate-600 uppercase tracking-wider">Soda</a>
                            <a href="<?php echo e(route('site.search')); ?>?q=coca" class="px-5 py-2.5 rounded-full bg-slate-50 hover:bg-slate-900 hover:text-white transition-all text-xs font-bold text-slate-600 uppercase tracking-wider">Coca-Cola</a>
                        </div>
                    </div>
                </div>

                <!-- RECOMMENDED PRODUCTS ("Có thể bạn quan tâm") -->
                <?php if($recommendProducts->count() > 0): ?>
                    <div class="space-y-8">
                        <div class="text-center">
                            <h2 class="text-xl md:text-2xl font-black text-slate-900 uppercase tracking-tight">Có thể bạn quan tâm</h2>
                            <p class="text-xs text-slate-400 mt-1 uppercase tracking-widest font-bold">Các sản phẩm nước giải khát bán chạy nhất</p>
                        </div>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                            <?php $__currentLoopData = $recommendProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php 
                                    $displaySale = $product->price_sale ?? 0;
                                    $displayBuy  = $product->price_buy ?? 0;
                                    $currentPrice = $displaySale > 0 ? $displaySale : $displayBuy;
                                ?>
                                <div class="group relative flex flex-col h-full bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 product-hover border border-slate-100">
                                    <div class="relative aspect-[3/4] overflow-hidden bg-slate-50">
                                        <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" 
                                             src="<?php echo e(asset('images/product/' . $product->thumbnail)); ?>" 
                                             alt="<?php echo e($product->name); ?>">
                                        
                                        <?php if($product->price_sale > 0 && $product->price_buy > 0): ?>
                                            <div class="absolute top-4 left-4 bg-red-600 text-white text-[10px] font-black px-2.5 py-1 rounded-md tracking-wider uppercase shadow-md">
                                                -<?php echo e(round((($product->price_buy - $product->price_sale) / $product->price_buy) * 100)); ?>%
                                            </div>
                                        <?php endif; ?>

                                        <div class="absolute inset-x-0 bottom-0 p-4 translate-y-full group-hover:translate-y-0 transition-transform duration-300 bg-gradient-to-t from-slate-950/60 to-transparent">
                                            <a href="<?php echo e(route('site.product.detail', $product->slug)); ?>" class="w-full bg-white text-slate-950 py-3 text-[10px] font-black text-center block tracking-[0.2em] rounded-xl shadow-xl hover:bg-slate-950 hover:text-white transition-colors">
                                                EXPLORE NOW
                                            </a>
                                        </div>
                                    </div>

                                    <div class="flex flex-col flex-1 p-5">
                                        <span class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-1"><?php echo e($product->category->name ?? 'Beverage'); ?></span>
                                        <h3 class="text-slate-800 font-bold text-sm leading-snug uppercase tracking-wide group-hover:text-blue-600 transition-colors flex-1 mb-2">
                                            <a href="<?php echo e(route('site.product.detail', $product->slug)); ?>"><?php echo e($product->name); ?></a>
                                        </h3>
                                        
                                        <div class="flex items-baseline gap-2 mt-auto">
                                            <span class="text-slate-950 font-black text-base">
                                                <?php echo e(number_format($currentPrice)); ?>đ
                                            </span>
                                            <?php if($displaySale > 0): ?>
                                                <span class="text-slate-400 line-through text-xs italic"><?php echo e(number_format($displayBuy)); ?>đ</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                <?php endif; ?>
            <?php else: ?>

                <!-- TAB 1: ALL RESULTS (SUMMARY TAB) -->
      
                <div class="space-y-8">

                    <!-- 2. Products Section (Top 8) -->
                    <?php if($productsCount > 0): ?>
                        <div>
                            <div class="flex justify-between items-end mb-8 pb-4 border-b border-slate-200/60">
                                <div>
                                    <h2 class="text-xl md:text-2xl font-black text-slate-900 tracking-tight uppercase">Sản phẩm nổi bật</h2>
                                    <p class="text-xs text-slate-400 mt-1 uppercase tracking-widest font-bold">Top products matching search</p>
                                </div>
                                <?php if($productsCount > 8): ?>
                                    <button @click="setTab('products')" class="text-xs font-bold text-slate-950 hover:text-blue-600 uppercase tracking-wider transition-colors flex items-center gap-1.5 group">
                                        <span>Xem tất cả (<?php echo e($productsCount); ?>)</span>
                                        <i class="fa-solid fa-arrow-right-long transition-transform group-hover:translate-x-1"></i>
                                    </button>
                                <?php endif; ?>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                                <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php 
                                        $displaySale = $product->price_sale ?? 0;
                                        $displayBuy  = $product->price_buy ?? 0;
                                        $currentPrice = $displaySale > 0 ? $displaySale : $displayBuy;
                                    ?>
                                    
                                    <div class="group relative flex flex-col h-full bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-355 product-hover border border-slate-100">
                                        <div class="relative aspect-[3/4] overflow-hidden bg-slate-50">
                                            <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" 
                                                 src="<?php echo e(asset('images/product/' . $product->thumbnail)); ?>" 
                                                 alt="<?php echo e($product->name); ?>">
                                            
                                            <?php if($product->price_sale > 0 && $product->price_buy > 0): ?>
                                                <div class="absolute top-4 left-4 bg-red-600 text-white text-[10px] font-black px-2.5 py-1 rounded-md tracking-wider uppercase shadow-md">
                                                    -<?php echo e(round((($product->price_buy - $product->price_sale) / $product->price_buy) * 100)); ?>%
                                                </div>
                                            <?php elseif($product->status == 1): ?>
                                                <div class="absolute top-4 left-4 bg-slate-950 text-white text-[10px] font-black px-2.5 py-1 rounded-md tracking-wider uppercase shadow-md">
                                                    New
                                                </div>
                                            <?php endif; ?>

                                            <?php if($product->distance !== null): ?>
                                                <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-md text-slate-800 text-[8px] font-black px-2.5 py-1 rounded-md tracking-wider uppercase shadow-md">
                                                    <?php echo e(number_format($product->distance, 1)); ?> km
                                                </div>
                                            <?php endif; ?>

                                            <div class="absolute inset-x-0 bottom-0 p-4 translate-y-full group-hover:translate-y-0 transition-transform duration-300 bg-gradient-to-t from-slate-950/60 to-transparent">
                                                <a href="<?php echo e(route('site.product.detail', $product->slug)); ?>" class="w-full bg-white text-slate-950 py-3 text-[10px] font-black text-center block tracking-[0.2em] rounded-xl shadow-xl hover:bg-slate-950 hover:text-white transition-colors">
                                                    EXPLORE NOW
                                                </a>
                                            </div>
                                        </div>

                                        <div class="flex flex-col flex-1 p-5">
                                            <span class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-1"><?php echo e($product->category->name ?? 'Beverage'); ?></span>
                                            <h3 class="text-slate-800 font-bold text-sm leading-snug uppercase tracking-wide group-hover:text-blue-600 transition-colors flex-1 mb-2">
                                                <a href="<?php echo e(route('site.product.detail', $product->slug)); ?>"><?php echo highlightQuery($product->name, $q); ?></a>
                                            </h3>
                                            
                                            <div class="flex items-baseline gap-2 mt-auto">
                                                <span class="text-slate-950 font-black text-base">
                                                    <?php echo e(number_format($currentPrice)); ?>đ
                                                </span>
                                                <?php if($displaySale > 0): ?>
                                                    <span class="text-slate-400 line-through text-xs italic"><?php echo e(number_format($displayBuy)); ?>đ</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- 3. Articles & Policies (Top 3) -->
                    <?php if($articlesCount > 0): ?>
                        <div>
                            <div class="flex justify-between items-end mb-8 pb-4 border-b border-slate-200/60">
                                <div>
                                    <h2 class="text-xl md:text-2xl font-black text-slate-900 tracking-tight uppercase">Tin tức & Chính sách</h2>
                                    <p class="text-xs text-slate-400 mt-1 uppercase tracking-widest font-bold">Matching articles & platform policies</p>
                                </div>
                                <?php if($articlesCount > 3): ?>
                                    <button @click="setTab('articles')" class="text-xs font-bold text-slate-950 hover:text-blue-600 uppercase tracking-wider transition-colors flex items-center gap-1.5 group">
                                        <span>Xem tất cả (<?php echo e($articlesCount); ?>)</span>
                                        <i class="fa-solid fa-arrow-right-long transition-transform group-hover:translate-x-1"></i>
                                    </button>
                                <?php endif; ?>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                                <?php $__currentLoopData = $articles->getCollection()->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-slate-100 hover:shadow-xl transition-all duration-300 flex flex-col h-full group">
                                        <div class="relative overflow-hidden aspect-video bg-slate-50 flex-shrink-0">
                                            <?php if($article['type'] === 'post'): ?>
                                                <a href="<?php echo e(route('site.post.detail', ['slug' => $article['slug']])); ?>">
                                                    <img class="object-cover w-full h-full group-hover:scale-105 transition-transform duration-500" 
                                                         src="<?php echo e(asset('images/post/' . $article['thumbnail'])); ?>" 
                                                         alt="<?php echo e($article['title']); ?>">
                                                </a>
                                            <?php else: ?>
                                                <a href="<?php echo e(route($article['route'])); ?>" class="w-full h-full flex items-center justify-center bg-slate-900 text-white p-6 relative">
                                                    <i class="fa-solid fa-shield-halved text-4xl opacity-20 absolute"></i>
                                                    <span class="relative z-10 text-xs font-black uppercase tracking-widest border border-white/20 px-3 py-1.5 rounded-lg bg-white/10">Official Policy</span>
                                                </a>
                                            <?php endif; ?>
                                            <span class="absolute top-4 left-4 bg-slate-950/70 backdrop-blur-md text-white text-[9px] font-black px-2.5 py-1 rounded-md tracking-wider uppercase">
                                                <?php echo e($article['topic_name']); ?>

                                            </span>
                                        </div>

                                        <div class="p-6 flex flex-col flex-1">
                                            <h3 class="text-base font-bold text-slate-900 mb-3 line-clamp-2 group-hover:text-blue-600 transition-colors">
                                                <?php if($article['type'] === 'post'): ?>
                                                    <a href="<?php echo e(route('site.post.detail', ['slug' => $article['slug']])); ?>"><?php echo highlightQuery($article['title'], $q); ?></a>
                                                <?php else: ?>
                                                    <a href="<?php echo e(route($article['route'])); ?>"><?php echo highlightQuery($article['title'], $q); ?></a>
                                                <?php endif; ?>
                                            </h3>
                                            
                                            <p class="text-slate-500 text-xs mb-5 line-clamp-3 leading-relaxed flex-1">
                                                <?php echo highlightQuery($article['description'], $q); ?>

                                            </p>

                                            <div class="flex justify-between items-center text-xs font-semibold text-slate-400 mt-auto pt-4 border-t border-slate-100">
                                                <span>
                                                    <i class="fa-regular fa-calendar mr-1.5"></i>
                                                    <?php echo e($article['created_at'] instanceof \Carbon\Carbon ? $article['created_at']->format('d/m/Y') : date('d/m/Y', strtotime($article['created_at']))); ?>

                                                </span>
                                                <?php if($article['type'] === 'post'): ?>
                                                    <a href="<?php echo e(route('site.post.detail', ['slug' => $article['slug']])); ?>"
                                                       class="text-slate-900 hover:text-blue-600 transition-colors flex items-center gap-1 text-[11px] font-bold uppercase tracking-wider">
                                                        Đọc thêm <i class="fa-solid fa-chevron-right text-[9px]"></i>
                                                    </a>
                                                <?php else: ?>
                                                    <a href="<?php echo e(route($article['route'])); ?>"
                                                       class="text-slate-900 hover:text-blue-600 transition-colors flex items-center gap-1 text-[11px] font-bold uppercase tracking-wider">
                                                        Xem chính sách <i class="fa-solid fa-chevron-right text-[9px]"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- TAB 2: PRODUCTS TAB -->
                <div x-show="activeTab === 'products'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-10">
                    
                    <!-- Advanced Filters Form -->
                    <div class="glass-card rounded-2xl shadow-md border border-white/20 p-6 mb-8">
                        <form method="GET" action="<?php echo e(route('site.search')); ?>" id="filterForm" class="grid grid-cols-1 md:grid-cols-5 gap-6 items-end">
                            <input type="hidden" name="q" value="<?php echo e($q); ?>">
                            <input type="hidden" name="tab" value="products">

                            <!-- Packaging filter -->
                            <div>
                                <label class="text-[10px] font-bold uppercase text-slate-400 block mb-2 tracking-wider">Quy cách</label>
                                <select name="packaging" class="w-full bg-white border border-slate-200 rounded-xl px-4 py-3 font-bold text-xs outline-none cursor-pointer uppercase text-slate-800" onchange="this.form.submit()">
                                    <option value="">Tất cả quy cách</option>
                                    <option value="Lon" <?php echo e(request('packaging')=='Lon'?'selected':''); ?>>Lon nhôm</option>
                                    <option value="Chai" <?php echo e(request('packaging')=='Chai'?'selected':''); ?>>Chai (Nhựa/Thủy tinh)</option>
                                    <option value="Hộp" <?php echo e(request('packaging')=='Hộp'?'selected':''); ?>>Hộp giấy</option>
                                    <option value="Bình" <?php echo e(request('packaging')=='Bình'?'selected':''); ?>>Bình 19L-20L</option>
                                </select>
                            </div>

                            <!-- Capacity range filter -->
                            <div>
                                <label class="text-[10px] font-bold uppercase text-slate-400 block mb-2 tracking-wider">Dung tích</label>
                                <select name="capacity_range" class="w-full bg-white border border-slate-200 rounded-xl px-4 py-3 font-bold text-xs outline-none cursor-pointer uppercase text-slate-800" onchange="this.form.submit()">
                                    <option value="">Tất cả dung tích</option>
                                    <option value="under_330" <?php echo e(request('capacity_range')=='under_330'?'selected':''); ?>>&lt; 330ml</option>
                                    <option value="500" <?php echo e(request('capacity_range')=='500'?'selected':''); ?>>330ml - 500ml</option>
                                    <option value="1l_1.5l" <?php echo e(request('capacity_range')=='1l_1.5l'?'selected':''); ?>>1L - 1.5L</option>
                                    <option value="large" <?php echo e(request('capacity_range')=='large'?'selected':''); ?>>Bình lớn &ge; 19L</option>
                                </select>
                            </div>

                            <!-- Location Radius (Distance) -->
                            <div>
                                <label class="text-[10px] font-bold uppercase text-slate-400 block mb-2 tracking-wider">Vị trí đại lý</label>
                                <select name="radius" class="w-full bg-white border border-slate-200 rounded-xl px-4 py-3 font-bold text-xs outline-none cursor-pointer uppercase text-slate-800" onchange="this.form.submit()" <?php echo e(!($userLat ?? null) ? 'disabled' : ''); ?>>
                                    <option value="">Bán kính giao hàng</option>
                                    <option value="5" <?php echo e(request('radius')=='5'?'selected':''); ?>>Trong vòng 5 km</option>
                                    <option value="10" <?php echo e(request('radius')=='10'?'selected':''); ?>>Trong vòng 10 km</option>
                                </select>
                                <?php if(!($userLat ?? null)): ?>
                                    <span class="text-[8px] text-red-500 font-medium mt-1 block">Bật định vị để dùng bộ lọc này</span>
                                <?php endif; ?>
                            </div>

                            <!-- Price Range filter -->
                            <div class="relative group" x-data="{ open: false }">
                                <label class="text-[10px] font-bold uppercase text-slate-400 block mb-2 tracking-wider">Khoảng giá</label>
                                <button type="button" @click="open = !open" class="w-full text-left px-4 py-3 rounded-xl border border-slate-200 text-xs font-bold hover:bg-slate-950 hover:text-white transition-all flex justify-between items-center bg-white">
                                    <span>Giá tiền</span> <i class="fa-solid fa-chevron-down text-[10px]"></i>
                                </button>
                                <div x-show="open" @click.away="open = false" class="absolute top-full left-0 right-0 mt-2 bg-white shadow-2xl border p-4 rounded-xl z-50 min-w-[220px] space-y-3">
                                    <div class="flex items-center gap-2">
                                        <div class="flex-1">
                                            <input type="number" name="min_price" value="<?php echo e(request('min_price')); ?>" placeholder="Min đ" class="w-full border border-slate-200 rounded-lg p-2 text-xs focus:outline-none focus:border-slate-950">
                                        </div>
                                        <div class="flex-1">
                                            <input type="number" name="max_price" value="<?php echo e(request('max_price')); ?>" placeholder="Max đ" class="w-full border border-slate-200 rounded-lg p-2 text-xs focus:outline-none focus:border-slate-950">
                                        </div>
                                    </div>
                                    <div class="flex gap-2">
                                        <a href="<?php echo e(route('site.search', ['q' => $q, 'tab' => 'products'])); ?>" class="flex-grow bg-slate-100 hover:bg-slate-200 text-slate-700 text-center py-2 rounded-lg text-[10px] font-bold transition-all">Clear</a>
                                        <button type="submit" class="flex-grow bg-slate-950 hover:bg-slate-900 text-white py-2 rounded-lg text-[10px] font-bold transition-all">Lọc giá</button>
                                    </div>
                                </div>
                            </div>

                            <!-- Rating stars filter & Sorting -->
                            <div class="flex gap-3">
                                <div class="flex-1">
                                    <select name="rating" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-3 font-bold text-[11px] outline-none cursor-pointer uppercase text-slate-800" onchange="this.form.submit()">
                                        <option value="">Đánh giá</option>
                                        <option value="4" <?php echo e(request('rating')=='4'?'selected':''); ?>>4+ Sao</option>
                                        <option value="3" <?php echo e(request('rating')=='3'?'selected':''); ?>>3+ Sao</option>
                                    </select>
                                </div>
                                <div class="flex-1">
                                    <select name="sort" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-3 font-bold text-[11px] outline-none cursor-pointer uppercase text-slate-800" onchange="this.form.submit()">
                                        <option value="relevance">Sắp xếp</option>
                                        <option value="newest" <?php echo e(request('sort')=='newest'?'selected':''); ?>>Mới</option>
                                        <option value="price_asc" <?php echo e(request('sort')=='price_asc'?'selected':''); ?>>Giá ↑</option>
                                        <option value="price_desc" <?php echo e(request('sort')=='price_desc'?'selected':''); ?>>Giá ↓</option>
                                    </select>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Products Grid -->
                    <?php if($products->count() > 0): ?>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php 
                                    $displaySale = $product->price_sale ?? 0;
                                    $displayBuy  = $product->price_buy ?? 0;
                                    $currentPrice = $displaySale > 0 ? $displaySale : $displayBuy;
                                ?>
                                
                                <div class="group relative flex flex-col h-full bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 product-hover border border-slate-100">
                                    <div class="relative aspect-[3/4] overflow-hidden bg-slate-50">
                                        <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" 
                                             src="<?php echo e(asset('images/product/' . $product->thumbnail)); ?>" 
                                             alt="<?php echo e($product->name); ?>">
                                        
                                        <?php if($product->price_sale > 0 && $product->price_buy > 0): ?>
                                            <div class="absolute top-4 left-4 bg-red-600 text-white text-[10px] font-black px-2.5 py-1 rounded-md tracking-wider uppercase shadow-md">
                                                -<?php echo e(round((($product->price_buy - $product->price_sale) / $product->price_buy) * 100)); ?>%
                                            </div>
                                        <?php elseif($product->status == 1): ?>
                                            <div class="absolute top-4 left-4 bg-slate-950 text-white text-[10px] font-black px-2.5 py-1 rounded-md tracking-wider uppercase shadow-md">
                                                New
                                            </div>
                                        <?php endif; ?>

                                        <?php if($product->distance !== null): ?>
                                            <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-md text-slate-800 text-[8px] font-black px-2.5 py-1 rounded-md tracking-wider uppercase shadow-md">
                                                <?php echo e(number_format($product->distance, 1)); ?> km
                                            </div>
                                        <?php endif; ?>

                                        <div class="absolute inset-x-0 bottom-0 p-4 translate-y-full group-hover:translate-y-0 transition-transform duration-300 bg-gradient-to-t from-slate-950/60 to-transparent">
                                            <a href="<?php echo e(route('site.product.detail', $product->slug)); ?>" class="w-full bg-white text-slate-950 py-3 text-[10px] font-black text-center block tracking-[0.2em] rounded-xl shadow-xl hover:bg-slate-950 hover:text-white transition-colors">
                                                EXPLORE NOW
                                            </a>
                                        </div>
                                    </div>

                                    <div class="flex flex-col flex-1 p-5">
                                        <span class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-1"><?php echo e($product->category->name ?? 'Beverage'); ?></span>
                                        <h3 class="text-slate-800 font-bold text-sm leading-snug uppercase tracking-wide group-hover:text-blue-600 transition-colors flex-1 mb-2">
                                            <a href="<?php echo e(route('site.product.detail', $product->slug)); ?>"><?php echo highlightQuery($product->name, $q); ?></a>
                                        </h3>
                                        
                                        <div class="flex items-baseline gap-2 mt-auto">
                                            <span class="text-slate-950 font-black text-base">
                                                <?php echo e(number_format($currentPrice)); ?>đ
                                            </span>
                                            <?php if($displaySale > 0): ?>
                                                <span class="text-slate-400 line-through text-xs italic"><?php echo e(number_format($displayBuy)); ?>đ</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>

                        <!-- Pagination -->
                        <div class="mt-16 pt-8 border-t border-slate-100">
                            <?php echo e($products->links()); ?>

                        </div>
                    <?php else: ?>
                        <div class="py-24 text-center bg-white rounded-3xl border border-slate-100 shadow-sm">
                            <i class="fa-solid fa-filter text-4xl text-slate-300 mb-4"></i>
                            <p class="text-slate-400 font-medium">Không tìm thấy sản phẩm nào khớp với bộ lọc của bạn.</p>
                            <a href="<?php echo e(route('site.search', ['q' => $q, 'tab' => 'products'])); ?>" class="mt-4 inline-block px-6 py-2.5 bg-slate-950 text-white rounded-xl text-xs font-bold uppercase tracking-wider hover:bg-slate-900 transition-colors">Reset bộ lọc</a>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- TAB 3: SHOPS TAB -->
                <div x-show="activeTab === 'shops'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-10">
                    
                    <!-- Advanced Filters Form (Distance filter specifically for shops) -->
                    <div class="glass-card rounded-2xl shadow-md border border-white/20 p-5 mb-8 flex justify-between items-center flex-wrap gap-4">
                        <form method="GET" action="<?php echo e(route('site.search')); ?>" class="flex items-center gap-4 flex-wrap">
                            <input type="hidden" name="q" value="<?php echo e($q); ?>">
                            <input type="hidden" name="tab" value="shops">
                            
                            <div class="flex items-center gap-2">
                                <span class="text-xs text-slate-400 font-bold uppercase tracking-wider">Khoảng cách:</span>
                                <select name="radius" class="bg-white border border-slate-200 rounded-xl px-4 py-2.5 font-bold text-xs outline-none cursor-pointer uppercase text-slate-800" onchange="this.form.submit()" <?php echo e(!$userLat ? 'disabled' : ''); ?>>
                                    <option value="">Tất cả khoảng cách</option>
                                    <option value="5" <?php echo e(request('radius')=='5'?'selected':''); ?>>Bán kính 5 km</option>
                                    <option value="10" <?php echo e(request('radius')=='10'?'selected':''); ?>>Bán kính 10 km</option>
                                </select>
                            </div>
                        </form>
                        
                        <?php if($userLat): ?>
                            <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider"><i class="fa-solid fa-location-crosshairs mr-1 text-blue-500"></i> Đang hiển thị khoảng cách thực tế từ bạn</span>
                        <?php else: ?>
                            <span class="text-[10px] text-amber-500 font-bold uppercase tracking-wider"><i class="fa-solid fa-triangle-exclamation mr-1"></i> Khoảng cách tính từ Trung tâm TP. HCM (Quận 1)</span>
                        <?php endif; ?>
                    </div>

                    <?php if($shops->count() > 0): ?>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <?php $__currentLoopData = $shops; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $shop): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col sm:flex-row gap-6 items-start sm:items-center">
                                    <div class="w-20 h-20 bg-slate-950 rounded-2xl flex items-center justify-center text-white text-3xl font-extrabold shadow-md flex-shrink-0">
                                        <?php echo e(mb_substr($shop->name, 0, 1)); ?>

                                    </div>
                                    <div class="flex-grow min-w-0">
                                        <div class="flex items-center gap-2 mb-2 flex-wrap">
                                            <h3 class="text-lg font-bold text-slate-900 uppercase truncate"><?php echo e($shop->name); ?></h3>
                                            <?php if($shop->is_verified): ?>
                                                <span class="bg-blue-50 text-blue-600 text-[8px] font-black px-2 py-0.5 rounded-full uppercase tracking-wider flex items-center gap-1 shadow-sm border border-blue-100">
                                                    <i class="fa-solid fa-circle-check"></i> Verified
                                                </span>
                                            <?php endif; ?>
                                            <?php if($shop->distance !== null): ?>
                                                <span class="bg-slate-100 text-slate-600 text-[8px] font-black px-2 py-0.5 rounded-full uppercase tracking-wider">
                                                    <?php echo e(number_format($shop->distance, 1)); ?> km
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <p class="text-xs text-slate-500 mb-4 line-clamp-1"><i class="fa-solid fa-location-dot mr-1 text-slate-400"></i><?php echo e($shop->address); ?></p>
                                        
                                        <div class="flex items-center gap-5 text-[10px] text-slate-400 font-bold uppercase tracking-wider">
                                            <span><i class="fa-solid fa-bottle-water mr-1"></i><?php echo e($shop->total_products); ?> sản phẩm</span>
                                            <span><i class="fa-solid fa-users mr-1"></i><?php echo e($shop->total_followers); ?> followers</span>
                                            <span><i class="fa-solid fa-star mr-1 text-yellow-500"></i><?php echo e($shop->rating); ?>/5.0</span>
                                        </div>
                                    </div>
                                    <a href="<?php echo e(route('site.shop.profile', $shop->slug)); ?>" class="px-6 py-3.5 bg-slate-950 text-white rounded-xl text-xs font-bold uppercase tracking-wider hover:bg-blue-600 transition-colors flex-shrink-0 text-center w-full sm:w-auto shadow-md">
                                        Ghé cửa hàng
                                    </a>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>

                        <!-- Pagination -->
                        <div class="mt-16 pt-8 border-t border-slate-100">
                            <?php echo e($shops->links()); ?>

                        </div>
                    <?php else: ?>
                        <div class="py-24 text-center bg-white rounded-3xl border border-slate-100 shadow-sm">
                            <i class="fa-solid fa-store-slash text-4xl text-slate-300 mb-4"></i>
                            <p class="text-slate-400 font-medium">Không tìm thấy đại lý nào phù hợp.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- TAB 4: ARTICLES TAB -->
                <div x-show="activeTab === 'articles'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-10">
                    
                    <?php if($articles->count() > 0): ?>
                        <!-- Articles Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                            <?php $__currentLoopData = $articles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-slate-100 hover:shadow-xl transition-all duration-300 flex flex-col h-full group">
                                    <div class="relative overflow-hidden aspect-video bg-slate-50 flex-shrink-0">
                                        <?php if($article['type'] === 'post'): ?>
                                            <a href="<?php echo e(route('site.post.detail', ['slug' => $article['slug']])); ?>">
                                                <img class="object-cover w-full h-full group-hover:scale-105 transition-transform duration-500" 
                                                     src="<?php echo e(asset('images/post/' . $article['thumbnail'])); ?>" 
                                                     alt="<?php echo e($article['title']); ?>">
                                            </a>
                                        <?php else: ?>
                                            <a href="<?php echo e(route($article['route'])); ?>" class="w-full h-full flex items-center justify-center bg-slate-900 text-white p-6 relative">
                                                <i class="fa-solid fa-shield-halved text-4xl opacity-20 absolute"></i>
                                                <span class="relative z-10 text-xs font-black uppercase tracking-widest border border-white/20 px-3 py-1.5 rounded-lg bg-white/10">Official Policy</span>
                                            </a>
                                        <?php endif; ?>
                                        <span class="absolute top-4 left-4 bg-slate-950/70 backdrop-blur-md text-white text-[9px] font-black px-2.5 py-1 rounded-md tracking-wider uppercase">
                                            <?php echo e($article['topic_name']); ?>

                                        </span>
                                    </div>

                                    <div class="p-6 flex flex-col flex-1">
                                        <h3 class="text-base font-bold text-slate-900 mb-3 line-clamp-2 group-hover:text-blue-600 transition-colors">
                                            <?php if($article['type'] === 'post'): ?>
                                                <a href="<?php echo e(route('site.post.detail', ['slug' => $article['slug']])); ?>"><?php echo highlightQuery($article['title'], $q); ?></a>
                                            <?php else: ?>
                                                <a href="<?php echo e(route($article['route'])); ?>"><?php echo highlightQuery($article['title'], $q); ?></a>
                                            <?php endif; ?>
                                        </h3>
                                        
                                        <p class="text-slate-500 text-xs mb-5 line-clamp-3 leading-relaxed flex-1">
                                            <?php echo highlightQuery($article['description'], $q); ?>

                                        </p>

                                        <div class="flex justify-between items-center text-xs font-semibold text-slate-400 mt-auto pt-4 border-t border-slate-100">
                                            <span>
                                                <i class="fa-regular fa-calendar mr-1.5"></i>
                                                <?php echo e($article['created_at'] instanceof \Carbon\Carbon ? $article['created_at']->format('d/m/Y') : date('d/m/Y', strtotime($article['created_at']))); ?>

                                            </span>
                                            <?php if($article['type'] === 'post'): ?>
                                                <a href="<?php echo e(route('site.post.detail', ['slug' => $article['slug']])); ?>"
                                                   class="text-slate-900 hover:text-blue-600 transition-colors flex items-center gap-1 text-[11px] font-bold uppercase tracking-wider">
                                                    Đọc thêm <i class="fa-solid fa-chevron-right text-[9px]"></i>
                                                </a>
                                            <?php else: ?>
                                                <a href="<?php echo e(route($article['route'])); ?>"
                                                   class="text-slate-900 hover:text-blue-600 transition-colors flex items-center gap-1 text-[11px] font-bold uppercase tracking-wider">
                                                    Xem chính sách <i class="fa-solid fa-chevron-right text-[9px]"></i>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>

                        <!-- Pagination -->
                        <div class="mt-16 pt-8 border-t border-slate-100">
                            <?php echo e($articles->links()); ?>

                        </div>
                    <?php else: ?>
                        <div class="py-24 text-center bg-white rounded-3xl border border-slate-100 shadow-sm">
                            <i class="fa-regular fa-folder-open text-4xl text-slate-300 mb-4"></i>
                            <p class="text-slate-400 font-medium">Không tìm thấy tin tức hay chính sách nào phù hợp.</p>
                        </div>
                    <?php endif; ?>
                </div>

            <?php endif; ?>
        </div>
    </div>

    <!-- Alpine.js: searchDropdown controller (same as homepage) -->
    <script>
        function setCookie(name, value, days) {
            const d = new Date();
            d.setTime(d.getTime() + (days * 24 * 60 * 60 * 1000));
            document.cookie = name + "=" + value + ";expires=" + d.toUTCString() + ";path=/";
        }
        function getCookie(name) {
            let nameEQ = name + "=";
            let ca = document.cookie.split(';');
            for (let i = 0; i < ca.length; i++) {
                let c = ca[i];
                while (c.charAt(0) == ' ') c = c.substring(1, c.length);
                if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length, c.length);
            }
            return null;
        }
        if (!getCookie('user_lat') || !getCookie('user_lng')) {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(position => {
                    setCookie('user_lat', position.coords.latitude, 7);
                    setCookie('user_lng', position.coords.longitude, 7);
                });
            }
        }

        function searchDropdown() {
            return {
                open: false,
                q: '<?php echo e($q ?? ''); ?>',
                loading: false,
                trending: ['Coca-Cola', 'Nước ép táo', 'Soda chanh', 'Trà xanh', 'TH true JUICE'],
                history: [],
                suggestions: { keywords: [], products: [], shops: [] },

                init() { this.loadHistory(); },
                loadHistory() {
                    let hist = localStorage.getItem('search_history');
                    this.history = hist ? JSON.parse(hist) : [];
                },
                saveSearchHistory(term) {
                    let cleanTerm = term ? term.trim() : '';
                    if (cleanTerm === '') return;
                    let array = this.history.filter(item => item !== cleanTerm);
                    array.unshift(cleanTerm);
                    array = array.slice(0, 5);
                    localStorage.setItem('search_history', JSON.stringify(array));
                    this.history = array;
                },
                deleteHistoryItem(item) {
                    this.history = this.history.filter(i => i !== item);
                    localStorage.setItem('search_history', JSON.stringify(this.history));
                },
                clearAllHistory() {
                    this.history = [];
                    localStorage.removeItem('search_history');
                },
                searchFor(term) {
                    this.q = term;
                    this.saveSearchHistory(term);
                    this.open = false;
                    window.location.href = `<?php echo e(route('site.search')); ?>?q=${encodeURIComponent(term)}`;
                },
                fetchSuggestions() {
                    let query = this.q ? this.q.trim() : '';
                    if (query.length < 2) { this.suggestions = { keywords: [], products: [], shops: [] }; return; }
                    this.loading = true;
                    const userLat = getCookie('user_lat') || '';
                    const userLng = getCookie('user_lng') || '';
                    fetch(`<?php echo e(route('site.search.suggest')); ?>?q=${encodeURIComponent(query)}&lat=${userLat}&lng=${userLng}`)
                        .then(res => res.json())
                        .then(data => { this.suggestions = data; })
                        .catch(err => console.error(err))
                        .finally(() => { this.loading = false; });
                },
                highlight(text) {
                    if (!this.q || !text) return text;
                    let query = this.q.trim();
                    if (query.length < 2) return text;
                    let escapedText = text
                        .replace(/&/g, "&amp;")
                        .replace(/</g, "&lt;")
                        .replace(/>/g, "&gt;")
                        .replace(/"/g, "&quot;")
                        .replace(/'/g, "&#039;");
                    try {
                        let regex = new RegExp('(' + this.escapeRegExp(query) + ')', 'gi');
                        return escapedText.replace(regex, '<mark class="bg-yellow-100 text-slate-900 px-0.5 rounded font-semibold">$1</mark>');
                    } catch(e) {
                        return escapedText;
                    }
                },
                escapeRegExp(string) {
                    return string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
                },
                formatPrice(price) {
                    return new Intl.NumberFormat('vi-VN').format(price);
                }
            };
        }
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d)): ?>
<?php $component = $__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d; ?>
<?php unset($__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d); ?>
<?php endif; ?><?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/frontend/search.blade.php ENDPATH**/ ?>