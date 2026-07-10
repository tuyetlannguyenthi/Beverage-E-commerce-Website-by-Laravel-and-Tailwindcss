<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <?php echo app('Illuminate\Foundation\Vite')('resources/css/app.css'); ?>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .scrollbar-none::-webkit-scrollbar {
            display: none;
        }

        .scrollbar-none {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>

<body class="bg-gray-50">

    <header class="bg-gradient-to-r from-sky-600 to-cyan-600 text-white shadow-md z-[100] sticky top-0"
        style="font-family: 'Inter', sans-serif;">
        <!-- Top Bar (Shopee Style) -->
        <div class="border-b border-white/10 py-1.5 text-[11px] text-sky-100/90 hidden md:block">
            <div class="container mx-auto px-6 flex justify-between items-center">
                <!-- Left Side Links -->
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-2">
                        <span>Kết nối</span>
                        <a href="#" class="hover:text-white transition-colors"><i class="fa-brands fa-facebook"></i></a>
                        <a href="#" class="hover:text-white transition-colors"><i
                                class="fa-brands fa-instagram"></i></a>
                    </div>
                </div>
                <!-- Right Side Links -->
                <div class="flex items-center space-x-4">
                    <a href="#" class="hover:text-white transition-colors flex items-center"><i
                            class="fa-regular fa-bell mr-1"></i> Thông Báo</a>
                    <a href="#" class="hover:text-white transition-colors flex items-center"><i
                            class="fa-regular fa-circle-question mr-1"></i> Hỗ Trợ</a>
                    <a href="#" class="hover:text-white transition-colors flex items-center"><i
                            class="fa-solid fa-globe mr-1"></i> Tiếng Việt</a>
                    <span class="opacity-30">|</span>
                    <?php
                        $headerUser = session('user_site');
                        if (!$headerUser && Auth::check()) {
                            $headerUser = Auth::user();
                            session()->put('user_site', $headerUser);
                            session()->put('user_id', $headerUser->id);
                        }
                    ?>
                    <?php if($headerUser): ?>
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open"
                                class="hover:text-white transition-colors flex items-center font-bold focus:outline-none">
                                <div
                                    class="w-5 h-5 bg-white/20 rounded-full flex items-center justify-center mr-1.5 text-[9px] font-black uppercase">
                                    <?php echo e(mb_substr($headerUser->username ?? 'U', 0, 1)); ?>

                                </div>
                                <?php echo e($headerUser->username); ?>

                                <i class="fa-solid fa-chevron-down ml-1 text-[9px]"></i>
                            </button>
                            <div x-show="open" @click.away="open = false" x-transition
                                class="absolute right-0 mt-2 w-48 bg-white text-slate-800 rounded-lg shadow-xl py-2 z-[250] border border-sky-50">
                                <a href="<?php echo e(route('site.profile')); ?>"
                                    class="block px-4 py-2 hover:bg-sky-50 hover:text-sky-600 transition-colors text-xs font-semibold">Thông
                                    tin cá nhân</a>
                                <a href="<?php echo e(route('site.orders.index')); ?>"
                                    class="block px-4 py-2 hover:bg-sky-50 hover:text-sky-600 transition-colors text-xs font-semibold">Lịch
                                    sử đơn hàng</a>
                                <div class="border-t border-sky-50 my-1"></div>
                                <a href="<?php echo e(route('site.logout')); ?>"
                                    class="block px-4 py-2 hover:bg-red-50 text-red-500 transition-colors text-xs font-semibold">Đăng
                                    xuất</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="<?php echo e(route('site.register')); ?>" class="hover:text-white transition-colors font-bold">Đăng
                            Ký</a>
                        <span class="opacity-30">|</span>
                        <a href="<?php echo e(route('site.login')); ?>" class="hover:text-white transition-colors font-bold">Đăng
                            Nhập</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Main Header Row -->
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between gap-6 md:gap-12">
                <!-- Logo -->
                <div class="flex-shrink-0">
                    <a href="<?php echo e(url('/')); ?>" class="block transition-transform duration-300 hover:scale-105">
                        <span
                            class="text-xl md:text-2xl font-black tracking-wider text-white flex items-center gap-2 uppercase">
                            <i class="fa-solid fa-snowflake animate-spin" style="animation-duration: 15s;"></i> Beverage
                        </span>
                    </a>
                </div>

                <!-- Search Area -->
                <div x-data="searchDropdown()" x-init="init()" class="flex-1 relative z-[210]">
                    <!-- Search Form -->
                    <form action="<?php echo e(route('site.search')); ?>" method="GET" @submit="saveSearchHistory(q)"
                        class="bg-white rounded-md p-1 shadow-md flex items-center border border-sky-200 focus-within:ring-2 focus-within:ring-sky-200">
                        <input name="q" x-model="q" @focus="open = true" @click.away="open = false"
                            @input.debounce.300ms="fetchSuggestions()"
                            placeholder="Beverage bao ship 0Đ - Đăng ký giải nhiệt ngay!" autocomplete="off"
                            class="flex-1 bg-transparent px-4 py-2 text-sm text-slate-800 focus:outline-none placeholder:text-slate-400 font-semibold" />
                        <button type="submit"
                            class="bg-gradient-to-r from-sky-500 to-cyan-500 hover:from-sky-600 hover:to-cyan-600 text-white px-6 py-2.5 rounded-md shadow-sm transition-all duration-300 flex items-center justify-center">
                            <i class="fa-solid fa-magnifying-glass text-sm"></i>
                        </button>
                    </form>



                    <!-- Autocomplete Dropdown Popover -->
                    <div x-show="open" x-transition.opacity
                        class="absolute top-[105%] left-0 right-0 bg-white rounded-lg shadow-2xl border border-slate-100 p-5 z-[250] text-left max-h-[400px] overflow-y-auto text-slate-800 mt-1">

                        <!-- Pre-search State (when q is short) -->
                        <div x-show="q.trim().length < 2">
                            <!-- Search History -->
                            <div class="mb-4" x-show="history.length > 0">
                                <div class="flex justify-between items-center mb-2">
                                    <h4 class="text-[10px] uppercase tracking-widest font-black text-slate-400">Lịch sử
                                        tìm kiếm</h4>
                                    <button type="button" @click="clearAllHistory()"
                                        class="text-[10px] text-red-500 hover:underline font-bold uppercase tracking-wider">Xóa
                                        tất cả</button>
                                </div>
                                <div class="space-y-1">
                                    <template x-for="(item, index) in history" :key="index">
                                        <div
                                            class="flex justify-between items-center group/item hover:bg-slate-50 px-3 py-1.5 rounded-lg transition-colors">
                                            <button type="button" @click="searchFor(item)"
                                                class="flex-1 text-left text-xs text-slate-700 font-semibold hover:text-black"
                                                x-text="item"></button>
                                            <button type="button" @click="deleteHistoryItem(item)"
                                                class="text-slate-400 hover:text-red-500 p-1 opacity-0 group-hover/item:opacity-100 transition-opacity">
                                                <i class="fa-solid fa-xmark text-xs"></i>
                                            </button>
                                        </div>
                                    </template>
                                </div>
                            </div>

                            <!-- Trending Keywords -->
                            <div>
                                <h4 class="text-[10px] uppercase tracking-widest font-black text-slate-400 mb-2">Tìm
                                    kiếm thịnh hành</h4>
                                <div class="flex flex-wrap gap-1.5">
                                    <template x-for="word in trending" :key="word">
                                        <button type="button" @click="searchFor(word)"
                                            class="px-3 py-1.5 bg-slate-50 hover:bg-slate-900 hover:text-white rounded-lg text-[10px] font-bold text-slate-700 transition-all uppercase tracking-wider"
                                            x-text="word"></button>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <!-- Suggest/Instant Search State (when q.length >= 2) -->
                        <div x-show="q.trim().length >= 2">
                            <!-- Loader -->
                            <div x-show="loading" class="py-6 text-center text-slate-400">
                                <i class="fa-solid fa-spinner animate-spin text-lg"></i>
                                <p class="text-[10px] mt-2 font-bold uppercase tracking-wider">Đang tìm gợi ý...</p>
                            </div>

                            <div x-show="!loading">
                                <!-- If no suggestions found at all -->
                                <div x-show="!suggestions.keywords.length && !suggestions.products.length"
                                    class="text-center py-6 text-slate-400 text-sm">
                                    Không tìm thấy gợi ý nào cho "<span x-text="q"
                                        class="font-bold text-slate-800"></span>"
                                </div>

                                <!-- Suggestions list -->
                                <div class="space-y-4"
                                    x-show="suggestions.keywords.length || suggestions.products.length">

                                    <!-- Keyword Suggestions -->
                                    <div x-show="suggestions.keywords.length > 0">
                                        <h4
                                            class="text-[10px] uppercase tracking-widest font-black text-slate-400 mb-2">
                                            Từ khóa liên quan</h4>
                                        <div class="space-y-0.5">
                                            <template x-for="kw in suggestions.keywords" :key="kw">
                                                <button type="button" @click="searchFor(kw)"
                                                    class="w-full text-left py-1.5 px-3 hover:bg-slate-50 text-xs text-slate-700 rounded-lg font-bold flex items-center gap-2 transition-colors">
                                                    <i class="fa-solid fa-magnifying-glass text-slate-400 text-xs"></i>
                                                    <span x-html="highlight(kw)"></span>
                                                </button>
                                            </template>
                                        </div>
                                    </div>

                                    <!-- Products Suggestions -->
                                    <div x-show="suggestions.products.length > 0">
                                        <h4
                                            class="text-[10px] uppercase tracking-widest font-black text-slate-400 mb-2">
                                            Sản phẩm gợi ý</h4>
                                        <div class="space-y-1.5">
                                            <template x-for="prod in suggestions.products" :key="prod.id">
                                                <a :href="'/chi-tiet-san-pham/' + prod.slug"
                                                    class="flex items-center gap-3 p-2 hover:bg-slate-50 rounded-xl transition-colors border border-transparent hover:border-slate-100">
                                                    <img :src="'/images/product/' + prod.thumbnail"
                                                        class="w-8 h-8 object-cover rounded-lg bg-slate-50">
                                                    <div class="flex-1 min-w-0">
                                                        <h5 class="text-xs font-bold text-slate-900 truncate uppercase"
                                                            x-html="highlight(prod.name)"></h5>
                                                        <p class="text-[9px] text-slate-400 font-bold uppercase tracking-wider"
                                                            x-text="prod.category"></p>
                                                    </div>
                                                    <span class="text-xs font-black text-slate-900"
                                                        x-text="prod.formatted_price || (formatPrice(prod.price) + 'đ')"></span>
                                                </a>
                                            </template>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Cart Section -->
                <div class="flex-shrink-0 relative">
                    <a href="<?php echo e(route('site.cart')); ?>" class="p-3 block text-white hover:opacity-90 transition-opacity">
                        <svg class="w-7 h-7 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                        </svg>

                        <?php
                            $cart = session()->get('cart', []);
                            $totalQuantity = array_sum(array_column($cart, 'qty'));
                        ?>

                        <span id="cart-badge-container"
                            class="absolute top-0.5 right-0.5 flex h-6 w-6 <?php echo e($totalQuantity > 0 ? '' : 'hidden'); ?>">
                            <span
                                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-40"></span>
                            <span
                                class="cart-count relative inline-flex rounded-full h-5 w-5 bg-white text-[12px] md:text-sm text-sky-600 font-extrabold items-center justify-center shadow-md">
                                <?php echo e($totalQuantity); ?>

                            </span>
                        </span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Navigation Menu row -->
        <div class="bg-sky-700/30 py-2.5 text-sm text-sky-100 hidden lg:block border-t border-white/5">
            <div class="container mx-auto px-6 flex justify-center">
                <div class="flex justify-center">
                    <?php if (isset($component)) { $__componentOriginalf2cb032ffc9fa6f03259be3da4f10e5d141613c3 = $component; } ?>
<?php $component = App\View\Components\MainMenu::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('main-menu'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\MainMenu::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'text-[13px] font-semibold uppercase text-white hover:text-sky-200 transition-colors']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf2cb032ffc9fa6f03259be3da4f10e5d141613c3)): ?>
<?php $component = $__componentOriginalf2cb032ffc9fa6f03259be3da4f10e5d141613c3; ?>
<?php unset($__componentOriginalf2cb032ffc9fa6f03259be3da4f10e5d141613c3); ?>
<?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <script>
        // Geolocation helpers
        function setCookie(name, value, days) {
            const d = new Date();
            d.setTime(d.getTime() + (days * 24 * 60 * 60 * 1000));
            let expires = "expires=" + d.toUTCString();
            document.cookie = name + "=" + value + ";" + expires + ";path=/";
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
                }, error => {
                    console.log('Location access denied, falling back to central city coords.');
                });
            }
        }

        function searchDropdown() {
            return {
                open: false,
                q: '',
                loading: false,
                trending: ['Coca-Cola', 'Nước ép táo', 'Soda chanh', 'Trà xanh', 'TH true JUICE'],
                history: [],
                suggestions: { keywords: [], products: [] },

                init() {
                    this.loadHistory();
                },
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
                    if (query.length < 2) {
                        this.suggestions = { keywords: [], products: [] };
                        return;
                    }
                    this.loading = true;
                    const userLat = getCookie('user_lat') || '';
                    const userLng = getCookie('user_lng') || '';

                    fetch(`<?php echo e(route('site.search.suggest')); ?>?q=${encodeURIComponent(query)}&lat=${userLat}&lng=${userLng}`)
                        .then(res => res.json())
                        .then(data => {
                            this.suggestions = data;
                        })
                        .catch(err => console.error(err))
                        .finally(() => {
                            this.loading = false;
                        });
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
                    } catch (e) {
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

</body>

</html><?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/frontend/header.blade.php ENDPATH**/ ?>