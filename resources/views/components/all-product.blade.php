 <section class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-blue-50 py-6">
    <div class="container mx-auto max-w-7xl px-4">
        <!-- Enhanced Search Header -->
        <div class="text-center mb-8">
            
            <p class="text-slate-900 text-xl">GIẢI NHIỆT CỰC ĐÃ CHO MÙA HÈ RỰC CHÁY</p>
        </div>

        <form method="GET" action="{{ route('site.product.index') }}" class="mb-8">
            <!-- Main Search Bar -->
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-6 border border-slate-100">
                <div class="flex flex-col md:flex-row gap-4">
                    <div class="flex-1 relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <input name="q" value="{{ request('q','') }}" placeholder="Tìm kiếm theo tên sản phẩm, thương hiệu..." 
                               class="w-full pl-12 pr-4 py-4 rounded-xl bg-slate-50 text-slate-900 border border-slate-200 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all duration-300" />
                    </div>
                    <button class="px-8 py-4 rounded-xl bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5">
                        <span class="flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            Tìm kiếm
                        </span>
                    </button>
                </div>
            </div>

            <!-- Advanced Filters -->
            <div class="bg-white rounded-2xl shadow-lg p-6 border border-slate-100">
                <h3 class="text-lg font-semibold text-slate-800 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.707A1 1 0 013 7V4z"></path>
                    </svg>
                    Bộ lọc tìm kiếm
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <!-- Price Range Filter -->
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-slate-700 block">Khoảng giá (VNĐ)</label>
                        <div class="flex items-center gap-3">
                            <div class="relative flex-1">
                                <input type="number" step="1000" min="0" name="min_price" value="{{ request('min_price') }}" 
                                       placeholder="Từ" class="w-full px-4 py-3 rounded-lg border border-slate-200 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300" />
                            </div>
                            <span class="text-slate-400 font-semibold">→</span>
                            <div class="relative flex-1">
                                <input type="number" step="1000" min="0" name="max_price" value="{{ request('max_price') }}" 
                                       placeholder="Đến" class="w-full px-4 py-3 rounded-lg border border-slate-200 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300" />
                            </div>
                        </div>
                    </div>

                    <!-- Capacity Filter -->
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-slate-700 block">Dung tích</label>
                        <div class="relative">
                            <select name="capacity" class="w-full px-4 py-3 rounded-lg border border-slate-200 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 appearance-none">
                                <option value="">Tất cả dung tích</option>
                                @foreach($capacities ?? [] as $cap)
                                    <option value="{{ $cap }}" {{ request('capacity')===$cap?'selected':'' }}>{{ $cap }}</option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Sort Options -->
                    <div class="md:col-span-2 space-y-2">
                        <label class="text-sm font-medium text-slate-700 block">Sắp xếp theo</label>
                        <div class="flex flex-wrap gap-3">
                            @php 
                                $currentSort = request('sort','relevance'); 
                                $bestsellerUrl = request()->fullUrlWithQuery(['sort' => $currentSort==='bestseller' ? 'relevance' : 'bestseller', 'page' => 1]);
                                $discountUrl   = request()->fullUrlWithQuery(['sort' => $currentSort==='discount'   ? 'relevance' : 'discount',   'page' => 1]);
                                $newestUrl     = request()->fullUrlWithQuery(['sort' => $currentSort==='newest'     ? 'relevance' : 'newest',     'page' => 1]);
                            @endphp
                            
                            <a href="{{ $bestsellerUrl }}" class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium transition-all duration-300 {{ $currentSort==='bestseller' ? 'bg-gradient-to-r from-blue-600 to-blue-700 text-white shadow-lg' : 'bg-slate-100 hover:bg-slate-200 text-slate-700 hover:text-slate-800' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                </svg>
                                Bán chạy
                            </a>
                            
                            <a href="{{ $discountUrl }}" class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium transition-all duration-300 {{ $currentSort==='discount' ? 'bg-gradient-to-r from-red-500 to-red-600 text-white shadow-lg' : 'bg-slate-100 hover:bg-slate-200 text-slate-700 hover:text-slate-800' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                </svg>
                                Giảm giá
                            </a>
                            
                            <a href="{{ $newestUrl }}" class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium transition-all duration-300 {{ $currentSort==='newest' ? 'bg-gradient-to-r from-green-500 to-green-600 text-white shadow-lg' : 'bg-slate-100 hover:bg-slate-200 text-slate-700 hover:text-slate-800' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Mới nhất
                            </a>
                            
                            <div class="relative">
    <select name="sort" 
            class="appearance-none px-4 pr-8 py-2 rounded-lg text-sm font-medium border-0 transition-all duration-300
                   bg-slate-100 hover:bg-slate-200 text-slate-700"
            onchange="this.form.submit()">
        <option value="price_asc" {{ $currentSort==='price_asc' ? 'selected' : '' }}>Giá tăng dần</option>
        <option value="price_desc" {{ $currentSort==='price_desc' ? 'selected' : '' }}>Giá giảm dần</option>
    </select>
    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
        </svg>
    </div>
</div>

                        </div>
                    </div>
                </div>
            </div>
        </form>

                @if(request('sort') === 'bestseller')
            @php
                $productsWithSales = $products->where('sold_qty', '>', 0);
                $totalSold = $productsWithSales->sum('sold_qty');
            @endphp
            
            @if($productsWithSales->count() > 0)
                <!-- Top Selling Products Section -->
                <div class="mb-8">
                    <div class="text-center mb-6">
                        <div class="inline-flex items-center gap-3 bg-gradient-to-r from-yellow-400 to-orange-500 text-white px-6 py-3 rounded-full font-bold text-lg shadow-lg">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                            </svg>
                            TOP {{ $productsWithSales->count() }} SẢN PHẨM BÁN CHẠY NHẤT
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                        </div>
                        <p class="text-slate-600 mt-2 text-sm">Dựa trên số lượng đã bán thực tế từ đơn hàng</p>
                        
                        <!-- Thống kê bán hàng -->
                        <div class="mt-4 flex justify-center gap-6 text-sm">
                            <div class="bg-white/80 backdrop-blur-sm px-4 py-2 rounded-lg shadow-sm">
                                <div class="text-slate-600">Tổng đã bán:</div>
                                <div class="font-bold text-green-600">{{ $totalSold }} sản phẩm</div>
                            </div>
                            <div class="bg-white/80 backdrop-blur-sm px-4 py-2 rounded-lg shadow-sm">
                                <div class="text-slate-600">Sản phẩm có bán:</div>
                                <div class="font-bold text-blue-600">{{ $productsWithSales->count() }} sản phẩm</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 max-w-4xl mx-auto">
                        @foreach($productsWithSales as $index => $product)
                            @php 
                                $selectedCap = request('capacity'); 
                                $capVariant = $selectedCap ? $product->variants->firstWhere('name', $selectedCap) : null;
                                $displaySale = $capVariant && ($capVariant->price_sale ?? 0) > 0 ? $capVariant->price_sale : ($product->price_sale ?? 0);
                                $displayBuy  = $capVariant && ($capVariant->price_buy  ?? 0) > 0 ? $capVariant->price_buy  : ($product->price_buy  ?? 0);
                                $currentPrice = $displaySale > 0 ? $displaySale : $displayBuy;
                                
                                $rankColors = ['from-yellow-400 to-yellow-600', 'from-gray-300 to-gray-500', 'from-amber-600 to-amber-800'];
                                $rankIcons = ['👑', '🥈', '🥉'];
                            @endphp
                            
                            <div class="group relative bg-white rounded-xl shadow-lg border border-slate-100 overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                                <!-- Rank Badge -->
                                <div class="absolute top-3 left-3 z-10">
                                    <div class="bg-gradient-to-r {{ $rankColors[$index] ?? 'from-slate-400 to-slate-600' }} text-white px-2 py-1 rounded-full text-xs font-bold shadow-md flex items-center gap-1">
                                        <span class="text-sm">{{ $rankIcons[$index] ?? '🏆' }}</span>
                                        #{{ $index + 1 }}
                                    </div>
                                </div>

                                <!-- Hot Badge -->
                                <div class="absolute top-3 right-3 z-10">
                                    <div class="bg-gradient-to-r from-red-500 to-pink-600 text-white px-2 py-1 rounded-full text-xs font-bold shadow-md animate-pulse">
                                        🔥 HOT
                                    </div>
                                </div>

                                <a href="{{ route('site.product.detail', $product->slug) }}" class="block">
                                    <div class="aspect-[4/3] bg-gradient-to-br from-slate-50 to-slate-100 relative overflow-hidden">
                                        <img src="{{ asset('images/product/'.$product->thumbnail) }}" 
                                             class="w-full h-full object-contain p-3 group-hover:scale-105 transition-transform duration-300" 
                                             alt="{{ $product->name }}" />
                                        
                                        <!-- Overlay gradient -->
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                    </div>
                                    
                                    <div class="p-4">
                                        <h3 class="font-semibold text-slate-900 line-clamp-2 min-h-[40px] text-base mb-2 group-hover:text-blue-600 transition-colors duration-300">
                                            {{ $product->name }}
                                        </h3>
                                        
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <div class="text-lg font-bold text-slate-900">{{ number_format($currentPrice) }} đ</div>
                                                @if($displaySale > 0)
                                                    <div class="text-slate-500 line-through text-xs">{{ number_format($displayBuy) }} đ</div>
                                                @endif
                                            </div>
                                            
                                            <div class="text-right">
                                                <div class="text-xs text-slate-500 mb-1">Đã bán</div>
                                                <div class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-semibold">
                                                    {{ $product->sold_qty }} sản phẩm
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <!-- No Sales Message -->
                <div class="mb-8 text-center">
                    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl p-8 border border-blue-100">
                        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-800 mb-2">Chưa có sản phẩm bán chạy</h3>
                        <p class="text-slate-600 mb-4">Hiện tại chưa có sản phẩm nào được bán. Hãy thử các sản phẩm mới nhất!</p>
                        <a href="{{ route('site.product.index', ['sort' => 'newest']) }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Xem sản phẩm mới nhất
                        </a>
                    </div>
                </div>
            @endif
                @else
            <!-- Products Grid -->
            <div class="mb-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-slate-800">
                        @if(request('q'))
                            Kết quả tìm kiếm cho "{{ request('q') }}"
                        @elseif(request('capacity'))
                            Sản phẩm {{ request('capacity') }}
                        @elseif(request('sort') === 'discount')
                            Sản phẩm giảm giá
                        @elseif(request('sort') === 'newest')
                            Sản phẩm mới nhất
    @else
                            Tất cả sản phẩm
                        @endif
                    </h2>
                    <div class="text-sm text-slate-600">
                        Hiển thị {{ $products->count() }} / {{ $products->total() }} sản phẩm
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @forelse($products as $product)
                    @php 
                        $selectedCap = request('capacity'); 
                        $capVariant = $selectedCap ? $product->variants->firstWhere('name', $selectedCap) : null;
                        $displaySale = $capVariant && ($capVariant->price_sale ?? 0) > 0 ? $capVariant->price_sale : ($product->price_sale ?? 0);
                        $displayBuy  = $capVariant && ($capVariant->price_buy  ?? 0) > 0 ? $capVariant->price_buy  : ($product->price_buy  ?? 0);
                        $currentPrice = $displaySale > 0 ? $displaySale : $displayBuy;
                        $discountPercent = $displaySale > 0 && $displayBuy > 0 ? round((($displayBuy - $displaySale) / $displayBuy) * 100) : 0;
                    @endphp
                    
                    <div class="group relative bg-white rounded-3xl shadow-lg border border-slate-100 overflow-hidden hover:shadow-2xl hover:-translate-y-3 transition-all duration-500 transform">
                        <!-- Discount Badge -->
                        @if($discountPercent > 0)
                            <div class="absolute top-4 left-4 z-10">
                                <div class="bg-gradient-to-r from-red-500 to-pink-600 text-white px-3 py-1 rounded-full text-sm font-bold shadow-lg">
                                    -{{ $discountPercent }}%
                                </div>
                            </div>
                        @endif

                        <!-- Heart Icon -->
                        <div class="absolute top-4 right-4 z-10">
                            <button class="bg-white/80 backdrop-blur-sm hover:bg-white text-slate-600 hover:text-red-500 w-10 h-10 rounded-full shadow-lg transition-all duration-300 flex items-center justify-center group">
                                <svg class="w-5 h-5 group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                            </button>
                        </div>

                        <a href="{{ route('site.product.detail', ['slug' => $product->slug]) }}" class="block">
                            <!-- Product Image -->
                            <div class="aspect-[4/3] bg-gradient-to-br from-slate-50 to-slate-100 relative overflow-hidden">
                                <img class="w-full h-full object-contain p-6 group-hover:scale-110 transition-transform duration-500" 
                                 src="{{ asset('images/product/' . $product->thumbnail) }}" 
                                 alt="{{ $product->name }}" loading="lazy">
                                
                                <!-- Hover overlay -->
                                <div class="absolute inset-0 bg-gradient-to-t from-black/20 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                
                                <!-- Quick view button -->
                                <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    <div class="bg-white/90 backdrop-blur-sm text-slate-800 px-4 py-2 rounded-full font-semibold shadow-lg transform scale-90 group-hover:scale-100 transition-transform duration-300">
                                        <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                        Xem chi tiết
                                    </div>
                                </div>
                            </div>
                        </a>

                        <!-- Product Info -->
                        <div class="p-6">
                            <h3 class="text-slate-900 text-lg font-bold mb-3 text-center line-clamp-2 min-h-[56px] group-hover:text-blue-600 transition-colors duration-300">
                            {{ $product->name }}
                        </h3>

                            <!-- Price Section -->
                            <div class="text-center mb-4">
                                <div class="text-2xl font-bold text-slate-900 mb-1">
                                    {{ number_format($currentPrice) }} <span class="text-sm font-normal">đ</span>
                                </div>
                                @if($displaySale > 0)
                                    <div class="text-slate-500 line-through text-base">{{ number_format($displayBuy) }} đ</div>
                                @endif
                            </div>

                            <!-- Capacity Badge -->
                            @if($selectedCap && $capVariant)
                                <div class="text-center mb-4">
                                    <span class="inline-flex items-center px-4 py-2 rounded-full bg-gradient-to-r from-blue-100 to-blue-200 text-blue-700 text-sm font-bold shadow-sm">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                                        </svg>
                                        {{ $selectedCap }}
                                    </span>
                                </div>
                            @endif

                            <!-- Action Buttons -->
                            @if($selectedCap && $capVariant)
                                <form method="POST" action="{{ route('site.addcart', ['id' => $product->id]) }}" class="add-to-cart-form">
                                    @csrf
                                    <input type="hidden" name="qty" value="1">
                                    <input type="hidden" name="variant" value="{{ $selectedCap }}">
                                    <button type="submit" class="w-full inline-flex items-center justify-center gap-3 rounded-2xl bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-6 py-4 font-bold shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13h10M9 21a1 1 0 100-2 1 1 0 000 2zM20 21a1 1 0 100-2 1 1 0 000 2z"></path>
                                        </svg>
                                        Thêm vào giỏ hàng
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('site.product.detail', ['slug' => $product->slug]) }}" class="w-full inline-flex items-center justify-center gap-3 rounded-2xl bg-gradient-to-r from-slate-100 to-slate-200 hover:from-slate-200 hover:to-slate-300 text-slate-800 px-6 py-4 font-bold border border-slate-200 hover:border-slate-300 transition-all duration-300 transform hover:-translate-y-1 shadow-sm hover:shadow-lg">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                    Xem chi tiết
                                </a>
                            @endif
                            </div>
                        </div>
                @empty
                    <!-- Empty State -->
                    <div class="col-span-4">
                        <div class="text-center py-16">
                            <div class="mx-auto w-24 h-24 bg-slate-100 rounded-full flex items-center justify-center mb-6">
                                <svg class="w-12 h-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-slate-800 mb-2">Không tìm thấy sản phẩm</h3>
                            <p class="text-slate-600 mb-6">Thử thay đổi bộ lọc hoặc từ khóa tìm kiếm khác</p>
                            <a href="{{ route('site.product.index') }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                                Xem tất cả sản phẩm
                            </a>
                    </div>
                </div>
                @endforelse
        </div>

           <!-- Enhanced Pagination -->
<div class="mt-6">
    <div class="bg-white rounded-2xl shadow-lg p-6 border border-slate-100 flex flex-col md:flex-row items-center justify-center gap-6">
        
        <!-- Pagination links -->
        <div class="flex justify-center">
            {{ $products->appends(request()->except('page'))->links('pagination::tailwind') }}
        </div>
    </div>
</div>

</div>
    @endif
    </div>
</section>

<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle add to cart forms with SweetAlert
    const addToCartForms = document.querySelectorAll('.add-to-cart-form');
    
    addToCartForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            Swal.fire({
                title: 'Đang thêm vào giỏ hàng...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            fetch(this.action, {
                method: 'POST',
                body: new FormData(this),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Thành công!',
                        text: data.message || 'Sản phẩm đã được thêm vào giỏ hàng',
                        timer: 2000,
                        showConfirmButton: false
                    });
                    
                    // Update cart count if exists
                    if (data.cart_count) {
                        const cartBadge = document.querySelector('.cart-count');
                        if (cartBadge) {
                            cartBadge.textContent = data.cart_count;
                        }
                    }
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Lỗi!',
                        text: data.message || 'Có lỗi xảy ra, vui lòng thử lại'
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Lỗi!',
                    text: 'Có lỗi xảy ra, vui lòng thử lại'
                });
            });
        });
    });
});
</script>